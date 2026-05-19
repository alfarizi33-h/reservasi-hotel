@extends('layouts.karyawan')
@section('title', 'Kelola Pengaduan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Kelola Pengaduan</h2>
        <p class="text-gray-500 text-sm mt-1">{{ $complaints->total() }} pengaduan</p>
    </div>
</div>

<!-- Filter -->
<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.complaints.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengaduan..." class="input-premium py-2 text-sm flex-1 min-w-[200px]">
        <select name="status" class="input-premium py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Dibaca</option>
            <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Dibalas</option>
            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-search mr-1"></i>Filter</button>
        <a href="{{ route('karyawan.complaints.index') }}" class="bg-gray-200 text-gray-600 px-4 py-2 rounded-xl hover:bg-gray-300 transition-colors text-sm">
            <i class="fas fa-redo"></i>
        </a>
    </form>
</div>

<!-- Table -->
<div class="card-premium overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tamu</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Subjek</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Dikirim Ke</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($complaints as $complaint)
                <tr class="hover:bg-green-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-green/10 flex items-center justify-center overflow-hidden flex-shrink-0">
                                @if($complaint->user->foto_profil)
                                    <img src="{{ asset('storage/' . $complaint->user->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-sm font-semibold text-brand-green">{{ strtoupper(substr($complaint->user->username, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $complaint->user->username }}</p>
                                <p class="text-xs text-gray-400">{{ $complaint->user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-900">{{ Str::limit($complaint->subject, 40) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ Str::limit($complaint->message, 60) }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 hidden md:table-cell">
                        {{ $complaint->assignedEmployee->username }}
                    </td>
                    <td class="px-6 py-4">
                        {!! $complaint->status_badge !!}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $complaint->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('karyawan.complaints.show', $complaint) }}" class="px-3 py-1.5 bg-brand-green text-white rounded-lg hover:bg-brand-green-dark transition-colors text-xs font-medium inline-flex items-center">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                            @if($complaint->status !== 'closed')
                                <form action="{{ route('karyawan.complaints.close', $complaint) }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menutup pengaduan ini?" data-confirm-ok="Ya, Tutup" data-confirm-cancel="Batal" data-loading-message="Menutup...">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition-colors text-xs inline-flex items-center">
                                        <i class="fas fa-check mr-1"></i>Tutup
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('karyawan.complaints.destroy', $complaint) }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors text-xs inline-flex items-center">
                                    <i class="fas fa-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-inbox text-3xl mb-2 block"></i>Belum ada pengaduan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($complaints->hasPages())<div class="p-4 border-t border-gray-100">{{ $complaints->links() }}</div>@endif
</div>
@endsection
