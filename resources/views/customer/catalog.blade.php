@extends('layouts.app')

@section('title', 'Katalog Menu & Pemesanan')
@section('subtitle', 'Portal Pelanggan Rasa Nyonya')
@section('page_title', 'Pesan Hidangan Autentik Nusantara')

@section('content')
<div class="space-y-6">
  @if(session('success'))
    <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
      <i class="fa-solid fa-circle-check text-base"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if(session('error'))
    <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-2xl text-xs flex items-center gap-2">
      <i class="fa-solid fa-circle-exclamation text-base"></i>
      <span>{{ session('error') }}</span>
    </div>
  @endif

  <!-- Banner Promo & Filter / Search Bar -->
  <div class="bg-gradient-to-r from-brand-coffee to-brand-brown text-white p-6 sm:p-7 rounded-3xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <span class="px-3 py-0.5 rounded-full text-[10px] font-bold bg-brand-caramel uppercase text-white">Pesan Catering</span>
      <h3 class="font-serif text-2xl font-bold mt-1">Pilih Menu Nusantara Hari Ini</h3>
      <p class="text-xs text-brand-sand mt-0.5">Mau belanja banyak menu lewat keranjang atau langsung pesan instan? Semua bisa! Free ongkir se-Jabodetabek.</p>
    </div>
    
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
      <!-- Input Search Menu -->
      <div class="relative min-w-[220px]">
        <input 
          type="text" 
          id="menuSearchInput" 
          value="{{ request('search') }}" 
          oninput="applyFilter()" 
          placeholder="Cari nama / deskripsi..." 
          class="w-full pl-9 pr-8 py-2.5 rounded-xl border border-brand-sand bg-white text-brand-coffee text-xs font-medium placeholder-stone-400 outline-none focus:ring-2 focus:ring-brand-caramel shadow-sm transition"
        >
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-stone-400 text-xs pointer-events-none"></i>
        <button 
          type="button" 
          id="btnResetSearch" 
          onclick="clearSearchInput()" 
          class="absolute right-2.5 top-2.5 text-stone-400 hover:text-stone-600 p-0.5 text-xs hidden"
          title="Reset Pencarian"
        >
          <i class="fa-solid fa-circle-xmark"></i>
        </button>
      </div>

      <!-- Filter Kategori Dropdown -->
      <select id="custCategoryFilter" onchange="applyFilter()" class="text-xs font-semibold px-4 py-2.5 rounded-xl border border-brand-sand bg-white text-brand-coffee outline-none cursor-pointer shadow-sm">
        <option value="all">Semua Kategori</option>
        <option value="harian">Catering Harian</option>
        <option value="box">Nasi Box Acara</option>
      </select>
    </div>
  </div>

  <!-- Catalog Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="catalogGrid">
    @forelse($menus as $menu)
      @php
        $menuImg = $menu->image
            ? (str_starts_with($menu->image, 'data:') ? $menu->image
                : (str_starts_with($menu->image, 'http') ? $menu->image
                    : asset('storage/' . $menu->image)))
            : null;' . $menu->image)) : null;
      @endphp

      <div class="menu-item bg-white rounded-3xl p-4 border border-brand-sand hover:shadow-lg transition space-y-3 flex flex-col justify-between" 
           data-category="{{ $menu->category }}" 
           data-name="{{ strtolower($menu->name) }}" 
           data-desc="{{ strtolower($menu->description) }}">
        <div class="space-y-3">
          <div class="relative h-44 rounded-2xl overflow-hidden bg-brand-cream">
            <img src="{{ $menuImg ?? 'https://placehold.co/400x300/8B4513/FFFFFF?text=Menu' }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-brand-coffee/85 text-white text-[10px] font-semibold">
              {{ $menu->category === 'harian' ? 'Catering Harian' : 'Nasi Box Acara' }}
            </span>
          </div>
          <div>
            <h4 class="font-serif font-bold text-brand-coffee text-base">{{ $menu->name }}</h4>
            <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ $menu->description }}</p>
          </div>
        </div>

        <!-- Bagian Harga & Tombol Pilihan Ganda -->
        <div class="pt-3 border-t border-brand-sand flex items-center justify-between gap-2">
          <div>
            <span class="text-[10px] text-stone-400 block font-medium">Harga Dasar</span>
            <span class="font-serif font-bold text-brand-brown text-base">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
          </div>

          <div class="flex items-center gap-1.5">
            <!-- Tombol 1: Masukkan ke Keranjang Belanja -->
            <form action="{{ route('customer.cart.add', $menu->id) }}" method="POST">
              @csrf
              <input type="hidden" name="qty" value="1">
              <input type="hidden" name="rice_type" value="Nasi Putih Wangi Daun Pandan">
              <button type="submit" class="px-3 py-2 bg-brand-beige hover:bg-brand-sand text-brand-coffee text-xs font-semibold rounded-xl transition flex items-center gap-1 shadow-sm" title="Masukkan ke Keranjang">
                <i class="fa-solid fa-cart-plus"></i> + Keranjang
              </button>
            </form>

            <!-- Tombol 2: Pesan Kilat (Modal Instan) -->
            <button type="button" onclick="openOrderModal({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, '{{ $menuImg ?? '' }}', '{{ $menu->category }}')" class="px-3 py-2 bg-brand-brown hover:bg-brand-coffee text-white text-xs font-semibold rounded-xl transition flex items-center gap-1 shadow-sm" title="Pesan Langsung">
              <i class="fa-solid fa-bolt"></i> Pesan
            </button>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-brand-sand">
        <p class="text-sm font-semibold text-stone-500">Belum ada menu yang tersedia saat ini.</p>
      </div>
    @endforelse
  </div>

  <!-- State Hasil Pencarian Kosong -->
  <div id="noSearchResults" class="hidden text-center py-12 bg-white rounded-3xl border border-brand-sand">
    <div class="w-12 h-12 bg-brand-cream text-brand-brown rounded-full flex items-center justify-center mx-auto text-xl mb-3">
      <i class="fa-solid fa-magnifying-glass"></i>
    </div>
    <h4 class="font-serif font-bold text-brand-coffee text-base">Menu tidak ditemukan</h4>
    <p class="text-xs text-stone-500 mt-1">Coba gunakan kata kunci pencarian lain atau pilih Semua Kategori.</p>
  </div>
