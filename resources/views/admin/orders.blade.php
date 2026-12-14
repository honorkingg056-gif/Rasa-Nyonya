@extends('layouts.app')

@section('title', 'Kelola Pesanan')
@section('subtitle', 'Pusat Transaksi Masuk')
@section('page_title', 'Manajemen Pesanan & Penugasan Kurir')

@section('content')
<div class="space-y-5">
  @if(session('success'))
    <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
      <i class="fa-solid fa-circle-check text-base"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  <!-- Context Stat Cards -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Total Seluruh Pesanan</span>
      <p class="text-2xl font-bold text-brand-coffee mt-1">{{ $stats['total'] ?? 0 }}</p>
      <span class="text-[10px] text-stone-400 mt-0.5 block">Semua riwayat pemesanan</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block">Perlu Verifikasi</span>
      <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending'] ?? 0 }}</p>
      <span class="text-[10px] text-amber-700/80 mt-0.5 block">Bukti transfer baru masuk</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-sky-600 uppercase tracking-wider block">Diproses / Diantar</span>
      <p class="text-2xl font-bold text-sky-600 mt-1">{{ $stats['in_progress'] ?? 0 }}</p>
      <span class="text-[10px] text-sky-700/80 mt-0.5 block">Dapur masak & kurir jalan</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Pesanan Selesai</span>
      <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['done'] ?? 0 }}</p>
      <span class="text-[10px] text-emerald-800/80 mt-0.5 block">Terkirim aman ke pemesan</span>
    </div>
  </div>
  <!-- Bar Pencarian & Filter Pesanan -->
<!-- Bar Pencarian & Filter Pesanan (Sebelahan) -->
<div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm mb-6">
    <form action="{{ url()->current() }}" method="GET" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        
        <!-- Grup Search: Input, Tombol Cari, dan Tombol Reset (Satu Baris Bersebelahan) -->
        <div class="flex items-center gap-2 flex-1 max-w-lg">
            <div class="relative w-full">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari No. Pesanan, Nama, Alamat..." 
                    class="w-full pl-9 pr-3 py-2 text-xs border border-brand-sand rounded-xl bg-white text-brand-coffee placeholder-stone-400 outline-none focus:ring-1 focus:ring-brand-caramel transition shadow-sm"
                >
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-stone-400 text-xs pointer-events-none"></i>
            </div>

            <!-- Tombol Cari -->
            <button type="submit" class="px-3.5 py-2 bg-brand-brown hover:bg-brand-coffee text-white text-xs font-semibold rounded-xl shadow-sm transition shrink-0 flex items-center gap-1.5">
                <i class="fa-solid fa-magnifying-glass text-[11px]"></i> Cari
            </button>

            <!-- Tombol Reset (Muncul saat ada query pencarian) -->
            @if(request('search'))
                <a href="{{ request()->has('status') ? url()->current() . '?status=' . request('status') : url()->current() }}" 
                   class="px-3 py-2 bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-semibold rounded-xl transition shrink-0 flex items-center gap-1 border border-stone-200" 
                   title="Hapus kata kunci">
                    <i class="fa-solid fa-xmark text-[11px]"></i> Reset
                </a>
            @endif
        </div>

        <!-- Filter Dropdown Status (Di sisi kanan) -->
        <div class="flex items-center gap-2 shrink-0">
            <label class="text-xs text-stone-500 font-medium hidden sm:inline-block">Status:</label>
            <select name="status" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-2 rounded-xl border border-brand-sand bg-white text-brand-coffee outline-none cursor-pointer shadow-sm">
                <option value="all">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified (Diproses)</option>
                <option value="shipping" {{ request('status') == 'shipping' ? 'selected' : '' }}>Shipping (Dikirim)</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

    </form>
