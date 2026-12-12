@extends('layouts.app')

@section('title', 'Armada Kurir')
@section('subtitle', 'Distribusi & Pengiriman')
@section('page_title', 'Petugas Armada Kurir')

@section('content')
<div class="space-y-5">
  @if(session('success'))
    <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
      <i class="fa-solid fa-circle-check text-base"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if($errors->any())
    <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-2xl text-xs">
      <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="space-y-4 mb-6">
 

  <!-- Bar Satu Baris Sejajar: Search + Cari + Reset + Tambah Kurir -->
  <div class="bg-white p-3.5 rounded-2xl border border-brand-sand shadow-sm">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
      
      <!-- Bagian Kiri: Input Search + Tombol Cari + Tombol Reset (Sejajar Rapat) -->
      <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2 flex-1 max-w-xl">
        <div class="relative w-full">
          <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}" 
            placeholder="Cari nama, email, no HP, plat nomor..." 
            class="w-full pl-9 pr-3 py-2 text-xs border border-brand-sand rounded-xl bg-white text-brand-coffee placeholder-stone-400 outline-none focus:ring-1 focus:ring-brand-caramel transition shadow-sm"
          >
          <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-stone-400 text-xs pointer-events-none"></i>
        </div>

        <!-- Tombol Cari -->
        <button type="submit" class="px-3.5 py-2 bg-brand-brown hover:bg-brand-coffee text-white text-xs font-semibold rounded-xl shadow-sm transition shrink-0 flex items-center gap-1.5">
          <i class="fa-solid fa-magnifying-glass text-[11px]"></i> Cari
        </button>

        <!-- Tombol Reset (Muncul saat ada teks pencarian) -->
        @if(request('search'))
          <a href="{{ url()->current() }}" 
             class="px-3 py-2 bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-semibold rounded-xl transition shrink-0 flex items-center gap-1 border border-stone-200" 
             title="Hapus pencarian">
            <i class="fa-solid fa-xmark text-[11px]"></i> Reset
          </a>
        @endif
      </form>

      <!-- Bagian Kanan: Tombol Tambah Kurir (Sejajar di sisi kanan) -->
      <div class="shrink-0">
        <button type="button" onclick="openCreateModal()" class="w-full md:w-auto px-4 py-2 bg-brand-coffee hover:bg-brand-brown text-white text-xs font-semibold rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
          <i class="fa-solid fa-plus"></i>
          <span>Tambah Kurir</span>
        </button>
      </div>

    </div>
  </div>
</div>
  <!-- Daftar Kartu Kurir -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($couriers as $cr)
      <div class="p-4 bg-white rounded-2xl border border-brand-sand flex flex-col justify-between shadow-sm hover:border-brand-caramel/50 transition">
        <div class="flex items-start justify-between gap-3 mb-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-brand-beige flex items-center justify-center text-brand-coffee shrink-0">
              <i class="fa-solid fa-motorcycle text-lg"></i>
            </div>
            <div class="text-xs">
              <p class="font-bold text-brand-dark">{{ $cr->name }}</p>
              <p class="text-stone-500">{{ $cr->user->email ?? '-' }}</p>
              <p class="text-[11px] text-brand-caramel font-medium">{{ $cr->phone ?? '-' }}</p>
              <p class="text-[10px] text-stone-400 mt-0.5"><i class="fa-solid fa-truck-fast mr-1"></i>{{ $cr->vehicle ?? 'Motor Pengantar' }}</p>
            </div>
          </div>
          <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">Aktif</span>
        </div>

        @if($cr->pool_address)
          <p class="text-[10px] text-stone-400 bg-brand-cream/40 p-2 rounded-lg mb-3 truncate" title="{{ $cr->pool_address }}">
            <i class="fa-solid fa-location-dot mr-1 text-brand-caramel"></i>{{ $cr->pool_address }}
          </p>
        @endif

        <!-- Aksi Edit & Hapus -->
        <div class="pt-3 border-t border-brand-sand/50 flex items-center justify-end gap-2 text-xs">
          <button 
            type="button"
            onclick="openEditModal({{ $cr->id }}, '{{ addslashes($cr->name) }}', '{{ optional($cr->user)->email ?? '' }}', '{{ $cr->phone ?? '' }}', '{{ addslashes($cr->vehicle ?? '') }}', '{{ addslashes($cr->pool_address ?? '') }}')"
            class="px-2.5 py-1 text-stone-600 hover:text-brand-coffee bg-brand-beige/50 hover:bg-brand-sand/50 rounded-lg font-semibold transition"
          >
            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
          </button>

          <!-- Form Hapus -->
          <form id="delete-courier-form-{{ $cr->id }}" action="{{ url('/admin/couriers/' . $cr->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button 
              type="button"
              onclick="confirmDeleteCourier({{ $cr->id }}, '{{ addslashes($cr->name) }}')"
              class="px-2.5 py-1 text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 rounded-lg font-semibold transition flex items-center gap-1"
            >
              <i class="fa-solid fa-trash mr-1"></i> Hapus
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-brand-sand">
        <i class="fa-solid fa-motorcycle text-3xl text-stone-300 mb-2"></i>
        <p class="text-xs text-stone-500">Belum ada armada kurir yang terdaftar.</p>
      </div>
    @endforelse
  </div>

  @if(method_exists($couriers, 'links'))
    <div class="p-2">
      {{ $couriers->links() }}
    </div>
  @endif
