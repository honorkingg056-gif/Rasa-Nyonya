<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Portal - Rasa Nyonya Catering</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
          }
        }
      }
    }
  </script>
</head>
<body class="bg-brand-cream text-brand-dark min-h-screen flex items-center justify-center p-4">

  <div class="bg-white rounded-3xl max-w-md w-full p-8 shadow-2xl border border-brand-sand relative">
    <!-- Header Logo Besar di Tengah -->
    <div class="text-center mb-6 flex flex-col items-center">
      <div class="w-24 h-24 rounded-full border-4 border-brand-caramel shadow-lg overflow-hidden mb-3 bg-brand-beige flex items-center justify-center">
        <img 
          src="{{ asset('assets/logo.jpg') }}" 
          alt="Logo Rasa Nyonya" 
          class="w-full h-full object-cover"
        >
      </div>
      <h2 class="font-serif text-2xl font-bold text-brand-coffee">Rasa Nyonya</h2>
      <p class="text-xs text-stone-500 mt-1">Silakan masuk ke akun kerja atau akun pesanan Anda</p>
    </div>

    @if ($errors->any())
      <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl">
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('error'))
      <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl">
        {{ session('error') }}
      </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-xs">
      @csrf
      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Email / Nomor WhatsApp</label>
        <input type="text" name="email" value="{{ old('email') }}" required autofocus
               placeholder="admin@rasanyonya.id atau 0812..." 
               class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none">
      </div>

      <!-- Input Password dengan Tombol Mata -->
      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Kata Sandi</label>
        <div class="relative">
          <input type="password" name="password" id="password" required placeholder="••••••••" 
                 class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none">
          <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-brand-coffee focus:outline-none">
            <i id="eyeIcon" class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="flex items-center justify-between text-[11px]">
        <label class="flex items-center gap-1.5 cursor-pointer text-stone-600">
          <input type="checkbox" name="remember" class="accent-brand-brown rounded">
          <span>Ingat Saya</span>
        </label>
      </div>

      <button type="submit" class="w-full py-3 bg-brand-brown hover:bg-brand-coffee text-white font-bold rounded-xl shadow transition">
        Masuk
      </button>
    </form>

    <div class="mt-6 text-center border-t border-brand-sand/50 pt-4">
      <a href="{{ route('home') }}" class="text-xs text-brand-caramel hover:underline">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Beranda
      </a>
    </div>
  </div>

  <!-- Script untuk Toggle Lihat/Sembunyikan Password -->
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
      }
    }
  </script>

</body>
</html>