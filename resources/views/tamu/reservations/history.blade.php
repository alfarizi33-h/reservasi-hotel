@extends('layouts.tamu')
@section('title', 'Riwayat Pemesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-900">Riwayat Pemesanan</h1>
        <p class="text-gray-500 mt-1">Kelola semua pemesanan kamar Anda</p>
    </div>

    <div class="space-y-4">
        @forelse($reservations as $r)
        <div class="card-premium p-5 sm:p-6 animate-on-scroll">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-brand-green/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bed text-brand-green text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-gray-900">{{ $r->kode_kamar }}</h3>
                        <p class="text-sm text-gray-500">{{ $r->room->tipe }} • {{ $r->lama_malam }} malam</p>
                        <p class="text-sm text-gray-500">{{ $r->check_in->format('d/m/Y') }} - {{ $r->check_out->format('d/m/Y') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 sm:flex-col sm:items-end">
                    <span class="text-xl font-bold text-brand-green">Rp {{ number_format($r->total, 0, ',', '.') }}</span>
                    @if($r->status_reservasi === 'pending')
                        <span class="px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full"><i class="fas fa-clock mr-1"></i>Pending</span>
                    @elseif($r->status_reservasi === 'booking_berhasil')
                        <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full"><i class="fas fa-check mr-1"></i>Berhasil</span>
                    @elseif($r->status_reservasi === 'selesai')
                        <span class="px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-700 rounded-full"><i class="fas fa-flag-checkered mr-1"></i>Selesai</span>
                    @else
                        <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full"><i class="fas fa-times mr-1"></i>Ditolak</span>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('tamu.reservations.show', $r) }}" class="text-sm text-brand-green hover:text-brand-green-dark font-medium flex items-center gap-1">
                    <i class="fas fa-eye"></i>Detail
                </a>
                @if($r->status_reservasi === 'booking_berhasil' || $r->status_reservasi === 'selesai')
                    <a href="{{ route('tamu.reservations.bill', $r) }}" class="text-sm text-brand-gold hover:text-brand-gold-dark font-medium flex items-center gap-1">
                        <i class="fas fa-file-pdf"></i>Cetak Bill
                    </a>
                @endif
                @if($r->status_reservasi !== 'booking_berhasil')
                    <form action="{{ route('tamu.reservations.destroy', $r) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium flex items-center gap-1">
                            <i class="fas fa-trash"></i>Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @empty
        <div class="card-premium p-12 text-center">
            <i class="fas fa-calendar-times text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">Belum ada riwayat pemesanan</p>
            <a href="{{ route('tamu.rooms.index') }}" class="btn-primary">
                <i class="fas fa-search mr-2"></i>Pesan Kamar Sekarang
            </a>
        </div>
        @endforelse
    </div>

    @if($reservations->hasPages())
        <div class="mt-8">{{ $reservations->links() }}</div>
    @endif
</div>
@endsection