</div>

<!-- MODAL TAMBAH KURIR -->
<div id="modalCreateCourier" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-brand-sand space-y-4">
    <button type="button" onclick="closeCreateModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-700">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <h3 class="font-serif text-lg font-bold text-brand-coffee">Tambah Petugas Kurir Baru</h3>
    
    <form action="{{ url('/admin/couriers') }}" method="POST" class="space-y-3 text-xs">
      @csrf
      <div>
        <label class="block font-semibold mb-1">Nama Lengkap Kurir</label>
        <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold mb-1">Email Login</label>
          <input type="email" name="email" required placeholder="budi@rasanyonya.com" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
        <div>
          <label class="block font-semibold mb-1">Password</label>
          <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold mb-1">Nomor WhatsApp</label>
          <input type="text" name="phone" required placeholder="0812xxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
        <div>
          <label class="block font-semibold mb-1">Kendaraan / Plat</label>
          <input type="text" name="vehicle" placeholder="Vario - B 1234 CD" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
      </div>

      <div>
        <label class="block font-semibold mb-1">Alamat Pos / Pangkalan</label>
        <textarea name="pool_address" rows="2" placeholder="Alamat pangkalan kurir atau domisili" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee"></textarea>
      </div>

      <div class="pt-2 flex justify-end gap-2">
        <button type="button" onclick="closeCreateModal()" class="px-4 py-2 rounded-xl border border-brand-sand font-semibold">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-coffee hover:bg-brand-brown text-white font-bold transition">Simpan Kurir</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT KURIR -->
<div id="modalEditCourier" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-brand-sand space-y-4">
    <button type="button" onclick="closeEditModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-700">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <h3 class="font-serif text-lg font-bold text-brand-coffee">Edit Petugas Kurir</h3>
    
    <form id="formEditCourier" method="POST" class="space-y-3 text-xs">
      @csrf
      @method('PUT')
      <div>
        <label class="block font-semibold mb-1">Nama Lengkap Kurir</label>
        <input type="text" name="name" id="edit_name" required class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold mb-1">Email Login</label>
          <input type="email" name="email" id="edit_email" required class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
        <div>
          <label class="block font-semibold mb-1">Password Baru <span class="font-normal text-stone-400">(Opsional)</span></label>
          <input type="password" name="password" placeholder="Kosongkan jika tetap" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold mb-1">Nomor WhatsApp</label>
          <input type="text" name="phone" id="edit_phone" required class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
        <div>
          <label class="block font-semibold mb-1">Kendaraan / Plat</label>
          <input type="text" name="vehicle" id="edit_vehicle" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee">
        </div>
      </div>

      <div>
        <label class="block font-semibold mb-1">Alamat Pos / Pangkalan</label>
        <textarea name="pool_address" id="edit_pool_address" rows="2" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-1 focus:ring-brand-coffee"></textarea>
      </div>

      <div class="pt-2 flex justify-end gap-2">
        <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl border border-brand-sand font-semibold">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-brown text-white font-bold transition">Update Kurir</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function openCreateModal() {
    document.getElementById('modalCreateCourier').classList.remove('hidden');
  }

  function closeCreateModal() {
    document.getElementById('modalCreateCourier').classList.add('hidden');
  }

  function openEditModal(id, name, email, phone, vehicle, poolAddress) {
    const form = document.getElementById('formEditCourier');
    form.action = `/admin/couriers/${id}`;
    document.getElementById('edit_name').value = name || '';
    document.getElementById('edit_email').value = email || '';
    document.getElementById('edit_phone').value = phone || '';
    document.getElementById('edit_vehicle').value = vehicle || '';
    document.getElementById('edit_pool_address').value = poolAddress || '';
    document.getElementById('modalEditCourier').classList.remove('hidden');
  }

  function closeEditModal() {
    document.getElementById('modalEditCourier').classList.add('hidden');
  }

  function confirmDeleteCourier(id, name) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: 'Hapus Kurir?',
        html: `Hapus <b>${name}</b>?<br><span class="text-stone-400 text-[11px]">Akun login & penugasan akan dihapus permanen.</span>`,
        icon: 'warning',
        width: '340px',
        padding: '1.25rem',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#78716c',
        confirmButtonText: '<i class="fa-solid fa-trash mr-1"></i> Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
          popup: 'rounded-2xl border border-brand-sand shadow-xl',
          icon: 'scale-75 my-1',
          title: 'text-base font-bold text-stone-800 pt-1',
          htmlContainer: 'text-xs text-stone-600 my-2',
          confirmButton: 'px-3 py-1.5 rounded-lg font-bold text-xs',
          cancelButton: 'px-3 py-1.5 rounded-lg font-semibold text-xs'
        }
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById(`delete-courier-form-${id}`).submit();
        }
      });
    } else {
      if (confirm(`Apakah Anda yakin ingin menghapus kurir ${name}?`)) {
        document.getElementById(`delete-courier-form-${id}`).submit();
      }
    }
  }
  
</script>
@endpush