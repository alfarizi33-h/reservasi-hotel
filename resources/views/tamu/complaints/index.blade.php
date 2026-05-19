@extends('layouts.tamu')
@section('title', 'Pengaduan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-heading font-bold text-gray-900">Pengaduan</h1>
            <p class="text-gray-500 mt-1">Sampaikan keluhan atau masukan Anda</p>
        </div>
        <a href="{{ route('tamu.complaints.create') }}" class="btn-primary">
            <i class="fas fa-plus mr-2"></i>Buat Pengaduan
        </a>
    </div>

    @if($complaints->isEmpty())
        <div class="card-premium p-12 text-center">
            <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg mb-2">Belum ada pengaduan</p>
            <p class="text-gray-400 text-sm">Buat pengaduan baru jika Anda memiliki keluhan</p>
            <a href="{{ route('tamu.complaints.create') }}" class="btn-primary mt-6 inline-block">
                <i class="fas fa-plus mr-2"></i>Buat Pengaduan
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($complaints as $complaint)
            <div class="card-premium p-6 hover:shadow-lg transition-shadow">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="font-heading font-bold text-gray-900">{{ $complaint->subject }}</h3>
                            {!! $complaint->status_badge !!}
                        </div>
                        <p class="text-sm text-gray-600 line-clamp-2 mb-3">{{ $complaint->message }}</p>
                        <div class="flex items-center gap-4 text-xs text-gray-500">
                            <span><i class="fas fa-user-tie mr-1"></i>{{ $complaint->assignedEmployee->username }}</span>
                            <span><i class="far fa-clock mr-1"></i>{{ $complaint->created_at->diffForHumans() }}</span>
                            @if($complaint->replied_at)
                                <span class="text-green-600"><i class="fas fa-reply mr-1"></i>Dibalas {{ $complaint->replied_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <a href="{{ route('tamu.complaints.show', $complaint) }}" class="px-3 py-1.5 bg-brand-green text-white rounded-lg hover:bg-brand-green-dark transition-colors text-xs font-medium inline-flex items-center">
                            <i class="fas fa-eye mr-1"></i>Detail
                        </a>
                        @if($complaint->status !== 'closed')
                            <form action="{{ route('tamu.complaints.close', $complaint) }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menutup pengaduan ini?" data-confirm-ok="Ya, Tutup" data-confirm-cancel="Batal" data-loading-message="Menutup...">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition-colors text-xs inline-flex items-center">
                                    <i class="fas fa-check mr-1"></i>Tutup
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('tamu.complaints.destroy', $complaint) }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus...">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors text-xs inline-flex items-center">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($complaints->hasPages())
            <div class="mt-8">{{ $complaints->links() }}</div>
        @endif
    @endif
</div>
@endsection
