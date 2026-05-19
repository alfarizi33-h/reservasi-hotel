@extends('layouts.karyawan')
@section('title', 'Kelola Kamar')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Kelola Kamar</h2>
        <p class="text-gray-500 text-sm mt-1">{{ $rooms->total() }} kamar terdaftar</p>
    </div>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah Kamar
    </button>
</div>

<!-- Filter -->
<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.rooms.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kamar..." class="input-premium py-2 text-sm flex-1 min-w-[200px]">
        <select name="tipe" class="input-premium py-2 text-sm">
            <option value="">Semua Tipe</option>
            <option value="Standard" {{ request('tipe') === 'Standard' ? 'selected' : '' }}>Standard</option>
            <option value="Deluxe" {{ request('tipe') === 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
            <option value="Suite" {{ request('tipe') === 'Suite' ? 'selected' : '' }}>Suite</option>
            <option value="Family" {{ request('tipe') === 'Family' ? 'selected' : '' }}>Family</option>
        </select>
        <select name="status" class="input-premium py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="kosong" {{ request('status') === 'kosong' ? 'selected' : '' }}>Kosong</option>
            <option value="terisi" {{ request('status') === 'terisi' ? 'selected' : '' }}>Terisi</option>
        </select>
        <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-search mr-1"></i>Filter</button>
        <a href="{{ route('karyawan.rooms.index') }}" class="bg-gray-200 text-gray-600 px-4 py-2 rounded-xl hover:bg-gray-300 transition-colors text-sm"><i class="fas fa-redo"></i></a>
    </form>
</div>

<!-- Table -->
<div class="card-premium overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Foto</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Bed</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rooms as $room)
                <tr class="hover:bg-green-50/50 transition-colors">
                    <td class="px-6 py-4">
                        @if($room->foto)
                            <img src="{{ asset('storage/' . $room->foto) }}" class="w-16 h-12 object-cover rounded-lg">
                        @else
                            <div class="w-16 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-300"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold text-brand-green">{{ $room->kode_kamar }}</td>
                    <td class="px-6 py-4 text-sm"><span class="bg-gray-100 px-2 py-1 rounded text-xs font-medium">{{ $room->tipe }}</span></td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $room->bed }}</td>
                    <td class="px-6 py-4 text-sm font-semibold">Rp {{ number_format($room->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($room->status === 'kosong')
                            <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Kosong</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Terisi</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <button @click="editRoom({{ $room->id }}, '{{ $room->kode_kamar }}', '{{ $room->tipe }}', '{{ $room->bed }}', {{ $room->harga }}, '{{ $room->status }}')" class="text-brand-green hover:text-brand-green-dark mr-3"><i class="fas fa-edit"></i></button>
                        <form action="{{ route('karyawan.rooms.destroy', $room) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-inbox text-3xl mb-2 block"></i>Belum ada data kamar</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rooms->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $rooms->links() }}</div>
    @endif
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="document.getElementById('addModal').classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Tambah Kamar</h3>
            <button onclick="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('karyawan.rooms.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Kode Kamar</label><input type="text" name="kode_kamar" value="{{ old('kode_kamar') }}" required class="input-premium"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label><select name="tipe" required class="input-premium"><option value="Standard" {{ old('tipe') === 'Standard' ? 'selected' : '' }}>Standard</option><option value="Deluxe" {{ old('tipe') === 'Deluxe' ? 'selected' : '' }}>Deluxe</option><option value="Suite" {{ old('tipe') === 'Suite' ? 'selected' : '' }}>Suite</option><option value="Family" {{ old('tipe') === 'Family' ? 'selected' : '' }}>Family</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Bed</label><select name="bed" required class="input-premium"><option value="Single" {{ old('bed') === 'Single' ? 'selected' : '' }}>Single</option><option value="Double" {{ old('bed') === 'Double' ? 'selected' : '' }}>Double</option></select></div>
            </div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Harga/Malam</label><input type="number" name="harga" value="{{ old('harga') }}" required min="0" class="input-premium"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Status</label><select name="status" required class="input-premium"><option value="kosong" {{ old('status') === 'kosong' ? 'selected' : '' }}>Kosong</option><option value="terisi" {{ old('status') === 'terisi' ? 'selected' : '' }}>Terisi</option></select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Foto</label><input type="file" name="foto" accept="image/*" class="input-premium py-2"></div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
@if($errors->any() && old('kode_kamar'))
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('addModal').classList.remove('hidden');
    });
@endif
</script>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="document.getElementById('editModal').classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Edit Kamar</h3>
            <button onclick="document.getElementById('editModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Kode Kamar</label><input type="text" name="kode_kamar" id="edit_kode" required class="input-premium"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label><select name="tipe" id="edit_tipe" required class="input-premium"><option>Standard</option><option>Deluxe</option><option>Suite</option><option>Family</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Bed</label><select name="bed" id="edit_bed" required class="input-premium"><option>Single</option><option>Double</option></select></div>
            </div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Harga/Malam</label><input type="number" name="harga" id="edit_harga" required min="0" class="input-premium"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Status</label><select name="status" id="edit_status" required class="input-premium"><option value="kosong">Kosong</option><option value="terisi">Terisi</option></select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Foto Baru</label><input type="file" name="foto" accept="image/*" class="input-premium py-2"></div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editRoom(id, kode, tipe, bed, harga, status) {
    document.getElementById('editForm').action = '/karyawan/rooms/' + id;
    document.getElementById('edit_kode').value = kode;
    document.getElementById('edit_tipe').value = tipe;
    document.getElementById('edit_bed').value = bed;
    document.getElementById('edit_harga').value = harga;
    document.getElementById('edit_status').value = status;
    document.getElementById('editModal').classList.remove('hidden');
}
</script>
@endsection
