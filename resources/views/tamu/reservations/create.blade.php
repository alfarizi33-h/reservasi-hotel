@extends('layouts.tamu')
@section('title', 'Form Pemesanan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('tamu.rooms.index') }}" class="text-brand-green hover:text-brand-green-dark text-sm font-medium inline-flex items-center gap-1 mb-2">
            <i class="fas fa-arrow-left"></i>Kembali ke Daftar Kamar
        </a>
        <h1 class="text-3xl font-heading font-bold text-gray-900">Form Pemesanan</h1>
        <p class="text-gray-500 mt-1">Lengkapi detail pemesanan Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        <!-- Room Detail -->
        <div class="lg:col-span-2">
            <div class="card-premium overflow-hidden sticky top-24">
                <div class="h-56 overflow-hidden">
                    @if($room->foto)
                        <img src="{{ asset('storage/' . $room->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-brand-green/20 to-brand-gold/20 flex items-center justify-center">
                            <i class="fas fa-bed text-6xl text-brand-green/30"></i>
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xl font-heading font-bold text-gray-900">{{ $room->kode_kamar }}</h3>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold"><i class="fas fa-check mr-1"></i>Tersedia</span>
                    </div>
                    <p class="text-brand-green font-medium mb-4">{{ $room->tipe }} • {{ $room->bed }} Bed</p>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Tipe Kamar</span>
                            <span class="font-medium">{{ $room->tipe }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Bed</span>
                            <span class="font-medium">{{ $room->bed }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Harga/Malam</span>
                            <span class="font-bold text-brand-green">Rp {{ number_format($room->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="lg:col-span-3">
            <div class="card-premium p-6 sm:p-8">
                <h3 class="text-xl font-heading font-bold text-gray-900 mb-6">Detail Pemesanan</h3>
                <form method="POST" action="{{ route('tamu.reservations.store', $room) }}" x-data="{
                    checkIn: '',
                    checkOut: '',
                     promoCode: '',
                     promoDiscount: 0,
                     promoApplied: false,
                     promoError: '',
                     metodePembayaran: @js(old('metode_pembayaran', 'cash')),
                     paymentChannel: @js(old('payment_channel', '')),
                     harga: {{ $room->harga }},
                    get lama() {
                        if (!this.checkIn || !this.checkOut) return 0;
                        const diff = (new Date(this.checkOut) - new Date(this.checkIn)) / (1000 * 60 * 60 * 24);
                        return diff > 0 ? diff : 0;
                    },
                    get subtotal() {
                        return this.lama * this.harga;
                    },
                    get discount() {
                        return this.subtotal * (this.promoDiscount / 100);
                    },
                    get total() {
                        return this.subtotal - this.discount;
                    },
                    async applyPromo() {
                        this.promoError = '';
                        if (!this.promoCode) return;
                        try {
                            const res = await fetch('/tamu/promo/check?code=' + encodeURIComponent(this.promoCode));
                            const data = await res.json();
                            if (data.valid) {
                                this.promoDiscount = data.discount;
                                this.promoApplied = true;
                            } else {
                                this.promoDiscount = 0;
                                this.promoApplied = false;
                                this.promoError = 'Kode promo tidak valid atau sudah kadaluarsa.';
                            }
                        } catch (e) {
                            this.promoError = 'Terjadi kesalahan saat memeriksa promo.';
                        }
                    }
                }">
                    @csrf
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt text-brand-green mr-1"></i>Tanggal Check-in
                                </label>
                                <input type="date" name="check_in" x-model="checkIn" required min="{{ date('Y-m-d') }}" class="input-premium">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-check text-brand-green mr-1"></i>Tanggal Check-out
                                </label>
                                <input type="date" name="check_out" x-model="checkOut" required class="input-premium">
                            </div>
                        </div>

                        <!-- Promo Code -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-tag text-brand-gold mr-1"></i>Kode Promo
                            </label>
                            <div class="flex gap-2">
                                <input type="text" x-model="promoCode" @input="promoError = ''" placeholder="Masukkan kode promo" class="input-premium flex-1" :disabled="promoApplied">
                                <button type="button" @click="applyPromo()" x-show="!promoApplied" class="btn-secondary py-2 px-4 text-sm whitespace-nowrap">Terapkan</button>
                                <button type="button" @click="promoCode = ''; promoDiscount = 0; promoApplied = false; promoError = '';" x-show="promoApplied" class="bg-red-100 text-red-600 py-2 px-4 rounded-xl hover:bg-red-200 transition-colors text-sm">Hapus</button>
                            </div>
                            <p x-show="promoApplied" class="text-green-600 text-sm mt-1"><i class="fas fa-check-circle mr-1"></i>Diskon <span x-text="promoDiscount"></span>% berhasil diterapkan!</p>
                            <p x-show="promoError" class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i><span x-text="promoError"></span></p>
                        </div>

                         <div>
                             <label class="block text-sm font-medium text-gray-700 mb-2">
                                 <i class="fas fa-credit-card text-brand-green mr-1"></i>Metode Pembayaran
                             </label>
                            <select name="metode_pembayaran" x-model="metodePembayaran" @change="paymentChannel = ''" required class="input-premium">
                                 <option value="cash">Cash (Bayar di Hotel)</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="e_wallet">E-Wallet</option>
                             </select>
                            @error('metode_pembayaran')
                                <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-show="metodePembayaran === 'transfer_bank'" x-cloak>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-building-columns text-brand-green mr-1"></i>Pilih Bank
                            </label>
                            <select name="payment_channel" x-model="paymentChannel" :required="metodePembayaran === 'transfer_bank'" :disabled="metodePembayaran !== 'transfer_bank'" class="input-premium">
                                <option value="">Pilih bank transfer</option>
                                <option value="BCA">BCA</option>
                                <option value="Mandiri">Mandiri</option>
                                <option value="BRI">BRI</option>
                                <option value="BNI">BNI</option>
                                <option value="CIMB Niaga">CIMB Niaga</option>
                            </select>
                            <p class="text-gray-500 text-sm mt-2">Nomor rekening akan dikirim setelah pemesanan dikonfirmasi karyawan.</p>
                            @error('payment_channel')
                                <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-show="metodePembayaran === 'e_wallet'" x-cloak>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-wallet text-brand-green mr-1"></i>Pilih E-Wallet
                            </label>
                            <select name="payment_channel" x-model="paymentChannel" :required="metodePembayaran === 'e_wallet'" :disabled="metodePembayaran !== 'e_wallet'" class="input-premium">
                                <option value="">Pilih e-wallet</option>
                                <option value="DANA">DANA</option>
                                <option value="OVO">OVO</option>
                                <option value="GoPay">GoPay</option>
                                <option value="ShopeePay">ShopeePay</option>
                                <option value="LinkAja">LinkAja</option>
                            </select>
                            <p class="text-gray-500 text-sm mt-2">Instruksi pembayaran e-wallet akan dikirim setelah pemesanan dikonfirmasi karyawan.</p>
                            @error('payment_channel')
                                <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                         </div>

                        <!-- Summary -->
                        <div class="bg-gradient-to-br from-brand-green/5 to-brand-gold/5 rounded-xl p-5 border border-brand-green/10">
                            <h4 class="font-heading font-semibold text-gray-900 mb-4">Ringkasan Pembayaran</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Harga/Malam</span>
                                    <span>Rp {{ number_format($room->harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Lama Menginap</span>
                                    <span x-text="lama + ' malam'">0 malam</span>
                                </div>
                                <div class="flex justify-between" x-show="promoApplied">
                                    <span class="text-green-600">Diskon Promo (<span x-text="promoDiscount"></span>%)</span>
                                    <span class="text-green-600" x-text="'- Rp ' + discount.toLocaleString('id-ID')">- Rp 0</span>
                                </div>
                                <hr class="border-gray-200">
                                <div class="flex justify-between text-lg font-bold">
                                    <span class="text-gray-900">Total</span>
                                    <span class="text-brand-green" x-text="'Rp ' + total.toLocaleString('id-ID')">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="promo_code" x-model="promoCode" x-bind:value="promoApplied ? promoCode : ''">
                        <input type="hidden" name="promo_discount" x-bind:value="promoDiscount">

                        <button type="submit" class="w-full btn-primary py-3 text-lg">
                            <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pemesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
