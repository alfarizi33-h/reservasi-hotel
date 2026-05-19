@extends('layouts.karyawan')
@section('title', 'Detail Pengaduan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('karyawan.complaints.index') }}" class="text-brand-green hover:text-brand-green-dark font-medium text-sm">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Detail Pengaduan</h2>
    </div>

    <!-- Complaint Info -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-brand-green to-brand-green-dark p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-heading font-bold text-lg">{{ $complaint->subject }}</h3>
                        <p class="text-white/70 text-sm">{{ $complaint->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                {!! $complaint->status_badge !!}
            </div>
        </div>

        <div class="p-6">
            <!-- Tamu Info -->
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 rounded-full bg-brand-green/10 flex items-center justify-center overflow-hidden">
                    @if($complaint->user->foto_profil)
                        <img src="{{ asset('storage/' . $complaint->user->foto_profil) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-lg font-semibold text-brand-green">{{ strtoupper(substr($complaint->user->username, 0, 1)) }}</span>
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $complaint->user->username }}</p>
                    <p class="text-sm text-gray-500">{{ $complaint->user->email }} • {{ $complaint->user->nomor_hp }}</p>
                </div>
            </div>

            <!-- Message -->
            <div class="mb-6">
                <h4 class="text-sm font-semibold text-gray-500 uppercase mb-3">Pesan Tamu</h4>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $complaint->message }}</p>
                </div>
            </div>

            <!-- Reply -->
            @if($complaint->reply_message)
                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase mb-3">Balasan Anda</h4>
                    <div class="bg-brand-green/5 border border-brand-green/20 rounded-xl p-4">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $complaint->reply_message }}</p>
                        <p class="text-xs text-gray-500 mt-2"><i class="far fa-clock mr-1"></i>{{ $complaint->replied_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Reply Form -->
    @if($complaint->status !== 'closed')
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">
                <i class="fas fa-reply text-brand-gold mr-2"></i>Balas Pengaduan
            </h3>
            <form action="{{ route('karyawan.complaints.reply', $complaint) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <textarea name="reply_message" rows="5" required 
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all duration-300 outline-none resize-none" 
                              placeholder="Tulis balasan Anda...">{{ old('reply_message') }}</textarea>
                    @error('reply_message')
                        <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Balasan
                    </button>
                    @if($complaint->status === 'replied')
                        <form action="{{ route('karyawan.complaints.close', $complaint) }}" method="POST" class="inline" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menutup pengaduan ini?" data-confirm-ok="Ya, Tutup" data-confirm-cancel="Batal" data-loading-message="Menutup...">
                            @csrf
                            <button type="submit" class="px-6 py-3 bg-gray-200 text-gray-600 rounded-xl hover:bg-gray-300 transition-colors font-medium">
                                <i class="fas fa-check mr-2"></i>Tutup Pengaduan
                            </button>
                        </form>
                    @endif
                </div>
            </form>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
            <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
            <p class="text-gray-600 font-medium">Pengaduan ini telah ditutup</p>
        </div>
    @endif
</div>
@endsection
