<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tamu - Resort Hotel</title>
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

        /* Fix autofill browser override */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0px 1000px rgba(255, 255, 255, 0.10) inset !important;
            -webkit-text-fill-color: white !important;
            caret-color: white !important;
            border-color: rgba(255, 255, 255, 0.20) !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="font-body min-h-screen relative overflow-hidden" x-data="registerForm()">
    <!-- Background Image -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1920&q=80" alt="Resort Hotel" class="w-full h-full object-cover">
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
                <h1 class="text-5xl xl:text-6xl font-heading font-bold leading-tight mb-6">Bergabunglah dengan<br>Keluarga Kami</h1>
                <p class="text-lg text-white/80 leading-relaxed max-w-lg mb-10">Buat akun untuk menikmati pengalaman menginap terbaik dengan berbagai keuntungan eksklusif dan promo menarik.</p>
            </div>

            <div class="mt-16 flex items-center gap-12 animate-fade-in-up animate-delay-300">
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

        <!-- Right Side: Register Form (40%) -->
        <div class="w-full lg:w-[40%] flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-lg animate-fade-in-up animate-delay-200">
                <!-- Glass Card -->
                <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 md:p-10 shadow-2xl">
                    <div class="text-center mb-8">
                        <div class="lg:hidden flex items-center justify-center gap-3 mb-6">
                            <div class="w-12 h-12 bg-brand-gold rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-hotel text-brand-green-dark text-xl"></i>
                            </div>
                            <span class="text-2xl font-heading font-bold text-white">Resort Hotel</span>
                        </div>
                        <h2 class="text-3xl font-heading font-bold text-white mb-2">Buat Akun</h2>
                        <p class="text-white/70">Lengkapi data diri Anda untuk mendaftar</p>
                    </div>

                    <form method="POST" action="{{ route('tamu.register') }}" @submit.prevent="handleSubmit" class="space-y-5" autocomplete="off">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<!-- Username -->
<div class="relative">
    <i class="fas fa-user input-icon absolute left-4 top-1/2 -translate-y-1/2 text-white/40 transition-colors duration-300 hover:text-white/60"></i>
    <input type="text" name="username" value="{{ old('username') }}" required
        class="floating-input w-full pl-11 pr-4 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
        placeholder="Username">
    <label class="absolute left-11 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none transition-all duration-300 origin-left">Username</label>
</div>

                            <!-- Email -->
                            <div class="relative">
                                <i class="fas fa-envelope input-icon absolute left-4 top-1/2 -translate-y-1/2 text-white/40 transition-colors duration-300"></i>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="floating-input w-full pl-11 pr-4 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
                                    placeholder="Email">
                                <label class="absolute left-11 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none transition-all duration-300 origin-left">Email</label>
                            </div>

<!-- Password -->
<div class="relative" x-data="{ show: false }">
    <i class="fas fa-lock input-icon absolute left-4 top-1/2 -translate-y-1/2 text-white/40 transition-colors duration-300 hover:text-white/60"></i>
    <input :type="show ? 'text' : 'password'" name="password" required
        class="floating-input w-full pl-11 pr-12 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
        placeholder="Password">
    <label class="absolute left-11 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none transition-all duration-300 origin-left">Password</label>
    <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 hover:text-white/60 transition-colors">
        <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
    </button>
</div>

                            <!-- Confirm Password -->
                            <div class="relative" x-data="{ show: false }">
                                <i class="fas fa-lock input-icon absolute left-4 top-1/2 -translate-y-1/2 text-white/40 transition-colors duration-300"></i>
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" required
                                    class="floating-input w-full pl-11 pr-12 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
                                    placeholder="Konfirmasi Password">
                                <label class="absolute left-11 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none transition-all duration-300 origin-left">Konfirmasi Password</label>
                                <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 hover:text-white transition-colors">
                                    <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                </button>
                            </div>

                            <!-- Asal Kota -->
                            <div class="relative">
                                <i class="fas fa-map-marker-alt input-icon absolute left-4 top-1/2 -translate-y-1/2 text-white/40 transition-colors duration-300"></i>
                                <input type="text" name="asal_kota" value="{{ old('asal_kota') }}" required
                                    class="floating-input w-full pl-11 pr-4 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
                                    placeholder="Asal Kota">
                                <label class="absolute left-11 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none transition-all duration-300 origin-left">Asal Kota</label>
                            </div>

                            <!-- Umur -->
                            <div class="relative">
                                <i class="fas fa-birthday-cake input-icon absolute left-4 top-1/2 -translate-y-1/2 text-white/40 transition-colors duration-300"></i>
                                <input type="number" name="umur" value="{{ old('umur') }}" required min="17" max="120"
                                    class="floating-input w-full pl-11 pr-4 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
                                    placeholder="Umur">
                                <label class="absolute left-11 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none transition-all duration-300 origin-left">Umur</label>
                            </div>

                            <!-- Alamat Lengkap -->
                            <div class="sm:col-span-2 relative">
                                <i class="fas fa-home input-icon absolute left-4 top-4 text-white/40 transition-colors duration-300"></i>
                                <textarea name="alamat_lengkap" required rows="2"
                                    class="floating-input w-full pl-11 pr-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300 resize-none"
                                    placeholder="Alamat">{{ old('alamat_lengkap') }}</textarea>
                                <label class="absolute left-11 top-3 text-white/50 pointer-events-none transition-all duration-300 origin-left">Alamat Lengkap</label>
                            </div>

                            <!-- Nomor HP -->
                            <div class="sm:col-span-2 relative">
                                <i class="fas fa-phone input-icon absolute left-4 top-1/2 -translate-y-1/2 text-white/40 transition-colors duration-300"></i>
                                <input type="text" name="nomor_hp" value="{{ old('nomor_hp') }}" required
                                    class="floating-input w-full pl-11 pr-4 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-transparent focus:ring-2 focus:ring-brand-gold focus:border-brand-gold transition-all duration-300"
                                    placeholder="Nomor HP">
                                <label class="absolute left-11 top-1/2 -translate-y-1/2 text-white/50 pointer-events-none transition-all duration-300 origin-left">Nomor HP</label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" :disabled="loading"
                            class="w-full bg-brand-gold hover:bg-brand-gold-light text-white py-4 rounded-xl font-semibold text-lg transition-all duration-300 hover:shadow-lg hover:shadow-brand-gold/30 active:scale-95 flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed mt-2">
                            <template x-if="loading">
                                <div class="spinner"></div>
                            </template>
                            <template x-if="!loading">
                                <i class="fas fa-user-plus"></i>
                            </template>
                            <span x-text="loading ? 'Memproses...' : 'Daftar Sekarang'"></span>
                        </button>
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-white/70 text-sm">Sudah punya akun? <a href="{{ route('tamu.login') }}" class="text-brand-gold hover:text-yellow-400 font-medium transition-colors">Login di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function registerForm() {
            return {
                loading: false,
                handleSubmit() {
                    this.loading = true;
                    if (window.hotelLoading) {
                        window.hotelLoading.show('Membuat akun tamu...');
                    }
                    this.$el.submit();
                }
            }
        }
    </script>
</body>
</html>
