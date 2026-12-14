<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function dashboard()
    {
        return view('courier.dashboard');
    }

    /**
     * Menampilkan tugas pengantaran yang AKTIF SAJA (belum delivered)
     */
    public function tasks()
    {
        $courier = Auth::user()->courier;

        $tasks = $courier
            ? Delivery::where('courier_id', $courier->id)
                ->where('delivery_status', '!=', 'delivered') // <-- Tugas selesai disembunyikan dari list aktif
                ->with(['order.customer', 'order.items.menu'])
                ->latest()
                ->get()
            : collect();

        return view('courier.tasks', compact('tasks'));
    }

    /**
     * Update status pengantaran (misal: 'picked_up' / OTW)
     */
    public function updateStatus(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $delivery->update([
            'delivery_status' => $request->status ?? 'picked_up'
        ]);

        $delivery->order->update([
            'status' => 'shipping'
        ]);

        return back()->with('success', 'Status pengantaran diperbarui: Kurir sedang OTW menuju lokasi pelanggan.');
    }

    /**
     * Upload bukti foto barang sampai dan selesaikan tugas
     */
    public function uploadDeliveryProof(Request $request, $id)
    {
        $request->validate([
            'delivery_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'receiver_name'  => 'nullable|string|max:100',
        ]);

        $delivery = Delivery::findOrFail($id);

        $file           = $request->file('delivery_proof');
        $mime           = $file->getMimeType();
        $base64         = base64_encode(file_get_contents($file->getRealPath()));
        $proofBase64    = 'data:' . $mime . ';base64,' . $base64;

        // Update status delivery menjadi delivered dan simpan base64 foto ke kolom delivery_proof
        $delivery->update([
            'delivery_proof'  => $proofBase64,
            'delivery_status' => 'delivered',
            'delivered_at'    => now(),
        ]);

        // Ubah status order utama menjadi completed
        $delivery->order->update([
            'status' => 'completed'
        ]);

        return back()->with('success', 'Barang sudah sampai! Tugas selesai dan masuk ke riwayat.');
    }

    /**
     * Riwayat pengantaran selesai
     */
    public function history()
    {
        $user = Auth::user();
        $courier = $user->courier;

        $history = Order::when($courier, function ($query, $courier) {
                return $query->whereHas('delivery', function($q) use ($courier) {
                    $q->where('courier_id', $courier->id)
                      ->where('delivery_status', 'delivered'); // Hanya yang sudah tuntas
                });
            })
            ->where('status', 'completed')
            ->with(['items.menu', 'delivery', 'customer', 'payment'])
            ->latest()
            ->paginate(10);

        return view('courier.history', compact('history'));
    }
}