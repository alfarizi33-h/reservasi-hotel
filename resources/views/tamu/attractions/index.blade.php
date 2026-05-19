@extends('layouts.tamu')
@section('title', 'Wisata Sekitar')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-900">Wisata & Aktivitas Sekitar</h1>
        <p class="text-gray-500 mt-1">Jelajahi tempat menarik di sekitar hotel</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($attractions as $attr)
        <div class="card-premium overflow-hidden group">
            <div class="h-48 bg-gradient-to-br from-brand-green/20 to-brand-gold/20 relative overflow-hidden">
                @if($attr->image)
                    <img src="{{ asset('storage/' . $attr->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        @if($attr->category === 'wisata')
                            <i class="fas fa-mountain text-5xl text-brand-green/30"></i>
                        @elseif($attr->category === 'kuliner')
                            <i class="fas fa-utensils text-5xl text-brand-gold/30"></i>
                        @elseif($attr->category === 'belanja')
                            <i class="fas fa-shopping-bag text-5xl text-brand-green/30"></i>
                        @else
                            <i class="fas fa-map-marked-alt text-5xl text-brand-gold/30"></i>
                        @endif
                    </div>
                @endif
                <div class="absolute top-3 left-3">
                    <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-semibold text-brand-green">
                        <i class="fas fa-tag mr-1"></i>{{ ucfirst($attr->category) }}
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-heading font-bold text-gray-900">{{ $attr->name }}</h3>
                <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $attr->description }}</p>
                @if($attr->distance)
                    <div class="flex items-center gap-2 mt-3 text-sm text-gray-400">
                        <i class="fas fa-map-marker-alt text-brand-gold"></i>
                        <span>{{ $attr->distance }} km dari hotel</span>
                    </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full card-premium p-12 text-center">
            <i class="fas fa-map-marked-alt text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Belum ada data wisata</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
