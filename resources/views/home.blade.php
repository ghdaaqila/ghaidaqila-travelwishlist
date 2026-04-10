@extends('layouts.app')

@section('content')

<style>
    :root {
        --cream: #E8EAD8;
        --blue: #5F7891;
        --dark-green: #2E3B1F;
        --olive: #6E7F3F;
        --gray: #9AA6A6;
    }

    body {
        background-color: var(--cream);
    }

    .hero {
        background:
            url({{ asset('images/visitlyheaderreal.png') }});
        background-size: cover;
        background-position: center;
        min-height: 280px;
        border-radius: 1rem;
        color: white;
    }

    .section-title {
        color: var(--dark-green);
        font-weight: 600;
    }

    .card-img-placeholder {
        height: 160px;
        background-color: var(--gray);
        border-radius: 1rem 1rem 0 0;
    }

    .card-img-top {
        height: 160px;
        object-fit: cover;
        cursor: pointer;
        transition: opacity 0.15s;
    }

    /* .card-img-top:hover {
        opacity: 0.85;
    } */

    /* ── Review card ── */
    .review-card {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .review-card-top {
        padding: 12px 14px 8px;
        border-bottom: 1px solid #F3F4F6;
    }

    .review-place-name {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--dark-green);
        margin: 0;
    }

    .review-rating {
        font-size: 0.9rem;
        padding: 6px 14px;
        border-bottom: 1px solid #F3F4F6;
    }

    .review-text {
        padding: 12px 16px;
        font-size: 0.875rem;
        border-bottom: 1px solid #F3F4F6;
        min-height: 70px;
    }

    .review-location {
        font-size: 0.8rem;
        color: var(--blue);
        padding: 6px 14px;
        border-bottom: 1px solid #F3F4F6;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ── 4-image strip ── */
    .review-images {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        border-top: 1px solid #F3F4F6;
    }

    .review-images img {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        display: block;
        border-right: 1px solid #F3F4F6;
        cursor: pointer;
        transition: opacity 0.15s;
    }

    .review-images img:hover { opacity: 0.85; }
    .review-images img:last-child { border-right: none; }

    /* ── Destination card ── */
    .destination-card {
        background-color: #fcfcfc;
        border: 1px solid #eee;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
    }

    /* .destination-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    } */

    .card-body-custom {
        padding: 1rem;
        flex-grow: 1;
    }

    .card-footer-custom {
        padding: 0.75rem 1rem;
        background: #fff;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .dest-title {
        font-weight: 700;
        font-size: 1rem;
        color: var(--dark-green);
    }

    /* ── Lightbox ── */
    #lightbox-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.92);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    #lightbox-overlay.active { display: flex; }

    #lightbox-img {
        max-width: 90vw;
        max-height: 80vh;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.5);
        user-select: none;
    }

    #lightbox-counter {
        color: rgba(255,255,255,0.6);
        font-size: 0.85rem;
        margin-top: 12px;
    }

    .lightbox-btn {
        position: fixed;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255,255,255,0.15);
        border: none;
        color: #fff;
        font-size: 1.6rem;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
        z-index: 10000;
    }

    .lightbox-btn:hover { background: rgba(255,255,255,0.3); }

    #lightbox-prev { left: 16px; }
    #lightbox-next { right: 16px; }

    #lightbox-close {
        position: fixed;
        top: 16px;
        right: 20px;
        background: none;
        border: none;
        color: #fff;
        font-size: 2rem;
        cursor: pointer;
        z-index: 10000;
        line-height: 1;
    }
</style>

