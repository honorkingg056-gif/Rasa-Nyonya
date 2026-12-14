<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return view('customer.cart', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $cart = session()->get('cart', []);

        $qty = (int) $request->input('qty', 1);
        $riceType = $request->input('rice_type', 'Nasi Putih Wangi Daun Pandan');
        
        $price = $menu->price;
        if ($riceType === 'Tanpa Nasi') {
            $price -= 5000;
        }

        $cartKey = $id . '_' . md5($riceType);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['qty'] += $qty;
        } else {
            $cart[$cartKey] = [
                'menu_id'   => $menu->id,
                'name'      => $menu->name,
                'price'     => $price,
                'qty'       => $qty,
                'rice_type' => $riceType,
                'image'     => $menu->image
                    ? (str_starts_with($menu->image, 'data:') ? $menu->image
                        : (str_starts_with($menu->image, 'http') ? $menu->image
                            : asset('storage/' . $menu->image)))
                    : 'https://placehold.co/400x300/8B4513/FFFFFF?text=Menu',
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('customer.cart')->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $qty = (int) $request->input('qty', $cart[$key]['qty']);
            $riceType = $request->input('rice_type', $cart[$key]['rice_type']);

            if ($qty < 1) {
                $qty = 1;
            }

            $menu = Menu::findOrFail($cart[$key]['menu_id']);
            $price = $menu->price;
            if ($riceType === 'Tanpa Nasi') {
                $price -= 5000;
            }

            $cart[$key]['qty'] = $qty;
            $cart[$key]['rice_type'] = $riceType;
            $cart[$key]['price'] = $price;

            session()->put('cart', $cart);
        }

        return redirect()->route('customer.cart')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove($key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        return redirect()->route('customer.cart')->with('success', 'Menu dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'receiver_name'    => 'required|string|max:100',
            'delivery_address' => 'required|string',
            'schedule_date'    => 'required|date',
            'payment_method'   => 'required|string',
            'proof_image'      => 'required|file|mimes:jpeg,png,jpg,webp,pdf|max:2048',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Keranjang belanja Anda kosong.'
            ], 400);
        }

        $user = Auth::user();
        $customer = $user->customer;
        $proofFile  = $request->file('proof_image');
        $proofPath  = 'data:' . $proofFile->getMimeType() . ';base64,' . base64_encode(file_get_contents($proofFile->getRealPath()));

        try {
            $orderNumber = '';
            $totalAmount = 0;

            DB::transaction(function () use ($request, $cart, $customer, $proofPath, &$orderNumber, &$totalAmount) {
                foreach ($cart as $item) {
                    $totalAmount += $item['price'] * $item['qty'];
                }

                $orderNumber = 'RN-' . strtoupper(uniqid());

                $order = Order::create([
                    'order_number'     => $orderNumber,
                    'customer_id'      => optional($customer)->id ?? 1,
                    'receiver_name'    => $request->receiver_name,
                    'total_amount'     => $totalAmount,
                    'delivery_address' => $request->delivery_address,
                    'schedule_date'    => $request->schedule_date,
                    'status'           => 'pending',
                ]);

                foreach ($cart as $item) {
                    $subtotal = $item['price'] * $item['qty'];
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'menu_id'    => $item['menu_id'],
                        'qty'        => $item['qty'],
                        'unit_price' => $item['price'],
                        'subtotal'   => $subtotal,
                        'rice_type'  => $item['rice_type'],
                    ]);
                }

                // Sesuai kolom tabel payments: proof_image & status
                Payment::create([
                    'order_id'       => $order->id,
                    'payment_method' => $request->payment_method,
                    'amount'         => $totalAmount,
                    'proof_image'    => $proofPath,
                    'status'         => 'unpaid',
                ]);

                session()->forget('cart');
            });

            return response()->json([
                'status'       => 'success',
                'order_number' => $orderNumber,
                'total_amount' => number_format($totalAmount, 0, ',', '.'),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memproses pesanan: ' . $e->getMessage()
            ], 500);
        }
    }
}