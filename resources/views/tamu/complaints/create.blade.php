@extends('layouts.tamu')
@section('title', 'Buat Pengaduan')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('tamu.complaints.index') }}" class="text-brand-green hover:text-brand-green-dark font-medium text-sm inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>Kembali ke Pengaduan
        </a>
        <h1 class="text-3xl font-heading font-bold text-gray-900 mt-4">Buat Pengaduan</h1>
        <p class="text-gray-500 mt-1">Sampaikan keluhan atau masukan Anda kepada karyawan</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-brand-green to-brand-green-dark p-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-circle text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-white font-heading font-bold text-lg">Form Pengaduan</h2>
                    <p class="text-white/70 text-sm">Isi detail pengaduan Anda</p>
                </div>
            </div>
        </div>

        <form action="{{ route('tamu.complaints.store') }}" method="POST" class="p-6">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user-tie text-brand-gold mr-2"></i>Kirim Kepada <span class="text-red-500">*</span>
                    </label>
                    <select name="assigned_to" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all duration-300 outline-none bg-white">
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('assigned_to') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->username }}
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                        <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-heading text-brand-gold mr-2"></i>Subjek <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all duration-300 outline-none" 
                           placeholder="Contoh: Masalah dengan AC kamar">
                    @error('subject')
                        <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-align-left text-brand-gold mr-2"></i>Pesan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="message" rows="6" required 
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all duration-300 outline-none resize-none" 
                              placeholder="Jelaskan detail pengaduan Anda...">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="flex gap-3 mt-8 pt-6 border-t border-gray-100">
                <button type="submit" class="btn-primary flex-1 py-3">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Pengaduan
                </button>
                <a href="{{ route('tamu.complaints.index') }}" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl hover:bg-gray-200 transition-colors text-center font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
