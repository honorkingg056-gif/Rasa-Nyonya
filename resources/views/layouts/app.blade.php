<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') - Rasa Nyonya Catering</title>

  <!-- SweetAlert2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Font Awesome & Google Fonts -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
  </style>
  @stack('styles')
</head>
<body class="bg-brand-cream text-brand-dark font-sans antialiased selection:bg-brand-caramel selection:text-white min-h-screen flex flex-col">

  @php
    $u = Auth::user();
    // Logika penentuan nama akurat berdasarkan role pengguna
    $displayName = match($u->role ?? '') {
      'admin'    => optional($u->admin)->name ?? $u->name ?? 'Admin Rasa Nyonya',
      'courier'  => optional($u->courier)->name ?? $u->name ?? 'Petugas Kurir',
      'customer' => optional($u->customer)->name ?? $u->name ?? 'Pelanggan',
      default    => $u->name ?? 'Pengguna'
    };
  @endphp

  <div class="flex-grow flex flex-col md:flex-row relative">
    
    <!-- MOBILE TOP BAR -->
    <div class="md:hidden fixed top-0 left-0 right-0 z-50 bg-brand-coffee text-brand-cream flex items-center justify-between px-4 py-3 shadow-lg border-b border-brand-dark/40">
      <!-- Hamburger Button -->
      <button onclick="toggleMobileSidebar()" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition" aria-label="Buka Menu">
        <i class="fa-solid fa-bars text-base"></i>
      </button>

      <!-- Brand -->
      <div class="flex items-center gap-2">
        <img src="{{ asset('assets/logo.jpg') }}" alt="Logo" class="w-7 h-7 rounded-full border border-brand-caramel object-cover shrink-0">
        <span class="font-serif font-bold text-sm text-white">Rasa Nyonya</span>
      </div>

      <!-- Logout Mobile -->
      <button onclick="handleLogout()" class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-500/80 hover:bg-rose-600 transition" aria-label="Logout">
        <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
      </button>
    </div>


    <!-- BACKDROP MOBILE SIDEBAR -->
    <div id="sidebarBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-30 hidden"></div>

    <!-- SIDEBAR KIRI -->
    <aside id="appSidebar" class="fixed md:sticky top-0 z-40 h-screen w-64 bg-brand-coffee text-brand-cream flex flex-col justify-between transition-transform duration-300 transform -translate-x-full md:translate-x-0 border-r border-brand-dark/30 shadow-xl">
      <div class="p-6 pt-[72px] md:pt-6 border-b border-brand-dark/40">
        <div class="flex items-center gap-3">
          <!-- Logo pada Sidebar Kiri -->
          <img 
            src="{{ asset('assets/logo.jpg') }}" 
            alt="Logo Rasa Nyonya" 
            class="w-11 h-11 rounded-full border-2 border-brand-caramel object-cover shadow-md shrink-0"
          />
          <div>
            <h2 class="font-serif font-bold text-lg leading-tight text-white">Rasa Nyonya</h2>
            <span class="text-[10px] tracking-wider uppercase font-bold px-2 py-0.5 rounded-full bg-brand-dark text-brand-sand inline-block mt-0.5">
              {{ $u->role ?? 'customer' }}
            </span>
          </div>
        </div>
      </div>

      <!-- Navigation Links -->
      <nav class="p-4 flex-1 overflow-y-auto space-y-1.5">
        @if(($u->role ?? '') === 'admin')
          <!-- MENU ADMIN -->
          <a href="{{ route('admin.dashboard') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-chart-line w-4 text-center"></i>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('admin.orders') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.orders') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-receipt w-4 text-center"></i>
            <span>Kelola Pesanan</span>
          </a>
          <a href="{{ route('admin.menus') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.menus') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-burger w-4 text-center"></i>
            <span>Kelola Menu</span>
          </a>
          <a href="{{ route('admin.couriers') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.couriers') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-motorcycle w-4 text-center"></i>
            <span>Kelola Kurir</span>
          </a>
          @if(Route::has('admin.customers'))
            <a href="{{ route('admin.customers') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.customers') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
              <i class="fa-solid fa-users w-4 text-center"></i>
              <span>Data Pelanggan</span>
            </a>
          @endif
          <div class="pt-2 border-t border-brand-dark/40 my-1"></div>
          <a href="{{ route('admin.reports') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.reports') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-file-invoice-dollar w-4 text-center"></i>
            <span>Laporan Keuangan</span>
          </a>

        @elseif(($u->role ?? '') === 'courier')
          <!-- MENU KURIR -->
          <a href="{{ route('courier.dashboard') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('courier.dashboard') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-gauge-high w-4 text-center"></i>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('courier.tasks') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('courier.tasks') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-motorcycle w-4 text-center"></i>
            <span class="flex-1">Tugas Pengantaran</span>
          </a>
          <a href="{{ route('courier.history') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('courier.history') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-clock-rotate-left w-4 text-center"></i>
            <span>Riwayat Pengantaran</span>
          </a>

        @else
          <!-- MENU CUSTOMER -->
          <a href="{{ route('customer.catalog') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('customer.catalog') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-utensils w-4 text-center"></i>
            <span>Katalog Menu</span>
          </a>

          <a href="{{ route('customer.cart') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('customer.cart') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
            <i class="fa-solid fa-cart-shopping w-4 text-center"></i>
            <span>Keranjang Saya</span>
            @php $cartCount = count(session()->get('cart', [])); @endphp
            @if($cartCount > 0)
              <span class="ml-auto px-2 py-0.5 bg-brand-brown text-white rounded-full text-[10px] font-bold">{{ $cartCount }}</span>
            @endif
          </a>

          @if(Route::has('customer.tracking'))
            <a href="{{ route('customer.tracking') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('customer.tracking') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
              <i class="fa-solid fa-truck-fast w-4 text-center"></i>
              <span>Live Tracking</span>
            </a>
          @endif

          @if(Route::has('customer.history'))
            <a href="{{ route('customer.history') }}" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('customer.history') ? 'bg-brand-caramel text-white shadow' : 'text-brand-sand hover:bg-white/10' }} transition">
              <i class="fa-solid fa-clock-rotate-left w-4 text-center"></i>
              <span>Riwayat Pesanan</span>
            </a>
          @endif
        @endif
      </nav>

      <!-- Profil & Pengaturan di Sidebar Bawah -->
      <div class="p-3.5 border-t border-brand-dark/40 bg-brand-dark/25">
        <div onclick="openProfileModal()" class="flex items-center gap-3 p-2 rounded-2xl hover:bg-white/5 cursor-pointer group transition" title="Buka Pengaturan Akun">
          <div class="w-9 h-9 rounded-xl bg-brand-caramel/25 text-brand-sand flex items-center justify-center font-bold text-xs shrink-0 group-hover:bg-brand-caramel group-hover:text-white transition shadow-sm">
            <i class="fa-solid fa-gear text-sm"></i>
          </div>
          <div class="overflow-hidden flex-1">
            <p class="text-xs font-bold text-white truncate group-hover:text-brand-sand transition">
              {{ $displayName }}
            </p>
            <p class="text-[11px] text-brand-sand/70 flex items-center gap-1 mt-0.5">
              <span>Pengaturan</span>
              <i class="fa-solid fa-angle-right text-[9px] opacity-60 group-hover:translate-x-0.5 transition-transform"></i>
            </p>
          </div>
        </div>
      </div>
    </aside>

    <!-- MAIN APP CONTENT AREA -->
    <main class="flex-1 flex flex-col min-w-0 bg-brand-cream/60 pt-[52px] md:pt-0">
      
      <!-- SUB-HEADER DESKTOP -->
      <header class="bg-white/80 backdrop-blur-md border-b border-brand-sand/60 px-6 py-3.5 hidden md:flex items-center justify-between sticky top-0 z-20 shadow-xs print:hidden">
        <div>
          <span class="text-xs font-semibold text-brand-caramel">@yield('subtitle', 'Portal Layanan Terpadu')</span>
          <h2 class="font-serif text-lg font-bold text-brand-coffee">@yield('page_title', 'Rasa Nyonya Catering')</h2>
        </div>

        <div class="flex items-center gap-3.5">
          <!-- Identitas Akun -->
          <div class="flex items-center gap-2.5 cursor-pointer group" onclick="openProfileModal()">
            <div class="text-right">
              <span class="block text-xs font-bold text-brand-dark group-hover:text-brand-caramel transition">
                {{ $displayName }}
              </span>
              <span class="block text-[10px] text-stone-400 uppercase font-semibold tracking-wider">
                {{ $u->role ?? 'User' }}
              </span>
            </div>
            <div class="w-9 h-9 rounded-xl bg-brand-beige border border-brand-sand/80 flex items-center justify-center text-brand-coffee group-hover:bg-brand-sand/70 transition shadow-xs">
              <i class="fa-regular fa-user text-xs"></i>
            </div>
          </div>

          <!-- Divider -->
          <div class="h-6 w-px bg-brand-sand/70"></div>

          <!-- Tombol Logout Menarik -->
          <button 
            type="button" 
            onclick="handleLogout()" 
            class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-700 text-xs font-bold flex items-center gap-2 border border-rose-200/70 shadow-xs transition transform hover:scale-[1.02]"
            title="Keluar dari akun"
          >
            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
            <span>Logout</span>
          </button>
        </div>
      </header>

      <!-- CONTENT PANELS CONTAINER -->
      <div class="p-4 sm:p-6 lg:p-8 flex-1 space-y-6">
        @if(session('success'))
          <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-xs flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-circle-check text-base"></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if($errors->any())
          <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-2xl text-xs flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-circle-exclamation text-base"></i>
            <span>{{ $errors->first() }}</span>
          </div>
        @endif

        @yield('content')
      </div>

      <footer class="bg-white/60 border-t border-brand-sand/50 py-4 px-6 text-center text-xs text-stone-500">
        &copy; 2026 Rasa Nyonya Catering. All rights reserved.
      </footer>
    </main>
  </div>

  <!-- Form Hidden Logout untuk Trigger SweetAlert -->
  <form id="globalLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
  </form>

  <!-- MODAL PROFILE USER -->
  <div id="modalProfile" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-brand-sand my-8">
      <button type="button" onclick="closeProfileModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-700">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>

      <!-- Banner Header -->
      <div class="flex items-center gap-4 pb-5 border-b border-brand-sand">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-coffee to-brand-caramel text-white flex items-center justify-center text-2xl font-bold shadow-md">
          <i class="fa-solid fa-user-gear"></i>
        </div>
        <div>
          <span class="text-[10px] tracking-wider uppercase font-bold px-2.5 py-0.5 rounded-full bg-brand-beige text-brand-coffee">
            {{ $u->role ?? 'User' }}
          </span>
          <h3 class="font-serif text-xl font-bold text-brand-coffee mt-1">
            {{ $displayName }}
          </h3>
          <p class="text-xs text-stone-400">Pengaturan data diri dan keamanan akun Anda</p>
        </div>
      </div>

      <!-- Tab Buttons -->
      <div class="flex border-b border-brand-sand/70 mt-5 mb-5">
        <button type="button" id="tabBtnProfileData" onclick="switchProfileTab('data')" class="flex-1 pb-3 text-xs font-bold border-b-2 border-brand-brown text-brand-coffee flex items-center justify-center gap-2">
          <i class="fa-regular fa-address-card"></i>
          <span>Data Diri</span>
        </button>
        <button type="button" id="tabBtnProfilePassword" onclick="switchProfileTab('password')" class="flex-1 pb-3 text-xs font-semibold border-b-2 border-transparent text-stone-400 hover:text-stone-600 flex items-center justify-center gap-2">
          <i class="fa-solid fa-key"></i>
          <span>Ganti Kata Sandi</span>
        </button>
      </div>

      <!-- TAB 1: FORM EDIT DATA DIRI -->
      <form id="formEditProfile" action="{{ Route::has('profile.update') ? route('profile.update') : '#' }}" method="POST" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Nama Lengkap</label>
          <input type="text" name="name" required value="{{ $displayName }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-brand-coffee mb-1">Email Akun</label>
            <input type="email" name="email" required value="{{ $u->email ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
          </div>
          <div>
            <label class="block font-semibold text-brand-coffee mb-1">Nomor WhatsApp</label>
            <input type="text" name="phone" value="{{ optional($u->customer)->phone ?? optional($u->courier)->phone ?? $u->phone ?? '' }}" placeholder="0812..." class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
          </div>
        </div>

        @if(($u->role ?? '') === 'courier')
          <div>
            <label class="block font-semibold text-brand-coffee mb-1">Kendaraan & Plat Nomor</label>
            <input type="text" name="vehicle" value="{{ optional($u->courier)->vehicle ?? '' }}" placeholder="Contoh: Honda Vario 160 (B 4567 KLA)" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
          </div>
        @endif

        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Alamat Domisili</label>
          <textarea name="address" rows="2" placeholder="Nama jalan, nomor rumah, kelurahan, kota..." class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">{{ optional($u->customer)->address ?? optional($u->courier)->pool_address ?? $u->address ?? '' }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2">
          <button type="button" onclick="closeProfileModal()" class="px-4 py-2.5 rounded-xl border border-brand-sand font-semibold text-brand-coffee hover:bg-brand-beige transition">Batal</button>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-brown hover:bg-brand-coffee text-white font-bold shadow transition flex items-center gap-1.5">
            <i class="fa-solid fa-floppy-disk text-xs"></i>
            <span>Simpan Perubahan</span>
          </button>
        </div>
      </form>

      <!-- TAB 2: FORM GANTI KATA SANDI -->
      <form id="formChangePassword" action="{{ Route::has('profile.password') ? route('profile.password') : '#' }}" method="POST" class="space-y-4 text-xs hidden">
        @csrf
        @method('PUT')

        <div class="p-3 bg-brand-beige/50 rounded-2xl border border-brand-sand text-[11px] text-stone-600 flex items-start gap-2">
          <i class="fa-solid fa-shield-halved text-brand-caramel text-sm mt-0.5"></i>
          <span>Gunakan minimal 6 karakter kombinasi demi menjaga keamanan akun Anda.</span>
        </div>

        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Kata Sandi Saat Ini</label>
          <input type="password" name="current_password" required placeholder="Masukkan kata sandi lama Anda" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none">
        </div>

        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Kata Sandi Baru</label>
          <input type="password" name="password" minlength="6" required placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none">
        </div>

        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Konfirmasi Kata Sandi Baru</label>
          <input type="password" name="password_confirmation" minlength="6" required placeholder="Ulangi kata sandi baru" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none">
        </div>

        <div class="pt-2 flex justify-end gap-2">
          <button type="button" onclick="closeProfileModal()" class="px-4 py-2.5 rounded-xl border border-brand-sand font-semibold text-brand-coffee hover:bg-brand-beige transition">Batal</button>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-brown hover:bg-brand-coffee text-white font-bold shadow transition flex items-center gap-1.5">
            <i class="fa-solid fa-lock text-xs"></i>
            <span>Perbarui Sandi</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function toggleMobileSidebar() {
      const sidebar = document.getElementById('appSidebar');
      const backdrop = document.getElementById('sidebarBackdrop');
      const isHidden = sidebar.classList.contains('-translate-x-full');
      if (isHidden) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      }
    }

    function openProfileModal() {
      switchProfileTab('data');
      document.getElementById('modalProfile').classList.remove('hidden');
    }

    function closeProfileModal() {
      document.getElementById('modalProfile').classList.add('hidden');
    }

    function switchProfileTab(tab) {
      const btnData = document.getElementById('tabBtnProfileData');
      const btnPass = document.getElementById('tabBtnProfilePassword');
      const formData = document.getElementById('formEditProfile');
      const formPass = document.getElementById('formChangePassword');

      if (tab === 'data') {
        btnData.className = "flex-1 pb-3 text-xs font-bold border-b-2 border-brand-brown text-brand-coffee flex items-center justify-center gap-2";
        btnPass.className = "flex-1 pb-3 text-xs font-semibold border-b-2 border-transparent text-stone-400 hover:text-stone-600 flex items-center justify-center gap-2";
        formData.classList.remove('hidden');
        formPass.classList.add('hidden');
      } else {
        btnPass.className = "flex-1 pb-3 text-xs font-bold border-b-2 border-brand-brown text-brand-coffee flex items-center justify-center gap-2";
        btnData.className = "flex-1 pb-3 text-xs font-semibold border-b-2 border-transparent text-stone-400 hover:text-stone-600 flex items-center justify-center gap-2";
        formPass.classList.remove('hidden');
        formData.classList.add('hidden');
      }
    }

    function handleLogout() {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          title: 'Keluar dari Akun?',
          html: '<span class="text-stone-500 text-xs">Sesi login Anda akan berakhir. Anda harus login kembali untuk mengakses panel ini.</span>',
          icon: 'question',
          width: '340px',
          padding: '1.25rem',
          showCancelButton: true,
          confirmButtonColor: '#e11d48',
          cancelButtonColor: '#78716c',
          confirmButtonText: '<i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> Ya, Keluar',
          cancelButtonText: 'Batal',
          reverseButtons: true,
          customClass: {
            popup: 'rounded-2xl border border-brand-sand shadow-xl',
            icon: 'scale-75 my-1 text-rose-500',
            title: 'text-base font-bold text-stone-800 pt-1',
            htmlContainer: 'text-xs text-stone-600 my-2',
            confirmButton: 'px-3 py-1.5 rounded-lg font-bold text-xs',
            cancelButton: 'px-3 py-1.5 rounded-lg font-semibold text-xs'
          }
        }).then((result) => {
          if (result.isConfirmed) {
            document.getElementById('globalLogoutForm').submit();
          }
        });
      } else {
        if (confirm('Apakah Anda yakin ingin keluar dari akun?')) {
          document.getElementById('globalLogoutForm').submit();
        }
      }
    }
  </script>

  @stack('scripts')

  <!-- TOMBOL WHATSAPP MELAYANG (KHUSUS CUSTOMER) -->
  @if(($u->role ?? '') === 'customer')
    <a href="https://wa.me/62881024599661?text=Halo%20Admin%20Rasa%20Nyonya,%20saya%20ingin%20bertanya%20seputar%20layanan%20katering..." 
       target="_blank" 
       rel="noopener noreferrer"
       class="fixed bottom-6 right-6 z-40 bg-emerald-500 hover:bg-emerald-600 text-white p-3.5 sm:px-4 sm:py-3 rounded-full shadow-2xl flex items-center gap-2.5 transition-all transform hover:scale-105 group border-2 border-white">
      <i class="fa-brands fa-whatsapp text-2xl"></i>
      <span class="hidden sm:inline text-xs font-bold tracking-wide">Chat Admin</span>
    </a>
  @endif

</body>
</html>