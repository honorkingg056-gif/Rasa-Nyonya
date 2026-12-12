
@extends('layouts.app')

@section('title', 'Kurir Dashboard')
@section('subtitle', 'Petugas Distribusi Antaran')
@section('page_title', 'Dashboard Mitra Kurir')

@section('content')
@php
    use App\Models\Delivery;
    use Illuminate\Support\Facades\Auth;

    $courier = Auth::user()->courier;

    $deliveries = $courier
        ? Delivery::where('courier_id', $courier->id)
            ->with(['order.customer', 'order.items.menu'])
            ->latest()
            ->get()
        : collect();

    $activeDeliveries = $deliveries->where('delivery_status', '!=', 'delivered');
    $completedDeliveries = $deliveries->where('delivery_status', 'delivered');

    $activeCount = $activeDeliveries->count();
    $completedCount = $completedDeliveries->count();

    $activeTask = $activeDeliveries->first();
@endphp

<div class="space-y-6">

    <!-- Header Dashboard -->
    <div class="bg-brand-dark text-white rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-brand-caramel/40 text-brand-sand mb-2">
                <i class="fa-solid fa-motorcycle"></i>
                Dashboard Mitra Kurir
            </span>

            <h2 class="font-serif text-2xl font-bold">
                Halo, {{ Auth::user()->name }}
            </h2>

            <p class="text-stone-300 text-xs mt-1">
                Armada: {{ Auth::user()->vehicle ?? 'Motor Internal' }}
                &bull; Siap mengantarkan pesanan hangat ke pelanggan.
            </p>
        </div>

        <div>
            <span class="text-xs font-semibold px-4 py-2 bg-white/10 text-emerald-400 rounded-2xl border border-white/10">
                <i class="fa-solid fa-circle text-[8px] mr-1"></i>
                Status: Siap Antar
            </span>
        </div>
    </div>

    <!-- Statistik Pengantaran -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white p-5 rounded-2xl border border-brand-sand shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">
                    Tugas Antar Aktif
                </span>

                <p class="text-3xl font-bold text-brand-coffee">
                    {{ $activeCount }}
                </p>

                <span class="text-[11px] text-sky-700 font-semibold block">
                    Dalam antrean / jalan
                </span>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-motorcycle"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-brand-sand shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">
                    Selesai Diantar
                </span>

                <p class="text-3xl font-bold text-emerald-700">
                    {{ $completedCount }}
                </p>

                <span class="text-[11px] text-emerald-800/80 font-semibold block">
                    Terkonfirmasi bukti foto
                </span>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

    </div>

    <!-- Pintasan Antaran Terdekat -->
    <div class="bg-white p-6 rounded-3xl border border-brand-sand shadow-sm space-y-3">

        <div class="flex items-center justify-between">
            <h4 class="font-serif font-bold text-base text-brand-coffee">
                Pintasan Antaran Terdekat
            </h4>

            <a href="{{ route('courier.tasks') }}"
               class="text-xs font-bold text-brand-caramel hover:text-brand-brown">
                Buka Semua
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        @if($activeTask)

            @php
                $order = $activeTask->order;
                $firstItem = $order?->items?->first();
                $schedule = $order?->schedule;
            @endphp

            <div class="p-4 bg-brand-cream/60 rounded-2xl border border-brand-sand/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">

                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold
                        {{ $activeTask->delivery_status === 'shipping'
                            ? 'bg-amber-100 text-amber-800 animate-pulse'
                            : 'bg-blue-100 text-blue-800' }}">
                        {{ $activeTask->delivery_status === 'shipping'
                            ? 'Sedang Diantar'
                            : 'Siap Diambil dari Dapur' }}
                    </span>

                    <h5 class="font-bold text-sm text-brand-dark mt-1">
                        #{{ $order->order_number ?? '-' }}
                        - {{ $order->customer->name ?? '-' }}
                    </h5>

                    <p class="text-xs text-stone-500">
                        {{ $firstItem?->menu?->name ?? '-' }}
                        ({{ $firstItem?->qty ?? 0 }} box)
                    </p>

                    <p class="text-xs text-stone-600 mt-1">
                        <i class="fa-solid fa-location-dot text-brand-caramel mr-1"></i>
                        {{ $order->address ?? '-' }}
                    </p>

                    <p class="text-xs text-stone-500 mt-1">
                        Jadwal:
                        {{ $schedule ? \Carbon\Carbon::parse($schedule)->format('d/m/Y H:i') : '-' }}
                        WIB
                    </p>
                </div>

                <a href="{{ route('courier.tasks') }}"
                   class="px-4 py-2 bg-brand-brown hover:bg-brand-coffee text-white font-semibold text-xs rounded-xl shadow-sm">
                    Buka & Selesaikan
                </a>

            </div>

        @else

            <div class="text-center py-6 text-stone-400 text-xs">
                <i class="fa-solid fa-circle-check text-3xl text-emerald-500 mb-2"></i>

                <p class="font-semibold text-stone-600">
                    Semua tugas antaran selesai!
                </p>

                <p class="text-[11px]">
                    Belum ada penugasan baru dari admin.
                </p>
            </div>

        @endif

    </div>

</div>
@endsection
