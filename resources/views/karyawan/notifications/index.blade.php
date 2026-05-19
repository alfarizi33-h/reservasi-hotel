@extends('layouts.karyawan')
@section('title', 'Notifikasi')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Notifikasi</h2>
        <p class="text-gray-500 text-sm mt-1">{{ $unreadCount }} belum dibaca</p>
    </div>
    @if($unreadCount > 0)
        <form action="{{ route('karyawan.notifications.read-all') }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menandai semua notifikasi sebagai dibaca?" data-confirm-ok="Ya, Tandai" data-confirm-cancel="Batal" data-loading-message="Menandai notifikasi...">
            @csrf
            <button type="submit" class="btn-secondary text-sm"><i class="fas fa-check-double mr-1"></i>Tandai Semua Dibaca</button>
        </form>
    @endif
</div>

<div class="space-y-3">
    @forelse($notifications as $notif)
    <div class="card-premium p-4 flex items-start gap-4 {{ !$notif->is_read ? 'border-l-4 border-brand-gold bg-yellow-50/30' : '' }}">
        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0
            {{ $notif->type === 'reservation_confirmed' ? 'bg-green-100 text-green-600' : '' }}
            {{ $notif->type === 'reservation_rejected' ? 'bg-red-100 text-red-600' : '' }}
            {{ $notif->type === 'new_message' ? 'bg-blue-100 text-blue-600' : '' }}">
            @if($notif->type === 'reservation_confirmed')
                <i class="fas fa-check"></i>
            @elseif($notif->type === 'reservation_rejected')
                <i class="fas fa-times"></i>
            @else
                <i class="fas fa-comment"></i>
            @endif
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm text-gray-800">{{ $notif->message }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            @if(!$notif->is_read)
                <form action="{{ route('karyawan.notifications.read', $notif) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-brand-green hover:text-brand-green-dark" title="Tandai dibaca"><i class="fas fa-eye"></i></button>
                </form>
            @endif
            <form action="{{ route('karyawan.notifications.destroy', $notif) }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-400 hover:text-red-600" title="Hapus"><i class="fas fa-trash"></i></button>
            </form>
        </div>
    </div>
    @empty
    <div class="card-premium p-12 text-center">
        <i class="fas fa-bell-slash text-5xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">Tidak ada notifikasi</p>
    </div>
    @endforelse
</div>

@if($notifications->hasPages())
    <div class="mt-6">{{ $notifications->links() }}</div>
@endif
@endsection
