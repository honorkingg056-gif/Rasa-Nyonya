@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya')
@section('subtitle', 'Pantau Pesanan Katering')
@section('page_title', 'Status & Riwayat Pengantaran')

@section('content')
<div class="space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h3 class="font-serif text-2xl font-bold text-brand-dark">Riwayat & Status Pesanan Anda</h3>
      <p class="text-xs text-stone-500">Pantau verifikasi admin dapur dan live tracking pengantaran kurir</p>
    </div>
    <button onclick="window.location.reload()" class="text-xs font-semibold text-brand-coffee px-3.5 py-2 rounded-xl border border-brand-sand bg-white hover:bg-brand-beige shadow-sm transition">
      <i class="fa-solid fa-arrows-rotate mr-1"></i> Segarkan Status
    </button>
  </div>

  <div class="space-y-4">
    @forelse($orders as $order)
      @php
        $progress = match($order->status) {
          'pending' => '15%',
          'verified' => '40%',
          'shipping' => '75%',
          'completed' => '100%',
          default => '10%'
        };

        // Ambil item makanan pertama untuk ringkasan kartu
        $firstItem = $order->items->first();
        $courier = optional($order->delivery)->courier;
      @endphp

      <div class="bg-white rounded-3xl p-5 sm:p-6 border border-brand-sand shadow-sm space-y-4">
        <!-- Header Kartu Pesanan -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-brand-sand/50 pb-3">
          <div>
            <span class="font-mono font-bold text-sm text-brand-dark">#{{ $order->order_number }}</span>
            <span class="text-xs text-stone-400 ml-2">
              {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }} WIB
            </span>
          </div>
          <div>
            @if($order->status === 'pending')
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                <i class="fa-solid fa-hourglass-half mr-1"></i> Menunggu Verifikasi Admin
              </span>
            @elseif($order->status === 'verified')
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                <i class="fa-solid fa-fire-burner mr-1"></i> Pembayaran Terverifikasi & Dapur Memasak
              </span>
            @elseif($order->status === 'shipping')
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 animate-pulse">
                <i class="fa-solid fa-truck-fast mr-1"></i> Sedang Diantar Kurir
              </span>
            @else
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                <i class="fa-solid fa-circle-check mr-1"></i> Selesai / Terkirim
              </span>
            @endif
          </div>
        </div>

        <!-- Rincian Pesanan 3 Kolom -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
          <!-- Kolom 1: Menu & Tagihan -->
          <div class="space-y-1">
            <span class="text-stone-400 font-semibold block">Menu Hidangan</span>
            <p class="font-bold text-brand-coffee text-sm">{{ optional($firstItem->menu)->name ?? 'Paket Menu Katering' }}</p>
            <p class="text-stone-600 font-medium">
              <i class="fa-solid fa-bowl-rice text-brand-caramel mr-1"></i> {{ $firstItem->rice_type ?? 'Nasi Standar' }}
            </p>
            <p class="text-stone-500">
              {{ $firstItem->qty ?? 1 }} porsi &bull; Total: <strong class="text-brand-brown">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
            </p>
            <p class="text-[11px] text-stone-400">
              Ongkir: {{ $order->shipping_fee == 0 ? 'Gratis (Jabodetabek)' : 'Rp ' . number_format($order->shipping_fee, 0, ',', '.') }}
            </p>
          </div>

          <!-- Kolom 2: Jadwal & Alamat Pengiriman -->
          <div class="space-y-1">
            <span class="text-stone-400 font-semibold block">Jadwal & Tujuan Pengantaran</span>
            <p class="font-semibold text-brand-dark">
              <i class="fa-regular fa-calendar mr-1 text-brand-caramel"></i> 
              {{ $order->schedule_date ? \Carbon\Carbon::parse($order->schedule_date)->format('d M Y, H:i') : '-' }} WIB
            </p>
            <p class="text-stone-600 leading-relaxed">{{ $order->delivery_address }}</p>
            @if($order->notes)
              <p class="text-[11px] text-stone-400 italic">"{{ $order->notes }}"</p>
            @endif
          </div>

          <!-- Kolom 3: Status Kurir -->
          <div class="bg-brand-cream/60 p-3 rounded-2xl border border-brand-sand/60 space-y-1.5 flex flex-col justify-between">
            <div>
              <span class="text-stone-400 font-semibold block mb-1">Armada Kurir Pengantar</span>
              @if($courier)
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-full bg-brand-caramel/20 text-brand-coffee flex items-center justify-center font-bold">
                    <i class="fa-solid fa-motorcycle text-xs"></i>
                  </div>
                  <div>
                    <p class="font-bold text-brand-coffee">{{ $courier->name }}</p>
                    <p class="text-[10px] text-emerald-700 font-semibold">
                      <i class="fa-solid fa-circle text-[7px] mr-1"></i>{{ $courier->vehicle ?? 'Motor Pengantar' }}
                    </p>
                    @if($courier->phone)
                      <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $courier->phone)) }}" target="_blank" class="text-[10px] text-emerald-600 hover:underline inline-block mt-0.5">
                        <i class="fa-brands fa-whatsapp mr-0.5"></i> Hubungi Kurir
                      </a>
                    @endif
                  </div>
                </div>
              @else
                <p class="text-stone-400 italic text-[11px]">Kurir akan ditugaskan setelah pesanan siap diantar.</p>
              @endif
            </div>

            <!-- Status Pembayaran -->
            <div class="pt-2 border-t border-brand-sand/50 flex items-center justify-between">
              <span class="text-[11px] text-stone-500">Status Bayar:</span>
              @if(optional($order->payment)->status === 'paid')
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md">Lunas</span>
              @else
                <span class="text-[10px] font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-md">Menunggu Verifikasi</span>
              @endif
            </div>
          </div>
        </div>

        <!-- Stepper Live Progress Pengantaran -->
        <div class="pt-3 border-t border-brand-sand/40">
          <span class="text-xs font-bold text-brand-coffee block mb-3">Live Progress Pengantaran:</span>
          <div class="relative flex items-center justify-between max-w-xl mx-auto px-4">
            <div class="absolute left-6 right-6 top-1/2 -translate-y-1/2 h-1 bg-stone-200 -z-0"></div>
            <div class="absolute left-6 top-1/2 -translate-y-1/2 h-1 bg-brand-brown -z-0 transition-all duration-500" style="width: calc({{ $progress }} - 3rem);"></div>

            <div class="flex flex-col items-center relative z-10 text-center">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold bg-brand-brown text-white shadow-md">1</div>
              <span class="text-[10px] font-semibold text-stone-600 mt-1">Dipesan</span>
            </div>
            <div class="flex flex-col items-center relative z-10 text-center">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ in_array($order->status, ['verified', 'shipping', 'completed']) ? 'bg-brand-brown text-white shadow-md' : 'bg-stone-200 text-stone-500' }}">2</div>
              <span class="text-[10px] font-semibold text-stone-600 mt-1">Dapur Masak</span>
            </div>
            <div class="flex flex-col items-center relative z-10 text-center">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ in_array($order->status, ['shipping', 'completed']) ? 'bg-brand-brown text-white shadow-md' : 'bg-stone-200 text-stone-500' }}">3</div>
              <span class="text-[10px] font-semibold text-stone-600 mt-1">Di Jalan</span>
            </div>
            <div class="flex flex-col items-center relative z-10 text-center">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $order->status === 'completed' ? 'bg-brand-brown text-white shadow-md' : 'bg-stone-200 text-stone-500' }}">4</div>
              <span class="text-[10px] font-semibold text-stone-600 mt-1">Sampai</span>
            </div>
          </div>
        </div>

        <!-- Bukti Pengiriman Jika Selesai -->
        @if($order->status === 'completed' && optional($order->delivery)->proof_image)
          <div class="p-3 bg-emerald-50 rounded-2xl border border-emerald-200 flex items-center gap-3">
            <img src="{{ asset('storage/' . $order->delivery->proof_image) }}" class="w-14 h-14 object-cover rounded-xl border border-emerald-300">
            <div class="text-xs">
              <span class="font-bold text-emerald-800 block"><i class="fa-solid fa-camera mr-1"></i> Bukti Serah Terima Makanan Terkonfirmasi</span>
              <span class="text-[11px] text-emerald-700">Diterima oleh: {{ $order->receiver_name ?? 'Pemesan' }}</span>
            </div>
          </div>
        @endif
      </div>
    @empty
      <div class="bg-white p-12 text-center rounded-3xl border border-brand-sand">
        <i class="fa-solid fa-bowl-food text-4xl text-brand-sand mb-3"></i>
        <p class="font-serif text-lg font-bold text-brand-coffee">Belum Ada Riwayat Pesanan</p>
        <p class="text-xs text-stone-500 mt-1 mb-4">Yuk pilih dan pesan menu katering nusantara favorit Anda.</p>
        <a href="{{ route('customer.catalog') }}" class="px-5 py-2.5 bg-brand-brown text-white text-xs font-semibold rounded-xl shadow hover:bg-brand-coffee transition">Buka Katalog Menu</a>
      </div>
    @endforelse
  </div>
</div>
@endsection