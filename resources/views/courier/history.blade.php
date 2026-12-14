@extends('layouts.app')

@section('title', 'Riwayat Antaran')
@section('subtitle', 'Arsip Pengiriman')
@section('page_title', 'Riwayat Antaran Selesai')

@section('content')


  @forelse($history as $item)
    @php
      $firstItem = $item->items->first();
      $delivery = $item->delivery;
      $proofFile = optional($delivery)->delivery_proof;
      $proofUrl = $proofFile
          ? (str_starts_with($proofFile, 'data:') ? $proofFile
              : (str_starts_with($proofFile, 'http') ? $proofFile
                  : asset('storage/' . $proofFile)))
          : null;
    @endphp
    <div class="bg-white rounded-3xl p-5 border border-brand-sand shadow-sm space-y-3">
      <div class="flex items-center justify-between border-b border-brand-sand/50 pb-2 text-xs">
        <div>
          <span class="font-mono font-bold text-brand-dark">#{{ $item->order_number }}</span>
          <span class="text-stone-400 ml-2">Pemesan: <strong>{{ $item->receiver_name ?? optional($item->customer)->name ?? '-' }}</strong></span>
        </div>
        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
          <i class="fa-solid fa-circle-check mr-1"></i> Sukses Diterima
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
        <div>
          <span class="text-stone-400 block font-medium">Menu yang Diantar:</span>
          <p class="font-bold text-brand-coffee">{{ optional($firstItem->menu)->name ?? 'Paket Katering' }}</p>
          <p class="text-stone-600">{{ optional($firstItem)->qty ?? 1 }} porsi &bull; {{ optional($firstItem)->rice_type ?? '-' }}</p>
        </div>
        <div>
          <span class="text-stone-400 block font-medium">Alamat Penerima:</span>
          <p class="text-stone-600 leading-snug">{{ $item->delivery_address }}</p>
          <p class="text-[10px] text-stone-400 mt-1">Waktu Selesai: {{ $delivery && $delivery->delivered_at ? \Carbon\Carbon::parse($delivery->delivered_at)->format('d M Y, H:i') : '-' }} WIB</p>
        </div>
        <div>
          <span class="text-stone-400 block font-medium mb-1">Bukti Serah Terima:</span>
          @if($proofUrl)
            <div class="flex items-center gap-2.5">
              <a href="{{ $proofUrl }}" target="_blank" class="block w-12 h-12 rounded-xl overflow-hidden border border-emerald-300 shadow-sm shrink-0">
                <img src="{{ $proofUrl }}" class="w-full h-full object-cover">
              </a>
              <div>
                <span class="text-[11px] text-emerald-800 font-bold block">Foto Tersimpan</span>
                <span class="text-[10px] text-stone-400">Klik untuk perbesar</span>
              </div>
            </div>
          @else
            <span class="text-stone-400 italic">Tanpa foto bukti</span>
          @endif
        </div>
      </div>
    </div>
  @empty
    <div class="bg-white p-12 text-center rounded-3xl border border-brand-sand">
      <i class="fa-solid fa-clock-rotate-left text-4xl text-brand-sand mb-3"></i>
      <p class="font-serif text-lg font-bold text-brand-coffee">Belum Ada Riwayat Antaran</p>
      <p class="text-xs text-stone-500 mt-1">Pesanan yang telah selesai diantar akan tersimpan otomatis di sini.</p>
    </div>
  @endforelse

  @if(method_exists($history, 'links'))
    <div class="p-2">
      {{ $history->links() }}
    </div>
  @endif
</div>
@endsection