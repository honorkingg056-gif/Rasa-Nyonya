<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rasa Nyonya - Katering Autentik & Higienis</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              cream: '#FDFBF7',
              beige: '#F4ECE1',
              sand: '#E6D7C3',
              caramel: '#C18C5D',
              brown: '#8B4513',
              coffee: '#532E1C',
              dark: '#2A1810',
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            serif: ['"Playfair Display"', 'serif'],
          }
        }
      }
    }
  </script>
  <style>
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: #F4ECE1; }
    ::-webkit-scrollbar-thumb { background: #C18C5D; border-radius: 9999px; }
    .hero-pattern {
      background-color: #FDFBF7;
      background-image: radial-gradient(#C18C5D 0.75px, transparent 0.75px), radial-gradient(#C18C5D 0.75px, #FDFBF7 0.75px);
      background-size: 30px 30px;
      background-position: 0 0, 15px 15px;
    }
  </style>
</head>
<body class="bg-brand-cream text-brand-dark font-sans antialiased selection:bg-brand-caramel selection:text-white min-h-screen flex flex-col">

  <!-- ================= LANDING PAGE NAVBAR ================= -->
  <header class="bg-brand-cream/95 backdrop-blur-md border-b border-brand-sand/70 transition-all sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <!-- Logo Gambar Asli -->
      <a href="#beranda" class="flex items-center gap-3 group">
        <div class="w-12 h-12 rounded-full border-2 border-brand-caramel shadow-md overflow-hidden bg-brand-beige flex items-center justify-center group-hover:scale-105 transition-transform shrink-0">
          <img src="{{ asset('assets/logo.jpg') }}" alt="Logo Rasa Nyonya" class="w-full h-full object-cover">
        </div>
        <div>
          <span class="font-serif text-2xl font-bold tracking-tight text-brand-coffee block leading-tight">Rasa Nyonya</span>
          <span class="text-[10px] tracking-widest uppercase text-brand-caramel font-bold">Catering Nusantara</span>
        </div>
      </a>

      <!-- Guest Navigation Links -->
      <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-brand-coffee">
        <a href="#beranda" class="hover:text-brand-caramel transition">Beranda</a>
        <a href="#tentang" class="hover:text-brand-caramel transition">Tentang Kami</a>
        <a href="#menu-unggulan" class="hover:text-brand-caramel transition">Menu Unggulan</a>
        <a href="#layanan" class="hover:text-brand-caramel transition">Ketentuan Ongkir</a>
        <a href="#kontak-info" class="hover:text-brand-caramel transition">Hubungi Kami</a>
      </nav>

      <!-- Auth Buttons -->
      <div class="flex items-center gap-2">
        <a href="{{ route('login') }}" class="px-4 py-2 text-xs sm:text-sm font-semibold text-brand-coffee hover:text-brand-caramel rounded-xl border border-brand-sand hover:border-brand-caramel transition">
          Login
        </a>
        <a href="{{ route('register') }}" class="px-4 sm:px-5 py-2 text-xs sm:text-sm font-semibold text-white bg-brand-brown hover:bg-brand-coffee shadow-sm rounded-xl transition">
          Registrasi 
        </a>
      </div>
    </div>
  </header>

  <!-- ================= MAIN LANDING CONTENT ================= -->
  <div class="flex-grow space-y-20 pb-16">
    <!-- Hero Section -->
    <section id="beranda" class="relative pt-10 pb-16 md:pt-16 md:pb-24 overflow-hidden hero-pattern">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-beige border border-brand-sand text-brand-coffee text-xs font-semibold uppercase tracking-wider">
              <i class="fa-solid fa-mortar-pestle text-brand-caramel"></i> Rempah Otentik Warisan Tradisi
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl text-brand-dark font-extrabold leading-[1.15]">
              Cita Rasa Nusantara Hangat untuk Setiap Santap & Acara.
            </h1>
            <p class="text-stone-600 text-base sm:text-lg max-w-xl mx-auto lg:mx-0 leading-relaxed font-normal">
              Dari catering makan siang kantor harian hingga nasi box acara keluarga. Nikmati kebebasan memilih aneka variasi nasi gurih atau opsi hemat tanpa nasi dengan promo bebas ongkir se-Jabodetabek!
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
              <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 bg-brand-brown hover:bg-brand-coffee text-white font-semibold rounded-2xl shadow-lg shadow-brand-brown/20 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                <span>Pesan Catering Sekarang</span>
                <i class="fa-solid fa-arrow-right text-sm"></i>
              </a>
              <a href="#menu-unggulan" class="w-full sm:w-auto px-7 py-4 bg-white hover:bg-brand-beige text-brand-coffee font-semibold rounded-2xl border border-brand-sand transition text-center">
                Eksplor Menu
              </a>
            </div>
            <!-- Trust Badges -->
            <div class="pt-6 grid grid-cols-3 gap-4 border-t border-brand-sand/60 max-w-md mx-auto lg:mx-0 text-left">
              <div>
                <p class="font-serif text-2xl font-bold text-brand-coffee">Jabodetabek</p>
                <p class="text-xs text-emerald-700 font-semibold">Gratis Ongkir*</p>
              </div>
              <div>
                <p class="font-serif text-2xl font-bold text-brand-coffee">Hemat 5Rb</p>
                <p class="text-xs text-stone-500 font-medium">Opsi Tanpa Nasi</p>
              </div>
              <div>
                <p class="font-serif text-2xl font-bold text-brand-coffee">100%</p>
                <p class="text-xs text-stone-500 font-medium">Bahan Alami Halal</p>
              </div>
            </div>
          </div>

          <!-- Hero Image Banner -->
          <div class="lg:col-span-5 relative">
            <div class="relative mx-auto max-w-md rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
              <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80" 
                   alt="Nasi Box Catering Rasa Nyonya" 
                   class="w-full h-[460px] object-cover hover:scale-105 transition duration-700 ease-out"
                   onerror="this.src='https://placehold.co/600x700/8B4513/FFFFFF?text=Catering+Rasa+Nyonya'">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
              <div class="absolute bottom-6 left-6 right-6 p-4 rounded-2xl bg-white/95 backdrop-blur-md shadow-lg border border-brand-sand">
                <div class="flex items-center justify-between">
                  <div>
                    <span class="text-[10px] text-brand-caramel font-bold uppercase tracking-wider">Favorit Acara</span>
                    <p class="font-serif font-bold text-brand-coffee text-sm">Nasi Box Ayam Bakar Madu</p>
                  </div>
                  <span class="text-xs font-bold text-brand-brown bg-brand-beige px-3 py-1 rounded-xl">Rp 32.000</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Tentang Kami -->
    <section id="tentang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded-3xl p-8 sm:p-12 border border-brand-sand/70 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <div class="space-y-4">
          <span class="text-xs font-bold uppercase tracking-wider text-brand-caramel">Kisah Rasa Nyonya</span>
          <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark">Resep Asli Warisan Nusantara, Standar Higienis Modern</h2>
          <p class="text-stone-600 leading-relaxed text-sm sm:text-base">
            Berawal dari dapur rumahan di tahun 2012, <strong>Rasa Nyonya</strong> selalu menjaga integritas rasa masakan nusantara dengan bumbu ulek rempah murni tanpa penyedap berlebih.
          </p>
          <p class="text-stone-600 leading-relaxed text-sm sm:text-base">
            Kami menghadirkan fleksibilitas bagi pelanggan: Anda bisa menyesuaikan jenis karbohidrat (nasi liwet, nasi kuning, nasi merah sehat) ataupun memilih <em>tanpa nasi</em> untuk potongan hemat Rp 5.000/porsi.
          </p>
          <div class="grid grid-cols-2 gap-3 pt-2 text-xs text-stone-700 font-medium">
            <div class="flex items-center gap-2.5"><i class="fa-solid fa-leaf text-brand-caramel"></i> Bahan Segar Halal</div>
            <div class="flex items-center gap-2.5"><i class="fa-solid fa-box text-brand-caramel"></i> Kemasan Food-Grade</div>
            <div class="flex items-center gap-2.5"><i class="fa-solid fa-motorcycle text-brand-caramel"></i> Kurir Internal Terlatih</div>
            <div class="flex items-center gap-2.5"><i class="fa-solid fa-truck text-brand-caramel"></i> Free Ongkir Jabodetabek</div>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=500&q=80" alt="Dapur higienis" class="rounded-2xl shadow-md h-52 w-full object-cover">
          <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=500&q=80" alt="Masakan disajikan" class="rounded-2xl shadow-md h-52 w-full object-cover mt-6">
        </div>
      </div>
    </section>

    <!-- Section: Preview Menu Unggulan -->
    <section id="menu-unggulan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-brand-caramel">Menu Spesial</span>
          <h2 class="font-serif text-3xl font-bold text-brand-dark">Pilihan Hidangan Terbaik</h2>
          <p class="text-xs text-stone-500 mt-1">Dapat disesuaikan: Pilihan Nasi Liwet / Kuning / Merah atau Tanpa Nasi (Hemat Rp 5.000)</p>
        </div>
      </div>

      <!-- Grid Menu Unggulan (Data dari Database atau Fallback) -->
      @php
        $menus = class_exists(\App\Models\Menu::class) ? \App\Models\Menu::where('is_active', true)->take(6)->get() : collect();
        
        if ($menus->isEmpty()) {
            $menus = [
                (object)[
                    'name' => 'Paket Harian Nasi Liwet Ayam Suwir Rempah',
                    'category' => 'harian',
                    'price' => 28000,
                    'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Ayam suwir gurih pedas manis, tahu tempe bacem, telur pindang kecap, sayur lalapan dan sambal korek.'
                ],
                (object)[
                    'name' => 'Catering Harian Rendang Sapi Padang & Daun Singkong',
                    'category' => 'harian',
                    'price' => 35000,
                    'image' => 'https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Rendang daging sapi santan kental gurih, gulai kapau nangka muda, tumis daun singkong dan sambal hijau.'
                ],
                (object)[
                    'name' => 'Nasi Box Acara Ayam Bakar Madu Nyonya',
                    'category' => 'box',
                    'price' => 32000,
                    'image' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Ayam bakar kecap madu empuk meresap, urap sayur kelapa sangrai, perkedel kentang & kerupuk udang.'
                ],
                (object)[
                    'name' => 'Nasi Box Premium Empal Gentong & Balado Telur',
                    'category' => 'box',
                    'price' => 42000,
                    'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Empal daging serundeng wangi, sambal goreng ati krecek, balado telur bulat, lalapan segar & puding buah.'
                ],
                (object)[
                    'name' => 'Catering Harian Ikan Nila Bakar Jimbaran',
                    'category' => 'harian',
                    'price' => 30000,
                    'image' => 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Ikan nila fresh bakar rempah bali, kangkung plecing lombok, kacang goreng renyah dan sambal matah harum sereh.'
                ],
                (object)[
                    'name' => 'Nasi Box Syukuran Tumpeng Mini Nusantara',
                    'category' => 'box',
                    'price' => 45000,
                    'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Nasi tumpeng mini komplit, ayam lengkuas renyah, orek tempe manis, telur rawis, serundeng & acar kuning.'
                ]
            ];
        }
      @endphp

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($menus as $menu)
          @php
            $rawImage = $menu->image ?? null;
            $menuImageUrl = null;

            if (!empty($rawImage) && str_starts_with($rawImage, 'data:')) {
                $menuImageUrl = $rawImage;
            } elseif (!empty($rawImage) && filter_var($rawImage, FILTER_VALIDATE_URL)) {
                $menuImageUrl = $rawImage;
            } elseif (!empty($rawImage)) {
                $imagePath = ltrim(str_replace(['public/', 'storage/app/public/'], '', str_replace('\\', '/', trim($rawImage))), '/');
                $menuImageUrl = str_starts_with($imagePath, 'storage/') ? asset($imagePath) : asset('storage/' . $imagePath);
            } else {
                $menuImageUrl = 'https://placehold.co/600x400/8B4513/FFFFFF?text=Menu+Rasa+Nyonya';
            }
          @endphp

          <div class="bg-white rounded-3xl overflow-hidden border border-brand-sand/80 shadow-sm hover:shadow-xl transition group flex flex-col">
            <div class="relative h-48 overflow-hidden bg-brand-cream">
              <img src="{{ $menuImageUrl }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/400x300/8B4513/FFFFFF?text=Menu+Rasa+Nyonya'">
              <span class="absolute top-3 right-3 px-3 py-1 bg-white/90 backdrop-blur-md rounded-full text-[10px] font-bold text-brand-coffee">
                {{ $menu->category === 'harian' ? 'Catering Harian' : 'Nasi Box Acara' }}
              </span>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
              <div>
                <h3 class="font-serif font-bold text-base text-brand-dark group-hover:text-brand-brown transition">{{ $menu->name }}</h3>
                <p class="text-xs text-stone-500 mt-1 leading-relaxed line-clamp-2">{{ $menu->description }}</p>
              </div>
              <div class="pt-2 border-t border-brand-sand/40 flex items-center justify-between">
                <div>
                  <span class="text-[10px] text-stone-400 block font-medium">Mulai dari</span>
                  <span class="font-serif text-lg font-bold text-brand-brown">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('login') }}" class="px-4 py-2 bg-brand-beige hover:bg-brand-brown hover:text-white text-brand-coffee text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                  <span>Pesan</span>
                  <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- Section: Ketentuan Ongkir & Transparansi Jarak -->
    <section id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-brand-beige/70 border border-brand-sand rounded-3xl p-8 sm:p-10 space-y-6">
        <div class="text-center max-w-2xl mx-auto">
          <span class="text-xs font-bold uppercase tracking-wider text-brand-caramel">Transparansi Pengiriman</span>
          <h2 class="font-serif text-2xl sm:text-3xl font-bold text-brand-coffee mt-1">Ketentuan Ongkos Kirim Rasa Nyonya</h2>
          <p class="text-xs sm:text-sm text-stone-600 mt-2">Dapatkan efisiensi biaya katering dengan armada kurir terpadu kami.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
          <div class="bg-white p-6 rounded-2xl border border-brand-sand shadow-sm space-y-2">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-lg mb-2">
              <i class="fa-solid fa-gift"></i>
            </div>
            <h3 class="font-bold text-brand-coffee text-sm">Wilayah Jabodetabek</h3>
            <p class="text-xs text-stone-600 leading-relaxed">
              <strong>GRATIS ONGKIR (Rp 0)</strong> untuk seluruh pengiriman wilayah Jakarta, Bogor, Depok, Tangerang, dan Bekasi (sampai dengan 20 porsi).
            </p>
          </div>
          <div class="bg-white p-6 rounded-2xl border border-brand-sand shadow-sm space-y-2">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-lg mb-2">
              <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <h3 class="font-bold text-brand-coffee text-sm">Pesanan > 20 Porsi</h3>
            <p class="text-xs text-stone-600 leading-relaxed">
              Pesanan di atas 20 box memerlukan wadah thermal khusus & kendaraan bervolume besar, dikenakan flat handling ongkir <strong>Rp 10.000</strong>.
            </p>
          </div>
          <div class="bg-white p-6 rounded-2xl border border-brand-sand shadow-sm space-y-2">
            <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-800 flex items-center justify-center font-bold text-lg mb-2">
              <i class="fa-solid fa-route"></i>
            </div>
            <h3 class="font-bold text-brand-coffee text-sm">Luar Jabodetabek</h3>
            <p class="text-xs text-stone-600 leading-relaxed">
              Ongkos kirim disesuaikan secara transparan berdasarkan estimasi jarak km (Rp 15.000 / 10 km) untuk menjamin makanan tiba tetap fresh.
            </p>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- ================= FOOTER ================= -->
  <footer class="bg-brand-dark text-brand-sand border-t border-brand-coffee">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
        <!-- Brand Info dengan Logo -->
        <div class="md:col-span-5 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-full border-2 border-brand-caramel shadow-md overflow-hidden bg-brand-beige flex items-center justify-center shrink-0">
              <img src="{{ asset('assets/logo.jpg') }}" alt="Logo Rasa Nyonya" class="w-full h-full object-cover">
            </div>
            <span class="font-serif text-2xl font-bold text-white tracking-wide">Rasa Nyonya Catering</span>
          </div>
          <p class="text-xs text-stone-300 leading-relaxed max-w-sm">
            Menghadirkan kehangatan masakan rumahan autentik nusantara untuk catering harian keluarga, konsumsi kantor, hingga hajatan akbar dengan bahan 100% alami dan higienis.
          </p>
        </div>

        <!-- Hubungi Kami -->
        <div class="md:col-span-4 space-y-3" id="kontak-info">
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-2">Kontak Kami</h4>
          <div class="space-y-2.5 text-xs text-stone-300">
            <div class="flex items-start gap-3">
              <i class="fa-solid fa-location-dot text-brand-caramel mt-0.5 text-sm"></i>
              <span>Jl. Melati Wangi No. 28, Menteng, Jakarta Pusat 10340</span>
            </div>
            <div class="flex items-center gap-3">
              <i class="fa-brands fa-whatsapp text-emerald-400 text-sm"></i>
              <span>+62 881024599661 (Customer Service 08:00 - 20:00)</span>
            </div>
            <div class="flex items-center gap-3">
              <i class="fa-regular fa-envelope text-brand-sand text-sm"></i>
              <span>halo@rasanyonya.id / order@rasanyonya.id</span>
            </div>
          </div>
        </div>

        <!-- Pembayaran -->
        <div class="md:col-span-3 space-y-3">
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-2">Metode Pembayaran</h4>
          <p class="text-xs text-stone-400 leading-relaxed">
            Menerima pembayaran resmi melalui QRIS Terpadu, BCA, Bank Mandiri, dan Dompet Digital.
          </p>
          <div class="flex items-center gap-2 text-2xl text-brand-sand/70 pt-1">
            <i class="fa-solid fa-qrcode" title="QRIS"></i>
            <i class="fa-solid fa-building-columns" title="Bank Transfer"></i>
            <i class="fa-solid fa-wallet" title="E-Wallet"></i>
            <i class="fa-solid fa-shield-halved text-emerald-400" title="Verifikasi Aman"></i>
          </div>
        </div>
      </div>

      <div class="mt-12 pt-6 border-t border-white/10 text-center text-xs text-stone-400">
        &copy; 2026 Rasa Nyonya Catering. All rights reserved.
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp Action -->
  <aside aria-label="WhatsApp CS" class="fixed bottom-6 right-6 z-40 flex items-center group">
    <a href="https://wa.me/62881024599661?text=Halo%20Admin%20Rasa%20Nyonya,%20saya%20ingin%20konsultasi%20menu%20dan%20pemesanan%20katering..." 
       target="_blank" 
       rel="noopener noreferrer" 
       class="hidden sm:flex items-center gap-2 bg-white text-stone-800 text-xs font-semibold py-2 px-3.5 rounded-full shadow-lg border border-brand-sand mr-3 opacity-90 group-hover:opacity-100 transition-all">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      <span>Chat Admin</span>
    </a>
    <a href="https://wa.me/62881024599661?text=Halo%20Admin%20Rasa%20Nyonya,%20saya%20ingin%20konsultasi%20menu%20dan%20pemesanan%20katering..." 
       target="_blank" 
       rel="noopener noreferrer" 
       title="Chat WhatsApp Admin Rasa Nyonya"
       class="relative w-14 h-14 bg-[#25D366] hover:bg-[#20ba59] text-white rounded-full flex items-center justify-center shadow-2xl hover:scale-110 active:scale-95 transition-all">
      <span class="absolute inline-flex h-full w-full rounded-full bg-[#25D366] opacity-40 animate-ping"></span>
      <i class="fa-brands fa-whatsapp text-3xl relative z-10"></i>
    </a>
  </aside>

</body>
</html>