<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} - Resort Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.notiflix')
    <style>
        [x-cloak] { display: none !important; }

        .admin-shell {
            background:
                radial-gradient(circle at 20% 14%, rgba(201, 150, 44, 0.10), transparent 24%),
                linear-gradient(135deg, #F9FAF7 0%, #F6F3EA 52%, #F8FAFC 100%);
        }

        .admin-shell::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                radial-gradient(ellipse at center, rgba(27, 94, 55, 0.055) 0 2px, transparent 2.5px),
                radial-gradient(ellipse at center, rgba(201, 150, 44, 0.050) 0 1.5px, transparent 2px),
                linear-gradient(135deg, transparent 46%, rgba(27, 94, 55, 0.035) 47%, rgba(27, 94, 55, 0.035) 49%, transparent 50%),
                linear-gradient(45deg, transparent 46%, rgba(201, 150, 44, 0.032) 47%, rgba(201, 150, 44, 0.032) 49%, transparent 50%);
            background-position: 0 0, 26px 26px, 0 0, 0 0;
            background-size: 52px 52px, 52px 52px, 104px 104px, 104px 104px;
            opacity: 0.85;
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.82), transparent 86%);
        }

        .admin-shell::after {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(circle at 92% 8%, rgba(27, 94, 55, 0.10), transparent 22%),
                radial-gradient(circle at 12% 86%, rgba(201, 150, 44, 0.09), transparent 24%);
        }

        .admin-content {
            background: transparent;
        }

        .admin-topbar {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
        }
    </style>
</head>
<body class="admin-shell font-body" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Overlay (mobile) -->
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-brand-green text-white flex flex-col transition-transform duration-300 lg:translate-x-0">
            <!-- Logo -->
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-brand-gold rounded-lg flex items-center justify-center">
                        <i class="fas fa-hotel text-brand-green-dark"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-heading font-bold">Resort Hotel</h1>
                        <p class="text-xs text-white/60">Panel Karyawan</p>
                    </div>
                </div>
            </div>

            <!-- Nav -->
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('karyawan.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.dashboard') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-th-large w-5 text-center"></i>
                    <span class="text-sm">Dashboard</span>
                </a>
                <a href="{{ route('karyawan.rooms.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.rooms.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-door-open w-5 text-center"></i>
                    <span class="text-sm">Kelola Kamar</span>
                </a>
                <a href="{{ route('karyawan.guests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.guests.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-users w-5 text-center"></i>
                    <span class="text-sm">Kelola Tamu</span>
                </a>
                <a href="{{ route('karyawan.employees.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.employees.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-user-tie w-5 text-center"></i>
                    <span class="text-sm">Kelola Karyawan</span>
                </a>
                <a href="{{ route('karyawan.reservations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.reservations.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-calendar-check w-5 text-center"></i>
                    <span class="text-sm">Pemesanan</span>
                </a>
                <a href="{{ route('karyawan.housekeeping.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.housekeeping.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-broom w-5 text-center"></i>
                    <span class="text-sm">Housekeeping</span>
                </a>
                <a href="{{ route('karyawan.promotions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.promotions.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-tags w-5 text-center"></i>
                    <span class="text-sm">Kelola Promo</span>
                </a>
                <a href="{{ route('karyawan.complaints.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.complaints.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-exclamation-circle w-5 text-center"></i>
                    <span class="text-sm">Pengaduan</span>
                    @php $pendingComplaints = \App\Models\Complaint::whereIn('status', ['pending', 'read'])->count(); @endphp
                    @if($pendingComplaints > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">{{ $pendingComplaints }}</span>
                    @endif
                </a>
                <a href="{{ route('karyawan.reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.reports.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                    <i class="fas fa-chart-bar w-5 text-center"></i>
                    <span class="text-sm">Laporan</span>
                </a>
                <div class="pt-4 mt-4 border-t border-white/10">
                    <p class="px-4 text-xs text-white/40 uppercase font-semibold mb-2">Lainnya</p>
                    <a href="{{ route('karyawan.activity-logs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.activity-logs.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                        <i class="fas fa-history w-5 text-center"></i>
                        <span class="text-sm">Activity Log</span>
                    </a>
                    <a href="{{ route('karyawan.notifications.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.notifications.*') ? 'bg-brand-gold text-brand-green-dark font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }} transition-all duration-300">
                        <i class="fas fa-bell w-5 text-center"></i>
                        <span class="text-sm">Notifikasi</span>
                        @php $unreadNotif = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                        @if($unreadNotif > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">{{ $unreadNotif }}</span>
                        @endif
                    </a>
                </div>
            </nav>

            <!-- Profile -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-brand-gold/20 flex items-center justify-center overflow-hidden">
                        @if(auth()->user()->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-brand-gold font-semibold">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->username }}</p>
                        <p class="text-xs text-white/50">Karyawan</p>
                    </div>
                </div>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('karyawan.profile') }}" class="flex-1 text-center text-xs bg-white/10 hover:bg-white/20 py-2 rounded-lg transition-colors">
                        <i class="fas fa-user mr-1"></i>Profil
                    </a>
                    <form method="POST" action="{{ route('karyawan.logout') }}" class="flex-1" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin keluar dari akun ini?" data-confirm-ok="Ya, Keluar" data-confirm-cancel="Batal" data-loading-message="Keluar...">
                        @csrf
                        <button type="submit" class="w-full text-center text-xs bg-red-500/20 hover:bg-red-500/30 text-red-300 py-2 rounded-lg transition-colors">
                            <i class="fas fa-sign-out-alt mr-1"></i>Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top bar -->
            <header class="admin-topbar border-b border-white/70 px-4 sm:px-6 py-4 flex items-center justify-between shadow-sm shadow-slate-200/40">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                    <i class="fas fa-bars text-gray-600"></i>
                </button>
                <h2 class="text-lg font-heading font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h2>
                <div class="text-sm text-gray-500">{{ now()->format('d M Y') }}</div>
            </header>

            <main class="admin-content flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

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
