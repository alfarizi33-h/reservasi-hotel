<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Tamu - Resort Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @include('partials.notiflix')
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .animate-delay-100 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-200 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-300 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-400 { animation-delay: 0.4s; opacity: 0; }

        .floating-input:focus ~ label,
        .floating-input:not(:placeholder-shown) ~ label {
            transform: translateY(-28px) scale(0.85);
            color: #C9962C;
        }
        .floating-input:focus ~ .input-icon {
            color: #C9962C;
        }

        .spinner {
            border: 3px solid rgba(255,255,255,0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="font-body min-h-screen relative overflow-hidden" x-data="loginForm()">
    <!-- Background Image -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1920&q=80" alt="Resort Hotel" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-green-dark/90 via-brand-green/70 to-black/40"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 min-h-screen flex">
        <!-- Left Side: Branding (60%) -->
        <div class="hidden lg:flex lg:w-[60%] flex-col justify-center px-16 xl:px-24 text-white">
            <div class="animate-fade-in-up animate-delay-100">
                <div class="flex items-center gap-3 mb-12">
                    <div class="w-14 h-14 bg-brand-gold rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-hotel text-brand-green-dark text-2xl"></i>
                    </div>
                    <span class="text-3xl font-heading font-bold">Resort Hotel</span>
                </div>
            </div>

            <div class="animate-fade-in-up animate-delay-200">
                <h1 class="text-5xl xl:text-6xl font-heading font-bold leading-tight mb-6">Nikmati Pengalaman<br>Mewah Bersama Kami</h1>
                <p class="text-lg text-white/80 leading-relaxed max-w-lg mb-10">Temukan kamar terbaik untuk menginap dengan harga terbaik dan pelayanan premium yang tak terlupakan.</p>
            </div>

            <div class="animate-fade-in-up animate-delay-300">
                <a href="{{ route('tamu.register') }}" class="inline-flex items-center gap-2 border-2 border-brand-gold text-brand-gold px-8 py-3.5 rounded-lg font-semibold hover:bg-brand-gold hover:text-white transition-all duration-300">
                    DAFTAR SEKARANG <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="mt-16 flex items-center gap-12 animate-fade-in-up animate-delay-400">
                <div class="text-center">
                    <p class="text-4xl font-bold text-brand-gold">500+</p>
                    <p class="text-sm text-white/70 mt-1">Kamar</p>
                </div>
                <div class="text-center">
                    <p class="text-4xl font-bold text-brand-gold">10K+</p>
                    <p class="text-sm text-white/70 mt-1">Tamu</p>
                </div>
                <div class="text-center">
                    <p class="text-4xl font-bold text-brand-gold">4.9</p>
                    <p class="text-sm text-white/70 mt-1">Rating</p>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form (40%) -->
        <div class="w-full lg:w-[40%] flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md animate-fade-in-up animate-delay-200">
                <!-- Glass Card -->
                <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 md:p-10 shadow-2xl">
                    <div class="text-center mb-8">
                        <div class="lg:hidden flex items-center justify-center gap-3 mb-6">
                            <div class="w-12 h-12 bg-brand-gold rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-hotel text-brand-green-dark text-xl"></i>
                            </div>
                            <span class="text-2xl font-heading font-bold text-white">Resort Hotel</span>
                        </div>
                        <h2 class="text-3xl font-heading font-bold text-white mb-2">Selamat Datang</h2>
                        <p class="text-white/70">Masuk ke akun tamu Anda</p>
                    </div>

                    <form method="POST" action="{{ route('tamu.login') }}" @submit.prevent="handleSubmit" class="space-y-6">
                        @csrf

                        <!-- Username -->
                        <div class="relative">
                            <i class="fas fa-user input-icon absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold transition-colors duration-300"></i>
                            <input type="text" name="username" id="username" value="{{ old('username') }}" required
                                class="floating-input w-full pl-11 pr-4 py-4 rounded-xl bg-white/90 border border-gray-200 text-gray-900 placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
                                placeholder="Username">
                            <label for="username" class="absolute left-11 top-1/2 -translate-y-1/2 text-brand-gold pointer-events-none transition-all duration-300 origin-left">Username</label>
                        </div>

                        <!-- Password -->
                        <div class="relative" x-data="{ showPassword: false }">
                            <i class="fas fa-lock input-icon absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold transition-colors duration-300"></i>
                            <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                                class="floating-input w-full pl-11 pr-12 py-4 rounded-xl bg-white/90 border border-gray-200 text-gray-900 placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
                                placeholder="Password">
                            <label for="password" class="absolute left-11 top-1/2 -translate-y-1/2 text-brand-gold pointer-events-none transition-all duration-300 origin-left">Password</label>
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-brand-gold hover:text-brand-gold-light transition-colors">
                                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-brand-gold focus:ring-brand-gold">
                                <span class="text-sm text-white">Ingat saya</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" :disabled="loading"
                            class="w-full bg-brand-gold hover:bg-brand-gold-light text-white py-4 rounded-xl font-semibold text-lg transition-all duration-300 hover:shadow-lg hover:shadow-brand-gold/30 active:scale-95 flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                            <template x-if="loading">
                                <div class="spinner"></div>
                            </template>
                            <template x-if="!loading">
                                <i class="fas fa-sign-in-alt"></i>
                            </template>
                            <span x-text="loading ? 'Memproses...' : 'Masuk'"></span>
                        </button>
                    </form>

                    <div class="mt-8 text-center space-y-3">
                        <p class="text-white/70 text-sm">Belum punya akun? <a href="{{ route('tamu.register') }}" class="text-brand-gold hover:text-yellow-400 font-medium transition-colors">Daftar sekarang</a></p>
                        <p class="text-white/70 text-sm">Login sebagai karyawan? <a href="{{ route('karyawan.login') }}" class="text-white hover:text-brand-gold font-medium transition-colors">Klik di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loginForm() {
            return {
                loading: false,
                handleSubmit() {
                    this.loading = true;
                    if (window.hotelLoading) {
                        window.hotelLoading.show('Memverifikasi akun tamu...');
                    }
                    this.$el.submit();
                }
            }
        }
    </script>
</body>
</html>