</div>

<!-- MODAL FORM CHECKOUT INSTAN (UNTUK TOMBOL 'PESAN') -->
<div id="modalOrder" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-md w-full p-5 shadow-2xl relative border border-brand-sand my-auto max-h-[92vh] flex flex-col">
    
    <!-- Header Modal -->
    <div class="flex items-center justify-between pb-3 border-b border-brand-sand/70 shrink-0">
      <div>
        <span class="text-[10px] font-bold text-brand-caramel uppercase tracking-wider">Pesan Kilat (Instan)</span>
        <h3 class="font-serif text-lg font-bold text-brand-coffee" id="modalMenuTitle">Detail Pesanan</h3>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-[11px] bg-brand-cream border border-brand-sand px-2.5 py-0.5 rounded-full text-brand-coffee font-semibold" id="modalStepIndicator">Langkah 1/2</span>
        <button type="button" onclick="closeOrderModal()" class="text-stone-400 hover:text-stone-700 p-1">
          <i class="fa-solid fa-xmark text-base"></i>
        </button>
      </div>
    </div>

    <!-- Body Modal -->
    <div class="overflow-y-auto pr-1 py-3 text-xs space-y-3.5 custom-scrollbar">
      <form action="{{ route('customer.order.store') }}" method="POST" enctype="multipart/form-data" id="orderSubmitForm" onsubmit="handleOrderSubmit(event)">
        @csrf
        <input type="hidden" name="menu_id" id="hiddenMenuId">

        <!-- STEP 1: Rincian Porsi & Alamat -->
        <div id="formStep1" class="space-y-3">
          <div class="flex items-center gap-3 p-2.5 bg-brand-cream/60 rounded-2xl border border-brand-sand">
            <img id="modalOrderImg" src="" class="w-12 h-12 rounded-xl object-cover border border-brand-sand" alt="Preview Menu">
            <div class="flex-1 min-w-0">
              <h4 id="modalOrderName" class="font-bold text-xs text-brand-dark truncate"></h4>
              <p id="modalOrderBasePrice" class="text-xs font-bold text-brand-brown"></p>
            </div>
            <span id="modalOrderCategory" class="text-[10px] bg-white px-2 py-0.5 rounded-md border border-brand-sand text-brand-coffee font-medium shrink-0"></span>
          </div>

          <div class="grid grid-cols-2 gap-2.5">
            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Jumlah Porsi</label>
              <input type="number" name="qty" id="orderQty" min="1" max="500" value="5" oninput="calculateTotal()" class="w-full px-3 py-1.5 rounded-xl border border-brand-sand font-bold text-xs outline-none focus:ring-1 focus:ring-brand-caramel">
            </div>
            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Waktu Pengantaran</label>
              <input type="datetime-local" name="schedule" id="orderSchedule" class="w-full px-2.5 py-1.5 rounded-xl border border-brand-sand text-[11px] outline-none focus:ring-1 focus:ring-brand-caramel">
            </div>
          </div>

          <div class="p-2.5 bg-brand-beige/40 rounded-2xl border border-brand-sand/80 space-y-2">
            <div class="flex items-center justify-between text-[11px]">
              <span class="font-bold text-brand-coffee"><i class="fa-solid fa-bowl-rice text-brand-caramel mr-1"></i>Opsi Karbo</span>
              <span class="text-[10px] text-brand-brown font-medium">Tanpa nasi hemat Rp 5rb</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
              <label class="flex items-center gap-1.5 p-1.5 bg-white rounded-lg border border-brand-sand cursor-pointer text-[11px]">
                <input type="radio" name="rice_option" value="with_rice" checked onchange="toggleRice(true)" class="accent-brand-brown scale-90">
                <span class="font-semibold text-stone-800">Pakai Nasi</span>
              </label>
              <label class="flex items-center gap-1.5 p-1.5 bg-white rounded-lg border border-brand-sand cursor-pointer text-[11px]">
                <input type="radio" name="rice_option" value="no_rice" onchange="toggleRice(false)" class="accent-brand-brown scale-90">
                <span class="font-semibold text-emerald-700">Tanpa Nasi</span>
              </label>
            </div>
            <div id="riceVariantBox">
              <select name="rice_type" id="orderRiceType" class="w-full px-2.5 py-1.5 rounded-lg border border-brand-sand bg-white text-[11px] outline-none">
                <option value="Nasi Putih Wangi Daun Pandan">Nasi Putih Pandan (Standar)</option>
                <option value="Nasi Liwet Gurih Teri">Nasi Liwet Gurih Teri Jeruk</option>
                <option value="Nasi Kuning Rempah Nusantara">Nasi Kuning Rempah</option>
                <option value="Nasi Merah Organik Pulen">Nasi Merah Organik</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block font-semibold text-brand-coffee mb-1 text-[11px]">Nama Penerima</label>
            <input type="text" name="receiver_name" value="{{ Auth::user()->name ?? '' }}" required class="w-full px-3 py-1.5 rounded-xl border border-brand-sand text-xs outline-none">
          </div>

          <div>
            <label class="block font-semibold text-brand-coffee mb-1 text-[11px]">Alamat Lengkap</label>
            <textarea name="delivery_address" id="orderAddress" rows="2" placeholder="Jalan, RT/RW, nomor rumah atau gedung..." class="w-full px-3 py-1.5 rounded-xl border border-brand-sand text-xs outline-none focus:ring-1 focus:ring-brand-caramel">{{ Auth::user()->customer->address ?? '' }}</textarea>
          </div>

          <!-- Ringkasan Estimasi Total Harga di Langkah 1 -->
          <div class="p-3 bg-brand-cream/80 rounded-2xl border border-brand-sand space-y-1">
            <div class="flex justify-between items-center text-[11px] text-stone-600">
              <span>Rincian Harga:</span>
              <span id="step1UnitPrice" class="font-semibold text-brand-coffee">Rp 0</span>
            </div>
            <div class="flex justify-between items-center pt-1 border-t border-brand-sand/70">
              <span class="font-bold text-xs text-brand-coffee">Estimasi Total Bayar:</span>
              <span id="step1TotalDisplay" class="font-serif font-bold text-sm text-brand-brown">Rp 0</span>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-1">
            <button type="button" onclick="closeOrderModal()" class="w-1/3 py-2 border border-stone-200 bg-stone-50 text-stone-600 font-semibold rounded-xl hover:bg-stone-100 transition">
              Batal
            </button>
            <button type="button" onclick="goToStep2()" class="w-2/3 py-2 bg-brand-brown hover:bg-brand-coffee text-white font-semibold rounded-xl shadow transition">
              Lanjut Bayar <i class="fa-solid fa-arrow-right ml-1"></i>
            </button>
          </div>
        </div>

        <!-- STEP 2: Pembayaran -->
        <div id="formStep2" class="space-y-3 hidden">
          <!-- Input Hidden metode pembayaran untuk dikirim ke backend -->
          <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="QRIS">

          <div>
            <label class="block font-semibold text-brand-coffee mb-1 text-[11px]">Pilih Metode Pembayaran</label>
            <div class="grid grid-cols-3 gap-1.5">
              <button type="button" onclick="selectPayMethod('qris')" id="payBtn-qris" class="p-2 rounded-xl border-2 border-brand-brown bg-brand-cream text-center font-bold text-brand-coffee text-[11px] transition shadow-sm">
                <i class="fa-solid fa-qrcode text-sm block mb-0.5"></i> QRIS
              </button>
              <button type="button" onclick="selectPayMethod('bank')" id="payBtn-bank" class="p-2 rounded-xl border border-brand-sand text-center font-semibold text-stone-600 text-[11px] hover:bg-brand-cream transition">
                <i class="fa-solid fa-building-columns text-sm block mb-0.5"></i> Transfer
              </button>
              <button type="button" onclick="selectPayMethod('ewallet')" id="payBtn-ewallet" class="p-2 rounded-xl border border-brand-sand text-center font-semibold text-stone-600 text-[11px] hover:bg-brand-cream transition">
                <i class="fa-solid fa-wallet text-sm block mb-0.5"></i> E-Wallet
              </button>
            </div>
          </div>

          <!-- KONTEN METODE 1: QRIS -->
          <div id="payDetailsQris" class="p-3 bg-brand-cream/60 rounded-xl border border-brand-sand text-center space-y-1.5">
            <div class="inline-block p-1.5 bg-white rounded-lg shadow-sm border border-brand-sand">
              <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=RASA-NYONYA-CATERING" class="w-28 h-28 mx-auto" alt="QRIS">
            </div>
            <p class="text-[10px] text-stone-500 font-medium">Scan QRIS BCA, Mandiri, GoPay, OVO, ShopeePay, DANA</p>
          </div>

          <!-- KONTEN METODE 2: TRANSFER BANK -->
          <div id="payDetailsBank" class="p-3 bg-brand-cream/60 rounded-xl border border-brand-sand space-y-2 hidden">
            <div class="bg-white p-2.5 rounded-lg border border-brand-sand text-left space-y-1">
              <div class="flex items-center justify-between">
                <span class="font-bold text-brand-coffee text-[11px]"><i class="fa-solid fa-building-columns text-brand-brown mr-1"></i> Bank BCA</span>
                <span class="text-[10px] text-stone-400">a.n Dapur Rasa Nyonya</span>
              </div>
              <div class="font-mono font-bold text-xs text-brand-dark bg-stone-50 p-1.5 rounded border border-stone-200 flex justify-between items-center">
                <span>8735 0912 34</span>
                <button type="button" onclick="navigator.clipboard.writeText('8735091234'); alert('No Rekening BCA berhasil disalin!');" class="text-brand-brown hover:text-brand-coffee text-[10px] font-sans">Salin</button>
              </div>
            </div>
            <div class="bg-white p-2.5 rounded-lg border border-brand-sand text-left space-y-1">
              <div class="flex items-center justify-between">
                <span class="font-bold text-brand-coffee text-[11px]"><i class="fa-solid fa-building-columns text-brand-brown mr-1"></i> Bank Mandiri</span>
                <span class="text-[10px] text-stone-400">a.n Dapur Rasa Nyonya</span>
              </div>
              <div class="font-mono font-bold text-xs text-brand-dark bg-stone-50 p-1.5 rounded border border-stone-200 flex justify-between items-center">
                <span>157 000 8923 112</span>
                <button type="button" onclick="navigator.clipboard.writeText('1570008923112'); alert('No Rekening Mandiri berhasil disalin!');" class="text-brand-brown hover:text-brand-coffee text-[10px] font-sans">Salin</button>
              </div>
            </div>
            <p class="text-[10px] text-stone-500 text-center">Silakan transfer ke salah satu rekening di atas.</p>
          </div>

          <!-- KONTEN METODE 3: E-WALLET -->
          <div id="payDetailsEwallet" class="p-3 bg-brand-cream/60 rounded-xl border border-brand-sand space-y-2 hidden">
            <div class="bg-white p-2.5 rounded-lg border border-brand-sand text-left space-y-1">
              <div class="flex items-center justify-between">
                <span class="font-bold text-brand-coffee text-[11px]"><i class="fa-solid fa-wallet text-emerald-600 mr-1"></i> GoPay / OVO / DANA / ShopeePay</span>
                <span class="text-[10px] text-stone-400">a.n Dapur Rasa Nyonya</span>
              </div>
              <div class="font-mono font-bold text-xs text-brand-dark bg-stone-50 p-1.5 rounded border border-stone-200 flex justify-between items-center">
                <span>0881-0245-99661</span>
                <button type="button" onclick="navigator.clipboard.writeText('0881024599661'); alert('Nomor E-Wallet berhasil disalin!');" class="text-brand-brown hover:text-brand-coffee text-[10px] font-sans">Salin</button>
              </div>
            </div>
            <p class="text-[10px] text-stone-500 text-center">Transfer via saldo E-Wallet ke nomor terdaftar di atas.</p>
          </div>

          <div class="flex justify-between items-center bg-brand-beige/80 px-3 py-2 rounded-xl font-bold text-brand-coffee">
            <span class="text-xs">Total Pembayaran:</span>
            <span id="payAmountDisplay" class="text-sm text-brand-brown">Rp 0</span>
          </div>

          <div>
            <label class="block font-semibold text-brand-coffee mb-1 text-[11px]">Upload Bukti Transfer / Pembayaran</label>
            <input type="file" name="proof_image" id="proofImageInput" accept="image/*,application/pdf" class="w-full px-2.5 py-1.5 rounded-xl border border-brand-sand bg-brand-cream/50 text-[11px]">
            <span class="text-[10px] text-stone-400 block mt-0.5">Admin akan mencocokkan mutasi rekening dengan bukti ini.</span>
          </div>

          <div class="flex items-center gap-2 pt-1">
            <button type="button" onclick="backToStep1()" class="w-1/3 py-2 border border-brand-sand text-brand-coffee font-semibold rounded-xl">Kembali</button>
            <button type="submit" id="btnSubmitOrder" class="w-2/3 py-2 bg-brand-brown hover:bg-brand-coffee text-white font-semibold rounded-xl shadow flex items-center justify-center gap-1.5">
              <span>Kirim Pesanan</span>
            </button>
          </div>
        </div>

        <!-- STEP 3: Sukses & Konfirmasi WA -->
        <div id="formStep3" class="space-y-4 hidden text-center py-2">
          <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-2xl animate-bounce">
            <i class="fa-solid fa-check"></i>
          </div>
          <div>
            <h4 class="font-serif text-lg font-bold text-brand-coffee">Pesanan Berhasil Terkirim!</h4>
            <p class="text-xs text-stone-500 mt-1">Nomor Pesanan: <strong class="font-mono text-brand-dark" id="successOrderNumber">#RN-XXXXX</strong></p>
            <p class="text-[11px] text-stone-400 mt-0.5">Total Tagihan: <strong class="text-brand-brown" id="successOrderTotal">Rp 0</strong></p>
          </div>

          <div class="space-y-2 pt-1">
            <a id="btnChatAdminWA" href="#" target="_blank" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-2 transition">
              <i class="fa-brands fa-whatsapp text-base"></i> Hubungi Admin via WhatsApp
            </a>
            <a href="{{ route('customer.tracking') }}" class="w-full py-2 bg-brand-beige hover:bg-brand-sand text-brand-coffee font-semibold text-xs rounded-xl flex items-center justify-center gap-1 transition">
              <i class="fa-solid fa-clock-rotate-left"></i> Pantau di Riwayat Pesanan
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let activeMenuPrice = 0;
  let hasRice = true;

  // Filter Kategori & Search Sekaligus (Live Filter)
  function applyFilter() {
    const searchInput = document.getElementById('menuSearchInput');
    const searchVal = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
    const catSelect = document.getElementById('custCategoryFilter');
    const catVal = catSelect ? catSelect.value : 'all';
    const resetBtn = document.getElementById('btnResetSearch');
    
    if (resetBtn) {
      resetBtn.classList.toggle('hidden', searchVal.length === 0);
    }

    const items = document.querySelectorAll('.menu-item');
    let visibleCount = 0;

    items.forEach(el => {
      const itemCategory = el.dataset.category || '';
      const itemName = el.dataset.name || '';
      const itemDesc = el.dataset.desc || '';

      const matchCategory = (catVal === 'all' || itemCategory === catVal);
      const matchSearch = (searchVal === '' || itemName.includes(searchVal) || itemDesc.includes(searchVal));

      if (matchCategory && matchSearch) {
        el.classList.remove('hidden');
        visibleCount++;
      } else {
        el.classList.add('hidden');
      }
    });

    const noResultsEl = document.getElementById('noSearchResults');
    if (noResultsEl) {
      if (items.length > 0 && visibleCount === 0) {
        noResultsEl.classList.remove('hidden');
      } else {
        noResultsEl.classList.add('hidden');
      }
    }
  }

  function clearSearchInput() {
    const input = document.getElementById('menuSearchInput');
    if (input) {
      input.value = '';
      applyFilter();
    }
  }

  function openOrderModal(id, name, price, img, cat) {
    document.getElementById('hiddenMenuId').value = id;
    activeMenuPrice = price;
    document.getElementById('modalOrderName').innerText = name;
    document.getElementById('modalOrderCategory').innerText = cat === 'harian' ? 'Harian' : 'Nasi Box';
    document.getElementById('modalOrderBasePrice').innerText = 'Rp ' + price.toLocaleString('id-ID') + ' / porsi';
    document.getElementById('modalOrderImg').src = img || 'https://placehold.co/400x300/8B4513/FFFFFF?text=Menu';
    
    calculateTotal();
    selectPayMethod('qris'); // default selalu qris

    document.getElementById('formStep1').classList.remove('hidden');
    document.getElementById('formStep2').classList.add('hidden');
    document.getElementById('formStep3').classList.add('hidden');
    document.getElementById('modalStepIndicator').innerText = "Langkah 1/2";
    document.getElementById('modalOrder').classList.remove('hidden');
  }

  function closeOrderModal() {
    document.getElementById('modalOrder').classList.add('hidden');
  }

  function toggleRice(val) {
    hasRice = val;
    document.getElementById('riceVariantBox').classList.toggle('hidden', !val);
    calculateTotal();
  }

  function calculateTotal() {
    const qty = parseInt(document.getElementById('orderQty').value) || 1;
    const unitPrice = hasRice ? activeMenuPrice : (activeMenuPrice - 5000);
    const total = unitPrice * qty;

    document.getElementById('step1UnitPrice').innerText = 'Rp ' + unitPrice.toLocaleString('id-ID') + ' x ' + qty + ' porsi';
    document.getElementById('step1TotalDisplay').innerText = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('payAmountDisplay').innerText = 'Rp ' + total.toLocaleString('id-ID');
  }

  function goToStep2() {
    const schedule = document.getElementById('orderSchedule').value;
    const address = document.getElementById('orderAddress').value;

    if (!schedule) {
      alert('Silakan tentukan tanggal dan waktu pengantaran!');
      return;
    }
    if (!address.trim()) {
      alert('Silakan isi alamat lengkap pengiriman!');
      return;
    }

    document.getElementById('formStep1').classList.add('hidden');
    document.getElementById('formStep2').classList.remove('hidden');
    document.getElementById('modalStepIndicator').innerText = "Langkah 2/2";
  }

  function backToStep1() {
    document.getElementById('formStep1').classList.remove('hidden');
    document.getElementById('formStep2').classList.add('hidden');
    document.getElementById('modalStepIndicator').innerText = "Langkah 1/2";
  }

  // FUNGSI GANTI METODE BAYAR & INFORMASI REKENING
  function selectPayMethod(method) {
    // 1. Simpan string nama metode ke hidden input
    const methodNames = {
      'qris': 'QRIS',
      'bank': 'TRANSFER BANK',
      'ewallet': 'E-WALLET'
    };
    document.getElementById('selectedPaymentMethod').value = methodNames[method] || method.toUpperCase();

    // 2. Ubah style tombol aktif / tidak aktif
    ['qris', 'bank', 'ewallet'].forEach(m => {
      const btn = document.getElementById(`payBtn-${m}`);
      if (btn) {
        if (m === method) {
          btn.className = 'p-2 rounded-xl border-2 border-brand-brown bg-brand-cream text-center font-bold text-brand-coffee text-[11px] transition shadow-sm';
        } else {
          btn.className = 'p-2 rounded-xl border border-brand-sand text-center font-semibold text-stone-600 text-[11px] hover:bg-brand-cream transition';
        }
      }
    });

    // 3. Tampilkan kotak instruksi rekening yang sesuai
    document.getElementById('payDetailsQris').classList.toggle('hidden', method !== 'qris');
    document.getElementById('payDetailsBank').classList.toggle('hidden', method !== 'bank');
    document.getElementById('payDetailsEwallet').classList.toggle('hidden', method !== 'ewallet');
  }

  function handleOrderSubmit(e) {
    e.preventDefault();

    const proofInput = document.getElementById('proofImageInput');
    if (!proofInput.files || proofInput.files.length === 0) {
      alert('Harap pilih file foto bukti transfer terlebih dahulu!');
      return;
    }

    const form = document.getElementById('orderSubmitForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('btnSubmitOrder');

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner animate-spin mr-1"></i> Memproses...';

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    })
    .then(async (response) => {
      const data = await response.json();
      if (!response.ok || data.status !== 'success') {
        throw new Error(data.message || 'Terjadi kesalahan saat memproses pesanan.');
      }
      return data;
    })
    .then(data => {
      document.getElementById('formStep2').classList.add('hidden');
      document.getElementById('formStep3').classList.remove('hidden');
      document.getElementById('modalStepIndicator').innerText = "Berhasil";

      document.getElementById('successOrderNumber').innerText = '#' + data.order_number;
      document.getElementById('successOrderTotal').innerText = 'Rp ' + data.total_amount;

      const waNumber = "62881024599661";
      const waText = encodeURIComponent(
        `Halo Admin Rasa Nyonya, saya sudah memesan katering dan mengirim bukti transfer.\n\n` +
        `• No. Pesanan: #${data.order_number}\n` +
        `• Menu: ${data.menu_name} (${data.qty} porsi)\n` +
        `• Total: Rp ${data.total_amount}\n\n` +
        `Mohon segera dicek dan diverifikasi ya min. Terima kasih!`
      );

      document.getElementById('btnChatAdminWA').href = `https://wa.me/${waNumber}?text=${waText}`;
    })
    .catch(err => {
      alert(err.message || 'Gagal mengirim pesanan. Silakan periksa kembali file foto Anda.');
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = 'Kirim Pesanan';
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('menuSearchInput');
    if (input && input.value) {
      applyFilter();
    }
  });
</script>
@endpush