@extends('layouts.app')

@section('title', 'Live Tracking Pesanan')
@section('subtitle', 'Pantau Pengantaran')
@section('page_title', 'Live Tracking Pesanan Hangat')

@section('content')
<div class="space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h3 class="font-serif text-2xl font-bold text-brand-dark">Live Tracking Pesanan Aktif</h3>
      <p class="text-xs text-stone-500">Pantau proses masak dapur dan posisi pengantaran kurir secara real-time</p>
    </div>
    <button onclick="window.location.reload()" class="text-xs font-semibold text-brand-coffee px-3.5 py-2 rounded-xl border border-brand-sand bg-white hover:bg-brand-beige shadow-sm transition">
      <i class="fa-solid fa-arrows-rotate mr-1"></i> Segarkan Status
    </button>
  </div>

  <div class="space-y-4">
    @forelse($orders as $order)
      @php
        $delivery = $order->delivery;
        $deliveryStatus = optional($delivery)->delivery_status ?? 'assigned';

        // Tentukan progres bar berdasarkan status order & status kurir (picked_up)
        $progress = match(true) {
            $order->status === 'shipping' || $deliveryStatus === 'picked_up' => '80%',
            $order->status === 'verified' => '50%',
            $order->status === 'pending' => '20%',
            default => '10%'
        };

        $firstItem = $order->items->first();
        $courier = optional($delivery)->courier;
      @endphp

      <div class="bg-white rounded-3xl p-5 sm:p-6 border border-brand-sand shadow-sm space-y-4">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-brand-sand/50 pb-3">
          <div>
            <span class="font-mono font-bold text-sm text-brand-dark">#{{ $order->order_number }}</span>
            <span class="text-xs text-stone-400 ml-2">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
          </div>
          <div>
            @if($deliveryStatus === 'picked_up')
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 animate-pulse">
                <i class="fa-solid fa-motorcycle mr-1"></i> Kurir Sedang OTW ke Lokasi Anda!
              </span>
            @elseif($order->status === 'shipping')
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 animate-pulse">
                <i class="fa-solid fa-truck-fast mr-1"></i> Kurir Menuju Lokasi
              </span>
            @elseif($order->status === 'verified')
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                <i class="fa-solid fa-fire-burner mr-1"></i> Dapur Sedang Memasak
              </span>
            @else
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                <i class="fa-solid fa-hourglass-half mr-1"></i> Menunggu Verifikasi Dapur
              </span>
            @endif
          </div>
        </div>

        <!-- Detail Pesanan & Kurir -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
          <div>
            <span class="text-stone-400 font-semibold block">Menu Hidangan</span>
            <p class="font-bold text-brand-coffee text-sm">{{ optional($firstItem->menu)->name ?? 'Paket Menu Katering' }}</p>
            <p class="text-stone-600 font-medium">{{ $firstItem->rice_type ?? 'Nasi Standar' }} &bull; {{ $firstItem->qty ?? 1 }} Porsi</p>
            <p class="font-bold text-brand-brown mt-1">Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
          </div>

          <div>
            <span class="text-stone-400 font-semibold block">Jadwal & Tujuan Pengantaran</span>
            <p class="font-semibold text-brand-dark">
              <i class="fa-regular fa-calendar mr-1 text-brand-caramel"></i>
              {{ $order->schedule_date ? \Carbon\Carbon::parse($order->schedule_date)->format('d M Y, H:i') : '-' }} WIB
            </p>
            <p class="text-stone-600 leading-relaxed mt-0.5">{{ $order->delivery_address }}</p>
          </div>

          <div class="bg-brand-cream/60 p-3 rounded-2xl border border-brand-sand/60">
            <span class="text-stone-400 font-semibold block mb-1">Armada Pengantar</span>
            @if($courier)
              <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-brand-caramel/20 text-brand-coffee flex items-center justify-center font-bold">
                  <i class="fa-solid fa-motorcycle text-xs"></i>
                </div>
                <div>
                  <p class="font-bold text-brand-coffee">{{ $courier->name }}</p>
                  <p class="text-[10px] text-emerald-700 font-semibold">{{ $courier->vehicle ?? 'Motor Pengantar' }}</p>
                  @if($courier->phone)
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $courier->phone)) }}" target="_blank" class="text-[10px] text-emerald-600 hover:underline inline-block mt-0.5">
                      <i class="fa-brands fa-whatsapp mr-0.5"></i> Hubungi Kurir
                    </a>
                  @endif
                </div>
              </div>
            @else
              <p class="text-stone-400 italic text-[11px]">Kurir akan segera ditugaskan setelah makanan matang.</p>
            @endif
          </div>
        </div>

        <!-- Live Progress Stepper -->
        <div class="pt-3 border-t border-brand-sand/40">
          <div class="relative flex items-center justify-between max-w-lg mx-auto px-4">
            <div class="absolute left-6 right-6 top-1/2 -translate-y-1/2 h-1 bg-stone-200 -z-0"></div>
            <div class="absolute left-6 top-1/2 -translate-y-1/2 h-1 bg-brand-brown -z-0 transition-all duration-500" style="width: calc({{ $progress }} - 3rem);"></div>

            <div class="flex flex-col items-center relative z-10 text-center">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold bg-brand-brown text-white shadow-md">1</div>
              <span class="text-[10px] font-semibold text-stone-600 mt-1">Dipesan</span>
            </div>
            <div class="flex flex-col items-center relative z-10 text-center">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ in_array($order->status, ['verified', 'shipping']) || $deliveryStatus === 'picked_up' ? 'bg-brand-brown text-white shadow-md' : 'bg-stone-200 text-stone-500' }}">2</div>
              <span class="text-[10px] font-semibold text-stone-600 mt-1">Dapur Masak</span>
            </div>
            <div class="flex flex-col items-center relative z-10 text-center">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $order->status === 'shipping' || $deliveryStatus === 'picked_up' ? 'bg-brand-brown text-white shadow-md' : 'bg-stone-200 text-stone-500' }}">3</div>
              <span class="text-[10px] font-semibold text-stone-600 mt-1">Di Jalan</span>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="bg-white p-12 text-center rounded-3xl border border-brand-sand">
        <i class="fa-solid fa-truck-fast text-4xl text-brand-sand mb-3"></i>
        <p class="font-serif text-lg font-bold text-brand-coffee">Tidak Ada Pesanan yang Sedang Aktif</p>
        <p class="text-xs text-stone-500 mt-1 mb-4">Semua pesanan Anda telah selesai diantar atau belum ada pesanan baru.</p>
        <a href="{{ route('customer.catalog') }}" class="px-5 py-2.5 bg-brand-brown text-white text-xs font-semibold rounded-xl shadow hover:bg-brand-coffee transition">Pesan Menu Katering</a>
      </div>
    @endforelse
  </div>
</div>
@endsection