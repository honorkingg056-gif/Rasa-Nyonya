<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Customer;
use App\Models\Courier;
use App\Models\Delivery;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Tampilan Dashboard Utama Admin
     */
    public function dashboard()
    {
        $recentOrders = Order::with(['customer', 'items.menu', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        $harianQty = OrderItem::whereHas('menu', function ($q) {
            $q->where('category', 'harian');
        })->sum('qty');

        $boxQty = OrderItem::whereHas('menu', function ($q) {
            $q->where('category', 'box');
        })->sum('qty');

        $couriers = Courier::all();

        return view('admin.dashboard', compact('recentOrders', 'harianQty', 'boxQty', 'couriers'));
    }

    /**
     * Halaman Kelola Semua Pesanan
     */
    public function orders(Request $request)
    {
        // Auto-fix: Sinkronkan data pembayaran lama yang proof_image-nya masih NULL
        $nullPayments = Payment::whereNull('proof_image')->orWhere('proof_image', '')->get();
        if ($nullPayments->count() > 0) {
            $files = Storage::disk('public')->files('payment_proofs');
            if (empty($files)) {
                $files = Storage::disk('public')->files('payments');
            }
            if (!empty($files)) {
                foreach ($nullPayments as $index => $pay) {
                    $fileToUse = $files[$index % count($files)];
                    $pay->update(['proof_image' => $fileToUse]);
                }
            }
        }

        $ordersWithoutPayment = Order::doesntHave('payment')->get();
        if ($ordersWithoutPayment->count() > 0) {
            $files = Storage::disk('public')->files('payment_proofs');
            foreach ($ordersWithoutPayment as $idx => $ord) {
                Payment::create([
                    'order_id'       => $ord->id,
                    'payment_method' => 'QRIS',
                    'amount'         => $ord->total_amount,
                    'proof_image'    => !empty($files) ? $files[$idx % count($files)] : null,
                    'status'         => in_array($ord->status, ['verified', 'shipping', 'completed']) ? 'paid' : 'unpaid',
                ]);
            }
        }

        $status = $request->query('status');
        $search = $request->query('search'); // 1. Ambil keyword pencarian

        $orders = Order::with(['customer.user', 'admin', 'items.menu', 'payment', 'delivery.courier.user'])
            // Filter Status (jika ada dan bukan 'all')
            ->when($status && $status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            // 2. Filter Search: cari No Pesanan, Nama Penerima, Alamat, atau Nama User Customer
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhere('id', 'like', "%{$search}%")
                      ->orWhere('receiver_name', 'like', "%{$search}%")
                      ->orWhere('delivery_address', 'like', "%{$search}%")
                      ->orWhereHas('customer.user', function ($u) use ($search) {
                          $u->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // 3. Agar search & status tetap terbawa saat klik pagination

        $couriers = Courier::all();

        $stats = [
            'total'       => Order::count(),
            'pending'     => Order::where('status', 'pending')->count(),
            'in_progress' => Order::whereIn('status', ['verified', 'shipping'])->count(),
            'done'        => Order::where('status', 'completed')->count(),
        ];

        return view('admin.orders', compact('orders', 'couriers', 'stats'));
    }
    /**
     * Update Status & Tugaskan Kurir via Modal
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status'     => 'required|in:pending,verified,shipping,completed',
            'courier_id' => 'nullable|exists:couriers,id',
        ]);

        $order = Order::with('payment')->findOrFail($id);

        DB::transaction(function () use ($request, $order) {
            $admin = Auth::user()->admin;
            $updateData = [
                'status'   => $request->status,
                'admin_id' => $admin ? $admin->id : $order->admin_id,
            ];

            if (in_array($request->status, ['verified', 'shipping', 'completed'])) {
                if ($order->payment && $order->payment->status !== 'paid') {
                    $order->payment->update([
                        'status'      => 'paid',
                        'verified_at' => now(),
                    ]);
                }
            }

            $order->update($updateData);

            if ($request->filled('courier_id')) {
                Delivery::updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'courier_id'      => $request->courier_id,
                        'delivery_status' => $request->status === 'completed' ? 'delivered' : 'assigned',
                    ]
                );
            }
        });

        return back()->with('success', 'Status pesanan #' . $order->order_number . ' berhasil diperbarui.');
    }

    /**
     * Verifikasi Cepat oleh Admin
     */
    public function verifyOrder($id)
    {
        $order = Order::with('payment')->findOrFail($id);
        $admin = Auth::user()->admin;

        DB::transaction(function () use ($order, $admin) {
            $order->update([
                'status'   => 'verified',
                'admin_id' => $admin ? $admin->id : null,
            ]);

            if ($order->payment) {
                $order->payment->update([
                    'status'      => 'paid',
                    'verified_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Pesanan #' . $order->order_number . ' berhasil diverifikasi.');
    }

    /**
     * Penugasan Kurir Langsung
     */
    public function assignCourier(Request $request, $id)
    {
        $request->validate([
            'courier_id' => 'required|exists:couriers,id',
        ]);

        $order = Order::findOrFail($id);

        DB::transaction(function () use ($request, $order) {
            Delivery::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'courier_id'      => $request->courier_id,
                    'delivery_status' => 'assigned',
                ]
            );

            $order->update(['status' => 'shipping']);
        });

        return back()->with('success', 'Kurir berhasil ditugaskan untuk pengantaran.');
    }

    /**
     * Halaman Kelola Menu Katering
     */
    public function menus(Request $request)
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $query = Menu::query();

        // 1. Filter Kategori (jika dipilih)
        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        // 2. Filter Pencarian (Nama, Kode, Kategori, atau Deskripsi)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Tetap bawa query string saat pagination diklik
        $menus = $query->latest()->paginate(10)->withQueryString();

        return view('admin.menus', compact('menus'));
    }

    /**
     * Tambah Menu Baru
     */
    public function storeMenu(Request $request)
    {
        $request->validate([
            'code'        => 'required|string|max:50|unique:menus,code',
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:harian,box',
            'price'       => 'required|numeric|min:0',
            'min_order'   => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imageData = null;
        if ($request->hasFile('image')) {
            $file      = $request->file('image');
            $mime      = $file->getMimeType();
            $base64    = base64_encode(file_get_contents($file->getRealPath()));
            $imageData = 'data:' . $mime . ';base64,' . $base64;
        }

        Menu::create([
            'code'        => strtoupper($request->code),
            'name'        => $request->name,
            'category'    => $request->category,
            'price'       => $request->price,
            'min_order'   => $request->min_order,
            'description' => $request->description,
            'image'       => $imageData,
            'is_active'   => 1,
        ]);

        return back()->with('success', 'Menu katering berhasil ditambahkan.');
    }

    /**
     * Update Menu Katering
     */
    public function updateMenu(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'code'        => 'required|string|max:50|unique:menus,code,' . $menu->id,
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:harian,box',
            'price'       => 'required|numeric|min:0',
            'min_order'   => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = [
            'code'        => strtoupper($request->code),
            'name'        => $request->name,
            'category'    => $request->category,
            'price'       => $request->price,
            'min_order'   => $request->min_order,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            $file          = $request->file('image');
            $mime          = $file->getMimeType();
            $base64        = base64_encode(file_get_contents($file->getRealPath()));
            $data['image'] = 'data:' . $mime . ';base64,' . $base64;
        }

        $menu->update($data);

        return back()->with('success', 'Menu hidangan berhasil diperbarui.');
    }

    /**
     * Hapus Menu Katering
     */
    public function destroyMenu($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return back()->with('success', 'Menu hidangan berhasil dihapus.');
    }

    /**
     * Toggle Status Menu
     */
    public function toggleMenuStatus($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['is_active' => !$menu->is_active]);

        return back()->with('success', 'Status menu berhasil diperbarui.');
    }

    /**
     * Halaman Kelola Data Pelanggan
     */
    public function customers(Request $request)
{
    $search = $request->query('search');

    $query = Customer::with('user')
        ->withCount('orders')
        ->withSum('orders', 'total_amount');

    // Pencarian pelanggan
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('phone', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%")
              ->orWhereHas('user', function ($userQuery) use ($search) {
                  $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
              });
        });
    }

    // Data pelanggan
    $customers = $query->latest()
        ->paginate(10)
        ->withQueryString();

    // Statistik pelanggan
    $totalCustomers = Customer::count();

    $activeCustomers = Customer::has('orders')->count();

    // Pelanggan dengan transaksi terbesar
    $topSpender = Customer::with('user')
        ->withSum('orders', 'total_amount')
        ->orderByDesc('orders_sum_total_amount')
        ->first();

    $topSpenderName = ($topSpender && $topSpender->orders_sum_total_amount > 0)
        ? ($topSpender->user->name ?? '-')
        : '-';

    $topSpenderTotal = $topSpender
        ? ($topSpender->orders_sum_total_amount ?? 0)
        : 0;

    // Pelanggan yang melakukan pembelian berulang
    $repeatCustomersCount = Customer::has('orders', '>', 1)->count();

    $repeatRatio = $activeCustomers > 0
        ? round(($repeatCustomersCount / $activeCustomers) * 100)
        : 0;

    return view('admin.customers', compact(
        'customers',
        'totalCustomers',
        'activeCustomers',
        'topSpenderName',
        'topSpenderTotal',
        'repeatRatio'
    ));
}

    /**
     * Halaman Kelola Data Kurir (Read)
     */
    public function couriers(Request $request)
    {
        $search = $request->query('search');

        $query = Courier::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                // Kolom langsung dari tabel couriers sesuai $fillable
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('vehicle', 'like', "%{$search}%")
                  ->orWhere('pool_address', 'like', "%{$search}%")
                  // Sekaligus cari di akun login user (email atau name)
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $couriers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.couriers', compact('couriers'));
    }
    /**
     * Tambah Kurir Baru (Create)
     */
    public function storeCourier(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'phone'        => 'required|string|max:50',
            'vehicle'      => 'nullable|string|max:255',
            'pool_address' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'courier',
            ]);

            Courier::create([
                'user_id'      => $user->id_user,
                'name'         => $request->name,
                'phone'        => $request->phone,
                'vehicle'      => $request->vehicle,
                'pool_address' => $request->pool_address,
            ]);
        });

        return back()->with('success', 'Petugas kurir baru berhasil ditambahkan.');
    }

    /**
     * Update Data Kurir (Update)
     */
    public function updateCourier(Request $request, $id)
    {
        $courier = Courier::with('user')->findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $courier->user_id . ',id_user',
            'password'     => 'nullable|min:6',
            'phone'        => 'required|string|max:50',
            'vehicle'      => 'nullable|string|max:255',
            'pool_address' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $courier) {
            $userData = ['email' => $request->email];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $courier->user->update($userData);

            $courier->update([
                'name'         => $request->name,
                'phone'        => $request->phone,
                'vehicle'      => $request->vehicle,
                'pool_address' => $request->pool_address,
            ]);
        });

        return back()->with('success', 'Data kurir berhasil diperbarui.');
    }

    /**
     * Hapus Kurir (Delete)
     */
    public function destroyCourier($id)
    {
        $courier = Courier::findOrFail($id);

        if ($courier->user) {
            $courier->user->delete();
        } else {
            $courier->delete();
        }

        return back()->with('success', 'Petugas kurir berhasil dihapus.');
    }

    /**
     * Upload / Perbaiki Bukti Bayar dari sisi Admin (untuk pesanan lama yang NULL)
     */
    public function uploadPaymentProof(Request $request, $id)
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
                'payment_method' => optional($order->payment)->payment_method ?? 'QRIS',
                'amount'         => $order->total_amount,
                'status'         => in_array($order->status, ['verified', 'shipping', 'completed']) ? 'paid' : 'unpaid',
            ]
        );

        return back()->with('success', 'Foto bukti bayar untuk pesanan #' . $order->order_number . ' berhasil diperbarui.');
    }

    /**
     * Halaman Laporan Penjualan & Rekap Transaksi
     */
    /**
     * Halaman Laporan Penjualan & Rekap Transaksi
     */
    public function reports(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->query('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::with(['customer', 'items.menu', 'delivery.courier', 'payment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->where('status', 'completed')
            ->latest()
            ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders  = $orders->count();

        return view('admin.reports', compact('orders', 'totalRevenue', 'totalOrders', 'startDate', 'endDate'));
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