@extends('layouts.tamu')
@section('title', 'Lucky Spin')

@section('content')
<style>
    .spin-page {
        background:
            radial-gradient(circle at 12% 10%, rgba(201, 150, 44, 0.16), transparent 30%),
            radial-gradient(circle at 88% 18%, rgba(27, 94, 55, 0.14), transparent 26%),
            linear-gradient(135deg, rgba(248, 250, 247, 0.96), rgba(246, 243, 234, 0.92));
    }

    .spin-wheel-wrap {
        position: relative;
        width: min(78vw, 390px);
        aspect-ratio: 1;
        margin: 0 auto;
        display: grid;
        place-items: center;
    }

    .spin-pointer {
        position: absolute;
        top: -10px;
        z-index: 4;
        width: 42px;
        height: 54px;
        clip-path: polygon(50% 100%, 0 0, 100% 0);
        background: linear-gradient(180deg, #F7D98B, #C9962C);
        filter: drop-shadow(0 8px 12px rgba(15, 23, 42, 0.22));
    }

    .spin-wheel {
        width: 100%;
        height: 100%;
        border-radius: 999px;
        border: 10px solid #FFFFFF;
        background: conic-gradient(
            #1B5E37 0deg 51.42deg,
            #C9962C 51.42deg 102.84deg,
            #166534 102.84deg 154.26deg,
            #F2C464 154.26deg 205.68deg,
            #14532D 205.68deg 257.1deg,
            #E5E7EB 257.1deg 308.52deg,
            #7C2D12 308.52deg 360deg
        );
        box-shadow: 0 28px 70px rgba(15, 23, 42, 0.22), inset 0 0 0 8px rgba(255, 255, 255, 0.28);
        transition: transform 5.2s cubic-bezier(0.12, 0.68, 0.08, 1);
    }

    .spin-wheel::after {
        content: '';
        position: absolute;
        inset: 15%;
        border-radius: inherit;
        border: 1px solid rgba(255, 255, 255, 0.36);
    }

    .spin-center {
        position: absolute;
        z-index: 3;
        width: 118px;
        height: 118px;
        border-radius: 999px;
        display: grid;
        place-items: center;
        color: #C9962C;
        background: linear-gradient(135deg, #1B5E37, #123F27);
        border: 8px solid #FFFFFF;
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.24);
    }

    .spin-center i {
        font-size: 40px;
    }

    .reward-card {
        border: 1px solid rgba(201, 150, 44, 0.34);
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 22px 55px rgba(15, 23, 42, 0.12);
    }

    .reward-result {
        display: none;
        animation: reward-pop 520ms ease both;
    }

    .reward-result.is-visible {
        display: block;
    }

    .reward-result.legendary {
        box-shadow: 0 0 0 1px rgba(201, 150, 44, 0.35), 0 0 42px rgba(201, 150, 44, 0.42);
        animation: reward-pop 520ms ease both, legendary-glow 1.2s ease-in-out infinite alternate;
    }

    .reward-result.epic {
        box-shadow: 0 0 0 1px rgba(124, 45, 18, 0.20), 0 0 34px rgba(201, 150, 44, 0.30);
    }

    .reward-result.rare {
        box-shadow: 0 0 0 1px rgba(27, 94, 55, 0.18), 0 0 28px rgba(27, 94, 55, 0.18);
    }

    .reward-result.zonk {
        filter: grayscale(0.15);
    }

    @keyframes reward-pop {
        from { opacity: 0; transform: translateY(16px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes legendary-glow {
        from { transform: translateY(0) scale(1); }
        to { transform: translateY(-2px) scale(1.015); }
    }
</style>

<div class="spin-page min-h-screen px-4 sm:px-6 lg:px-8 py-10">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 mb-8">
            <div>
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-gold/15 text-brand-green text-sm font-semibold mb-3">
                    <i class="fas fa-clover text-brand-gold"></i>Lucky Spin Member
                </span>
                <h1 class="text-3xl sm:text-4xl font-heading font-bold text-gray-900">Lucky Spin</h1>
                <p class="text-gray-500 mt-2 max-w-2xl">Gunakan 1 token dari booking berhasil untuk spin dan menangkan loyalty points, voucher diskon, atau voucher kamar gratis.</p>
            </div>
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="reward-card rounded-2xl px-5 py-4">
                    <p class="text-2xl font-bold text-brand-green" id="availableTokens">{{ $availableTokens }}</p>
                    <p class="text-xs text-gray-500">Token</p>
                </div>
                <div class="reward-card rounded-2xl px-5 py-4">
                    <p class="text-2xl font-bold text-brand-gold">{{ $earnedTokens }}</p>
                    <p class="text-xs text-gray-500">Didapat</p>
                </div>
                <div class="reward-card rounded-2xl px-5 py-4">
                    <p class="text-2xl font-bold text-gray-700">{{ $usedTokens }}</p>
                    <p class="text-xs text-gray-500">Dipakai</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-start">
            <div class="lg:col-span-3 reward-card rounded-[2rem] p-6 sm:p-8 text-center">
                <div class="spin-wheel-wrap mb-8">
                    <div class="spin-pointer"></div>
                    <div id="spinWheel" class="spin-wheel"></div>
                    <div class="spin-center"><i class="fas fa-hotel"></i></div>
                </div>
                <button id="spinButton" type="button" class="btn-primary text-lg px-10 py-3 disabled:opacity-50 disabled:cursor-not-allowed" @disabled($availableTokens < 1)>
                    <i class="fas fa-rotate mr-2"></i>Spin Sekarang
                </button>
                <p class="text-sm text-gray-500 mt-4">1 token akan dipakai untuk setiap spin.</p>

                <div id="rewardResult" class="reward-result reward-card rounded-3xl mt-8 p-6">
                    <p id="rewardTier" class="text-xs font-bold uppercase tracking-[0.25em] text-brand-gold mb-2"></p>
                    <h3 id="rewardLabel" class="text-2xl font-heading font-bold text-gray-900"></h3>
                    <p id="rewardDescription" class="text-gray-500 mt-2"></p>
                    <div id="rewardCodeWrap" class="hidden mt-5 bg-brand-green/5 border border-brand-green/10 rounded-2xl p-4">
                        <p class="text-xs text-gray-500 mb-1">Kode Voucher</p>
                        <p id="rewardCode" class="text-xl font-bold tracking-wider text-brand-green"></p>
                        <p id="rewardExpiry" class="text-xs text-gray-400 mt-1"></p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-5">
                <div class="reward-card rounded-3xl p-6">
                    <h2 class="font-heading text-xl font-bold text-gray-900 mb-4">Daftar Hadiah</h2>
                    <div class="space-y-3">
                        @foreach($prizes as $prize)
                            <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/70 border border-gray-100">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center {{ $prize['tier'] === 'legendary' ? 'bg-brand-gold/20 text-brand-gold' : ($prize['tier'] === 'zonk' ? 'bg-gray-100 text-gray-500' : 'bg-brand-green/10 text-brand-green') }}">
                                    <i class="fas {{ str_starts_with($prize['type'], 'points') ? 'fa-coins' : ($prize['type'] === 'zonk' ? 'fa-face-meh' : 'fa-ticket') }}"></i>
                                </span>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $prize['label'] }}</p>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider">{{ $prize['tier'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="reward-card rounded-3xl p-6">
                    <h2 class="font-heading text-xl font-bold text-gray-900 mb-4">Voucher Aktif</h2>
                    <div class="space-y-3">
                        @forelse($activeVouchers as $voucher)
                            <div class="p-4 rounded-2xl bg-brand-green/5 border border-brand-green/10">
                                <p class="font-semibold text-gray-900">{{ $voucher->reward_label }}</p>
                                <p class="text-brand-green font-bold tracking-wide mt-1">{{ $voucher->promo_code }}</p>
                                <p class="text-xs text-gray-400 mt-1">Berlaku sampai {{ $voucher->expires_at?->format('d M Y') }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada voucher aktif.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="reward-card rounded-3xl p-6 mt-8">
            <h2 class="font-heading text-xl font-bold text-gray-900 mb-4">Riwayat Spin</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-gray-100">
                            <th class="py-3 pr-4">Hadiah</th>
                            <th class="py-3 pr-4">Kode</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rewards as $reward)
                            <tr>
                                <td class="py-3 pr-4 font-medium text-gray-800">{{ $reward->reward_label }}</td>
                                <td class="py-3 pr-4 text-brand-green font-semibold">{{ $reward->promo_code ?? '-' }}</td>
                                <td class="py-3 pr-4">
                                    @if($reward->promo_code)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $reward->used_at ? 'bg-gray-100 text-gray-500' : 'bg-green-100 text-green-700' }}">
                                            {{ $reward->used_at ? 'Terpakai' : 'Aktif' }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 text-gray-500">{{ $reward->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada riwayat spin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const spinButton = document.getElementById('spinButton');
        const spinWheel = document.getElementById('spinWheel');
        const availableTokens = document.getElementById('availableTokens');
        const rewardResult = document.getElementById('rewardResult');
        const rewardTier = document.getElementById('rewardTier');
        const rewardLabel = document.getElementById('rewardLabel');
        const rewardDescription = document.getElementById('rewardDescription');
        const rewardCodeWrap = document.getElementById('rewardCodeWrap');
        const rewardCode = document.getElementById('rewardCode');
        const rewardExpiry = document.getElementById('rewardExpiry');
        const segmentCount = @json(count($prizes));
        let currentRotation = 0;
        let spinning = false;

        spinButton?.addEventListener('click', async () => {
            if (spinning) return;
            spinning = true;
            spinButton.disabled = true;
            rewardResult.className = 'reward-result reward-card rounded-3xl mt-8 p-6';

            try {
                const response = await fetch(@json(route('tamu.lucky-spin.spin')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'Accept': 'application/json',
                    },
                });
                const data = await response.json();

                if (!data.success) {
                    window.hotelNotify?.warning(data.message || 'Token tidak tersedia.');
                    spinning = false;
                    spinButton.disabled = Number(availableTokens.textContent) < 1;
                    return;
                }

                const segmentDeg = 360 / segmentCount;
                const stopAt = 360 - ((data.segment_index * segmentDeg) + (segmentDeg / 2));
                currentRotation += 2160 + stopAt;
                spinWheel.style.transform = `rotate(${currentRotation}deg)`;

                setTimeout(() => {
                    availableTokens.textContent = data.available_tokens;
                    showReward(data.reward);
                    spinButton.disabled = data.available_tokens < 1;
                    spinning = false;
                }, 5300);
            } catch (error) {
                window.hotelNotify?.error('Spin gagal diproses. Silakan coba lagi.');
                spinButton.disabled = false;
                spinning = false;
            }
        });

        function showReward(reward) {
            rewardResult.classList.add('is-visible', reward.tier);
            rewardTier.textContent = reward.tier === 'zonk' ? 'Coba Lagi' : reward.tier;
            rewardLabel.textContent = reward.label;

            if (reward.points > 0) {
                rewardDescription.textContent = `${reward.points} loyalty points langsung ditambahkan ke akun Anda.`;
            } else if (reward.promo_code) {
                rewardDescription.textContent = 'Gunakan kode ini pada form pemesanan kamar sebelum masa berlaku habis.';
            } else {
                rewardDescription.textContent = 'Belum beruntung kali ini. Dapatkan token lagi dari booking berhasil berikutnya.';
            }

            if (reward.promo_code) {
                rewardCodeWrap.classList.remove('hidden');
                rewardCode.textContent = reward.promo_code;
                rewardExpiry.textContent = `Berlaku sampai ${reward.expires_at}`;
            } else {
                rewardCodeWrap.classList.add('hidden');
            }

            if (reward.tier === 'legendary') {
                window.hotelNotify?.success('Selamat! Anda mendapatkan hadiah utama.');
            } else if (reward.tier === 'zonk') {
                window.hotelNotify?.warning('Zonk. Semoga beruntung di spin berikutnya.');
            } else {
                window.hotelNotify?.success(`Anda mendapatkan ${reward.label}.`);
            }
        }
    });
</script>
@endsection
