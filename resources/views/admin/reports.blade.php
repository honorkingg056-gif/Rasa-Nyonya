@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('subtitle', 'Pembukuan Katering')
@section('page_title', 'Rekapitulasi Keuangan & Transaksi')

@section('content')
<div class="space-y-6">
  <!-- Filter Tanggal & Tombol Download/Print (Sembunyi saat cetak) -->
  <div class="bg-white p-5 rounded-3xl border border-brand-sand shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 print:hidden">
    <form method="GET" action="{{ route('admin.reports') }}" class="flex flex-wrap items-center gap-3 text-xs">
      <div class="flex items-center gap-2">
        <label class="font-semibold text-brand-coffee">Dari Tanggal:</label>
        <input type="date" name="start_date" value="{{ $startDate }}" class="px-3 py-2 rounded-xl border border-brand-sand bg-brand-cream/40 outline-none font-medium">
      </div>
      <div class="flex items-center gap-2">
        <label class="font-semibold text-brand-coffee">Sampai:</label>
        <input type="date" name="end_date" value="{{ $endDate }}" class="px-3 py-2 rounded-xl border border-brand-sand bg-brand-cream/40 outline-none font-medium">
      </div>
      <button type="submit" class="px-4 py-2 bg-brand-coffee hover:bg-brand-brown text-white font-bold rounded-xl shadow transition flex items-center gap-1.5">
        <i class="fa-solid fa-filter"></i> Filter
      </button>
    </form>

    <div class="flex items-center gap-2">
      <button onclick="window.print()" class="px-4 py-2.5 bg-brand-brown hover:bg-brand-coffee text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
        <i class="fa-solid fa-file-pdf"></i> Download / Cetak Laporan PDF
      </button>
    </div>
  </div>

  <!-- Kartu Ringkasan (Tampil di web, sembunyi saat dicetak) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 print:hidden">
    <div class="bg-white p-5 rounded-3xl border border-brand-sand shadow-sm">
      <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block">Total Pendapatan Periode Ini</span>
      <p class="text-3xl font-serif font-bold text-brand-brown mt-1">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
      <span class="text-[11px] text-stone-500 mt-1 block">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</span>
    </div>
    <div class="bg-white p-5 rounded-3xl border border-brand-sand shadow-sm">
      <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block">Total Pesanan Selesai</span>
      <p class="text-3xl font-serif font-bold text-brand-coffee mt-1">{{ $totalOrders ?? 0 }} <span class="text-sm font-sans font-normal text-stone-500">transaksi</span></p>
      <span class="text-[11px] text-stone-500 mt-1 block">Terkirim sukses ke pelanggan</span>
    </div>
  </div>

  <!-- AREA KERTAS LAPORAN FORMAL KANTOR -->
  <div class="bg-white p-8 rounded-3xl border border-brand-sand shadow-sm space-y-6 print:p-0 print:m-0 print:bg-white print:border-none print:shadow-none" id="reportPrintArea">
    
    <!-- KOP SURAT / LAPORAN RESMI KANTOR (Hanya muncul saat dicetak/PDF) -->
    <div class="hidden print:block text-center border-b-2 border-stone-800 pb-4 mb-6">
      <h1 class="text-2xl font-bold uppercase tracking-wider font-serif">KATERING RASA NYONYA</h1>
      <p class="text-xs text-stone-600 mt-0.5">Pusat Kuliner & Katering Nusantara Autentik</p>
      <p class="text-[10px] text-stone-500 mt-0.5">Jl. Raya Katering Nusantara No. 88, Tangerang | Telp: 0881-0245-99661</p>
      <div class="mt-4 pt-2 border-t border-stone-300">
        <h2 class="text-base font-bold uppercase underline">LAPORAN REKAPITULASI KEUANGAN & PENJUALAN</h2>
        <p class="text-xs text-stone-700 mt-1">Periode Tanggal: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong></p>
      </div>
    </div>

    <!-- Judul di Layar Web -->
    <div class="flex items-center justify-between border-b border-brand-sand/60 pb-3 print:hidden">
      <div>
        <h3 class="font-serif text-xl font-bold text-brand-coffee">Rekapitulasi Transaksi Selesai</h3>
        <p class="text-xs text-stone-500">Format resmi pembukuan laporan kantor</p>
      </div>
    </div>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead class="bg-brand-beige/80 text-brand-coffee uppercase font-bold border-b border-brand-sand print:bg-stone-200 print:text-black">
          <tr>
            <th class="p-3 w-10 text-center border border-stone-400">No</th>
            <th class="p-3 border border-stone-400">ID & Tanggal</th>
            <th class="p-3 border border-stone-400">Customer</th>
            <th class="p-3 border border-stone-400">Menu & Nasi</th>
            <th class="p-3 text-center border border-stone-400">Porsi</th>
            <th class="p-3 border border-stone-400">Ongkir</th>
            <th class="p-3 font-bold border border-stone-400">Total Bayar</th>
            <th class="p-3 border border-stone-400">Status</th>
            <th class="p-3 border border-stone-400">Kurir</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-brand-sand/40">
          @forelse($orders as $idx => $order)
            @php
              $firstItem = $order->items->first();
              $totalQty = $order->items->sum('qty');
              $courierName = optional(optional($order->delivery)->courier)->name ?? '-';
            @endphp
            <tr class="hover:bg-brand-cream/40">
              <td class="p-3 text-center text-stone-600 font-bold border border-stone-300">{{ $idx + 1 }}</td>
              <td class="p-3 font-mono font-bold text-stone-800 border border-stone-300">
                #{{ $order->order_number }}
                <span class="block text-[10px] text-stone-500 font-sans font-normal">{{ $order->created_at->format('d/m/Y H:i') }}</span>
              </td>
              <td class="p-3 border border-stone-300">
                <strong class="text-stone-800 block">{{ $order->customer->name ?? $order->receiver_name }}</strong>
              </td>
              <td class="p-3 border border-stone-300">
                @if($firstItem)
                  <span class="font-semibold block text-stone-800">{{ optional($firstItem->menu)->name ?? 'Menu Katering' }}</span>
                  <span class="text-[10px] text-stone-600">{{ $firstItem->rice_type ?? 'Nasi Standar' }}</span>
                @else
                  <span class="text-stone-400 italic">-</span>
                @endif
              </td>
              <td class="p-3 text-center font-bold text-stone-800 border border-stone-300">{{ $totalQty }} porsi</td>
              <td class="p-3 font-semibold text-stone-800 border border-stone-300">
                {{ $order->shipping_fee == 0 ? 'Gratis' : 'Rp ' . number_format($order->shipping_fee, 0, ',', '.') }}
              </td>
              <td class="p-3 font-bold text-stone-900 border border-stone-300">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
              </td>
              <td class="p-3 border border-stone-300">
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 print:bg-transparent print:text-black print:p-0">
                  {{ ucfirst($order->status) }}
                </span>
              </td>
              <td class="p-3 font-medium text-stone-800 border border-stone-300">{{ $courierName }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center p-8 text-stone-500 border border-stone-300">Tidak ada transaksi katering selesai pada rentang tanggal ini.</td>
            </tr>
          @endforelse
        </tbody>
        @if($orders->count() > 0)
          <tfoot class="bg-brand-cream/60 font-bold border-t-2 border-brand-sand print:bg-stone-100">
            <tr>
              <td colspan="6" class="p-3 text-right border border-stone-400">TOTAL KESELURUHAN PENDAPATAN:</td>
              <td colspan="3" class="p-3 text-stone-900 text-sm border border-stone-400">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }} ({{ $totalOrders }} Transaksi)
              </td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>

    <!-- Tanda Tangan / Penutup Laporan (Hanya Muncul Saat Dicetak/PDF) -->
    <div class="hidden print:flex justify-between items-start pt-16 text-xs text-black">
      <div>
        <p>Mengetahui,</p>
        <p class="font-bold uppercase">Pimpinan / Owner Rasa Nyonya</p>
        <div class="h-20"></div>
        <p class="font-bold underline">( Ibu Nyonya / Manajer )</p>
      </div>
      <div class="text-right">
        <p>Tangerang, {{ date('d F Y') }}</p>
        <p class="font-bold uppercase">Bagian Keuangan / Admin</p>
        <div class="h-20"></div>
        <p class="font-bold underline">( {{ Auth::user()->name ?? 'Administrator' }} )</p>
      </div>
    </div>

  </div>
</div>

<!-- CSS KHUSUS PRINT & DOWNLOAD PDF AGAR BERSIH DARI DASHBOARD -->
<style>
  @media print {
    @page { size: A4 landscape; margin: 10mm; }
    body { background-color: white !important; color: black !important; font-family: 'Times New Roman', Times, serif !important; }
    /* Sembunyikan elemen layout dashboard secara mutlak */
    header, aside, footer, nav, .print\:hidden, [class*="sidebar"], [class*="top-bar"] {
      display: none !important;
      height: 0 !important;
      width: 0 !important;
      overflow: hidden !important;
    }
    main { padding: 0 !important; margin: 0 !important; background: white !important; display: block !important; }
    #reportPrintArea { border: none !important; box-shadow: none !important; padding: 0 !important; width: 100% !important; margin: 0 !important; }
    table { width: 100% !important; font-size: 10px !important; border-collapse: collapse !important; }
    th, td { border: 1px solid #000 !important; padding: 5px 6px !important; color: black !important; }
    th { background-color: #e5e7eb !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    tfoot { background-color: #f3f4f6 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
@endsection