@extends('layouts.tamu')
@section('title', 'Wishlist')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-900">Wishlist Saya</h1>
        <p class="text-gray-500 mt-1">Kamar favorit yang Anda simpan</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($wishlists as $w)
        <div class="card-premium overflow-hidden group">
            <div class="relative h-48 overflow-hidden">
                @if($w->room->foto)
                    <img src="{{ asset('storage/' . $w->room->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-brand-green/20 to-brand-gold/20 flex items-center justify-center">
                        <i class="fas fa-bed text-5xl text-brand-green/30"></i>
                    </div>
                @endif
                <button form="wishlistForm{{ $w->room->id }}" class="absolute top-3 right-3 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center hover:bg-red-50 transition-colors">
                    <i class="fas fa-heart text-red-500"></i>
                </button>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-heading font-bold text-gray-900">{{ $w->room->kode_kamar }}</h3>
                <p class="text-brand-green text-sm font-medium">{{ $w->room->tipe }} • {{ $w->room->bed }} Bed</p>
                <div class="flex items-center justify-between mt-4">
                    <span class="text-xl font-bold text-brand-green">Rp {{ number_format($w->room->harga, 0, ',', '.') }}<span class="text-sm font-normal text-gray-400">/malam</span></span>
                    @if($w->room->status === 'kosong')
                        <a href="{{ route('tamu.reservations.create', $w->room) }}" class="btn-primary text-sm py-2 px-4">Pesan</a>
                    @else
                        <span class="text-sm text-red-500 font-medium">Terisi</span>
                    @endif
                </div>
            </div>
        </div>
        <form id="wishlistForm{{ $w->room->id }}" action="{{ route('tamu.wishlist.toggle', $w->room) }}" method="POST" class="hidden">
            @csrf
        </form>
        @empty
        <div class="col-span-full card-premium p-12 text-center">
            <i class="fas fa-heart text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg mb-2">Wishlist Anda kosong</p>
            <p class="text-gray-400 text-sm mb-4">Simpan kamar favorit Anda untuk memudahkan pemesanan</p>
            <a href="{{ route('tamu.rooms.index') }}" class="btn-primary"><i class="fas fa-search mr-2"></i>Jelajahi Kamar</a>
        </div>
        @endforelse
    </div>

    @if($wishlists->hasPages())<div class="mt-8">{{ $wishlists->links() }}</div>@endif
</div>
@endsection
