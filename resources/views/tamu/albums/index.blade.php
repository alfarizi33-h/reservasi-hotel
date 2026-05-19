@extends('layouts.tamu')
@section('title', 'Album Kenangan')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Caveat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap');

    .album-page {
        background-color: #f5f0e8;
        background-image:
            radial-gradient(ellipse at 20% 50%, rgba(201,150,44,0.06) 0%, transparent 60%),
            radial-gradient(ellipse at 80% 20%, rgba(22,76,52,0.05) 0%, transparent 50%),
            url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23b8a98a' fill-opacity='0.07'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        min-height: 100vh;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        color: #1a4a2e;
    }

    .page-subtitle {
        font-family: 'DM Sans', sans-serif;
    }

    /* Polaroid card base */
    .photo-card {
        background: #fffef9;
        box-shadow:
            0 1px 2px rgba(0,0,0,0.08),
            0 4px 12px rgba(0,0,0,0.10),
            0 12px 32px rgba(0,0,0,0.08);
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
        position: relative;
        cursor: pointer;
    }

    .photo-card:hover {
        box-shadow:
            0 2px 4px rgba(0,0,0,0.10),
            0 8px 24px rgba(0,0,0,0.15),
            0 20px 48px rgba(0,0,0,0.12);
        z-index: 10;
    }

    /* Random rotations */
    .rotate-n3 { transform: rotate(-3deg); }
    .rotate-n3:hover { transform: rotate(-1deg) scale(1.03); }
    .rotate-p2 { transform: rotate(2deg); }
    .rotate-p2:hover { transform: rotate(0.5deg) scale(1.03); }
    .rotate-n1 { transform: rotate(-1.5deg); }
    .rotate-n1:hover { transform: rotate(0deg) scale(1.03); }
    .rotate-p3 { transform: rotate(3deg); }
    .rotate-p3:hover { transform: rotate(1deg) scale(1.03); }
    .rotate-n2 { transform: rotate(-2deg); }
    .rotate-n2:hover { transform: rotate(-0.5deg) scale(1.03); }
    .rotate-p1 { transform: rotate(1deg); }
    .rotate-p1:hover { transform: rotate(-0.5deg) scale(1.03); }

    /* Tape effect */
    .tape {
        position: absolute;
        width: 56px;
        height: 22px;
        background: rgba(210, 190, 140, 0.55);
        border-radius: 2px;
        z-index: 20;
        box-shadow: 0 1px 3px rgba(0,0,0,0.10);
        backdrop-filter: blur(1px);
    }
    .tape::after {
        content: '';
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
            90deg,
            transparent,
            transparent 3px,
            rgba(255,255,255,0.15) 3px,
            rgba(255,255,255,0.15) 4px
        );
        border-radius: 2px;
    }
    .tape-top {
        top: -11px;
        left: 50%;
        transform: translateX(-50%) rotate(-1deg);
    }
    .tape-tl {
        top: -10px;
        left: 16px;
        transform: rotate(-8deg);
        width: 44px;
    }
    .tape-tr {
        top: -10px;
        right: 16px;
        transform: rotate(8deg);
        width: 44px;
    }

    /* Photo container */
    .photo-frame {
        padding: 10px 10px 0 10px;
        background: #fffef9;
    }
    .photo-inner {
        overflow: hidden;
        position: relative;
        line-height: 0;
    }
    .photo-inner img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        display: block;
        transition: transform 0.6s ease;
        filter: sepia(5%) contrast(1.02);
    }
    .photo-card:hover .photo-inner img {
        transform: scale(1.06);
    }

    /* Polaroid bottom label */
    .photo-label {
        padding: 14px 12px 16px;
        background: #fffef9;
    }
    .photo-title {
        font-family: 'Caveat', cursive;
        font-size: 1.2rem;
        font-weight: 600;
        color: #2c2c2c;
        line-height: 1.3;
        margin-bottom: 6px;
    }
    .photo-meta {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.72rem;
        color: #888;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Heart button */
    .heart-btn {
        position: absolute;
        bottom: 8px;
        right: 8px;
        width: 30px;
        height: 30px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        color: #e8a0a0;
        font-size: 0.8rem;
        z-index: 5;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }
    .heart-btn:hover {
        transform: scale(1.2);
        color: #e05252;
    }

    /* Action buttons overlay */
    .card-actions {
        position: absolute;
        top: 8px;
        right: 8px;
        display: flex;
        gap: 5px;
        opacity: 0;
        transition: opacity 0.25s ease;
        z-index: 15;
    }
    .photo-card:hover .card-actions { opacity: 1; }
    .action-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        backdrop-filter: blur(4px);
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .action-edit {
        background: rgba(255,255,255,0.90);
        color: #1a4a2e;
    }
    .action-edit:hover { background: #1a4a2e; color: white; }
    .action-delete {
        background: rgba(255,255,255,0.90);
        color: #dc2626;
    }
    .action-delete:hover { background: #dc2626; color: white; }

    /* Paper texture on card */
    .photo-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3CfeColorMatrix type='saturate' values='0'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
        pointer-events: none;
        z-index: 1;
        border-radius: inherit;
    }

    /* Decorative leaf watermark */
    .leaf-watermark {
        position: absolute;
        bottom: 10px;
        right: 8px;
        font-size: 2.5rem;
        opacity: 0.04;
        color: #1a4a2e;
        pointer-events: none;
        z-index: 0;
        font-family: serif;
    }

    /* Board grid with slight scatter */
    .photos-board {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 40px 32px;
        padding: 24px 8px 40px;
        align-items: start;
    }

    /* Decorative string/line between some cards */
    .board-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .title-decoration {
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #C9962C, #e8c56e, transparent);
        margin-top: 8px;
        border-radius: 2px;
    }
    .add-btn {
        font-family: 'DM Sans', sans-serif;
        background: #C9962C;
        color: white;
        padding: 10px 22px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(201,150,44,0.30);
        transition: all 0.25s ease;
        border: none;
        cursor: pointer;
    }
    .add-btn:hover {
        background: #b8851f;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(201,150,44,0.40);
        color: white;
    }

    /* Push pin */
    .pin {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 25;
        width: 16px;
        height: 16px;
    }
    .pin-head {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: radial-gradient(circle at 35% 35%, #e8c56e, #C9962C);
        box-shadow: 0 2px 4px rgba(0,0,0,0.25), inset 0 1px 2px rgba(255,255,255,0.4);
        position: absolute;
        top: 0; left: 1px;
    }
    .pin-needle {
        width: 2px;
        height: 8px;
        background: linear-gradient(to bottom, #aaa, #666);
        position: absolute;
        bottom: -6px;
        left: 6px;
        border-radius: 0 0 2px 2px;
    }

    /* Empty state */
    .empty-board {
        text-align: center;
        padding: 80px 20px;
        font-family: 'DM Sans', sans-serif;
    }
    .empty-board .empty-icon {
        font-size: 4rem;
        color: #c9b896;
        margin-bottom: 16px;
        display: block;
    }
    .empty-board p {
        color: #a89070;
        font-size: 1rem;
        margin-bottom: 8px;
    }
    .empty-board small {
        color: #c0a880;
        font-size: 0.85rem;
    }

    /* Badge room */
    .room-badge {
        font-family: 'DM Sans', sans-serif;
        background: rgba(26,74,46,0.10);
        color: #1a4a2e;
        border-radius: 20px;
        padding: 2px 8px;
        font-size: 0.68rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* Alert */
    .alert-success {
        font-family: 'DM Sans', sans-serif;
        background: #f0faf4;
        border: 1px solid #86efac;
        color: #166534;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 24px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    @media (max-width: 640px) {
        .photos-board {
            grid-template-columns: repeat(2, 1fr);
            gap: 32px 20px;
        }
    }
    @media (max-width: 400px) {
        .photos-board {
            grid-template-columns: 1fr;
        }
    }

    /* ── Lightbox ── */
    #lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }
    #lightbox.active {
        opacity: 1;
        pointer-events: all;
    }
    #lightbox-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(10, 10, 10, 0.88);
        backdrop-filter: blur(6px);
        cursor: zoom-out;
    }
    #lightbox-card {
        position: relative;
        z-index: 2;
        background: #fffef9;
        border-radius: 4px;
        padding: 12px 12px 0 12px;
        box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        max-width: min(90vw, 700px);
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        transform: scale(0.88) rotate(-1deg);
        transition: transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    #lightbox.active #lightbox-card {
        transform: scale(1) rotate(0deg);
    }
    #lightbox-img {
        width: 100%;
        max-height: 70vh;
        object-fit: contain;
        display: block;
        border-radius: 2px;
    }
    #lightbox-info {
        padding: 14px 6px 16px;
    }
    #lightbox-title {
        font-family: 'Caveat', cursive;
        font-size: 1.5rem;
        font-weight: 600;
        color: #2c2c2c;
        margin-bottom: 4px;
    }
    #lightbox-meta {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        color: #999;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    #lightbox-close {
        position: absolute;
        top: -16px;
        right: -16px;
        width: 36px;
        height: 36px;
        background: white;
        border: none;
        border-radius: 50%;
        font-size: 1rem;
        color: #555;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        transition: all 0.2s ease;
        z-index: 3;
    }
    #lightbox-close:hover {
        background: #e05252;
        color: white;
        transform: scale(1.1) rotate(90deg);
    }
    .lb-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
        width: 42px;
        height: 42px;
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 50%;
        color: white;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
        transition: all 0.2s ease;
    }
    .lb-nav:hover { background: rgba(255,255,255,0.30); transform: translateY(-50%) scale(1.1); }
    #lb-prev { left: -58px; }
    #lb-next { right: -58px; }
    @media (max-width: 640px) {
        #lb-prev { left: 8px; }
        #lb-next { right: 8px; }
        .lb-nav { top: auto; bottom: -56px; transform: none; }
        .lb-nav:hover { transform: scale(1.1); }
    }
    .photo-inner { cursor: zoom-in; }
