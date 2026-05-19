@extends('layouts.karyawan')
@section('title', 'Kelola Karyawan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Kelola Karyawan</h2>
        <p class="text-gray-500 text-sm mt-1">{{ $employees->total() }} karyawan terdaftar</p>
    </div>
    <button @click="document.getElementById('addModal').classList.remove('hidden')" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah Karyawan
    </button>
</div>

<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.employees.index') }}" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari karyawan..." class="input-premium py-2 text-sm flex-1">
        <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-search mr-1"></i>Cari</button>
    </form>
</div>

<div class="card-premium overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Karyawan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($employees as $emp)
                <tr class="hover:bg-green-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-green/10 flex items-center justify-center overflow-hidden flex-shrink-0">
                                @if($emp->foto_profil)
                                    <img src="{{ asset('storage/' . $emp->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-sm font-semibold text-brand-green">{{ strtoupper(substr($emp->username, 0, 1)) }}</span>
                                @endif
                            </div>
                            <p class="text-sm font-medium text-gray-900">{{ $emp->username }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 hidden sm:table-cell">{{ $emp->email ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($emp->is_active)
                            <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Aktif</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <button @click="editEmployee({{ $emp->id }}, '{{ $emp->username }}', '{{ $emp->email }}')" class="text-brand-green hover:text-brand-green-dark"><i class="fas fa-edit"></i></button>
                        <button @click="changePassword({{ $emp->id }})" class="text-yellow-500 hover:text-yellow-700"><i class="fas fa-key"></i></button>
                        <form action="{{ route('karyawan.employees.toggle-status', $emp) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin mengubah status karyawan ini?" data-confirm-ok="Ya, Ubah" data-confirm-cancel="Batal" data-loading-message="Mengubah status karyawan...">
                            @csrf
                            <button type="submit" class="text-blue-500 hover:text-blue-700"><i class="fas fa-{{ $emp->is_active ? 'ban' : 'check' }}"></i></button>
                        </form>
                        <form action="{{ route('karyawan.employees.destroy', $emp) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-inbox text-3xl mb-2 block"></i>Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())<div class="p-4 border-t border-gray-100">{{ $employees->links() }}</div>@endif
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Tambah Karyawan</h3>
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
        <form method="POST" action="{{ route('karyawan.employees.store') }}" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Username</label><input type="text" name="username" value="{{ old('username') }}" required class="input-premium"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="input-premium"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Password</label><input type="password" name="password" required class="input-premium"></div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="document.getElementById('addModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Edit Karyawan</h3>
            <button @click="document.getElementById('editModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Username</label><input type="text" name="username" id="edit_username" required class="input-premium"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" id="edit_email" class="input-premium"></div>
            <div class="flex justify-end gap-3 pt-2">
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
function editEmployee(id, username, email) {
    document.getElementById('editForm').action = '/karyawan/employees/' + id;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_email').value = email;
    document.getElementById('editModal').classList.remove('hidden');
}
function changePassword(id) {
    document.getElementById('passwordForm').action = '/karyawan/employees/' + id + '/update-password';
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
