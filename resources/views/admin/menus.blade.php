@extends('layouts.app')

@section('title', 'Katalog Menu Admin')
@section('subtitle', 'Pusat Pengelolaan Dapur')
@section('page_title', 'Katalog Menu Hidangan Katering')

@section('content')
<div class="space-y-5">
  @if(session('success'))
    <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
      <i class="fa-solid fa-circle-check text-base"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if($errors->any())
    <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-2xl text-xs">
      <ul class="list-disc pl-4 space-y-1">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Context Stat Cards -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Total Menu Aktif</span>
      <p class="text-2xl font-bold text-brand-coffee mt-1">{{ $menus->total() ?? $menus->count() }}</p>
      <span class="text-[10px] text-stone-400 mt-0.5 block">Tersedia untuk dipesan</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-brand-caramel uppercase tracking-wider block">Catering Harian</span>
      <p class="text-2xl font-bold text-brand-caramel mt-1">{{ $menus->where('category', 'harian')->count() }}</p>
      <span class="text-[10px] text-stone-400 mt-0.5 block">Paket makan siang/keluarga</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-brand-brown uppercase tracking-wider block">Nasi Box Acara</span>
      <p class="text-2xl font-bold text-brand-brown mt-1">{{ $menus->where('category', 'box')->count() }}</p>
      <span class="text-[10px] text-stone-400 mt-0.5 block">Syukuran & hajatan</span>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm">
      <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Menu Unggulan</span>
      <p class="text-xs font-bold text-emerald-800 mt-2 truncate">{{ $menus->first()->name ?? '-' }}</p>
      <span class="text-[10px] text-emerald-700/80 mt-0.5 block">Pilihan favorit</span>
    </div>
  </div>
<!-- Bar Pencarian & Filter Menu (Sebelahan Rapi) -->
<div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm mb-6">
    <form action="{{ url()->current() }}" method="GET" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        
        <!-- Grup Search: Input, Tombol Cari, dan Tombol Reset (Inline Sebelahan) -->
        <div class="flex items-center gap-2 flex-1 max-w-lg">
            <div class="relative w-full">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari nama menu, kode, kategori..." 
                    class="w-full pl-9 pr-3 py-2 text-xs border border-brand-sand rounded-xl bg-white text-brand-coffee placeholder-stone-400 outline-none focus:ring-1 focus:ring-brand-caramel transition shadow-sm"
                >
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-stone-400 text-xs pointer-events-none"></i>
            </div>

            <!-- Tombol Cari -->
            <button type="submit" class="px-3.5 py-2 bg-brand-brown hover:bg-brand-coffee text-white text-xs font-semibold rounded-xl shadow-sm transition shrink-0 flex items-center gap-1.5">
                <i class="fa-solid fa-magnifying-glass text-[11px]"></i> Cari
            </button>

            <!-- Tombol Reset (Muncul saat ada kata kunci search) -->
            @if(request('search'))
                <a href="{{ request()->has('category') ? url()->current() . '?category=' . request('category') : url()->current() }}" 
                   class="px-3 py-2 bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-semibold rounded-xl transition shrink-0 flex items-center gap-1 border border-stone-200" 
                   title="Hapus kata kunci">
                    <i class="fa-solid fa-xmark text-[11px]"></i> Reset
                </a>
            @endif
        </div>

        <!-- Filter Kategori & Tombol Tambah Menu -->
        <div class="flex items-center gap-2 shrink-0">
            <select name="category" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-2 rounded-xl border border-brand-sand bg-white text-brand-coffee outline-none cursor-pointer shadow-sm">
                <option value="all">Semua Kategori</option>
                <option value="harian" {{ request('category') == 'harian' ? 'selected' : '' }}>Catering Harian</option>
                <option value="box" {{ request('category') == 'box' ? 'selected' : '' }}>Nasi Box Acara</option>
                
            </select>
<div class="flex items-center justify-between">
    
    <button type="button" onclick="openMenuModal('add')" class="px-4 py-2 bg-brand-brown hover:bg-brand-coffee text-white text-xs font-semibold rounded-xl flex items-center gap-2 shadow-sm transition">
      <i class="fa-solid fa-plus"></i> Tambah Menu
    </button>
  </div>
        </div>

    </form>