</style>

<div class="album-page px-4 sm:px-6 lg:px-10 py-10">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="board-header mb-10">
            <div>
                <h1 class="page-title text-4xl font-bold">Album Kenangan</h1>
                <div class="title-decoration mt-2 mb-2"></div>
                <p class="page-subtitle text-gray-500 text-sm mt-1">Momen berharga selama menginap di hotel kami</p>
            </div>
            <a href="{{ route('tamu.albums.create') }}" class="add-btn">
                <i class="fas fa-plus"></i> Tambah Foto
            </a>
        </div>

        @if($albums->isEmpty())
            <div class="empty-board">
                <span class="empty-icon"><i class="fas fa-camera"></i></span>
                <p>Belum ada foto di album Anda</p>
                <small>Mulai tambahkan foto kenangan menginap Anda</small>
                <br><br>
                <a href="{{ route('tamu.albums.create') }}" class="add-btn" style="display:inline-flex;">
                    <i class="fas fa-plus"></i> Tambah Foto Pertama
                </a>
            </div>
        @else
            <div class="photos-board">
                @php
                    $rotations = ['rotate-n3','rotate-p2','rotate-n1','rotate-p3','rotate-n2','rotate-p1'];
                    $tapeTypes = ['tape-top','tape-tl tape-tr','tape-top'];
                    $pinColors = ['#C9962C','#e05252','#1a4a2e','#5b8dd9'];
                    $usePins  = [true, false, true, false, false, true];
                    $useTapes = [false, true, false, true, true, false];
                @endphp

                @foreach($albums as $i => $album)
                @php
                    $rot     = $rotations[$i % count($rotations)];
                    $usePin  = $usePins[$i % count($usePins)];
                    $useTape = $useTapes[$i % count($useTapes)];
                @endphp
                <div style="padding-top: {{ $usePin ? '18px' : '14px' }}; position:relative;">
                    <div class="photo-card {{ $rot }}">

                        {{-- Pin or Tape --}}
                        @if($usePin)
                            <div class="pin">
                                <div class="pin-head"></div>
                                <div class="pin-needle"></div>
                            </div>
                        @else
                            @if($i % 3 === 1)
                                <div class="tape tape-tl"></div>
                                <div class="tape tape-tr"></div>
                            @else
                                <div class="tape tape-top"></div>
                            @endif
                        @endif

                        {{-- Action buttons --}}
                        <div class="card-actions">
                            <a href="{{ route('tamu.albums.edit', $album) }}" class="action-btn action-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tamu.albums.destroy', $album) }}" method="POST" data-notiflix-confirm="true" data-confirm-title="Konfirmasi" data-confirm-message="Yakin ingin menghapus data ini?" data-confirm-ok="Ya, Hapus" data-confirm-cancel="Batal" data-loading-message="Menghapus..." style="margin:0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn action-delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>

                        {{-- Photo --}}
                        <div class="photo-frame">
                            <div class="photo-inner"
                                 data-src="{{ asset('storage/' . $album->photo) }}"
                                 data-title="{{ $album->title }}"
                                 data-room="{{ $album->reservation?->kode_kamar ?? '' }}"
                                 data-date="{{ $album->created_at->format('d M Y') }}">
                                <img src="{{ asset('storage/' . $album->photo) }}" alt="{{ $album->title }}" loading="lazy">
                            </div>
                        </div>

                        {{-- Label area --}}
                        <div class="photo-label" style="position:relative; z-index:2;">
                            <div class="leaf-watermark">❧</div>
                            <div class="photo-title">{{ $album->title }}</div>
                            <div class="photo-meta">
                                <div>
                                    @if($album->reservation)
                                        <span class="room-badge">
                                            <i class="fas fa-bed"></i> {{ $album->reservation->kode_kamar }}
                                        </span>
                                    @endif
                                </div>
                                <span>
                                    <i class="far fa-calendar" style="margin-right:3px;"></i>
                                    {{ $album->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            @if($albums->hasPages())
                <div class="mt-10">{{ $albums->links() }}</div>
            @endif
        @endif
    </div>
</div>

<!-- Lightbox -->
<div id="lightbox">
    <div id="lightbox-backdrop" onclick="closeLightbox()"></div>
    <div id="lightbox-card">
        <button id="lightbox-close" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
        <button class="lb-nav" id="lb-prev" onclick="lbNav(-1)"><i class="fas fa-chevron-left"></i></button>
        <button class="lb-nav" id="lb-next" onclick="lbNav(1)"><i class="fas fa-chevron-right"></i></button>
        <img id="lightbox-img" src="" alt="">
        <div id="lightbox-info">
            <div id="lightbox-title"></div>
            <div id="lightbox-meta">
                <span id="lb-room"></span>
                <span id="lb-date"></span>
            </div>
        </div>
    </div>
</div>

<script>
const lbPhotos = [];
let lbCurrent = 0;

document.querySelectorAll('.photo-inner').forEach((el, idx) => {
    lbPhotos.push({
        src:   el.dataset.src,
        title: el.dataset.title,
        room:  el.dataset.room,
        date:  el.dataset.date,
    });
    el.addEventListener('click', () => openLightbox(idx));
});

function openLightbox(idx) {
    lbCurrent = idx;
    updateLightbox();
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = '';
}

function lbNav(dir) {
    lbCurrent = (lbCurrent + dir + lbPhotos.length) % lbPhotos.length;
    updateLightbox();
}

function updateLightbox() {
    const p = lbPhotos[lbCurrent];
    const img = document.getElementById('lightbox-img');
    img.style.opacity = '0';
    img.src = p.src;
    img.onload = () => { img.style.transition = 'opacity 0.25s'; img.style.opacity = '1'; };
    document.getElementById('lightbox-title').textContent = p.title;
    document.getElementById('lb-room').innerHTML = p.room ? '<i class="fas fa-bed" style="margin-right:4px;color:#1a4a2e"></i>' + p.room : '';
    document.getElementById('lb-date').innerHTML = p.date ? '<i class="far fa-calendar" style="margin-right:4px;"></i>' + p.date : '';
}

// Keyboard nav
document.addEventListener('keydown', e => {
    if (!document.getElementById('lightbox').classList.contains('active')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') lbNav(-1);
    if (e.key === 'ArrowRight') lbNav(1);
});
</script>

@endsection
