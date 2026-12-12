@extends('layouts.app')

@section('title', 'Keranjang Belanja')
@section('subtitle', 'Daftar Menu Pilihan')
@section('page_title', 'Keranjang Katering Anda')

@section('content')
<div class="space-y-6">
  <!-- Tombol Kembali ke Katalog / Menu -->
  <div class="flex items-center justify-between">
    <div>
      <h3 class="font-serif text-2xl font-bold text-brand-dark">Keranjang Belanja Katering</h3>
      <p class="text-xs text-stone-500">Sesuaikan variasi porsi, jenis nasi, dan alamat pengiriman Anda di sini</p>
    </div>
    <a href="{{ route('customer.catalog') }}" class="px-4 py-2 bg-white hover:bg-brand-beige border border-brand-sand text-brand-coffee text-xs font-bold rounded-xl shadow-sm transition flex items-center gap-1.5">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke Menu Katalog
    </a>
  </div>

  @if(session('success'))
    <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
      <i class="fa-solid fa-circle-check"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @php $cart = session()->get('cart', []); @endphp

  @if(count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      
      <!-- KIRI: List Item Keranjang -->
      <div class="lg:col-span-7 space-y-4">
        <h4 class="font-serif font-bold text-brand-coffee text-sm uppercase tracking-wider">Daftar Menu di Keranjang</h4>
        
        @foreach($cart as $key => $item)
          <div class="bg-white rounded-3xl p-4 sm:p-5 border border-brand-sand shadow-sm space-y-3">
            <div class="flex items-center gap-4">
              <img src="{{ $item['image'] }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-brand-sand" alt="{{ $item['name'] }}">
              
              <div class="flex-1 space-y-1">
                <h4 class="font-bold text-brand-coffee text-sm">{{ $item['name'] }}</h4>
                <p class="font-bold text-brand-brown text-xs">Rp {{ number_format($item['price'], 0, ',', '.') }} / porsi</p>
              </div>

              <!-- Tombol Hapus Item -->
              <form action="{{ route('customer.cart.remove', $key) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition" title="Hapus Item">
                  <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
              </form>
            </div>

            <!-- Detail Pilihan Variasi Nasi & Qty -->
            <div class="pt-3 border-t border-brand-sand/50 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
              <form action="{{ route('customer.cart.update', $key) }}" method="POST" class="space-y-1">
                @csrf
                @method('PATCH')
                <input type="hidden" name="qty" value="{{ $item['qty'] }}">
                <label class="block font-semibold text-stone-600 text-[11px]">Varian Karbo / Nasi</label>
                <select name="rice_type" onchange="this.form.submit()" class="w-full px-2.5 py-1.5 rounded-xl border border-brand-sand bg-brand-cream/40 text-xs outline-none font-medium text-brand-coffee">
                  <option value="Nasi Putih Wangi Daun Pandan" {{ $item['rice_type'] === 'Nasi Putih Wangi Daun Pandan' ? 'selected' : '' }}>Nasi Putih Pandan (Standar)</option>
                  <option value="Nasi Liwet Gurih Teri" {{ $item['rice_type'] === 'Nasi Liwet Gurih Teri' ? 'selected' : '' }}>Nasi Liwet Gurih Teri</option>
                  <option value="Nasi Kuning Rempah" {{ $item['rice_type'] === 'Nasi Kuning Rempah' ? 'selected' : '' }}>Nasi Kuning Rempah</option>
                  <option value="Nasi Merah Organik" {{ $item['rice_type'] === 'Nasi Merah Organik' ? 'selected' : '' }}>Nasi Merah Organik</option>
                  <option value="Tanpa Nasi" {{ $item['rice_type'] === 'Tanpa Nasi' ? 'selected' : '' }}>Tanpa Nasi (Hemat Rp 5.000)</option>
                </select>
              </form>

              <form action="{{ route('customer.cart.update', $key) }}" method="POST" class="space-y-1">
                @csrf
                @method('PATCH')
                <input type="hidden" name="rice_type" value="{{ $item['rice_type'] }}">
                <label class="block font-semibold text-stone-600 text-[11px]">Jumlah Porsi</label>
                <div class="flex items-center gap-2">
                  <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="w-full px-3 py-1.5 rounded-xl border border-brand-sand bg-brand-cream/40 text-xs outline-none font-bold text-center">
                  <button type="submit" class="px-3 py-1.5 bg-brand-beige hover:bg-brand-sand text-brand-coffee font-semibold rounded-xl text-xs transition">
                    Update
                  </button>
                </div>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      <!-- KANAN: Form Checkout & Pembayaran -->
      <div class="lg:col-span-5">
        <div class="bg-white rounded-3xl p-6 border border-brand-sand shadow-sm space-y-4 sticky top-24">
          <h4 class="font-serif text-lg font-bold text-brand-coffee border-b border-brand-sand/60 pb-3">Detail Pengiriman & Pembayaran</h4>
          
          <div class="space-y-2 text-xs text-stone-600">
            <div class="flex justify-between">
              <span>Total Jenis Menu:</span>
              <span class="font-bold">{{ count($cart) }} Menu</span>
            </div>
            <div class="flex justify-between text-sm font-bold text-brand-dark pt-2 border-t border-brand-sand/40">
              <span>Subtotal Harga Makanan:</span>
              <span class="font-serif text-brand-brown">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
          </div>

          <form action="{{ route('customer.checkout') }}" method="POST" enctype="multipart/form-data" id="cartCheckoutForm" onsubmit="handleCartCheckout(event)" class="space-y-3 pt-2 text-xs">
            @csrf
            
            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Nama Penerima <span class="text-rose-500">*</span></label>
              <input type="text" name="receiver_name" required value="{{ old('receiver_name', auth()->user()->name) }}" placeholder="Nama lengkap penerima..." class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none bg-brand-cream/30">
            </div>

            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Wilayah Pengiriman <span class="text-rose-500">*</span></label>
              <select name="region" required class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none bg-brand-cream/30">
                <option value="jabodetabek">Jabodetabek (Gratis Ongkir / Flat)</option>
                <option value="luar_jabodetabek">Luar Jabodetabek</option>
              </select>
            </div>

            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Alamat Pengiriman Lengkap <span class="text-rose-500">*</span></label>
              <textarea name="delivery_address" rows="2" required placeholder="Jalan, RT/RW, Patokan..." class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none bg-brand-cream/30">{{ old('delivery_address', optional(auth()->user()->customer)->address ?? '') }}</textarea>
            </div>

            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Jadwal Tanggal & Jam Kirim <span class="text-rose-500">*</span></label>
              <input type="datetime-local" name="schedule_date" required class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none bg-brand-cream/30">
            </div>

            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Metode Pembayaran <span class="text-rose-500">*</span></label>
              <select name="payment_method" required class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none bg-brand-cream/30">
                <option value="qris">QRIS Terpadu (Instant)</option>
                <option value="bca">Transfer Bank BCA</option>
                <option value="mandiri">Transfer Bank Mandiri</option>
              </select>
            </div>

            <div>
              <label class="block font-semibold text-brand-coffee mb-1">Upload Bukti Bayar / Resi <span class="text-rose-500">*</span></label>
              <input type="file" name="proof_image" id="cartProofInput" accept="image/*,application/pdf" required class="w-full px-2.5 py-1.5 rounded-xl border border-brand-sand bg-brand-cream/50 text-[11px]">
            </div>

            <button type="submit" id="btnCartSubmit" class="w-full py-3.5 bg-brand-brown hover:bg-brand-coffee text-white font-bold rounded-2xl shadow-md transition flex items-center justify-center gap-2 mt-4 cursor-pointer">
              <i class="fa-solid fa-bag-shopping"></i> Proses Pesanan & Bayar Sekarang
            </button>
          </form>
        </div>
      </div>

    </div>
  @else
    <!-- Tampilan Jika Keranjang Kosong -->
    <div class="bg-white p-12 text-center rounded-3xl border border-brand-sand space-y-3">
      <i class="fa-solid fa-cart-shopping text-4xl text-brand-sand"></i>
      <p class="font-serif text-lg font-bold text-brand-coffee">Keranjang Belanja Masih Kosong</p>
      <p class="text-xs text-stone-500 max-w-sm mx-auto">Yuk pilih berbagai menu katering nusantara favoritmu di katalog sekarang!</p>
      <div class="pt-2">
        <a href="{{ route('customer.catalog') }}" class="px-6 py-3 bg-brand-brown text-white text-xs font-bold rounded-xl shadow hover:bg-brand-coffee transition inline-block">
          <i class="fa-solid fa-arrow-left mr-1"></i> Eksplor Katalog Menu
        </a>
      </div>
    </div>
  @endif
</div>

<!-- MODAL POPUP SUKSES & KONFIRMASI WA (MENGGUNAKAN GAYA YANG SAMA) -->
<div id="modalCartSuccess" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-brand-sand my-auto space-y-4 text-center">
    
    <div class="flex justify-between items-center pb-3 border-b border-brand-sand/70">
      <div>
        <span class="text-[10px] font-bold text-brand-caramel uppercase tracking-wider">Keranjang Belanja</span>
        <h3 class="font-serif text-lg font-bold text-brand-coffee">Detail Pesanan</h3>
      </div>
      <span class="text-[11px] bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-bold">Berhasil</span>
    </div>

    <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-2xl animate-bounce">
      <i class="fa-solid fa-check"></i>
    </div>

    <div>
      <h4 class="font-serif text-lg font-bold text-brand-coffee">Pesanan Berhasil Terkirim!</h4>
      <p class="text-xs text-stone-500 mt-1">Nomor Pesanan: <strong class="font-mono text-brand-dark" id="successCartOrderNum">#RN-XXXXX</strong></p>
      <p class="text-[11px] text-stone-400 mt-0.5">Total Tagihan: <strong class="text-brand-brown" id="successCartTotal">Rp 0</strong></p>
    </div>

    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-[11px] text-stone-600 text-left space-y-1">
      <p class="font-bold text-emerald-800 flex items-center gap-1">
        <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i> Segera Konfirmasi ke WhatsApp Admin
      </p>
      <p>Klik tombol di bawah ini agar admin dapur segera memverifikasi bukti pembayaran Anda.</p>
    </div>

    <div class="space-y-2 pt-1">
      <a id="btnCartWA" href="#" target="_blank" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-2 transition">
        <i class="fa-brands fa-whatsapp text-base"></i> Hubungi Admin via WhatsApp
      </a>
      <a href="{{ route('customer.tracking') }}" class="w-full py-2.5 bg-brand-beige hover:bg-brand-sand text-brand-coffee font-semibold text-xs rounded-xl flex items-center justify-center gap-1 transition">
        <i class="fa-solid fa-clock-rotate-left"></i> Pantau di Riwayat Pesanan
      </a>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
  function handleCartCheckout(e) {
    e.preventDefault();

    const proofInput = document.getElementById('cartProofInput');
    if (!proofInput.files || proofInput.files.length === 0) {
      alert('Harap pilih file foto bukti transfer terlebih dahulu!');
      return;
    }

    const form = document.getElementById('cartCheckoutForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('btnCartSubmit');

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner animate-spin mr-1"></i> Memproses Pesanan...';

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
      // Tampilkan Modal Sukses
      document.getElementById('successCartOrderNum').innerText = '#' + data.order_number;
      document.getElementById('successCartTotal').innerText = 'Rp ' + data.total_amount;
      document.getElementById('modalCartSuccess').classList.remove('hidden');

      // Set Link WhatsApp Admin
      const waNumber = "62881024599661";
      const waText = encodeURIComponent(
        `Halo Admin Rasa Nyonya, saya sudah memesan katering via keranjang dan mengirim bukti transfer.\n\n` +
        `• No. Pesanan: #${data.order_number}\n` +
        `• Total: Rp ${data.total_amount}\n\n` +
        `Mohon segera dicek dan diverifikasi ya min. Terima kasih!`
      );
      document.getElementById('btnCartWA').href = `https://wa.me/${waNumber}?text=${waText}`;
    })
    .catch(err => {
      alert(err.message || 'Gagal mengirim pesanan. Silakan periksa kembali formulir Anda.');
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> Proses Pesanan & Bayar Sekarang';
    });
  }
</script>
@endpush