@extends('layouts.app')

@section('title', 'Tugas Pengantaran')
@section('subtitle', 'Portal Kurir')
@section('page_title', 'Daftar Tugas Pengantaran')

@section('content')
<div class="space-y-6">
  <div>
    <h3 class="font-serif text-2xl font-bold text-brand-dark">Tugas Pengantaran Aktif</h3>
    <p class="text-xs text-stone-500">Kelola rute perjalanan dan selesaikan pengantaran katering ke alamat pelanggan</p>
  </div>

  <div class="grid grid-cols-1 gap-6">
    @forelse($tasks as $task)
      @php
        $order = $task->order;
        $firstItem = optional($order)->items->first();
        $encodedAddress = urlencode($order->delivery_address ?? 'Jakarta');
      @endphp

      <div class="bg-white rounded-3xl p-6 border border-brand-sand shadow-sm space-y-4">
        <!-- Header Kartu -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-brand-sand/60 pb-3">
          <div>
            <span class="font-mono font-bold text-brand-dark text-sm">#{{ $order->order_number ?? 'RN-000' }}</span>
            <span class="text-xs text-stone-400 ml-2">Jadwal: {{ $order->schedule_date ? \Carbon\Carbon::parse($order->schedule_date)->format('d M Y, H:i') : '-' }} WIB</span>
          </div>
          <div>
            @if($task->delivery_status === 'picked_up')
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 animate-pulse">
                <i class="fa-solid fa-motorcycle mr-1"></i> Sedang Diantar (OTW)
              </span>
            @else
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-brand-beige text-brand-coffee">
                <i class="fa-solid fa-box-open mr-1"></i> Ditugaskan (Assigned)
              </span>
            @endif
          </div>
        </div>

        <!-- Informasi Pesanan & Maps -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
          <!-- Detail Pesanan -->
          <div class="space-y-3 text-xs">
            <div class="p-3 bg-brand-cream/60 rounded-2xl border border-brand-sand space-y-1">
              <span class="text-[10px] uppercase tracking-wider font-bold text-brand-caramel">Detail Makanan</span>
              <p class="font-bold text-brand-coffee text-sm">{{ optional($firstItem->menu)->name ?? 'Paket Katering Nusantara' }}</p>
              <p class="text-stone-600 font-semibold">{{ $firstItem->qty ?? 1 }} Porsi &bull; {{ $firstItem->rice_type ?? 'Nasi Putih' }}</p>
            </div>

            <div class="space-y-1">
              <span class="text-stone-400 font-medium">Penerima & Kontak:</span>
              <p class="font-bold text-brand-dark">{{ $order->receiver_name ?? optional($order->customer)->name ?? '-' }}</p>
              @php
                $phone = optional($order->customer)->phone ?? '';
                $cleanPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $phone));
              @endphp
              @if($phone)
                <p class="text-stone-600">
                  <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="text-emerald-600 hover:underline font-semibold inline-flex items-center gap-1">
                    <i class="fa-brands fa-whatsapp text-sm"></i> {{ $phone }} (Chat WhatsApp)
                  </a>
                </p>
              @endif
            </div>

            <div class="space-y-1">
              <span class="text-stone-400 font-medium">Alamat Tujuan Pengiriman:</span>
              <p class="font-bold text-stone-800 leading-snug bg-stone-50 p-2.5 rounded-xl border border-stone-200">
                <i class="fa-solid fa-location-dot text-rose-500 mr-1"></i> {{ $order->delivery_address }}
              </p>
            </div>
          </div>

          <!-- Google Maps Embed & Navigasi -->
          <div class="space-y-2">
            <span class="text-xs font-semibold text-stone-500 block">Peta Lokasi Tujuan (Google Maps)</span>
            <div class="w-full h-48 rounded-2xl overflow-hidden border border-brand-sand shadow-inner bg-brand-cream">
              <iframe 
                width="100%" 
                height="100%" 
                style="border:0;" 
                loading="lazy" 
                allowfullscreen 
                src="https://maps.google.com/maps?q={{ $encodedAddress }}&t=&z=15&ie=UTF8&iwloc=&output=embed">
              </iframe>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query={{ $encodedAddress }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-brown hover:underline">
              <i class="fa-solid fa-diamond-turn-right"></i> Buka Navigasi di Google Maps GPS
            </a>
          </div>
        </div>

        <!-- Tombol Aksi Kurir -->
        <div class="pt-3 border-t border-brand-sand/60 flex flex-wrap items-center justify-end gap-2 text-xs">
          @if($task->delivery_status !== 'delivered')
            <!-- Tombol Picked Up (OTW) -->
            @if($task->delivery_status !== 'picked_up')
              <form action="{{ route('courier.tasks.start', $task->id) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="picked_up">
                <button type="submit" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl shadow transition flex items-center gap-1.5">
                  <i class="fa-solid fa-motorcycle"></i> Mulai OTW (Picked Up)
                </button>
              </form>
            @endif

            <!-- Tombol Upload Foto Barang Sampai -->
            <button type="button" onclick="openProofModal({{ $task->id }}, '{{ $order->order_number }}')" class="px-4 py-2.5 bg-brand-brown hover:bg-brand-coffee text-white font-bold rounded-xl shadow transition flex items-center gap-1.5">
              <i class="fa-solid fa-camera"></i> Barang Sampai (Upload Foto)
            </button>
          @endif
        </div>
      </div>
    @empty
      <div class="bg-white p-12 text-center rounded-3xl border border-brand-sand space-y-2">
        <i class="fa-solid fa-motorcycle text-4xl text-stone-300"></i>
        <p class="font-serif text-lg font-bold text-brand-coffee">Tidak Ada Tugas Pengantaran Aktif</p>
        <p class="text-xs text-stone-500 max-w-sm mx-auto">Semua tugas pengantaran Anda telah selesai diantar. Cek menu <a href="{{ route('courier.history') }}" class="text-brand-brown font-bold underline">Riwayat Antaran</a> untuk melihat arsip tugas yang tuntas.</p>
      </div>
    @endforelse
  </div>
</div>

<!-- MODAL UPLOAD BUKTI BARANG SAMPAI -->
<div id="modalProof" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-brand-sand space-y-4">
    <button type="button" onclick="closeProofModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-700">
      <i class="fa-solid fa-xmark text-lg"></i>
    </button>

    <div class="flex items-center gap-3 pb-3 border-b border-brand-sand">
      <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-bold">
        <i class="fa-solid fa-camera"></i>
      </div>
      <div>
        <h3 class="font-serif text-lg font-bold text-brand-coffee">Konfirmasi Barang Sampai</h3>
        <p class="text-xs text-stone-400">Order: <span id="modalOrderNum" class="font-mono font-bold text-brand-dark"></span></p>
      </div>
    </div>

    <form id="formUploadProof" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
      @csrf
      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Nama Penerima (Opsional)</label>
        <input type="text" name="receiver_name" placeholder="Contoh: Bapak Budi / Ibu Rina" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
      </div>

      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Foto Bukti Barang Diterima <span class="text-rose-500">*</span></label>
        <input type="file" name="delivery_proof" accept="image/*" required class="w-full px-3 py-2 rounded-xl border border-brand-sand bg-brand-cream/50 text-xs">
        <span class="text-[10px] text-stone-400 mt-1 block">Foto paket di depan rumah pelanggan / bersama penerima.</span>
      </div>

      <div class="pt-2 flex justify-end gap-2">
        <button type="button" onclick="closeProofModal()" class="px-4 py-2.5 rounded-xl border border-brand-sand font-semibold text-brand-coffee hover:bg-brand-beige transition">Batal</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow transition flex items-center gap-1.5">
          <i class="fa-solid fa-check"></i> Selesaikan Pengantaran
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openProofModal(taskId, orderNum) {
    const form = document.getElementById('formUploadProof');
    form.action = `/courier/tugas/${taskId}/selesai`;
    document.getElementById('modalOrderNum').innerText = '#' + orderNum;
    document.getElementById('modalProof').classList.remove('hidden');
  }

  function closeProofModal() {
    document.getElementById('modalProof').classList.add('hidden');
  }
</script>
@endpush