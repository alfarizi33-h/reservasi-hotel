@extends('layouts.tamu')
@section('title', 'Beranda')

@section('content')
<style>
    .stat-gold-frame {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(201, 150, 44, 0.48);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12), inset 0 0 0 1px rgba(255, 255, 255, 0.85);
    }

    .stat-gold-frame::before {
        content: '';
        position: absolute;
        inset: 8px;
        border: 1px solid rgba(201, 150, 44, 0.28);
        border-radius: 18px;
        pointer-events: none;
    }

    .stat-gold-frame::after {
        content: '';
        position: absolute;
        top: 0;
        left: 18%;
        right: 18%;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(90deg, transparent, #C9962C, #F6D98B, #C9962C, transparent);
    }

    .stat-gold-corner {
        position: absolute;
        width: 22px;
        height: 22px;
        border-color: rgba(201, 150, 44, 0.72);
        pointer-events: none;
    }

    .stat-gold-corner.top-left {
        top: 12px;
        left: 12px;
        border-top: 2px solid;
        border-left: 2px solid;
        border-top-left-radius: 10px;
    }

    .stat-gold-corner.bottom-right {
        right: 12px;
        bottom: 12px;
        border-right: 2px solid;
        border-bottom: 2px solid;
        border-bottom-right-radius: 10px;
    }
</style>

<!-- Hero Section -->
<div class="relative h-[400px] sm:h-[500px] overflow-hidden">
    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600" alt="Hotel" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-brand-green-dark/90 via-brand-green/70 to-transparent"></div>
    <div class="relative z-10 h-full flex items-center max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl animate-fade-in-up">
            <span class="inline-block px-4 py-1 bg-brand-gold/20 text-brand-gold rounded-full text-sm font-medium mb-4">
                <i class="fas fa-star mr-1"></i>Resort Hotel Premium
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-heading font-bold text-white leading-tight mb-4">
                Nikmati Pengalaman<br><span class="text-brand-gold">Mewah & Nyaman</span>
            </h1>
            <p class="text-white/80 text-lg mb-8">Temukan kamar terbaik dengan harga terjangkau. Pesan sekarang dan dapatkan pengalaman menginap yang tak terlupakan.</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('tamu.rooms.index') }}" class="btn-primary text-lg">
                    <i class="fas fa-search mr-2"></i>Pesan Sekarang
                </a>
                <a href="#rooms" class="btn-outline text-lg">
                    <i class="fas fa-eye mr-2"></i>Lihat Kamar
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-gold-frame bg-white rounded-2xl p-6 text-center animate-fade-in-up" style="animation-delay: 0.1s">
            <span class="stat-gold-corner top-left"></span>
            <span class="stat-gold-corner bottom-right"></span>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $totalPemesanan }}</p>
            <p class="text-sm text-gray-500">Total Pemesanan</p>
        </div>
        <div class="stat-gold-frame bg-white rounded-2xl p-6 text-center animate-fade-in-up" style="animation-delay: 0.2s">
            <span class="stat-gold-corner top-left"></span>
            <span class="stat-gold-corner bottom-right"></span>
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $pendingPemesanan }}</p>
            <p class="text-sm text-gray-500">Pending</p>
        </div>
        <div class="stat-gold-frame bg-white rounded-2xl p-6 text-center animate-fade-in-up" style="animation-delay: 0.3s">
            <span class="stat-gold-corner top-left"></span>
            <span class="stat-gold-corner bottom-right"></span>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $berhasilPemesanan }}</p>
            <p class="text-sm text-gray-500">Berhasil</p>
        </div>
        <div class="stat-gold-frame bg-white rounded-2xl p-6 text-center animate-fade-in-up" style="animation-delay: 0.4s">
            <span class="stat-gold-corner top-left"></span>
            <span class="stat-gold-corner bottom-right"></span>
            <div class="w-12 h-12 bg-brand-green/10 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-door-open text-brand-green text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $kamarTersedia }}</p>
            <p class="text-sm text-gray-500">Kamar Tersedia</p>
        </div>
    </div>
</div>

<!-- Recent Reservations -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-gray-900">Pemesanan Terbaru</h2>
            <p class="text-gray-500 text-sm mt-1">Riwayat pemesanan kamar Anda</p>
        </div>
        <a href="{{ route('tamu.rooms.index') }}" class="btn-primary text-sm">
            <i class="fas fa-plus mr-1"></i>Pesan Kamar
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Check-in</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Check-out</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pemesananTerbaru as $r)
                    <tr class="hover:bg-green-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-brand-green">{{ $r->kode_kamar }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $r->room->tipe }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $r->check_in->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $r->check_out->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($r->status_reservasi === 'pending')
                                <span class="px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full"><i class="fas fa-clock mr-1"></i>Pending</span>
                            @elseif($r->status_reservasi === 'booking_berhasil')
                                <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full"><i class="fas fa-check mr-1"></i>Berhasil</span>
                            @elseif($r->status_reservasi === 'selesai')
                                <span class="px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-700 rounded-full"><i class="fas fa-flag-checkered mr-1"></i>Selesai</span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full"><i class="fas fa-times mr-1"></i>Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="fas fa-calendar-times text-4xl mb-3"></i>
                                <p class="text-gray-500">Belum ada pemesanan</p>
                                <a href="{{ route('tamu.rooms.index') }}" class="text-brand-gold hover:text-brand-gold-dark font-medium mt-2 inline-block">Pesan kamar sekarang &rarr;</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Popular Rooms Preview -->
<div id="rooms" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 mb-8">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-heading font-bold text-gray-900">Kamar Populer</h2>
        <p class="text-gray-500 mt-2">Pilihan kamar terbaik untuk kenyamanan Anda</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @php
            $popularRooms = App\Models\Room::inRandomOrder()->take(3)->get();
        @endphp
        @foreach($popularRooms as $room)
        <div class="card-premium overflow-hidden group animate-on-scroll">
            <div class="relative h-56 overflow-hidden">
                @if($room->foto)
                    <img src="{{ asset('storage/' . $room->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @endif
                <div class="absolute top-4 right-4 bg-brand-gold text-white px-3 py-1 rounded-full text-sm font-bold">
                    Rp {{ number_format($room->harga, 0, ',', '.') }}
                </div>
                <div class="absolute top-4 left-4">
                    @if($room->status === 'kosong')
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold"><i class="fas fa-check mr-1"></i>Tersedia</span>
                    @else
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold"><i class="fas fa-times mr-1"></i>Terisi</span>
                    @endif
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-heading font-bold text-gray-900 mb-1">{{ $room->kode_kamar }}</h3>
                <p class="text-gray-500 text-sm mb-3">{{ $room->tipe }} • {{ $room->bed }} Bed</p>
                <div class="flex items-center gap-1 mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <i class="fas fa-star text-brand-gold text-sm"></i>
                    @endfor
                </div>
                <a href="{{ route('tamu.reservations.create', $room) }}" class="block w-full text-center btn-primary text-sm">
                    {{ $room->status === 'kosong' ? 'Pesan Sekarang' : 'Tidak Tersedia' }}
                </a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="text-center mt-8">
        <a href="{{ route('tamu.rooms.index') }}" class="btn-outline">
            Lihat Semua Kamar <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</div>
@endsection
