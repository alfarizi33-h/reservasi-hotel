@extends('layouts.karyawan')
@section('title', 'Kelola Promo')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Kelola Promo</h2>
        <p class="text-gray-500 text-sm mt-1">Buat dan kelola penawaran spesial</p>
    </div>
    <button @click="document.getElementById('addModal').classList.remove('hidden')" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah Promo
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($promotions as $promo)
    <div class="card-premium overflow-hidden">
        <div class="h-40 bg-gradient-to-br from-brand-gold/20 to-brand-green/20 flex items-center justify-center relative">
            @if($promo->image)
                <img src="{{ asset('storage/' . $promo->image) }}" class="absolute inset-0 w-full h-full object-cover">
            @else
                <i class="fas fa-tags text-5xl text-brand-gold/30"></i>
            @endif
            <div class="absolute top-3 right-3">
                @if($promo->is_active)
                    <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-semibold">Aktif</span>
                @else
                    <span class="bg-gray-500 text-white px-2 py-1 rounded-full text-xs font-semibold">Nonaktif</span>
                @endif
            </div>
        </div>
        <div class="p-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-lg font-heading font-bold text-gray-900">{{ $promo->title }}</h3>
                <span class="text-2xl font-bold text-brand-gold">{{ $promo->discount_percent }}%</span>
            </div>
            <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $promo->description }}</p>
            @if($promo->code)
                <div class="bg-gray-100 rounded-lg px-3 py-2 text-center mb-3">
                    <span class="font-mono font-bold text-brand-green">{{ $promo->code }}</span>
                </div>
            @endif
            <div class="flex items-center justify-between text-xs text-gray-400 mb-4">
                <span><i class="fas fa-calendar mr-1"></i>{{ $promo->start_date->format('d/m/Y') }}</span>
                <span>-</span>
                <span>{{ $promo->end_date->format('d/m/Y') }}</span>
            </div>
            <div class="flex gap-2">
                <form action="{{ route('karyawan.promotions.toggle', $promo) }}" method="POST" class="flex-1" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin mengubah status promo ini?" data-confirm-ok="Ya, Ubah" data-confirm-cancel="Batal" data-loading-message="Mengubah status promo...">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg text-sm font-medium {{ $promo->is_active ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }} transition-colors">
                        {{ $promo->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
                <form action="{{ route('karyawan.promotions.destroy', $promo) }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full card-premium p-12 text-center">
        <i class="fas fa-tags text-5xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">Belum ada promo</p>
    </div>
    @endforelse
</div>

@if($promotions->hasPages())<div class="mt-6">{{ $promotions->links() }}</div>@endif

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Tambah Promo</h3>
            <button @click="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form method="POST" action="{{ route('karyawan.promotions.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Judul Promo</label><input type="text" name="title" required class="input-premium" placeholder="Contoh: Diskon Akhir Tahun"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label><textarea name="description" rows="2" class="input-premium resize-none"></textarea></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Diskon (%)</label><input type="number" name="discount_percent" required min="0" max="100" class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Kode Promo</label><input type="text" name="code" class="input-premium" placeholder="Opsional"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Mulai</label><input type="date" name="start_date" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Berakhir</label><input type="date" name="end_date" required class="input-premium"></div>
            </div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label><input type="file" name="image" accept="image/*" class="input-premium py-2"></div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" @click="document.getElementById('addModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
