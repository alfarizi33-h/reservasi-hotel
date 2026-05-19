@extends('layouts.tamu')
@section('title', 'Loyalty Points')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-900">Program Loyalitas</h1>
        <p class="text-gray-500 mt-1">Kumpulkan poin dan dapatkan reward eksklusif</p>
    </div>

    <!-- Points Card -->
    <div class="card-premium p-8 bg-gradient-to-br from-brand-green to-brand-green-dark text-white mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-brand-gold/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div>
                    <p class="text-white/70 text-sm">Total Poin Anda</p>
                    <p class="text-5xl font-bold mt-1">{{ number_format($loyalty->total_earned) }}</p>
                    <p class="text-white/70 text-sm mt-2">poin ({{ $loyalty->points }} poin tersedia)</p>
                </div>
                <div class="text-center sm:text-right">
                    <span class="inline-block px-4 py-2 bg-brand-gold text-brand-green-dark rounded-full font-bold text-lg">
                        <i class="fas fa-crown mr-2"></i>{{ $currentTier['name'] ?? 'Bronze' }}
                    </span>
                    <p class="text-white/70 text-sm mt-2">{{ $currentTier['benefit'] ?? 'Member Area' }}</p>
                </div>
            </div>
            <div class="mt-6">
                <div class="flex justify-between text-sm text-white/70 mb-2">
                    <span>{{ $loyalty->total_earned }} poin</span>
                    @if($nextTier)
                        <span>{{ $nextTier['min'] }} poin</span>
                    @endif
                </div>
                <div class="w-full bg-white/20 rounded-full h-3">
                    @if($nextTier)
                        @php $progress = min(100, (($loyalty->total_earned - $currentTier['min']) / ($nextTier['min'] - $currentTier['min'])) * 100) @endphp
                        <div class="bg-brand-gold h-3 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                    @else
                        <div class="bg-brand-gold h-3 rounded-full" style="width: 100%"></div>
                    @endif
                </div>
                @if($nextTier)
                    <p class="text-white/70 text-sm mt-2">{{ $nextTier['min'] - $loyalty->total_earned }} poin lagi menuju {{ $nextTier['name'] }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Tiers -->
    <div class="card-premium p-6 mb-8">
        <h3 class="text-lg font-heading font-bold text-gray-900 mb-6">Level Membership</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($tiers as $tier)
            <div class="text-center p-4 rounded-xl {{ ($currentTier['name'] ?? 'Bronze') === $tier['name'] ? 'bg-brand-green/10 border-2 border-brand-green' : 'bg-gray-50' }}">
                <div class="w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center" style="background-color: {{ $tier['color'] }}20">
                    <i class="fas fa-crown" style="color: {{ $tier['color'] }}"></i>
                </div>
                <h4 class="font-bold text-gray-900">{{ $tier['name'] }}</h4>
                <p class="text-xs text-gray-500 mt-1">{{ $tier['min'] }} - {{ $tier['max'] >= 999999 ? '∞' : number_format($tier['max']) }} poin</p>
                <p class="text-xs text-brand-green mt-2 font-medium">{{ $tier['benefit'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Active Promotions -->
    <div class="card-premium p-6">
        <h3 class="text-lg font-heading font-bold text-gray-900 mb-6"><i class="fas fa-gift text-brand-gold mr-2"></i>Promo Spesial</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($promotions as $promo)
            <div class="bg-gradient-to-r from-brand-gold/10 to-brand-green/10 rounded-xl p-5 flex items-center gap-4">
                <div class="w-16 h-16 bg-brand-gold rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl font-bold text-white">{{ $promo->discount_percent }}%</span>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-gray-900">{{ $promo->title }}</h4>
                    <p class="text-sm text-gray-500 mt-1">{{ $promo->description }}</p>
                    @if($promo->code)
                        <span class="inline-block mt-2 bg-white px-3 py-1 rounded-lg text-xs font-mono font-bold text-brand-green border border-brand-green/20">{{ $promo->code }}</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8 text-gray-400">
                <i class="fas fa-gift text-3xl mb-2"></i>
                <p>Tidak ada promo aktif saat ini</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
