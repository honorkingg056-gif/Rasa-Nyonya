@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('subtitle', 'Arsip Pesanan Katering')
@section('page_title', 'Riwayat Pesanan Selesai')

@section('content')
<div class="space-y-6">
  <div>
    <h3 class="font-serif text-2xl font-bold text-brand-dark">Riwayat Transaksi Selesai</h3>
    <p class="text-xs text-stone-500">Daftar pesanan katering yang sudah berhasil diantar ke lokasi Anda</p>
  </div>

  <div class="space-y-4">
    @forelse($orders as $order)
      @php
        $firstItem = $order->items->first();
        $delivery = $order->delivery;
        $proofFile = optional($delivery)->delivery_proof;
        $proofUrl = $proofFile
            ? (str_starts_with($proofFile, 'data:') ? $proofFile
                : (str_starts_with($proofFile, 'http') ? $proofFile
                    : asset('storage/' . $proofFile)))
            : null;
      @endphp
      <div class="bg-white rounded-3xl p-5 border border-brand-sand shadow-sm space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-brand-sand/50 pb-2.5 text-xs">
          <div>
            <span class="font-mono font-bold text-brand-dark">#{{ $order->order_number }}</span>
            <span class="text-stone-400 ml-2">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
          </div>
          <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
            <i class="fa-solid fa-circle-check mr-1"></i> Selesai Diterima
          </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
          <div>
            <p class="font-bold text-brand-coffee">{{ optional($firstItem->menu)->name ?? 'Paket Menu' }}</p>
            <p class="text-stone-500">{{ $firstItem->qty ?? 1 }} porsi &bull; {{ $firstItem->rice_type ?? '-' }}</p>
            <p class="font-bold text-brand-brown mt-1">Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
          </div>
          <div>
            <span class="text-stone-400 block text-[11px]">Tujuan & Waktu Selesai:</span>
            <p class="text-stone-700 leading-snug">{{ $order->delivery_address }}</p>
            <p class="text-[11px] text-stone-400 mt-1">Diantar: {{ $delivery && $delivery->delivered_at ? \Carbon\Carbon::parse($delivery->delivered_at)->format('d M Y, H:i') : '-' }} WIB</p>
          </div>
          <div>
            @if($proofUrl)
              <div class="flex items-center gap-2.5 p-2 bg-emerald-50 rounded-xl border border-emerald-200">
                <!-- Tombol/Gambar yang bisa diklik untuk memperbesar -->
                <button type="button" onclick="openCustomerProofModal('{{ $proofUrl }}', '#{{ $order->order_number }}')" class="group relative w-12 h-12 rounded-lg overflow-hidden border border-emerald-300 shrink-0 shadow-sm focus:outline-none">
                  <img src="{{ $proofUrl }}" class="w-full h-full object-cover group-hover:scale-110 transition">
                  <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                    <i class="fa-solid fa-magnifying-glass-plus text-white text-[10px]"></i>
                  </div>
                </button>
                <div class="text-[11px]">
                  <span class="font-bold text-emerald-800 block">Bukti Penerimaan</span>
                  <button type="button" onclick="openCustomerProofModal('{{ $proofUrl }}', '#{{ $order->order_number }}')" class="text-emerald-700 hover:underline text-left font-medium block">
                    Klik untuk memperbesar
                  </button>
                </div>
              </div>
            @else
              <span class="text-stone-400 italic text-[11px]">Pesanan telah diselesaikan oleh kurir.</span>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="bg-white p-12 text-center rounded-3xl border border-brand-sand">
        <i class="fa-solid fa-clock-rotate-left text-4xl text-brand-sand mb-3"></i>
        <p class="font-serif text-lg font-bold text-brand-coffee">Belum Ada Riwayat Selesai</p>
        <p class="text-xs text-stone-500 mt-1">Pesanan Anda yang sudah terkirim akan terarsip rapi di halaman ini.</p>
      </div>
    @endforelse
  </div>

  @if(method_exists($orders, 'links'))
    <div class="p-2">
      {{ $orders->links() }}
    </div>
  @endif
</div>

<!-- MODAL POPUP PREVIEW FOTO BUKTI PENERIMAAN (CUSTOMER) -->
<div id="modalCustomerProof" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-lg w-full p-5 shadow-2xl relative border border-brand-sand space-y-3">
    <div class="flex items-center justify-between border-b border-brand-sand pb-3">
      <div>
        <span class="text-[10px] font-bold text-brand-caramel uppercase tracking-wider">Bukti Foto Penerimaan</span>
        <h3 class="font-serif text-lg font-bold text-brand-coffee" id="custProofModalTitle">#RN-XXXX</h3>
      </div>
      <button type="button" onclick="closeCustomerProofModal()" class="w-8 h-8 rounded-full bg-brand-cream text-stone-500 hover:text-stone-800 flex items-center justify-center">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="bg-stone-100 rounded-2xl overflow-hidden max-h-[70vh] flex items-center justify-center p-2">
      <img id="custProofModalImg" src="" alt="Bukti Penerimaan" class="max-h-[65vh] w-auto object-contain rounded-xl">
    </div>
    <div class="flex justify-end gap-2 pt-1">
      <a id="custProofModalDownload" href="#" target="_blank" class="px-4 py-2 rounded-xl bg-brand-beige text-brand-coffee text-xs font-bold hover:bg-brand-sand transition">
        <i class="fa-solid fa-up-right-from-square mr-1"></i> Buka Gambar Penuh
      </a>
      <button type="button" onclick="closeCustomerProofModal()" class="px-4 py-2 rounded-xl bg-brand-coffee text-white text-xs font-bold">Tutup</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openCustomerProofModal(url, orderNo) {
    document.getElementById('custProofModalTitle').innerText = 'Bukti Pesanan ' + orderNo;
    document.getElementById('custProofModalImg').src = url;
    document.getElementById('custProofModalDownload').href = url;
    document.getElementById('modalCustomerProof').classList.remove('hidden');
  }

  function closeCustomerProofModal() {
    document.getElementById('modalCustomerProof').classList.add('hidden');
  }
</script>
@endpush