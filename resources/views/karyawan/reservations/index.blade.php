@extends('layouts.karyawan')
@section('title', 'Pemesanan')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-heading font-bold text-gray-900">Pemesanan</h2>
    <p class="text-gray-500 text-sm mt-1">Kelola semua pemesanan kamar</p>
</div>

<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.reservations.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tamu..." class="input-premium py-2 text-sm flex-1 min-w-[200px]">
        <select name="status" class="input-premium py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="booking_berhasil" {{ request('status') === 'booking_berhasil' ? 'selected' : '' }}>Berhasil</option>
            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
        <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-search mr-1"></i>Filter</button>
    </form>
</div>

<div class="card-premium overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tamu</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Tipe</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Check-in</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Check-out</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Total</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($reservations as $r)
                <tr class="hover:bg-green-50/50 transition-colors">
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-semibold text-brand-green">{{ strtoupper(substr($r->user->username, 0, 1)) }}</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $r->user->username }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm font-semibold text-brand-green">{{ $r->kode_kamar }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600 hidden lg:table-cell">{{ $r->room->tipe }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600 hidden md:table-cell">{{ $r->check_in->format('d/m/Y') }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600 hidden md:table-cell">{{ $r->check_out->format('d/m/Y') }}</td>
                    <td class="px-4 py-4 text-sm font-semibold hidden sm:table-cell">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-4">
                        @if($r->status_reservasi === 'pending')
                            <span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full">Pending</span>
                        @elseif($r->status_reservasi === 'booking_berhasil')
                            <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Berhasil</span>
                        @elseif($r->status_reservasi === 'selesai')
                            <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-700 rounded-full">Selesai</span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm whitespace-nowrap">
                        @if($r->status_reservasi === 'pending')
                            <form action="{{ route('karyawan.reservations.confirm', $r) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin mengonfirmasi pemesanan ini?" data-confirm-ok="Ya, Konfirmasi" data-confirm-cancel="Batal" data-loading-message="Mengonfirmasi pesanan...">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800 mr-2" title="Konfirmasi"><i class="fas fa-check"></i></button>
                            </form>
                            <form action="{{ route('karyawan.reservations.reject', $r) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menolak pemesanan ini?" data-confirm-ok="Ya, Tolak" data-confirm-cancel="Batal" data-loading-message="Menolak...">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 mr-2" title="Tolak"><i class="fas fa-times"></i></button>
                            </form>
                        @endif
                        @if($r->status_reservasi === 'booking_berhasil')
                            <form action="{{ route('karyawan.reservations.complete', $r) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menyelesaikan pemesanan ini?" data-confirm-ok="Ya, Selesai" data-confirm-cancel="Batal" data-loading-message="Menyelesaikan pemesanan...">
                                @csrf
                                <button type="submit" class="text-blue-600 hover:text-blue-800 mr-2" title="Selesai"><i class="fas fa-flag-checkered"></i></button>
                            </form>
                        @endif
                        <button @click="sendMessage({{ $r->id }})" class="text-brand-green hover:text-brand-green-dark mr-2" title="Pesan"><i class="fas fa-comment"></i></button>
                        <form action="{{ route('karyawan.reservations.destroy', $r) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-inbox text-3xl mb-2 block"></i>Belum ada pemesanan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reservations->hasPages())<div class="p-4 border-t border-gray-100">{{ $reservations->links() }}</div>@endif
</div>

<!-- Message Modal -->
<div id="messageModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-heading font-bold text-gray-900">Kirim Pesan</h3>
            <button @click="document.getElementById('messageModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form id="messageForm" method="POST" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label><textarea name="message" required rows="4" class="input-premium resize-none" placeholder="Tulis pesan..."></textarea></div>
            <div class="flex justify-end gap-3">
                <button type="button" @click="document.getElementById('messageModal').classList.add('hidden')" class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="btn-primary"><i class="fas fa-paper-plane mr-1"></i>Kirim</button>
            </div>
        </form>
    </div>
</div>

<script>
function sendMessage(id) {
    document.getElementById('messageForm').action = '/karyawan/reservations/' + id + '/message';
    document.getElementById('messageModal').classList.remove('hidden');
}
</script>
@endsection
