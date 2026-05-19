@extends('layouts.tamu')
@section('title', 'Profil')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-900">Profil Saya</h1>
        <p class="text-gray-500 mt-1">Kelola informasi akun Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="card-premium p-6 text-center sticky top-24">
                <div class="w-24 h-24 rounded-full bg-brand-green/10 flex items-center justify-center mx-auto mb-4 overflow-hidden">
                    @if(auth()->user()->foto_profil)
                        <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl font-bold text-brand-green">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                    @endif
                </div>
                <h3 class="text-xl font-heading font-bold text-gray-900">{{ auth()->user()->username }}</h3>
                <p class="text-gray-500 text-sm">{{ auth()->user()->email }}</p>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                        <i class="fas fa-map-marker-alt text-brand-gold"></i>
                        <span>{{ auth()->user()->asal_kota ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card-premium p-6 sm:p-8">
                <h3 class="text-lg font-heading font-bold text-gray-900 mb-6">Edit Profil</h3>
                <form method="POST" action="{{ route('tamu.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                            <input type="text" name="username" value="{{ auth()->user()->username }}" required class="input-premium">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" required class="input-premium">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Asal Kota</label>
                            <input type="text" name="asal_kota" value="{{ auth()->user()->asal_kota }}" required class="input-premium">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Umur</label>
                            <input type="number" name="umur" value="{{ auth()->user()->umur }}" required min="17" class="input-premium">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap" required rows="2" class="input-premium resize-none">{{ auth()->user()->alamat_lengkap }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP</label>
                            <input type="text" name="nomor_hp" value="{{ auth()->user()->nomor_hp }}" required class="input-premium">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                            <input type="file" name="foto_profil" accept="image/*" class="input-premium py-2">
                        </div>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="card-premium p-6 sm:p-8">
                <h3 class="text-lg font-heading font-bold text-gray-900 mb-6">Ubah Password</h3>
                <form method="POST" action="{{ route('tamu.profile.update-password') }}" class="space-y-5 max-w-md">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                        <input type="password" name="current_password" required class="input-premium">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                        <input type="password" name="password" required class="input-premium">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required class="input-premium">
                    </div>
                    <button type="submit" class="btn-secondary">
                        <i class="fas fa-key mr-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
