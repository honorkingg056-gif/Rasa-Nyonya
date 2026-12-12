<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Pelanggan - Rasa Nyonya Catering</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: { cream: '#FDFBF7', beige: '#F4ECE1', sand: '#E6D7C3', caramel: '#C18C5D', brown: '#8B4513', coffee: '#532E1C', dark: '#2A1810' }
          },
          fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], serif: ['"Playfair Display"', 'serif'] }
        }
      }
    }
  </script>
</head>
<body class="bg-brand-cream text-brand-dark font-sans antialiased min-h-screen flex items-center justify-center p-4">

  <div class="max-w-md w-full bg-white rounded-3xl p-8 shadow-xl border border-brand-sand space-y-6">
    <!-- Header Logo Besar di Tengah -->
    <div class="text-center space-y-2 flex flex-col items-center">
      <div class="w-20 h-20 rounded-full border-4 border-brand-caramel shadow-lg overflow-hidden mb-1 bg-brand-beige flex items-center justify-center">
        <img 
          src="{{ asset('assets/logo.jpg') }}" 
          alt="Logo Rasa Nyonya" 
          class="w-full h-full object-cover"
        >
      </div>
      <h2 class="font-serif text-2xl font-bold text-brand-coffee">Buat Akun Pelanggan</h2>
      <p class="text-xs text-stone-500">Daftar untuk mulai memesan katering nusantara</p>
    </div>

    @if($errors->any())
      <div class="p-3 bg-rose-100 border border-rose-300 text-rose-800 rounded-xl text-xs flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" class="space-y-4 text-xs">
      @csrf

      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Nama Lengkap</label>
        <input type="text" name="name" required placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
      </div>

      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Alamat Email</label>
        <input type="email" name="email" required placeholder="budi@example.com" value="{{ old('email') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- Password dengan Toggle Mata -->
        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Kata Sandi</label>
          <div class="relative">
            <input type="password" name="password" id="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
            <button type="button" onclick="togglePassword('password', 'eyePassword')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-brand-coffee focus:outline-none">
              <i id="eyePassword" class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>
        <!-- Konfirmasi Password dengan Toggle Mata -->
        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Konfirmasi Sandi</label>
          <div class="relative">
            <input type="password" name="password_confirmation" id="password_confirmation" required minlength="6" placeholder="Ulangi sandi" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
            <button type="button" onclick="togglePassword('password_confirmation', 'eyeConfirm')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-brand-coffee focus:outline-none">
              <i id="eyeConfirm" class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>
      </div>

      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Nomor WhatsApp</label>
        <input type="text" name="phone" required placeholder="08123456789" value="{{ old('phone') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">
      </div>

      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Alamat Pengiriman Utama</label>
        <textarea name="address" rows="2" required placeholder="Jalan, RT/RW, Nomor Rumah, Kota..." class="w-full px-3.5 py-2.5 rounded-xl border border-brand-sand focus:ring-2 focus:ring-brand-caramel outline-none bg-brand-cream/30">{{ old('address') }}</textarea>
      </div>

      <button type="submit" class="w-full py-3 bg-brand-brown hover:bg-brand-coffee text-white font-bold rounded-xl shadow-md transition">
        Daftar Sekarang
      </button>
    </form>

    <div class="text-center text-xs text-stone-500 pt-2 border-t border-brand-sand/60">
      Sudah punya akun? 
      <a href="{{ route('login') }}" class="font-bold text-brand-brown hover:underline">Masuk di sini</a>
    </div>
  </div>

  <!-- Script untuk Toggle Lihat/Sembunyikan Password -->
  <script>
    function togglePassword(fieldId, iconId) {
      const passwordInput = document.getElementById(fieldId);
      const eyeIcon = document.getElementById(iconId);
      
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