</div>
 

  <!-- Grid Menu Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($menus as $menu)
      @php
        $imgUrl = $menu->image
            ? (str_starts_with($menu->image, 'data:') ? $menu->image
                : (str_starts_with($menu->image, 'http') ? $menu->image
                    : asset('storage/' . $menu->image)))
            : null;
      @endphp
      <div class="bg-white p-4 rounded-2xl border border-brand-sand shadow-sm space-y-3 flex flex-col justify-between">
        <div class="space-y-2">
          <div class="relative h-40 rounded-xl overflow-hidden bg-brand-cream">
            <img src="{{ $imgUrl ?? 'https://placehold.co/400x300/8B4513/FFFFFF?text=Menu' }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
            <span class="absolute top-2 right-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-white text-brand-coffee shadow">
              {{ $menu->category === 'harian' ? 'Harian' : 'Nasi Box' }}
            </span>
          </div>
          <div class="flex items-center justify-between">
            <h4 class="font-serif font-bold text-sm text-brand-coffee">{{ $menu->name }}</h4>
            <span class="text-[10px] font-mono font-bold text-stone-400">#{{ $menu->code }}</span>
          </div>
          <p class="text-xs font-bold text-brand-brown">Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi</p>
          <p class="text-[11px] text-stone-500 line-clamp-2 leading-relaxed">{{ $menu->description }}</p>
        </div>

        <div class="pt-3 border-t border-brand-sand flex items-center justify-end gap-2 text-xs">
          <!-- Tombol Edit -->
          <button type="button" onclick="openMenuModal('edit', {{ json_encode($menu) }}, '{{ $imgUrl }}')" class="px-3 py-1.5 rounded-lg bg-brand-beige hover:bg-brand-sand text-brand-coffee font-semibold transition flex items-center gap-1">
            <i class="fa-solid fa-pen-to-square"></i> Edit
          </button>
          
          <!-- Tombol Hapus SweetAlert2 -->
          <form id="delete-menu-form-{{ $menu->id }}" action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button 
              type="button" 
              onclick="confirmDeleteMenu({{ $menu->id }}, '{{ addslashes($menu->name) }}')"
              class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 font-semibold transition flex items-center gap-1"
            >
              <i class="fa-solid fa-trash"></i> Hapus
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-brand-sand">
        <i class="fa-solid fa-utensils text-3xl text-brand-sand mb-2"></i>
        <p class="text-xs text-stone-500 font-semibold">Belum ada menu katering terdaftar.</p>
      </div>
    @endforelse
  </div>

  @if(method_exists($menus, 'links'))
    <div class="p-2">
      {{ $menus->links() }}
    </div>
  @endif
</div>

