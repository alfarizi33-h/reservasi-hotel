@extends('layouts.karyawan')
@section('title', 'Dashboard')

@section('content')
<!-- Welcome -->
<div class="mb-8">
    <h1 class="text-2xl font-heading font-bold text-gray-900">Selamat Datang, {{ auth()->user()->username }} 👋</h1>
    <p class="text-gray-500 mt-1">Berikut ringkasan data hotel hari ini, {{ now()->format('d F Y') }}</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Kamar -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Kamar</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalKamar }}</p>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-door-open text-blue-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-600 font-medium">{{ $kamarKosong }} kosong</span>
            <span class="text-gray-400 mx-2">•</span>
            <span class="text-red-600 font-medium">{{ $kamarTerisi }} terisi</span>
        </div>
    </div>

    <!-- Pending Reservasi -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Pending Reservasi</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $pendingReservasi }}</p>
            </div>
            <div class="w-14 h-14 bg-yellow-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('karyawan.reservations.index') }}" class="text-sm text-brand-green hover:text-brand-green-dark font-medium">
                Lihat semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>

    <!-- Total Pendapatan -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Pendapatan</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-wallet text-green-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('karyawan.reports.index') }}" class="text-sm text-brand-green hover:text-brand-green-dark font-medium">
                Lihat laporan <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>

    <!-- Total Tamu -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Tamu</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalTamu }}</p>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('karyawan.guests.index') }}" class="text-sm text-brand-green hover:text-brand-green-dark font-medium">
                Kelola tamu <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
    <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">Aksi Cepat</h3>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('karyawan.rooms.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-blue-50 hover:text-blue-600 transition-colors group">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                <i class="fas fa-plus text-blue-600"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600">Tambah Kamar</span>
        </a>
        <a href="{{ route('karyawan.reservations.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-green-50 hover:text-green-600 transition-colors group">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center group-hover:bg-green-200 transition-colors">
                <i class="fas fa-calendar-check text-green-600"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-green-600">Kelola Pemesanan</span>
        </a>
        <a href="{{ route('karyawan.housekeeping.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 hover:text-orange-600 transition-colors group">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                <i class="fas fa-broom text-orange-600"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-orange-600">Housekeeping</span>
        </a>
        <a href="{{ route('karyawan.reports.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-purple-50 hover:text-purple-600 transition-colors group">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                <i class="fas fa-chart-bar text-purple-600"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 group-hover:text-purple-600">Laporan</span>
        </a>
    </div>
</div>

<!-- Recent Reservations -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-heading font-bold text-gray-900">Pemesanan Terbaru</h3>
            <p class="text-sm text-gray-500">10 pemesanan terakhir</p>
        </div>
        <a href="{{ route('karyawan.reservations.index') }}" class="text-sm text-brand-green hover:text-brand-green-dark font-medium">
            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tamu</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kamar</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Check-in</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Check-out</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pemesananTerbaru as $r)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="font-semibold text-brand-green">{{ $r->kode_kamar }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->user->username }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->room->tipe }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->check_in->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->check_out->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($r->status_reservasi === 'pending')
                            <span class="px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full">Pending</span>
                        @elseif($r->status_reservasi === 'booking_berhasil')
                            <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Berhasil</span>
                        @elseif($r->status_reservasi === 'selesai')
                            <span class="px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-700 rounded-full">Selesai</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($r->status_reservasi === 'pending')
                            <div class="flex gap-2">
                                <form action="{{ route('karyawan.reservations.confirm', $r) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin mengonfirmasi pemesanan ini?" data-confirm-ok="Ya, Konfirmasi" data-confirm-cancel="Batal" data-loading-message="Mengonfirmasi pesanan...">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800" title="Konfirmasi"><i class="fas fa-check"></i></button>
                                </form>
                                <form action="{{ route('karyawan.reservations.reject', $r) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menolak pemesanan ini?" data-confirm-ok="Ya, Tolak" data-confirm-cancel="Batal" data-loading-message="Menolak...">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Tolak"><i class="fas fa-times"></i></button>
                                </form>
                            </div>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-calendar-times text-4xl mb-3 block"></i>
                        Belum ada pemesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