<div class="container">

    {{-- HERO --}}
    <div class="hero d-flex align-items-center justify-content-center mb-5 text-center">
        <div></div>
    </div>

    {{-- RECENT REVIEWS --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="section-title">Your recent reviews</h4>
        <a href="{{ url('reviews') }}" class="text-decoration-none" style="color:var(--blue);">See more →</a>
    </div>

    <div class="row g-4 mb-5">
        @forelse ($recentReviews ?? [] as $review)
            <div class="col-md-4">
                <div class="review-card">

                    <div class="review-card-top d-flex justify-content-between">
                        <p class="review-place-name">{{ $review->name }}</p>
                        <span class="review-date">
                            {{ \Carbon\Carbon::parse($review->visit_date)->format('d M Y') }}
                        </span>
                    </div>

                    <div class="review-rating">{{ $review->rating }}</div>

                    <div class="review-location">
                        <i class="fa fa-map-marker-alt"></i>
                        {{ $review->location ?? 'No location' }}
                    </div>

                    <div class="review-text">{{ Str::limit($review->review, 100) }}</div>

                    <div class="review-images">
                        @php
                            $imgs = [];
                            foreach ([1,2,3,4] as $n) {
                                $img = $review->{"image_$n"};
                                $imgs[] = $img ? asset('storage/' . $img) : asset('images/default.png');
                            }
                            $imgsJson = json_encode($imgs);
                        @endphp
                        @foreach ($imgs as $idx => $src)
                            <img src="{{ $src }}"
                                 alt="Photo {{ $idx + 1 }}"
                                 onclick="openLightbox({{ $imgsJson }}, {{ $idx }})">
                        @endforeach
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted">No reviews yet.</p>
        @endforelse
    </div>

    {{-- RECENT WISHLIST --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="section-title">Your recent wishlist</h4>
        <a href="{{ url('destinations') }}" class="text-decoration-none" style="color:var(--blue);">See more →</a>
    </div>

    <div class="row g-4">
        @forelse ($recentWishlist ?? [] as $destination)
            <div class="col-md-4">
                <div class="destination-card">

                    {{-- resolve image src once, reuse for onclick --}}
                    @php
                        $wSrc = ($destination->image && file_exists(public_path($destination->image)))
                            ? asset($destination->image)
                            : asset('images/default.png');
                        $wJson = json_encode([$wSrc]);
                    @endphp

                    <img src="{{ $wSrc }}"
                         class="card-img-top"
                         alt="{{ $destination->name }}"
                         onclick="openLightbox({{ $wJson }}, 0)">

                    <div class="card-body-custom">
                        <span class="badge bg-light text-dark border mb-2">
                            {{ $destination->category }}
                        </span>
                        <h6 class="dest-title text-truncate">{{ $destination->name }}</h6>
                        <p class="text-muted small mb-1">{{ $destination->location }}</p>
                    </div>

                    <div class="card-footer-custom">
                        <span style="color: var(--olive); font-weight:600;">
                            Rp {{ number_format($destination->estimated_budget) }}
                        </span>
                        <span class="badge bg-primary bg-opacity-25 text-primary">Wishlist</span>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted">No wishlist yet.</p>
        @endforelse
    </div>

</div>

{{-- ── Lightbox overlay ── --}}
<div id="lightbox-overlay" onclick="closeLightboxOnBg(event)">
    <button id="lightbox-close" onclick="closeLightbox()">×</button>
    <button class="lightbox-btn" id="lightbox-prev" onclick="slideLightbox(-1)">&#8249;</button>
    <img id="lightbox-img" src="" alt="Preview">
    <span id="lightbox-counter"></span>
    <button class="lightbox-btn" id="lightbox-next" onclick="slideLightbox(1)">&#8250;</button>
</div>

<script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => preview.src = e.target.result;
            reader.readAsDataURL(input.files[0]);
        }
    }

    let _lbImages = [];
    let _lbIndex  = 0;

    function openLightbox(images, startIndex) {
        _lbImages = images;
        _lbIndex  = startIndex;
        renderLightbox();
        document.getElementById('lightbox-overlay').classList.add('active');
        document.addEventListener('keydown', lightboxKeyHandler);
    }

    function closeLightbox() {
        document.getElementById('lightbox-overlay').classList.remove('active');
        document.removeEventListener('keydown', lightboxKeyHandler);
    }

    function closeLightboxOnBg(e) {
        if (e.target === document.getElementById('lightbox-overlay')) closeLightbox();
    }

    function slideLightbox(dir) {
        _lbIndex = (_lbIndex + dir + _lbImages.length) % _lbImages.length;
        renderLightbox();
    }

    function renderLightbox() {
        document.getElementById('lightbox-img').src = _lbImages[_lbIndex];
        // hide arrows + counter when only 1 image (wishlist cards)
        const show = _lbImages.length > 1;
        document.getElementById('lightbox-prev').style.display = show ? 'flex' : 'none';
        document.getElementById('lightbox-next').style.display = show ? 'flex' : 'none';
        document.getElementById('lightbox-counter').textContent = show
            ? (_lbIndex + 1) + ' / ' + _lbImages.length
            : '';
    }

    function lightboxKeyHandler(e) {
        if (e.key === 'ArrowLeft')  slideLightbox(-1);
        if (e.key === 'ArrowRight') slideLightbox(1);
        if (e.key === 'Escape')     closeLightbox();
    }
</script>

@endsection