<!-- MODAL TAMBAH & EDIT MENU -->
<div id="modalMenuManage" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative border border-brand-sand my-8">
    <button type="button" onclick="closeMenuModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-700">
      <i class="fa-solid fa-xmark text-lg"></i>
    </button>
    
    <h3 class="font-serif text-xl font-bold text-brand-coffee mb-4" id="menuModalHeading">Tambah Menu Makanan</h3>

    <form id="formMenuManage" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
      @csrf
      <div id="methodSpoofingContainer"></div>

      <div class="grid grid-cols-3 gap-3">
        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Kode Menu</label>
          <input type="text" name="code" id="menuInputCode" required placeholder="Contoh: BOX-01" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-2 focus:ring-brand-caramel uppercase">
        </div>
        <div class="col-span-2">
          <label class="block font-semibold text-brand-coffee mb-1">Nama Hidangan</label>
          <input type="text" name="name" id="menuInputName" required placeholder="Contoh: Nasi Liwet Solo Komplit" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-2 focus:ring-brand-caramel">
        </div>
      </div>

      <div class="grid grid-cols-3 gap-3">
        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Kategori</label>
          <select name="category" id="menuInputCategory" class="w-full px-3 py-2 rounded-xl border border-brand-sand bg-brand-cream outline-none">
            <option value="harian">Catering Harian</option>
            <option value="box">Nasi Box Acara</option>
          </select>
        </div>
        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Harga (Rp)</label>
          <input type="number" name="price" id="menuInputPrice" required placeholder="32000" class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-2 focus:ring-brand-caramel">
        </div>
        <div>
          <label class="block font-semibold text-brand-coffee mb-1">Min. Order</label>
          <input type="number" name="min_order" id="menuInputMinOrder" value="1" required class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-2 focus:ring-brand-caramel">
        </div>
      </div>

      <!-- Upload Foto Galeri -->
      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Foto Masakan (Dari Galeri / File)</label>
        
        <div id="previewContainer" class="hidden mb-2 items-center gap-3 p-2 bg-brand-cream border border-brand-sand rounded-xl">
          <img id="imagePreview" src="" class="w-16 h-16 object-cover rounded-lg border border-brand-sand" alt="Preview">
          <div>
            <span class="text-[11px] font-bold text-brand-coffee block" id="previewTitle">Foto Saat Ini</span>
            <span class="text-[10px] text-stone-400">Pilih file baru jika ingin mengganti</span>
          </div>
        </div>

        <input type="file" name="image" id="menuInputImage" accept="image/*" onchange="previewSelectedImage(event)" class="w-full px-3 py-2 rounded-xl border border-brand-sand bg-brand-cream/50 outline-none">
        <span class="text-[10px] text-stone-400 block mt-1" id="fileNote">*Format: JPG, PNG, JPEG, WEBP (Maksimal 2MB)</span>
      </div>

      <div>
        <label class="block font-semibold text-brand-coffee mb-1">Deskripsi Lauk & Masakan</label>
        <textarea name="description" id="menuInputDesc" rows="3" required placeholder="Ayam ungkep madu, sambal terasi, lalapan, tahu bacem..." class="w-full px-3 py-2 rounded-xl border border-brand-sand outline-none focus:ring-2 focus:ring-brand-caramel"></textarea>
      </div>

      <div class="pt-2 flex justify-end gap-2">
        <button type="button" onclick="closeMenuModal()" class="px-4 py-2 rounded-xl border border-brand-sand font-semibold text-stone-600">Batal</button>
        <button type="submit" class="px-5 py-2.5 bg-brand-brown hover:bg-brand-coffee text-white font-bold rounded-xl shadow transition">
          Simpan Data Menu
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function openMenuModal(mode, data = null, imgUrl = null) {
    const form = document.getElementById('formMenuManage');
    const heading = document.getElementById('menuModalHeading');
    const methodContainer = document.getElementById('methodSpoofingContainer');
    const imageInput = document.getElementById('menuInputImage');
    const previewBox = document.getElementById('previewContainer');
    const previewImg = document.getElementById('imagePreview');
    const fileNote = document.getElementById('fileNote');

    if (mode === 'edit' && data) {
      heading.innerText = 'Edit Menu Makanan';
      form.action = `/admin/menu/${data.id}`;
      methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

      document.getElementById('menuInputCode').value = data.code || '';
      document.getElementById('menuInputName').value = data.name;
      document.getElementById('menuInputCategory').value = data.category;
      document.getElementById('menuInputPrice').value = Math.round(data.price);
      document.getElementById('menuInputMinOrder').value = data.min_order || 1;
      document.getElementById('menuInputDesc').value = data.description;

      imageInput.required = false;
      fileNote.innerText = '*Kosongkan jika tidak ingin mengganti foto saat ini.';

      if (imgUrl) {
        previewImg.src = imgUrl;
        previewBox.classList.remove('hidden');
        previewBox.classList.add('flex');
      } else {
        previewBox.classList.add('hidden');
        previewBox.classList.remove('flex');
      }
    } else {
      heading.innerText = 'Tambah Menu Baru';
      form.action = "{{ route('admin.menus.store') }}";
      methodContainer.innerHTML = '';
      form.reset();

      imageInput.required = false;
      fileNote.innerText = '*Format foto masakan dari galeri (JPG, PNG, WEBP maks 2MB).';
      previewBox.classList.add('hidden');
      previewBox.classList.remove('flex');
    }

    document.getElementById('modalMenuManage').classList.remove('hidden');
  }

  function closeMenuModal() {
    document.getElementById('modalMenuManage').classList.add('hidden');
  }

  function previewSelectedImage(event) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const previewBox = document.getElementById('previewContainer');
        const previewImg = document.getElementById('imagePreview');
        previewImg.src = e.target.result;
        document.getElementById('previewTitle').innerText = 'Foto Baru Dipilih';
        previewBox.classList.remove('hidden');
        previewBox.classList.add('flex');
      }
      reader.readAsDataURL(file);
    }
  }

  function confirmDeleteMenu(id, name) {
    Swal.fire({
      title: 'Hapus Menu Hidangan?',
      html: `Apakah Anda yakin ingin menghapus <b>${name}</b>?<br><span class="text-stone-400 text-xs">Data menu yang dihapus tidak dapat dipesan lagi oleh pelanggan.</span>`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#e11d48',
      cancelButtonColor: '#78716c',
      confirmButtonText: '<i class="fa-solid fa-trash mr-1"></i> Ya, Hapus',
      cancelButtonText: 'Batal',
      reverseButtons: true,
      customClass: {
        popup: 'rounded-3xl border border-brand-sand p-6',
        confirmButton: 'px-4 py-2 rounded-xl font-bold text-xs',
        cancelButton: 'px-4 py-2 rounded-xl font-semibold text-xs'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById(`delete-menu-form-${id}`).submit();
      }
    });
  }
</script>
@endpush