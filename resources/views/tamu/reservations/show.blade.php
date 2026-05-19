@extends('layouts.tamu')
@section('title', 'Detail Pemesanan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('tamu.reservations.history') }}" class="text-brand-green hover:text-brand-green-dark text-sm font-medium inline-flex items-center gap-1 mb-2">
            <i class="fas fa-arrow-left"></i>Kembali ke Riwayat
        </a>
        <h1 class="text-3xl font-heading font-bold text-gray-900">Detail Pemesanan</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Booking Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card-premium p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-heading font-bold text-gray-900">Informasi Pemesanan</h3>
                    @if($reservation->status_reservasi === 'pending')
                        <span class="px-3 py-1 text-sm font-semibold bg-yellow-100 text-yellow-700 rounded-full"><i class="fas fa-clock mr-1"></i>Pending</span>
                    @elseif($reservation->status_reservasi === 'booking_berhasil')
                        <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-700 rounded-full"><i class="fas fa-check mr-1"></i>Berhasil</span>
                    @elseif($reservation->status_reservasi === 'selesai')
                        <span class="px-3 py-1 text-sm font-semibold bg-blue-100 text-blue-700 rounded-full"><i class="fas fa-flag-checkered mr-1"></i>Selesai</span>
                    @else
                        <span class="px-3 py-1 text-sm font-semibold bg-red-100 text-red-700 rounded-full"><i class="fas fa-times mr-1"></i>Ditolak</span>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Kode Kamar</p>
                        <p class="font-semibold text-gray-900">{{ $reservation->kode_kamar }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Tipe Kamar</p>
                        <p class="font-semibold text-gray-900">{{ $reservation->room->tipe }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Check-in</p>
                        <p class="font-semibold text-gray-900">{{ $reservation->check_in->format('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Check-out</p>
                        <p class="font-semibold text-gray-900">{{ $reservation->check_out->format('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Lama Menginap</p>
                        <p class="font-semibold text-gray-900">{{ $reservation->lama_malam }} malam</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Pembayaran</p>
                        <p class="font-semibold text-gray-900">{{ ucfirst($reservation->metode_pembayaran) }}</p>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div class="card-premium p-6">
                <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">
                    <i class="fas fa-comments text-brand-gold mr-2"></i>Pesan dari Karyawan
                </h3>
                <div class="space-y-3 max-h-80 overflow-y-auto">
                    @forelse($reservation->messages as $msg)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-700">{{ $msg->message }}</p>
                        <div class="flex items-center gap-2 mt-2 text-xs text-gray-400">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ $msg->fromUser->username }}</span>
                            <span>•</span>
                            <span>{{ $msg->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p class="text-sm">Belum ada pesan</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Summary Sidebar -->
        <div>
            <div class="card-premium p-6 sticky top-24">
                <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">Ringkasan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga/Malam</span>
                        <span>Rp {{ number_format($reservation->room->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Lama</span>
                        <span>{{ $reservation->lama_malam }} malam</span>
                    </div>
                    <hr class="border-gray-200">
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span class="text-brand-green">Rp {{ number_format($reservation->total, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="mt-6 space-y-3">
                    @if($reservation->status_reservasi === 'booking_berhasil' || $reservation->status_reservasi === 'selesai')
                        <a href="{{ route('tamu.reservations.bill', $reservation) }}" class="block w-full text-center btn-primary">
                            <i class="fas fa-file-pdf mr-2"></i>Cetak Bill
                        </a>
                    @endif
                    <a href="{{ route('tamu.reservations.history') }}" class="block w-full text-center bg-gray-100 text-gray-600 py-3 rounded-xl hover:bg-gray-200 transition-colors font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
