@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('subtitle', 'Pusat Analitik Dapur')
@section('page_title', 'Dashboard Kinerja Katering')

@section('content')
<div class="space-y-6">
  <!-- Header Card -->
  <div class="bg-gradient-to-r from-brand-coffee to-brand-brown text-white p-6 rounded-3xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-brand-caramel uppercase text-white tracking-wider">Operasional Pusat</span>
      <h3 class="font-serif text-2xl font-bold mt-1">Dashboard Kinerja Katering</h3>
      <p class="text-xs text-brand-sand mt-0.5">Pantau omset harian & distribusi pesanan katering nusantara</p>
    </div>
    <div>
      <span class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-white/10 text-brand-beige border border-white/20">
        <i class="fa-solid fa-circle text-[8px] text-emerald-400 mr-1.5 animate-pulse"></i> Dapur Beroperasi Normal
      </span>
    </div>
  </div>

  <!-- Visual Charts Row -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-5 sm:p-6 rounded-3xl border border-brand-sand shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h4 class="font-serif font-bold text-base text-brand-coffee">Tren Omset Penjualan</h4>
          <p class="text-xs text-stone-400">Pencatatan pendapatan katering per hari</p>
        </div>
        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-brand-cream border border-brand-sand text-brand-coffee">
          <i class="fa-regular fa-calendar-days text-brand-caramel mr-1"></i> Minggu Ini
        </span>
      </div>
      <div class="h-64 relative">
        <canvas id="revenueTrendChart"></canvas>
      </div>
    </div>

    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-brand-sand shadow-sm flex flex-col justify-between">
      <div>
        <h4 class="font-serif font-bold text-base text-brand-coffee">Distribusi Kategori Menu</h4>
        <p class="text-xs text-stone-400">Perbandingan Catering Harian vs Nasi Box</p>
      </div>
      <div class="h-56 relative my-2 flex items-center justify-center">
        <canvas id="categoryDistChart"></canvas>
      </div>
      <div class="flex justify-around text-xs border-t border-brand-sand/50 pt-2">
        <span class="text-stone-600"><span class="w-2.5 h-2.5 rounded-full bg-brand-caramel inline-block mr-1"></span> Harian ({{ $harianQty ?? 0 }} Porsi)</span>
        <span class="text-stone-600"><span class="w-2.5 h-2.5 rounded-full bg-brand-coffee inline-block mr-1"></span> Nasi Box ({{ $boxQty ?? 0 }} Box)</span>
      </div>
    </div>
  </div>

  <!-- Transaksi Terbaru Preview -->
  <div class="bg-white p-6 rounded-3xl border border-brand-sand shadow-sm space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h4 class="font-serif font-bold text-base text-brand-coffee">Aktivitas Transaksi Terbaru</h4>
        <p class="text-xs text-stone-400">Pesanan terbaru yang masuk ke meja admin</p>
      </div>
      <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-brand-caramel hover:text-brand-brown">
        Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i>
      </a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-brand-beige/50 text-brand-coffee uppercase font-bold border-b border-brand-sand">
          <tr>
            <th class="p-3">ID Order</th>
            <th class="p-3">Pelanggan</th>
            <th class="p-3">Menu</th>
            <th class="p-3">Porsi</th>
            <th class="p-3 font-bold text-brand-brown">Total</th>
            <th class="p-3">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-brand-sand/40">
          @forelse($recentOrders as $order)
            <tr class="hover:bg-brand-cream/50">
              <td class="p-3 font-mono font-bold">#{{ $order->order_number }}</td>
              <td class="p-3 font-semibold text-brand-coffee">{{ $order->customer->name ?? $order->receiver_name }}</td>
              <td class="p-3">
                @if($order->items && $order->items->count() > 0)
                  {{ $order->items->first()->menu->name ?? '-' }}
                  @if($order->items->count() > 1)
                    <span class="text-[10px] text-stone-400">(+{{ $order->items->count() - 1 }} lainnya)</span>
                  @endif
                @else
                  -
                @endif
              </td>
              <td class="p-3 font-bold">
                {{ $order->items ? $order->items->sum('qty') : 0 }} porsi
              </td>
              <td class="p-3 font-bold text-brand-brown">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
              <td class="p-3">
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800' }}">
                  {{ ucfirst($order->status) }}
                </span>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="p-4 text-center text-stone-400">Belum ada pesanan terbaru.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  new Chart(document.getElementById('revenueTrendChart'), {
    type: 'line',
    data: {
      labels: ['21 Okt', '22 Okt', '23 Okt', '24 Okt', '25 Okt', '26 Okt', '27 Okt'],
      datasets: [{
        label: 'Omset (Rp)',
        data: [450000, 720000, 580000, 920000, 1150000, 830000, 1065000],
        borderColor: '#8B4513',
        backgroundColor: 'rgba(193, 140, 93, 0.15)',
        borderWidth: 3,
        fill: true,
        tension: 0.35
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } }
    }
  });

  new Chart(document.getElementById('categoryDistChart'), {
    type: 'doughnut',
    data: {
      labels: ['Harian', 'Nasi Box'],
      datasets: [{
        data: [{{ ($harianQty ?? 0) > 0 ? $harianQty : 1 }}, {{ ($boxQty ?? 0) > 0 ? $boxQty : 1 }}],
        backgroundColor: ['#C18C5D', '#532E1C']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '70%',
      plugins: { legend: { display: false } }
    }
  });
</script>
@endpush