</div>
</div>

  <div class="bg-white rounded-2xl border border-brand-sand overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-brand-beige/60 text-brand-coffee uppercase font-bold border-b border-brand-sand">
          <tr>
            <th class="p-3.5">ID Order</th>
            <th class="p-3.5">Penerima & Alamat</th>
            <th class="p-3.5">Rincian Menu & Nasi</th>
            <th class="p-3.5">Ongkir & Total</th>
            <th class="p-3.5">Bukti Bayar</th>
            <th class="p-3.5">Status</th>
            <th class="p-3.5">Kurir</th>
            <th class="p-3.5 text-right">Tindakan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-brand-sand/40">
          @forelse($orders as $order)
            @php
              $proofFile = optional($order->payment)->proof_image ?? optional($order->payment)->payment_proof;
              $proofUrl = $proofFile
                  ? (str_starts_with($proofFile, 'data:') ? $proofFile
                      : (str_starts_with($proofFile, 'http') ? $proofFile
                          : asset('storage/' . $proofFile)))
                  : null;
              
              $adminName = optional($order->admin)->name ?? (optional(auth()->user()->admin)->name ?? 'Admin Rasa Nyonya');
              $receiverName = $order->receiver_name ?: (optional($order->customer)->name ?? '-');
              $customerPhone = optional($order->customer)->phone ?? '-';
              $courierName = optional(optional($order->delivery)->courier)->name ?? 'Belum ditugaskan';
              $courierVehicle = optional(optional($order->delivery)->courier)->vehicle ?? '';

              $receiptItems = $order->items->map(function($item) {
                  return [
                      'name'       => optional($item->menu)->name ?? 'Menu Katering',
                      'rice_type'  => $item->rice_type ?? 'Nasi Standar',
                      'qty'        => $item->qty,
                      'unit_price' => $item->unit_price,
                      'subtotal'   => $item->subtotal,
                  ];
              });

              $receiptData = [
                  'order_number'   => $order->order_number,
                  'created_at'     => $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-',
                  'schedule_date'  => $order->schedule_date ? $order->schedule_date->format('d/m/Y H:i') : '-',
                  'admin_name'     => $adminName,
                  'receiver_name'  => $receiverName,
                  'customer_phone' => $customerPhone,
                  'address'        => $order->delivery_address,
                  'courier_name'   => $courierName . ($courierVehicle ? " ($courierVehicle)" : ''),
                  'payment_method' => strtoupper(optional($order->payment)->payment_method ?? 'TRANSFER'),
                  'payment_status' => optional($order->payment)->status === 'paid' ? 'LUNAS' : 'MENUNGGU VERIFIKASI',
                  'shipping_fee'   => $order->shipping_fee ?? 0,
                  'total_amount'   => $order->total_amount ?? 0,
                  'items'          => $receiptItems,
              ];
            @endphp
            <tr class="hover:bg-brand-cream/50 transition">
              <td class="p-3.5 font-mono font-bold text-brand-dark">
                #{{ $order->order_number }}
                <span class="block text-[10px] text-stone-400 font-sans font-normal">{{ $order->created_at->format('d/m/Y H:i') }}</span>
              </td>
              <td class="p-3.5">
                <strong class="text-brand-coffee block">{{ $receiverName }}</strong>
                <span class="text-[11px] text-stone-500 block">{{ $customerPhone }}</span>
                <span class="text-[10px] text-stone-400 block truncate max-w-xs" title="{{ $order->delivery_address }}">{{ $order->delivery_address }}</span>
              </td>
              <td class="p-3.5">
                @if($order->items && $order->items->count() > 0)
                  @foreach($order->items as $item)
                    <div class="mb-1 last:mb-0">
                      <span class="font-semibold block text-brand-dark">{{ $item->menu->name ?? 'Menu' }}</span>
                      <span class="text-[11px] text-brand-caramel font-medium">{{ $item->rice_type ?? 'Nasi Standar' }}</span>
                      <span class="text-stone-500 block text-[10px]">{{ $item->qty }} porsi &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                    </div>
                  @endforeach
                @else
                  <span class="text-stone-400 italic">Tidak ada rincian item</span>
                @endif
              </td>
              <td class="p-3.5 font-bold text-brand-brown">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                <span class="block text-[10px] text-stone-400 font-normal">Ongkir: {{ $order->shipping_fee == 0 ? 'Gratis' : 'Rp ' . number_format($order->shipping_fee, 0, ',', '.') }}</span>
              </td>
              <td class="p-3.5">
                @if($proofUrl)
                  <div class="flex items-center gap-2">
                    <button type="button" onclick="openProofModal('{{ $proofUrl }}', '#{{ $order->order_number }}')" class="group relative w-11 h-11 rounded-xl overflow-hidden border border-brand-sand bg-brand-cream shrink-0 shadow-sm">
                      <img src="{{ $proofUrl }}" alt="Bukti #{{ $order->order_number }}" class="w-full h-full object-cover group-hover:scale-110 transition" onerror="this.src='https://placehold.co/100x100/F5EBE6/532E1C?text=File'">
                      <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                        <i class="fa-solid fa-magnifying-glass-plus text-white text-xs"></i>
                      </div>
                    </button>
                    <div>
                      <button type="button" onclick="openProofModal('{{ $proofUrl }}', '#{{ $order->order_number }}')" class="text-[11px] font-bold text-brand-coffee hover:text-brand-brown underline block">
                        Lihat Foto
                      </button>
                      <span class="text-[9px] px-1.5 py-0.5 rounded bg-stone-100 text-stone-600 font-semibold uppercase inline-block mt-0.5">
                        {{ $order->payment->status ?? 'unpaid' }}
                      </span>
                    </div>
                  </div>
                @else
                  <span class="text-stone-400 italic">Belum ada foto</span>
                @endif
              </td>
              <td class="p-3.5">
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($order->status === 'shipping' ? 'bg-sky-100 text-sky-800' : ($order->status === 'verified' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800')) }}">
                  {{ ucfirst($order->status) }}
                </span>
              </td>
              <td class="p-3.5 font-medium text-stone-700">
                {{ $order->delivery->courier->name ?? 'Belum dipilih' }}
              </td>
              <td class="p-3.5 text-right">
                <div class="flex items-center justify-end gap-1.5">
                  <button type="button" onclick='openReceiptModal(@json($receiptData))' class="px-2.5 py-1.5 bg-brand-beige hover:bg-brand-sand text-brand-coffee border border-brand-sand text-[11px] font-semibold rounded-xl shadow-sm flex items-center gap-1 transition" title="Lihat & Cetak Struk">
                    <i class="fa-solid fa-receipt text-brand-caramel"></i> Struk
                  </button>
                  <button type="button" onclick="openManageModal({{ $order->id }}, '{{ $order->order_number }}', '{{ $order->status }}', '{{ $order->delivery->courier_id ?? '' }}')" class="px-3 py-1.5 bg-brand-coffee hover:bg-brand-brown text-white text-[11px] font-semibold rounded-xl shadow-sm transition">
                    Kelola
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center p-6 text-stone-400">Belum ada pesanan masuk.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($orders, 'links'))
      <div class="p-4 border-t border-brand-sand">
        {{ $orders->links() }}
      </div>
    @endif
  </div>
</div>

<!-- MODAL PREVIEW FOTO BUKTI BAYAR -->
<div id="modalProofPreview" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-lg w-full p-5 shadow-2xl relative border border-brand-sand space-y-3">
    <div class="flex items-center justify-between border-b border-brand-sand pb-3">
      <div>
        <span class="text-[10px] font-bold text-brand-caramel uppercase tracking-wider">Bukti Pembayaran</span>
        <h3 class="font-serif text-lg font-bold text-brand-coffee" id="proofModalTitle">#RN-XXXX</h3>
      </div>
      <button type="button" onclick="closeProofModal()" class="w-8 h-8 rounded-full bg-brand-cream text-stone-500 hover:text-stone-800 flex items-center justify-center">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="bg-stone-100 rounded-2xl overflow-hidden max-h-[70vh] flex items-center justify-center p-2">
      <img id="proofModalImg" src="" alt="Bukti Transfer" class="max-h-[65vh] w-auto object-contain rounded-xl">
    </div>
    <div class="flex justify-end gap-2 pt-1">
      <a id="proofModalDownload" href="#" target="_blank" class="px-4 py-2 rounded-xl bg-brand-beige text-brand-coffee text-xs font-bold hover:bg-brand-sand transition">
        <i class="fa-solid fa-up-right-from-square mr-1"></i> Buka Ukuran Penuh
      </a>
      <button type="button" onclick="closeProofModal()" class="px-4 py-2 rounded-xl bg-brand-coffee text-white text-xs font-bold">Tutup</button>
    </div>
  </div>
</div>

<!-- MODAL STRUK PESANAN (NOTA KATERING) -->
<div id="modalOrderReceipt" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-brand-sand my-auto">
    <button type="button" onclick="closeReceiptModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-700 print:hidden">
      <i class="fa-solid fa-xmark text-lg"></i>
    </button>

    <!-- Area Struk yang Bisa Dicetak -->
    <div id="printableReceiptArea" class="space-y-4 text-xs text-stone-700 font-mono">
      <div class="text-center border-b-2 border-dashed border-stone-300 pb-3">
        <h2 class="font-serif text-xl font-bold text-brand-coffee tracking-wide">RASA NYONYA</h2>
        <p class="text-[11px] text-stone-500 font-sans">Katering Nusantara Autentik</p>
        <p class="text-[10px] text-stone-400 mt-0.5" id="rcpOrderNumber">#RN-XXXXXX</p>
      </div>

      <!-- Informasi Admin, Penerima, Kurir -->
      <div class="space-y-1.5 text-[11px] border-b border-dashed border-stone-300 pb-3 font-sans">
        <div class="flex justify-between">
          <span class="text-stone-400">Waktu Pesan:</span>
          <span class="font-semibold text-stone-700" id="rcpCreatedAt">-</span>
        </div>
        <div class="flex justify-between">
          <span class="text-stone-400">Jadwal Kirim:</span>
          <span class="font-semibold text-stone-700" id="rcpScheduleDate">-</span>
        </div>
        <div class="flex justify-between">
          <span class="text-stone-400">Admin Pengelola:</span>
          <span class="font-bold text-brand-coffee" id="rcpAdminName">-</span>
        </div>
        <div class="flex justify-between">
          <span class="text-stone-400">Nama Penerima:</span>
          <span class="font-bold text-brand-dark" id="rcpReceiverName">-</span>
        </div>
        <div class="flex justify-between">
          <span class="text-stone-400">Kurir Pengantar:</span>
          <span class="font-semibold text-emerald-700" id="rcpCourierName">-</span>
        </div>
        <div class="pt-1">
          <span class="text-stone-400 block">Alamat Pengiriman:</span>
          <p class="font-medium text-stone-700 leading-snug mt-0.5" id="rcpAddress">-</p>
        </div>
      </div>

      <!-- Daftar Menu & Hitungan -->
      <div>
        <span class="text-[10px] font-bold uppercase text-stone-400 block mb-2 font-sans">Rincian Menu Pesanan</span>
        <div id="rcpItemsList" class="space-y-2.5 border-b border-dashed border-stone-300 pb-3">
          <!-- Diisi via JS -->
        </div>
      </div>

      <!-- Rincian Total Tagihan -->
      <div class="space-y-1.5 pt-1 text-xs">
        <div class="flex justify-between text-[11px]">
          <span class="font-sans text-stone-500">Subtotal Menu:</span>
          <span id="rcpSubtotal">Rp 0</span>
        </div>
        <div class="flex justify-between text-[11px]">
          <span class="font-sans text-stone-500">Biaya Pengiriman:</span>
          <span id="rcpShipping">Gratis</span>
        </div>
        <div class="flex justify-between text-sm font-bold text-brand-coffee border-t-2 border-dashed border-stone-300 pt-2 mt-1">
          <span class="font-sans">TOTAL AKHIR:</span>
          <span id="rcpGrandTotal">Rp 0</span>
        </div>
        <div class="flex justify-between text-[10px] pt-1 font-sans">
          <span class="text-stone-400">Metode / Status Bayar:</span>
          <span class="font-bold text-emerald-700" id="rcpPaymentInfo">-</span>
        </div>
      </div>

      <div class="text-center pt-3 border-t border-dashed border-stone-200 text-[10px] text-stone-400 font-sans">
        Terima kasih telah memesan di Katering Rasa Nyonya.<br>Hidangan lezat, hangat sampai tujuan!
      </div>
    </div>

    <!-- Tombol Aksi Modal Struk -->
    <div class="pt-5 flex justify-end gap-2 print:hidden">
      <button type="button" onclick="closeReceiptModal()" class="px-4 py-2 rounded-xl border border-brand-sand text-xs font-semibold">Tutup</button>
      <button type="button" onclick="printReceipt()" class="px-4 py-2 rounded-xl bg-brand-brown hover:bg-brand-coffee text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
        <i class="fa-solid fa-print"></i> Cetak Struk
      </button>
    </div>
  </div>
</div>

<!-- MODAL ASSIGN KURIR & UPDATE STATUS -->
<div id="modalOrderAction" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-brand-sand space-y-4">
    <button type="button" onclick="closeManageModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-700">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <h3 class="font-serif text-xl font-bold text-brand-coffee">Verifikasi Status & Tugaskan Kurir</h3>
    
    <form id="formUpdateOrder" method="POST" class="space-y-3 text-xs">
      @csrf
      <div>
        <label class="block font-semibold mb-1">Status Verifikasi Dapur</label>
        <select name="status" id="modalStatusSelect" class="w-full px-3 py-2 rounded-xl border border-brand-sand bg-white outline-none">
          <option value="pending">Menunggu Verifikasi Pembayaran</option>
          <option value="verified">Pembayaran Valid & Dapur Memasak</option>
          <option value="shipping">Sedang Diantar Kurir</option>
          <option value="completed">Pesanan Selesai / Terkirim</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Tugaskan Kurir</label>
        <select name="courier_id" id="modalCourierSelect" class="w-full px-3 py-2 rounded-xl border border-brand-sand bg-white outline-none">
          <option value="">-- Pilih Kurir Pengantar --</option>
          @foreach($couriers as $cr)
            <option value="{{ $cr->id }}">{{ $cr->name }} ({{ $cr->vehicle ?? 'Motor' }})</option>
          @endforeach
        </select>
      </div>

      <div class="pt-2 flex justify-end gap-2">
        <button type="button" onclick="closeManageModal()" class="px-4 py-2 rounded-xl border border-brand-sand font-semibold">Tutup</button>
        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-brown text-white font-bold">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function formatRupiah(num) {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
  }

  function openProofModal(url, orderNo) {
    document.getElementById('proofModalTitle').innerText = 'Bukti Bayar ' + orderNo;
    document.getElementById('proofModalImg').src = url;
    document.getElementById('proofModalDownload').href = url;
    document.getElementById('modalProofPreview').classList.remove('hidden');
  }

  function closeProofModal() {
    document.getElementById('modalProofPreview').classList.add('hidden');
  }

  function openReceiptModal(data) {
    document.getElementById('rcpOrderNumber').innerText = '#' + data.order_number;
    document.getElementById('rcpCreatedAt').innerText = data.created_at;
    document.getElementById('rcpScheduleDate').innerText = data.schedule_date;
    document.getElementById('rcpAdminName').innerText = data.admin_name;
    document.getElementById('rcpReceiverName').innerText = data.receiver_name + (data.customer_phone !== '-' ? ' (' + data.customer_phone + ')' : '');
    document.getElementById('rcpCourierName').innerText = data.courier_name;
    document.getElementById('rcpAddress').innerText = data.address;

    const itemsContainer = document.getElementById('rcpItemsList');
    itemsContainer.innerHTML = '';
    let subtotalCalc = 0;

    if (data.items && data.items.length > 0) {
      data.items.forEach(item => {
        const itemSub = Number(item.subtotal) || (Number(item.qty) * Number(item.unit_price));
        subtotalCalc += itemSub;
        itemsContainer.innerHTML += `
          <div class="flex justify-between items-start gap-2">
            <div class="font-sans">
              <p class="font-bold text-brand-dark">${item.name}</p>
              <p class="text-[10px] text-brand-caramel">${item.rice_type}</p>
              <p class="text-[10px] text-stone-500">${item.qty} x ${formatRupiah(item.unit_price)}</p>
            </div>
            <span class="font-bold text-stone-800 shrink-0">${formatRupiah(itemSub)}</span>
          </div>
        `;
      });
    } else {
      subtotalCalc = Number(data.total_amount) - Number(data.shipping_fee);
      itemsContainer.innerHTML = `<p class="text-stone-400 italic font-sans">Tidak ada rincian item</p>`;
    }

    document.getElementById('rcpSubtotal').innerText = formatRupiah(subtotalCalc);
    document.getElementById('rcpShipping').innerText = Number(data.shipping_fee) === 0 ? 'Gratis' : formatRupiah(data.shipping_fee);
    document.getElementById('rcpGrandTotal').innerText = formatRupiah(data.total_amount);
    document.getElementById('rcpPaymentInfo').innerText = `${data.payment_method} (${data.payment_status})`;

    document.getElementById('modalOrderReceipt').classList.remove('hidden');
  }

  function closeReceiptModal() {
    document.getElementById('modalOrderReceipt').classList.add('hidden');
  }

  function printReceipt() {
    const content = document.getElementById('printableReceiptArea').innerHTML;
    const printWin = window.open('', '_blank', 'width=420,height=650');
    printWin.document.write(`
      <html>
        <head>
          <title>Struk Pesanan - Rasa Nyonya</title>
          <script src="https://cdn.tailwindcss.com"><\/script>
          <style>
            body { font-family: monospace; padding: 20px; }
          </style>
        </head>
        <body onload="window.print(); window.close();">
          <div class="max-w-xs mx-auto text-xs space-y-3">${content}</div>
        </body>
      </html>
    `);
    printWin.document.close();
  }

  function openManageModal(id, number, status, courierId) {
    const form = document.getElementById('formUpdateOrder');
    form.action = `/admin/orders/${id}/update-status`;
    document.getElementById('modalStatusSelect').value = status;
    document.getElementById('modalCourierSelect').value = courierId || '';
    document.getElementById('modalOrderAction').classList.remove('hidden');
  }

  function closeManageModal() {
    document.getElementById('modalOrderAction').classList.add('hidden');
  }
</script>
@endpush