<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Resort Hotel' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.notiflix')
    <style>
        [x-cloak] { display: none !important; }
        body {
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1920&q=80') center/cover fixed;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(250, 250, 245, 0.88);
            z-index: -1;
        }
        .corner-decoration {
            position: fixed;
            pointer-events: none;
            z-index: 0;
        }
        .corner-decoration.top-left {
            top: 0;
            left: 0;
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, #1B5E37 0%, #1B5E37 40%, #C9962C 40%, #C9962C 60%, transparent 60%);
            clip-path: polygon(0 0, 100% 0, 0 100%);
            opacity: 0.9;
        }
        .corner-decoration.top-right {
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: linear-gradient(225deg, #1B5E37 0%, #1B5E37 40%, #C9962C 40%, #C9962C 60%, transparent 60%);
            clip-path: polygon(0 0, 100% 0, 100% 100%);
            opacity: 0.9;
        }
        .corner-decoration.bottom-left {
            bottom: 0;
            left: 0;
            width: 250px;
            height: 250px;
            background: linear-gradient(45deg, #1B5E37 0%, #1B5E37 40%, #C9962C 40%, #C9962C 60%, transparent 60%);
            clip-path: polygon(0 0, 0 100%, 100% 100%);
            opacity: 0.7;
        }
        .corner-decoration.bottom-right {
            bottom: 0;
            right: 0;
            width: 250px;
            height: 250px;
            background: linear-gradient(315deg, #1B5E37 0%, #1B5E37 40%, #C9962C 40%, #C9962C 60%, transparent 60%);
            clip-path: polygon(100% 0, 0 100%, 100% 100%);
            opacity: 0.7;
        }
        @media (max-width: 768px) {
            .corner-decoration {
                width: 150px !important;
                height: 150px !important;
            }
            .corner-decoration.bottom-left,
            .corner-decoration.bottom-right {
                width: 120px !important;
                height: 120px !important;
            }
        }
    </style>
</head>
<body class="font-body" x-data="{ mobileMenu: false, profileMenu: false }">
    <!-- Corner Decorations -->
    <div class="corner-decoration top-left"></div>
    <div class="corner-decoration top-right"></div>
    <div class="corner-decoration bottom-left"></div>
    <div class="corner-decoration bottom-right"></div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-lg border-b border-gray-200/50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('tamu.dashboard') }}" class="flex items-center gap-2">
                        <div class="w-9 h-9 bg-brand-green rounded-lg flex items-center justify-center">
                            <i class="fas fa-hotel text-brand-gold"></i>
                        </div>
                        <span class="text-xl font-heading font-bold text-brand-green hidden sm:block">Resort Hotel</span>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('tamu.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.dashboard') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-home mr-1"></i>Beranda
                    </a>
                    <a href="{{ route('tamu.rooms.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.rooms.*') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-bed mr-1"></i>Pesan Kamar
                    </a>
                    <a href="{{ route('tamu.wishlist.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.wishlist.*') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-heart mr-1"></i>Wishlist
                    </a>
                    <a href="{{ route('tamu.reservations.history') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.reservations.*') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-history mr-1"></i>Riwayat
                    </a>
                    <a href="{{ route('tamu.albums.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.albums.*') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-camera mr-1"></i>Album
                    </a>
                    <a href="{{ route('tamu.complaints.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.complaints.*') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-exclamation-circle mr-1"></i>Pengaduan
                    </a>
                    <a href="{{ route('tamu.loyalty.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.loyalty.*') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-crown mr-1"></i>Loyalty
                    </a>
                    <a href="{{ route('tamu.lucky-spin.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.lucky-spin.*') ? 'bg-brand-green text-white' : 'text-gray-600 hover:text-brand-green hover:bg-green-50' }} transition-all duration-300">
                        <i class="fas fa-clover mr-1"></i>Lucky Spin
                    </a>
                </div>

                <!-- Profile -->
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <button @click="profileMenu = !profileMenu" class="flex items-center gap-2 p-1 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-8 h-8 rounded-full bg-brand-green flex items-center justify-center overflow-hidden">
                                @if(auth()->user()->foto_profil)
                                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-white text-sm font-semibold">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                                @endif
                            </div>
                            <span class="text-sm font-medium text-gray-700 hidden sm:block">{{ auth()->user()->username }}</span>
                            <i class="fas fa-chevron-down text-xs text-gray-400 hidden sm:block"></i>
                        </button>
                        <div x-show="profileMenu" @click.away="profileMenu = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2">
                            <a href="{{ route('tamu.profile') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-brand-green transition-colors">
                                <i class="fas fa-user w-4"></i>Profil
                            </a>
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('tamu.logout') }}" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin keluar dari akun ini?" data-confirm-ok="Ya, Keluar" data-confirm-cancel="Batal" data-loading-message="Keluar...">
                                @csrf
                                <button type="submit" class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt w-4"></i>Keluar
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Mobile menu button -->
                    <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-bars text-gray-600"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-transition class="md:hidden bg-white border-t border-gray-100">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('tamu.dashboard') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.dashboard') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-home w-5"></i>Beranda
                </a>
                <a href="{{ route('tamu.rooms.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.rooms.*') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-bed w-5"></i>Pesan Kamar
                </a>
                <a href="{{ route('tamu.wishlist.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.wishlist.*') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-heart w-5"></i>Wishlist
                </a>
                <a href="{{ route('tamu.reservations.history') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.reservations.*') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-history w-5"></i>Riwayat
                </a>
                <a href="{{ route('tamu.albums.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.albums.*') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-camera w-5"></i>Album
                </a>
                <a href="{{ route('tamu.complaints.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.complaints.*') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-exclamation-circle w-5"></i>Pengaduan
                </a>
                <a href="{{ route('tamu.loyalty.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.loyalty.*') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-crown w-5"></i>Loyalty
                </a>
                <a href="{{ route('tamu.lucky-spin.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('tamu.lucky-spin.*') ? 'bg-brand-green text-white' : 'text-gray-600' }}">
                    <i class="fas fa-clover w-5"></i>Lucky Spin
                </a>
                <hr class="my-2 border-gray-100">
                <a href="{{ route('tamu.profile') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium text-gray-600">
                    <i class="fas fa-user w-5"></i>Profil
                </a>
                <form method="POST" action="{{ route('tamu.logout') }}" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin keluar dari akun ini?" data-confirm-ok="Ya, Keluar" data-confirm-cancel="Batal" data-loading-message="Keluar...">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-2 rounded-lg text-sm font-medium text-red-600">
                        <i class="fas fa-sign-out-alt w-5"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16 min-h-screen relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-brand-green-dark text-white mt-16 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 bg-brand-gold rounded-lg flex items-center justify-center">
                            <i class="fas fa-hotel text-brand-green-dark"></i>
                        </div>
                        <span class="text-xl font-heading font-bold">Resort Hotel</span>
                    </div>
                    <p class="text-white/70 text-sm leading-relaxed max-w-md">Nikmati pengalaman menginap mewah dengan pelayanan terbaik. Kami menyediakan kamar berkualitas dengan harga terjangkau untuk kenyamanan Anda.</p>
                    <div class="flex gap-3 mt-4">
                        <a href="https://www.facebook.com/hotelsantikabukittinggi" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-brand-gold transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/hotelsantikabukittinggi?igsh=MXBxcjJ4YXA3aWk1bA==" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-brand-gold transition-colors"><i class="fab fa-instagram"></i></a>
                        <a href="https://x.com/santikatasik" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-brand-gold transition-colors"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-heading font-semibold mb-4 text-brand-gold">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-white/70">
                        <li><a href="{{ route('tamu.dashboard') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('tamu.rooms.index') }}" class="hover:text-white transition-colors">Pesan Kamar</a></li>
                        <li><a href="{{ route('tamu.wishlist.index') }}" class="hover:text-white transition-colors">Wishlist</a></li>
                        <li><a href="{{ route('tamu.reservations.history') }}" class="hover:text-white transition-colors">Riwayat</a></li>
                        <li><a href="{{ route('tamu.albums.index') }}" class="hover:text-white transition-colors">Album Kenangan</a></li>
                        <li><a href="{{ route('tamu.complaints.index') }}" class="hover:text-white transition-colors">Pengaduan</a></li>
                        <li><a href="{{ route('tamu.loyalty.index') }}" class="hover:text-white transition-colors">Loyalty</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-heading font-semibold mb-4 text-brand-gold">Kontak</h4>
                    <ul class="space-y-2 text-sm text-white/70">
                        <li class="flex items-center gap-2"><i class="fas fa-phone text-brand-gold"></i>(0752) 6480000</li>
                        <li class="flex items-center gap-2"><i class="fas fa-envelope text-brand-gold"></i>info@resorthotel.com</li>
                        <li class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-brand-gold"></i>Jl. Tuanku Nan Renceh No. 33 Bukittinggi</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 mt-8 pt-8 text-center text-sm text-white/50">
                <p>&copy; {{ date('Y') }} Resort Hotel. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/6289660863388" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 hover:scale-110 transition-all duration-300 group">
        <i class="fab fa-whatsapp text-white text-3xl"></i>
        <span class="absolute right-full mr-3 bg-white text-gray-800 text-sm font-medium px-3 py-2 rounded-lg shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap">
            Chat via WhatsApp
        </span>
    </a>
</body>
</html>
