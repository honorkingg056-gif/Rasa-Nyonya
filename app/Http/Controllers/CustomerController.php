<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
   public function dashboard()
    {
        // Gunakan is_active = true / 1
        $featuredMenus = Menu::where('is_active', true)->take(6)->get();
        
        $recentOrders = Order::where('customer_id', auth()->user()->customer->id)
            ->with(['orderItems.menu', 'payment', 'delivery'])
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('featuredMenus', 'recentOrders'));
    }

    public function catalog(Request $request)
    {
        // 1. Ambil menu yang aktif menggunakan kolom 'is_active'
        $query = Menu::where('is_active', true);

        // 2. Filter Kategori (harian / box)
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // 3. Fitur Pencarian Menu
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $menus = $query->latest()->paginate(9)->withQueryString();

        return view('customer.catalog', compact('menus'));
    }
    public function storeOrder(Request $request)
    {
        $request->validate([
            'menu_id'          => 'required|exists:menus,id',
            'qty'              => 'required|integer|min:1',
            'rice_type'        => 'required|string',
            'receiver_name'    => 'required|string|max:100',
            'delivery_address' => 'required|string',
            'schedule'         => 'required|date',
            'payment_method'   => 'required|string',
            'proof_image'      => 'required|file|mimes:jpeg,png,jpg,webp,pdf|max:2048',
        ]);

        $user = Auth::user();
        $customer = $user->customer;
        $menu = Menu::findOrFail($request->menu_id);

        $unitPrice = $request->rice_option === 'no_rice' ? ($menu->price - 5000) : $menu->price;
        $totalAmount = $unitPrice * $request->qty;
        $subtotal = $totalAmount;

        $orderNumber = 'RN-' . strtoupper(uniqid());

        // Upload bukti pembayaran sebagai base64
        $proofFile  = $request->file('proof_image');
        $proofMime  = $proofFile->getMimeType();
        $proofPath  = 'data:' . $proofMime . ';base64,' . base64_encode(file_get_contents($proofFile->getRealPath()));

        try {
            DB::transaction(function () use ($request, $customer, $menu, $unitPrice, $subtotal, $totalAmount, $orderNumber, $proofPath) {
                // 1. Buat Order
                $order = Order::create([
                    'order_number'     => $orderNumber,
                    'customer_id'      => optional($customer)->id ?? 1,
                    'receiver_name'    => $request->receiver_name,
                    'total_amount'     => $totalAmount,
                    'delivery_address' => $request->delivery_address,
                    'schedule_date'    => $request->schedule,
                    'status'           => 'pending',
                ]);

                // 2. Buat Order Item
                OrderItem::create([
                    'order_id'   => $order->id,
                    'menu_id'    => $menu->id,
                    'qty'        => $request->qty,
                    'unit_price' => $unitPrice,
                    'subtotal'   => $subtotal,
                    'rice_type'  => $request->rice_type,
                ]);

                // 3. Buat Payment (Sesuai kolom tabel payments: proof_image & status)
                Payment::create([
                    'order_id'       => $order->id,
                    'payment_method' => $request->payment_method,
                    'amount'         => $totalAmount,
                    'proof_image'    => $proofPath,
                    'status'         => 'unpaid',
                ]);
            });

            return response()->json([
                'status'       => 'success',
                'order_number' => $orderNumber,
                'menu_name'    => $menu->name,
                'qty'          => $request->qty,
                'total_amount' => number_format($totalAmount, 0, ',', '.'),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memproses pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadPayment(Request $request, $id)
    {
        $request->validate([
            'proof_image' => 'required|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
        ]);

        $order = Order::findOrFail($id);
        $proofFile = $request->file('proof_image');
        $path = 'data:' . $proofFile->getMimeType() . ';base64,' . base64_encode(file_get_contents($proofFile->getRealPath()));

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'proof_image'    => $path,
                'status'         => 'unpaid',
                'amount'         => $order->total_amount,
                'payment_method' => $request->payment_method ?? 'transfer',
            ]
        );

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function tracking()
    {
        $user = Auth::user();
        $customer = $user->customer;

        $orders = Order::when($customer, function ($query, $customer) {
                return $query->where('customer_id', $customer->id);
            })
            ->whereIn('status', ['pending', 'verified', 'shipping'])
            ->with(['items.menu', 'payment', 'delivery.courier'])
            ->latest()
            ->get();

        return view('customer.tracking', compact('orders'));
    }

    public function history()
    {
        $user = Auth::user();
        $customer = $user->customer;

        $orders = Order::when($customer, function ($query, $customer) {
                return $query->where('customer_id', $customer->id);
            })
            ->where('status', 'completed')
            ->with(['items.menu', 'payment', 'delivery.courier'])
            ->latest()
            ->paginate(10);

        return view('customer.history', compact('orders'));
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    // Helper redirect sesuai role
    private function redirectBasedOnRole(string $role)
    {
        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'courier' => redirect()->route('courier.dashboard'),
            default   => redirect()->route('customer.catalog'),
        };
    }
}