@extends('layouts.tamu')
@section('title', 'Tambah Foto Album')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('tamu.albums.index') }}" class="text-brand-green hover:text-brand-green-dark font-medium text-sm inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>Kembali ke Album
        </a>
        <h1 class="text-3xl font-heading font-bold text-gray-900 mt-4">Tambah Foto ke Album</h1>
        <p class="text-gray-500 mt-1">Abadikan momen berharga selama menginap</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-brand-green to-brand-green-dark p-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-camera text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-white font-heading font-bold text-lg">Upload Foto Baru</h2>
                    <p class="text-white/70 text-sm">Isi detail foto kenangan Anda</p>
                </div>
            </div>
        </div>

        <form action="{{ route('tamu.albums.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-heading text-brand-gold mr-2"></i>Judul Foto <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}" required 
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all duration-300 outline-none" 
                               placeholder="Contoh: Sunset di Balkon Kamar">
                        @error('title')
                            <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left text-brand-gold mr-2"></i>Deskripsi
                        </label>
                        <textarea name="description" rows="4" 
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all duration-300 outline-none resize-none" 
                                  placeholder="Ceritakan momen ini...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-link text-brand-gold mr-2"></i>Kaitkan dengan Pemesanan
                        </label>
                        <select name="reservation_id" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all duration-300 outline-none bg-white">
                            <option value="">-- Pilih Pemesanan (Opsional) --</option>
                            @foreach($reservations as $r)
                                <option value="{{ $r->id }}" {{ old('reservation_id') == $r->id ? 'selected' : '' }}>
                                    {{ $r->kode_kamar }} - {{ $r->check_in->format('d/m/Y') }} s/d {{ $r->check_out->format('d/m/Y') }}
                                </option>
                            @endforeach
                        </select>
                        @error('reservation_id')
                            <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column - Photo Upload -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-image text-brand-gold mr-2"></i>Upload Foto <span class="text-red-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-brand-green hover:bg-green-50/30 transition-all duration-300 cursor-pointer" 
                         onclick="document.getElementById('photo-input').click()">
                        <input type="file" name="photo" id="photo-input" accept="image/jpeg,image/png,image/jpg" required class="hidden" onchange="previewImage(this)">
                        <div id="preview-container">
                            <div class="w-20 h-20 bg-brand-green/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-cloud-upload-alt text-3xl text-brand-green"></i>
                            </div>
                            <p class="text-gray-600 font-medium mb-1">Klik untuk memilih foto</p>
                            <p class="text-gray-400 text-xs">JPEG, PNG, JPG (Max 2MB)</p>
                        </div>
                        <img id="preview" class="hidden max-h-64 mx-auto rounded-xl shadow-lg">
                    </div>
                    @error('photo')
                        <p class="text-red-500 text-xs mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="flex gap-3 mt-8 pt-6 border-t border-gray-100">
                <button type="submit" class="btn-primary flex-1 py-3">
                    <i class="fas fa-save mr-2"></i>Simpan Foto
                </button>
                <a href="{{ route('tamu.albums.index') }}" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl hover:bg-gray-200 transition-colors text-center font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview').classList.remove('hidden');
            document.getElementById('preview-container').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
