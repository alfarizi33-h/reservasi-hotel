@extends('layouts.karyawan')
@section('title', 'Kelola Tamu')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Kelola Tamu</h2>
        <p class="text-gray-500 text-sm mt-1">{{ $guests->total() }} tamu terdaftar</p>
    </div>
    <button @click="document.getElementById('addModal').classList.remove('hidden')" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah Tamu
    </button>
</div>

<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.guests.index') }}" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tamu..." class="input-premium py-2 text-sm flex-1">
        <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-search mr-1"></i>Cari</button>
    </form>
</div>

<div class="card-premium overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tamu</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Asal Kota</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">No. HP</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($guests as $guest)
                <tr class="hover:bg-green-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-green/10 flex items-center justify-center overflow-hidden flex-shrink-0">
                                @if($guest->foto_profil)
                                    <img src="{{ asset('storage/' . $guest->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-sm font-semibold text-brand-green">{{ strtoupper(substr($guest->username, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $guest->username }}</p>
                                <p class="text-xs text-gray-400 sm:hidden">{{ $guest->email ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 hidden sm:table-cell">{{ $guest->email ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 hidden md:table-cell">{{ $guest->asal_kota ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 hidden lg:table-cell">{{ $guest->nomor_hp ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($guest->is_active)
                            <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Aktif</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <button @click="editGuest({{ $guest->id }}, '{{ $guest->username }}', '{{ $guest->email }}', '{{ $guest->asal_kota }}', '{{ $guest->alamat_lengkap }}', '{{ $guest->nomor_hp }}', {{ $guest->umur }})" class="text-brand-green hover:text-brand-green-dark" title="Edit"><i class="fas fa-edit"></i></button>
                        <button @click="changePassword({{ $guest->id }})" class="text-yellow-500 hover:text-yellow-700" title="Password"><i class="fas fa-key"></i></button>
                        <form action="{{ route('karyawan.guests.toggle-status', $guest) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin mengubah status tamu ini?" data-confirm-ok="Ya, Ubah" data-confirm-cancel="Batal" data-loading-message="Mengubah status tamu...">
                            @csrf
                            <button type="submit" class="text-blue-500 hover:text-blue-700" title="{{ $guest->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"><i class="fas fa-{{ $guest->is_active ? 'ban' : 'check' }}"></i></button>
                        </form>
                        <form action="{{ route('karyawan.guests.destroy', $guest) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-inbox text-3xl mb-2 block"></i>Belum ada data tamu</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($guests->hasPages())<div class="p-4 border-t border-gray-100">{{ $guests->links() }}</div>@endif
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Tambah Tamu</h3>
            <button @click="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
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
        <form method="POST" action="{{ route('karyawan.guests.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Username</label><input type="text" name="username" value="{{ old('username') }}" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Password</label><input type="password" name="password" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Asal Kota</label><input type="text" name="asal_kota" value="{{ old('asal_kota') }}" required class="input-premium"></div>
                <div class="col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label><textarea name="alamat_lengkap" required class="input-premium resize-none">{{ old('alamat_lengkap') }}</textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label><input type="text" name="nomor_hp" value="{{ old('nomor_hp') }}" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Umur</label><input type="number" name="umur" value="{{ old('umur') }}" required min="17" class="input-premium"></div>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" @click="document.getElementById('addModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Edit Tamu</h3>
            <button @click="document.getElementById('editModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Username</label><input type="text" name="username" id="edit_username" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" id="edit_email" class="input-premium"></div>
                <div class="col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label><textarea name="alamat_lengkap" id="edit_alamat" required class="input-premium resize-none"></textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Asal Kota</label><input type="text" name="asal_kota" id="edit_kota" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label><input type="text" name="nomor_hp" id="edit_hp" required class="input-premium"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Umur</label><input type="number" name="umur" id="edit_umur" required min="17" class="input-premium"></div>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" @click="document.getElementById('editModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Ubah Password</h3>
            <button @click="document.getElementById('passwordModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form id="passwordForm" method="POST" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label><input type="password" name="password" required class="input-premium"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi</label><input type="password" name="password_confirmation" required class="input-premium"></div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="document.getElementById('passwordModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editGuest(id, username, email, kota, alamat, hp, umur) {
    document.getElementById('editForm').action = '/karyawan/guests/' + id;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_kota').value = kota;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_hp').value = hp;
    document.getElementById('edit_umur').value = umur;
    document.getElementById('editModal').classList.remove('hidden');
}
function changePassword(id) {
    document.getElementById('passwordForm').action = '/karyawan/guests/' + id + '/update-password';
    document.getElementById('passwordModal').classList.remove('hidden');
}
// Auto-open modal if there are validation errors
@if($errors->any())
    @if(old('username') || old('email'))
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('addModal').classList.remove('hidden');
        });
    @endif
@endif
</script>
@endsection
