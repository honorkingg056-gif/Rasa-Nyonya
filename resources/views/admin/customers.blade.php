@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('subtitle', 'Pusat Basis Data Pelanggan')
@section('page_title', 'Data Pelanggan Terdaftar')

@section('content')
<div class="space-y-5">
  <!-- Context Stat Cards: Khusus Customer -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Total Customer</span>
      <p class="text-2xl font-bold text-brand-coffee mt-1">{{ $totalCustomers ?? 0 }}</p>
      <span class="text-[10px] text-stone-400 mt-0.5 block">Pelanggan terdata</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Customer Aktif</span>
      <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $activeCustomers ?? 0 }}</p>
      <span class="text-[10px] text-emerald-800/80 mt-0.5 block">Pernah bertransaksi</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-brand-caramel uppercase tracking-wider block">Top Spender</span>
      <p class="text-sm font-bold text-brand-coffee mt-2 truncate">{{ $topSpenderName ?? '-' }}</p>
      <span class="text-[10px] text-brand-caramel font-semibold mt-0.5 block">Rp {{ number_format($topSpenderTotal ?? 0, 0, ',', '.') }}</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-brand-brown uppercase tracking-wider block">Repeat Order Ratio</span>
      <p class="text-2xl font-bold text-brand-brown mt-1">{{ $repeatRatio ?? 0 }}%</p>
      <span class="text-[10px] text-stone-400 mt-0.5 block">Retensi pemesanan</span>
    </div>
  </div>

  <div class="space-y-4 mb-6">
  

  <!-- Bar Pencarian Pelanggan (Input, Cari, dan Reset Sejajar) -->
  <div class="bg-white p-3.5 rounded-2xl border border-brand-sand shadow-sm">
    <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2 max-w-lg">
      <div class="relative w-full">
        <input 
          type="text" 
          name="search" 
          value="{{ request('search') }}" 
          placeholder="Cari nama, email, no HP, alamat..." 
          class="w-full pl-9 pr-3 py-2 text-xs border border-brand-sand rounded-xl bg-white text-brand-coffee placeholder-stone-400 outline-none focus:ring-1 focus:ring-brand-caramel transition shadow-sm"
        >
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-stone-400 text-xs pointer-events-none"></i>
      </div>

      <!-- Tombol Cari -->
      <button type="submit" class="px-3.5 py-2 bg-brand-brown hover:bg-brand-coffee text-white text-xs font-semibold rounded-xl shadow-sm transition shrink-0 flex items-center gap-1.5">
        <i class="fa-solid fa-magnifying-glass text-[11px]"></i> Cari
      </button>

      <!-- Tombol Reset (Muncul saat ada pencarian) -->
      @if(request('search'))
        <a href="{{ url()->current() }}" 
           class="px-3 py-2 bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-semibold rounded-xl transition shrink-0 flex items-center gap-1 border border-stone-200" 
           title="Hapus pencarian">
          <i class="fa-solid fa-xmark text-[11px]"></i> Reset
        </a>
      @endif
    </form>
  </div>
</div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-brand-beige/60 text-brand-coffee uppercase font-bold border-b border-brand-sand">
          <tr>
            <th class="p-3.5">Nama</th>
            <th class="p-3.5">Nomor WhatsApp</th>
            <th class="p-3.5">Alamat Domisili</th>
            <th class="p-3.5">Total Pemesanan</th>
            <th class="p-3.5">Total Belanja (Omset)</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-brand-sand/40">
          @forelse($customers as $customer)
            <tr class="hover:bg-brand-cream/40 transition">
              <td class="p-3.5 font-bold text-brand-coffee">
                {{ $customer->name }}
                <span class="block text-[10px] text-stone-400 font-normal">{{ $customer->user->email ?? '-' }}</span>
              </td>
              <td class="p-3.5 text-stone-600 font-medium">
                @if($customer->phone)
                  <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $customer->phone)) }}" target="_blank" class="hover:text-emerald-600 hover:underline flex items-center gap-1.5">
                    <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                    <span>{{ $customer->phone }}</span>
                  </a>
                @else
                  <span class="text-stone-400 italic">Tidak ada nomor</span>
                @endif
              </td>
              <td class="p-3.5 text-stone-600 max-w-xs truncate" title="{{ $customer->address }}">
                {{ $customer->address ?? '-' }}
              </td>
              <td class="p-3.5 font-bold text-brand-brown">
                {{ $customer->orders_count }} Pesanan
              </td>
              <td class="p-3.5 font-semibold text-stone-800">
                Rp {{ number_format($customer->orders_sum_total_amount ?? 0, 0, ',', '.') }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center p-8 text-stone-400">
                Belum ada data pelanggan yang terdaftar.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($customers, 'links'))
      <div class="p-4 border-t border-brand-sand">
        {{ $customers->links() }}
      </div>
    @endif
  </div>
</div>
@endsection