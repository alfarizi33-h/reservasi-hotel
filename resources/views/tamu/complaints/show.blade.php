@extends('layouts.tamu')
@section('title', 'Detail Pengaduan')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('tamu.complaints.index') }}" class="text-brand-green hover:text-brand-green-dark font-medium text-sm inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>Kembali ke Pengaduan
        </a>
        <h1 class="text-3xl font-heading font-bold text-gray-900 mt-4">Detail Pengaduan</h1>
    </div>

    <!-- Complaint Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-6">
        <!-- Header -->
        <div class="bg-gradient-to-r from-brand-green to-brand-green-dark p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-white font-heading font-bold text-lg">{{ $complaint->subject }}</h2>
                        <p class="text-white/70 text-sm">{{ $complaint->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                {!! $complaint->status_badge !!}
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Pesan Anda</h3>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $complaint->message }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 text-sm text-gray-500 mb-6">
                <span><i class="fas fa-user-tie mr-2 text-brand-green"></i>Dikirim ke: <strong class="text-gray-700">{{ $complaint->assignedEmployee->username }}</strong></span>
            </div>

            @if($complaint->reply_message)
                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Balasan Karyawan</h3>
                    <div class="bg-brand-green/5 border border-brand-green/20 rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-8 h-8 bg-brand-green rounded-full flex items-center justify-center">
                                <i class="fas fa-user-tie text-white text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $complaint->assignedEmployee->username }}</p>
                                <p class="text-xs text-gray-500">{{ $complaint->replied_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $complaint->reply_message }}</p>
                    </div>
                </div>
            @else
                <div class="border-t border-gray-100 pt-6 text-center py-8">
                    <i class="fas fa-clock text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Menunggu balasan dari karyawan</p>
                </div>
            @endif
        </div>

        <!-- Footer Actions -->
        @if($complaint->status !== 'closed')
            <div class="px-6 pb-6">
                <form action="{{ route('tamu.complaints.close', $complaint) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menutup pengaduan ini?" data-confirm-ok="Ya, Tutup" data-confirm-cancel="Batal" data-loading-message="Menutup...">
                    @csrf
                    <button type="submit" class="px-6 py-2 bg-gray-200 text-gray-600 rounded-xl hover:bg-gray-300 transition-colors font-medium">
                        <i class="fas fa-check mr-2"></i>Tutup Pengaduan
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
