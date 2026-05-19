@extends('layouts.tamu')
@section('title', 'Pesan Kamar')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-heading font-bold text-gray-900">Pesan Kamar</h1>
        <p class="text-gray-500 mt-2">Pilih kamar yang sesuai dengan kebutuhan Anda</p>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <form method="GET" action="{{ route('tamu.rooms.index') }}" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Tipe Kamar</label>
                <select name="tipe" class="input-premium py-2.5 text-sm">
                    <option value="">Semua Tipe</option>
                    <option value="Standard" {{ request('tipe') === 'Standard' ? 'selected' : '' }}>Standard</option>
                    <option value="Deluxe" {{ request('tipe') === 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                    <option value="Suite" {{ request('tipe') === 'Suite' ? 'selected' : '' }}>Suite</option>
                    <option value="Family" {{ request('tipe') === 'Family' ? 'selected' : '' }}>Family</option>
                </select>
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Bed</label>
                <select name="bed" class="input-premium py-2.5 text-sm">
                    <option value="">Semua Bed</option>
                    <option value="Single" {{ request('bed') === 'Single' ? 'selected' : '' }}>Single</option>
                    <option value="Double" {{ request('bed') === 'Double' ? 'selected' : '' }}>Double</option>
                </select>
            </div>
            <div class="flex-1 min-w-[120px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Harga Min</label>
                <input type="number" name="harga_min" value="{{ request('harga_min') }}" placeholder="Min" class="input-premium py-2.5 text-sm">
            </div>
            <div class="flex-1 min-w-[120px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Harga Max</label>
                <input type="number" name="harga_max" value="{{ request('harga_max') }}" placeholder="Max" class="input-premium py-2.5 text-sm">
            </div>
            <div class="flex-1 min-w-[150px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status" class="input-premium py-2.5 text-sm">
                    <option value="">Semua</option>
                    <option value="kosong" {{ request('status') === 'kosong' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ request('status') === 'terisi' ? 'selected' : '' }}>Terisi</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-secondary py-2.5 px-6 text-sm">
                    <i class="fas fa-search mr-1"></i>Filter
                </button>
                <a href="{{ route('tamu.rooms.index') }}" class="bg-gray-200 text-gray-600 px-4 py-2.5 rounded-xl hover:bg-gray-300 transition-colors text-sm">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Room Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($rooms as $room)
        @php
            $inWishlist = $room->wishlists()->where('user_id', auth()->id())->exists();
            $isBookable = $room->is_bookable;
            $hkStatus = $room->housekeeping_status_text;
            $hkStatusColor = match($hkStatus) {
                'Tersedia' => 'green',
                'Terisi' => 'red',
                'Kotor - Belum Siap' => 'orange',
                'Sedang Dibersihkan' => 'yellow',
                'Perlu Perbaikan' => 'red',
                default => 'gray',
            };
        @endphp
        <div class="card-premium overflow-hidden group animate-on-scroll">
            <div class="relative h-56 overflow-hidden">
                @if($room->foto)
                    <img src="{{ asset('storage/' . $room->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-brand-green/20 to-brand-gold/20 flex items-center justify-center">
                        <i class="fas fa-bed text-6xl text-brand-green/30"></i>
                    </div>
                @endif
                <div class="absolute top-4 right-4 bg-brand-gold text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                    Rp {{ number_format($room->harga, 0, ',', '.') }}
                </div>
                <div class="absolute top-4 left-4 flex flex-col gap-1">
                    <span class="bg-{{ $hkStatusColor }}-500/90 backdrop-blur text-white px-3 py-1 rounded-full text-xs font-semibold">
                        <i class="fas fa-{{ $hkStatusColor === 'green' ? 'check' : ($hkStatusColor === 'red' ? 'times' : 'exclamation') }} mr-1"></i>{{ $hkStatus }}
                    </span>
                </div>
                <!-- Wishlist Button -->
                <form action="{{ route('tamu.wishlist.toggle', $room) }}" method="POST" class="absolute top-4 right-4 z-10">
                    @csrf
                    <button type="submit" class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center hover:bg-white transition-colors shadow-lg">
                        <i class="fas fa-heart {{ $inWishlist ? 'text-red-500' : 'text-gray-300' }}"></i>
                    </button>
                </form>
            </div>
            <div class="p-5">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <h3 class="text-lg font-heading font-bold text-gray-900">{{ $room->kode_kamar }}</h3>
                        <p class="text-brand-green text-sm font-medium">{{ $room->tipe }}</p>
                    </div>
                    <div class="flex items-center gap-1">
                        @for($i = 0; $i < 5; $i++)
                            <i class="fas fa-star text-brand-gold text-xs"></i>
                        @endfor
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                    <span><i class="fas fa-bed mr-1"></i>{{ $room->bed }} Bed</span>
                    <span><i class="fas fa-info-circle mr-1 text-{{ $hkStatusColor }}-500"></i>{{ $hkStatus }}</span>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <div>
                        <span class="text-2xl font-bold text-brand-green">Rp {{ number_format($room->harga, 0, ',', '.') }}</span>
                        <span class="text-gray-400 text-sm">/malam</span>
                    </div>
                    @if($isBookable)
                        <a href="{{ route('tamu.reservations.create', $room) }}" class="bg-brand-green text-white px-4 py-2 rounded-lg hover:bg-brand-green-dark transition-colors text-sm font-medium">
                            Pesan <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    @else
                        <button disabled class="bg-gray-200 text-gray-400 px-4 py-2 rounded-lg cursor-not-allowed text-sm">
                            <i class="fas fa-ban mr-1"></i>Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-16">
            <i class="fas fa-search text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Tidak ada kamar yang sesuai dengan filter</p>
            <a href="{{ route('tamu.rooms.index') }}" class="text-brand-gold hover:text-brand-gold-dark font-medium mt-2 inline-block">Reset filter</a>
        </div>
        @endforelse
    </div>

    @if($rooms->hasPages())
        <div class="mt-8">{{ $rooms->links() }}</div>
    @endif
</div>
@endsection
