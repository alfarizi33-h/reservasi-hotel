<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notiflix@3.2.8/dist/notiflix-3.2.8.min.css">
<style>
    #NotiflixConfirmWrap {
        backdrop-filter: blur(6px);
    }

    #NotiflixConfirmWrap .notiflix-confirm {
        position: relative !important;
        overflow: hidden !important;
        padding: 28px 26px 22px !important;
        border: 1px solid rgba(226, 232, 240, 0.95) !important;
        background: #FFFFFF !important;
        box-shadow: 0 24px 64px rgba(15, 23, 42, 0.20) !important;
    }

    #NotiflixConfirmWrap .notiflix-confirm::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1B5E37, #C9962C);
    }

    #NotiflixConfirmWrap .notiflix-confirm-title {
        margin: 0 0 8px !important;
        color: #111827 !important;
        font-size: 20px !important;
        font-weight: 800 !important;
        letter-spacing: -0.01em !important;
    }

    #NotiflixConfirmWrap .notiflix-confirm-message {
        max-width: 310px !important;
        margin-left: auto !important;
        margin-right: auto !important;
        color: #64748B !important;
        font-size: 14px !important;
        line-height: 1.55 !important;
    }

    #NotiflixConfirmWrap .notiflix-confirm-buttons {
        display: flex !important;
        gap: 10px !important;
        margin-top: 22px !important;
    }

    #NotiflixConfirmWrap .notiflix-confirm-button-ok,
    #NotiflixConfirmWrap .notiflix-confirm-button-cancel {
        height: 42px !important;
        border-radius: 12px !important;
        font-size: 14px !important;
        font-weight: 750 !important;
        transition: transform 160ms ease, box-shadow 160ms ease, filter 160ms ease !important;
    }

    #NotiflixConfirmWrap .notiflix-confirm-button-ok {
        box-shadow: 0 10px 20px rgba(220, 38, 38, 0.18) !important;
    }

    #NotiflixConfirmWrap .notiflix-confirm-button-cancel {
        box-shadow: inset 0 0 0 1px rgba(148, 163, 184, 0.28) !important;
    }

    #NotiflixConfirmWrap .notiflix-confirm-button-ok:hover,
    #NotiflixConfirmWrap .notiflix-confirm-button-cancel:hover {
        transform: translateY(-1px) !important;
        filter: brightness(1.03) !important;
    }

    #NotiflixNotifyWrap {
        width: min(360px, calc(100vw - 28px)) !important;
    }

    #NotiflixNotifyWrap .notiflix-notify {
        position: relative !important;
        min-height: 56px !important;
        margin: 0 0 12px !important;
        padding: 13px 16px 13px 48px !important;
        border: 1px solid rgba(226, 232, 240, 0.95) !important;
        border-radius: 14px !important;
        background: #FFFFFF !important;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14) !important;
        overflow: hidden !important;
    }

    #NotiflixNotifyWrap .notiflix-notify::before {
        content: '';
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: var(--hotel-notify-color, #1B5E37);
    }

    #NotiflixNotifyWrap .notiflix-notify::after {
        content: '\f594';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        left: 15px;
        top: 50%;
        width: 24px;
        height: 24px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        color: #FFFFFF;
        font-size: 11px;
        background: var(--hotel-notify-color, #1B5E37);
        transform: translateY(-50%);
    }

    #NotiflixNotifyWrap .notiflix-notify-success {
        --hotel-notify-color: #1B5E37;
    }

    #NotiflixNotifyWrap .notiflix-notify-failure {
        --hotel-notify-color: #DC2626;
    }

    #NotiflixNotifyWrap .notiflix-notify-warning {
        --hotel-notify-color: #C9962C;
    }

    #NotiflixNotifyWrap .notiflix-notify-info {
        --hotel-notify-color: #2563EB;
    }

    #NotiflixNotifyWrap .notiflix-notify-success::after {
        content: '\f00c';
    }

    #NotiflixNotifyWrap .notiflix-notify-failure::after {
        content: '\f00d';
    }

    #NotiflixNotifyWrap .notiflix-notify-warning::after {
        content: '\f071';
    }

    #NotiflixNotifyWrap .notiflix-notify-info::after {
        content: '\f05a';
    }

    #NotiflixNotifyWrap .notiflix-notify-message {
        color: #334155 !important;
        font-size: 14px !important;
        line-height: 1.4 !important;
        font-weight: 600 !important;
    }

    @media (max-width: 480px) {
        #NotiflixConfirmWrap .notiflix-confirm {
            max-width: calc(100vw - 32px) !important;
            padding: 26px 20px 20px !important;
        }

        #NotiflixConfirmWrap .notiflix-confirm-buttons {
            flex-direction: column-reverse !important;
        }

        #NotiflixNotifyWrap {
            left: 14px !important;
            right: 14px !important;
            width: auto !important;
        }
    }

    .hotel-loading-overlay {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: rgba(255, 255, 255, 0.78);
        backdrop-filter: blur(10px);
        opacity: 0;
        visibility: hidden;
        transition: opacity 220ms ease, visibility 220ms ease;
    }

    .hotel-loading-overlay.is-active {
        opacity: 1;
        visibility: visible;
    }

    .hotel-loading-card {
        width: min(100%, 340px);
        border: 1px solid rgba(27, 94, 55, 0.10);
        border-radius: 28px;
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 28px 80px rgba(15, 23, 42, 0.18);
        padding: 34px 28px;
        text-align: center;
        transform: translateY(10px) scale(0.96);
        transition: transform 260ms ease;
    }

    .hotel-loading-overlay.is-active .hotel-loading-card {
        transform: translateY(0) scale(1);
    }

    .hotel-loading-logo-wrap {
        position: relative;
        width: 86px;
        height: 86px;
        margin: 0 auto 18px;
        display: grid;
        place-items: center;
    }

    .hotel-loading-logo-wrap::before,
    .hotel-loading-logo-wrap::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 26px;
        border: 2px solid rgba(201, 150, 44, 0.45);
        animation: hotel-loading-pulse 1.6s ease-out infinite;
    }

    .hotel-loading-logo-wrap::after {
        animation-delay: 0.45s;
    }

    .hotel-loading-logo {
        position: relative;
        width: 64px;
        height: 64px;
        border-radius: 20px;
        display: grid;
        place-items: center;
        color: #C9962C;
        background: linear-gradient(135deg, #1B5E37, #123F27);
        box-shadow: 0 16px 32px rgba(27, 94, 55, 0.24);
        animation: hotel-loading-float 1.8s ease-in-out infinite;
    }

    .hotel-loading-logo i {
        font-size: 30px;
    }

    .hotel-loading-title {
        margin: 0;
        color: #1B5E37;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 0.01em;
    }

    .hotel-loading-message {
        margin: 8px 0 0;
        color: #64748B;
        font-size: 14px;
        line-height: 1.5;
    }

    .hotel-loading-progress {
        width: 100%;
        height: 4px;
        margin-top: 22px;
        border-radius: 999px;
        overflow: hidden;
        background: #E5E7EB;
    }

    .hotel-loading-progress span {
        display: block;
        width: 45%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #1B5E37, #C9962C);
        animation: hotel-loading-progress 1.25s ease-in-out infinite;
    }

    @keyframes hotel-loading-pulse {
        0% { transform: scale(0.78); opacity: 0.9; }
        100% { transform: scale(1.28); opacity: 0; }
    }

    @keyframes hotel-loading-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }

    @keyframes hotel-loading-progress {
        0% { transform: translateX(-120%); }
        100% { transform: translateX(240%); }
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/notiflix@3.2.8/dist/notiflix-aio-3.2.8.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.Notiflix) {
            return;
        }

        Notiflix.Confirm.init({
            width: '390px',
            borderRadius: '26px',
            backOverlay: true,
            backOverlayColor: 'rgba(15, 23, 42, 0.45)',
            titleColor: '#1B5E37',
            messageColor: '#475569',
            okButtonBackground: '#DC2626',
            okButtonColor: '#FFFFFF',
            cancelButtonBackground: '#E5E7EB',
            cancelButtonColor: '#374151',
            cssAnimation: true,
            cssAnimationStyle: 'zoom',
            plainText: false,
        });

        Notiflix.Notify.init({
            position: 'right-top',
            borderRadius: '18px',
            distance: '18px',
            timeout: 3600,
            clickToClose: true,
            cssAnimationStyle: 'from-right',
            fontFamily: 'Inter, ui-sans-serif, system-ui, sans-serif',
            fontSize: '14px',
            success: { background: '#FFFFFF', textColor: '#334155' },
            failure: { background: '#FFFFFF', textColor: '#334155' },
            warning: { background: '#FFFFFF', textColor: '#334155' },
            info: { background: '#FFFFFF', textColor: '#334155' },
        });

        const loadingOverlay = document.createElement('div');
        loadingOverlay.className = 'hotel-loading-overlay';
        loadingOverlay.innerHTML = `
            <div class="hotel-loading-card" role="status" aria-live="polite">
                <div class="hotel-loading-logo-wrap">
                    <div class="hotel-loading-logo">
                        <i class="fas fa-hotel"></i>
                    </div>
                </div>
                <p class="hotel-loading-title">Resort Hotel</p>
                <p class="hotel-loading-message">Mohon tunggu sebentar...</p>
                <div class="hotel-loading-progress"><span></span></div>
            </div>
        `;
        document.body.appendChild(loadingOverlay);

        const loadingMessage = loadingOverlay.querySelector('.hotel-loading-message');
        const inferLoadingMessage = (form) => {
            const action = String(form.getAttribute('action') || '').toLowerCase();
            const formText = String(form.innerText || '').toLowerCase();

            if (form.dataset.loadingMessage) return form.dataset.loadingMessage;
            if (action.includes('logout')) return 'Mengakhiri sesi akun...';
            if (action.includes('login')) return 'Memverifikasi akun...';
            if (action.includes('register')) return 'Membuat akun tamu...';
            if (action.includes('destroy') || formText.includes('hapus')) return 'Menghapus data...';
            if (action.includes('confirm') || formText.includes('konfirmasi')) return 'Mengonfirmasi pesanan...';
            if (action.includes('reject') || formText.includes('tolak')) return 'Menolak pemesanan...';
            if (action.includes('complete') || formText.includes('selesai')) return 'Menyelesaikan pemesanan...';
            if (action.includes('close') || formText.includes('tutup')) return 'Menutup data...';
            if (action.includes('wishlist')) return 'Memperbarui wishlist...';
            if (action.includes('profile')) return 'Memperbarui profil...';
            if (form.enctype === 'multipart/form-data') return 'Mengunggah dan menyimpan data...';

            return 'Menyimpan perubahan...';
        };

        window.hotelLoading = {
            show(message = 'Mohon tunggu sebentar...') {
                loadingMessage.textContent = message;
                loadingOverlay.classList.add('is-active');
                document.documentElement.style.overflow = 'hidden';
            },
            remove() {
                loadingOverlay.classList.remove('is-active');
                document.documentElement.style.overflow = '';
            },
            messageFor: inferLoadingMessage,
        };

        window.hotelNotify = {
            success: (message) => Notiflix.Notify.success(message),
            error: (message) => Notiflix.Notify.failure(message),
            warning: (message) => Notiflix.Notify.warning(message),
            info: (message) => Notiflix.Notify.info(message),
        };

        window.hotelConfirm = ({
            title = 'Konfirmasi',
            message = 'Yakin ingin melanjutkan aksi ini?',
            okText = 'Ya',
            cancelText = 'Batal',
            onConfirm = () => {},
        } = {}) => {
            Notiflix.Confirm.show(title, message, okText, cancelText, onConfirm);
        };

        window.alert = (message) => Notiflix.Report.info('Informasi', String(message), 'Tutup');
        window.prompt = (message) => {
            Notiflix.Report.warning('Input Diperlukan', String(message), 'Tutup');
            return null;
        };

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (!(form instanceof HTMLFormElement)) {
                return;
            }

            if (form.dataset.notiflixConfirmed === 'true') {
                return;
            }

            if (form.dataset.notiflixConfirm === 'true') {
                event.preventDefault();

                window.hotelConfirm({
                    title: form.dataset.confirmTitle || 'Konfirmasi',
                    message: form.dataset.confirmMessage || 'Yakin ingin melanjutkan aksi ini?',
                    okText: form.dataset.confirmOk || 'Ya',
                    cancelText: form.dataset.confirmCancel || 'Batal',
                    onConfirm: () => {
                        form.dataset.notiflixConfirmed = 'true';
                        window.hotelLoading.show(inferLoadingMessage(form));
                        form.submit();
                    },
                });

                return;
            }

            if (form.dataset.noLoading === 'true' || String(form.method).toLowerCase() === 'get') {
                return;
            }

            window.hotelLoading.show(inferLoadingMessage(form));
        }, true);

        @if(session('success'))
            Notiflix.Notify.success(@json(session('success')));
        @endif

        @if(session('error'))
            Notiflix.Notify.failure(@json(session('error')));
        @endif

        @if($errors->any())
            @foreach($errors->all() as $error)
                Notiflix.Notify.failure(@json($error));
            @endforeach
        @endif
    });

    window.addEventListener('pageshow', () => {
        if (window.hotelLoading) {
            window.hotelLoading.remove();
        }
    });
</script>
