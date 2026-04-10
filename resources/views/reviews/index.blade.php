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

    /* ── Main outer card (matches destinations page) ── */
    .main-container-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background-color: #fff;
    }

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
        padding: 14px 16px 10px;
        border-bottom: 1px solid #F3F4F6;
    }

    .review-place-name {
        font-size: 1rem;
        font-weight: 700;
        color: var(--dark-green);
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .review-date {
        font-size: 0.75rem;
        color: var(--gray);
        white-space: nowrap;
    }

    .review-rating {
        font-size: 1rem;
        padding: 6px 16px;
        border-bottom: 1px solid #F3F4F6;
    }

    .review-location {
        font-size: 0.8rem;
        color: var(--blue);
        padding: 6px 16px;
        border-bottom: 1px solid #F3F4F6;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .review-text {
        padding: 12px 16px;
        font-size: 0.875rem;
        color: #374151;
        flex: 1;
        min-height: 70px;
        border-bottom: 1px solid #F3F4F6;
        line-height: 1.5;
    }

    /* ── 4-image strip ── */
    .review-images {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        border-bottom: 1px solid #F3F4F6;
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

    /* ── Action buttons ── */
    .review-actions {
        padding: 10px 16px;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .review-actions .btn {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    /* ── Image upload — compact rows ── */
    .image-upload-grid {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .image-upload-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .image-upload-item .slot-label {
        font-size: 0.78rem;
        color: #6B7280;
        width: 52px;
        flex-shrink: 0;
    }

    .image-preview {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #E5E7EB;
        flex-shrink: 0;
    }

    .image-upload-item .form-control-sm {
        flex: 1;
        font-size: 0.8rem;
    }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--gray);
        font-size: 0.95rem;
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

    /* ── Nominatim autocomplete dropdown ── */
    .nominatim-dropdown {
        position: absolute;
        z-index: 9999;
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-height: 220px;
        overflow-y: auto;
        width: 100%;
    }

    .nominatim-dropdown li {
        list-style: none;
        padding: 10px 14px;
        font-size: 0.85rem;
        cursor: pointer;
        border-bottom: 1px solid #F3F4F6;
        color: #374151;
    }

    .nominatim-dropdown li:last-child { border-bottom: none; }

    .nominatim-dropdown li:hover {
        background-color: #F0F4FF;
        color: var(--dark-green);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card main-container-card">

                {{-- Header (matches destinations page style) --}}
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold mb-0" style="color: var(--dark-green)">My Reviews</h3>
                    <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fa fa-plus me-1"></i> Add Review
                    </button>
                </div>

                <div class="card-body p-4">

                    @session('success')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ $value }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endsession

                    {{-- ADD MODAL --}}
                    <div class="modal fade" id="addModal" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Review</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">

                                        <label class="form-label">Place</label>
                                        <select name="name" class="form-control mb-3">
                                            <option value="">-- Pilih Tempat --</option>
                                            @foreach ($destination as $id => $name)
                                                <option value="{{ $name }}">{{ $name }}</option>
                                            @endforeach
                                        </select>

                                        <label class="form-label">Rating</label>
                                        <select name="rating" class="form-control mb-3">
                                            <option value="">-- Rate --</option>
                                            <option>⭐</option>
                                            <option>⭐⭐</option>
                                            <option>⭐⭐⭐</option>
                                            <option>⭐⭐⭐⭐</option>
                                            <option>⭐⭐⭐⭐⭐</option>
                                        </select>

                                        <label class="form-label">Review</label>
                                        <textarea name="review" class="form-control mb-3" rows="3"></textarea>

                                        <label class="form-label">Visit Date</label>
                                        <input type="datetime-local" name="visit_date" class="form-control mb-3">

                                        <label class="form-label">Location <span class="text-muted" style="font-size:0.8rem">(optional)</span></label>
                                        <input type="text" name="location" id="add-location-input"
                                            class="form-control mb-3" placeholder="Search address..." autocomplete="off">

                                        <label class="form-label">
                                            Photos
                                            <span class="text-muted" style="font-size:0.8rem">(optional, up to 4)</span>
                                        </label>
                                        <div class="image-upload-grid">
                                            @foreach ([1,2,3,4] as $n)
                                            <div class="image-upload-item">
                                                <span class="slot-label">Photo {{ $n }}</span>
                                                <img id="add-preview-{{ $n }}"
                                                    src="{{ asset('images/default.png') }}"
                                                    class="image-preview">
                                                <input type="file"
                                                    name="image_{{ $n }}"
                                                    class="form-control form-control-sm"
                                                    accept="image/*"
                                                    onchange="previewImage(this, 'add-preview-{{ $n }}')">
                                            </div>
                                            @endforeach
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-gradient-dark" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-gradient-success">Add</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- REVIEW CARDS GRID --}}
                    @if ($reviews->isEmpty())
                        <div class="empty-state">
                            <i class="fa fa-map-marker-alt fa-2x mb-3 d-block"></i>
                            No reviews yet. Add your first one!
                        </div>
                    @else
                        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                            @foreach ($reviews as $review)
                            <div class="col">
                                <div class="review-card">

                                    <div class="review-card-top d-flex justify-content-between align-items-start">
                                        <p class="review-place-name">{{ $review->name }}</p>
                                        <span class="review-date ms-2">
                                            {{ \Carbon\Carbon::parse($review->visit_date)->format('d M Y') }}
                                        </span>
                                    </div>

                                    <div class="review-rating">{{ $review->rating }}</div>

                                    <div class="review-location">
                                        <i class="fa fa-map-marker-alt"></i>
                                        @if ($review->location)
                                            <span class="me-1">{{ $review->location }}</span>
                                            <a href="https://www.google.com/maps/search/{{ urlencode($review->location) }}"
                                               target="_blank"
                                               class="ms-auto text-decoration-none"
                                               style="font-size:0.75rem; color: var(--blue); white-space:nowrap;">
                                                Open in Maps ↗
                                            </a>
                                        @else
                                            <span class="text-muted">No location set</span>
                                        @endif
                                    </div>

                                    <div class="review-text">{{ $review->review ?: '—' }}</div>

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

                                    <div class="review-actions">
                                        <button class="btn btn-outline-info btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal{{ $review->id }}"
                                            title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Delete this review?')"
                                                title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- EDIT MODAL --}}
                            <div class="modal fade" id="editModal{{ $review->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Review</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('reviews.update', $review->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">

                                                <label class="form-label">Place</label>
                                                <select name="name" class="form-control mb-3">
                                                    @foreach ($destination as $id => $name)
                                                        <option value="{{ $name }}"
                                                            {{ $review->name == $name ? 'selected' : '' }}>
                                                            {{ $name }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <label class="form-label">Rating</label>
                                                <select name="rating" class="form-control mb-3">
                                                    <option {{ $review->rating == '⭐'         ? 'selected' : '' }}>⭐</option>
                                                    <option {{ $review->rating == '⭐⭐'       ? 'selected' : '' }}>⭐⭐</option>
                                                    <option {{ $review->rating == '⭐⭐⭐'     ? 'selected' : '' }}>⭐⭐⭐</option>
                                                    <option {{ $review->rating == '⭐⭐⭐⭐'   ? 'selected' : '' }}>⭐⭐⭐⭐</option>
                                                    <option {{ $review->rating == '⭐⭐⭐⭐⭐' ? 'selected' : '' }}>⭐⭐⭐⭐⭐</option>
                                                </select>

                                                <label class="form-label">Review</label>
                                                <textarea name="review" class="form-control mb-3" rows="3">{{ $review->review }}</textarea>

                                                <label class="form-label">Tanggal</label>
                                                <input type="datetime-local"
                                                    name="visit_date"
                                                    class="form-control mb-3"
                                                    value="{{ \Carbon\Carbon::parse($review->visit_date)->format('Y-m-d\TH:i') }}">

                                                <label class="form-label">Location <span class="text-muted" style="font-size:0.8rem">(optional)</span></label>
                                                <input type="text" name="location"
                                                    id="edit-location-input-{{ $review->id }}"
                                                    class="form-control mb-3 edit-location-input"
                                                    placeholder="Search address..."
                                                    autocomplete="off"
                                                    value="{{ $review->location }}">

                                                <label class="form-label">
                                                    Photos
                                                    <span class="text-muted" style="font-size:0.8rem">(leave blank to keep existing)</span>
                                                </label>
                                                <div class="image-upload-grid">
                                                    @foreach ([1,2,3,4] as $n)
                                                    @php $existing = $review->{"image_$n"}; @endphp
                                                    <div class="image-upload-item">
                                                        <span class="slot-label">Photo {{ $n }}</span>
                                                        <img id="edit-preview-{{ $review->id }}-{{ $n }}"
                                                            src="{{ $existing ? asset('storage/' . $existing) : asset('images/default.png') }}"
                                                            class="image-preview">
                                                        <input type="file"
                                                            name="image_{{ $n }}"
                                                            class="form-control form-control-sm"
                                                            accept="image/*"
                                                            onchange="previewImage(this, 'edit-preview-{{ $review->id }}-{{ $n }}')">
                                                    </div>
                                                    @endforeach
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-gradient-dark" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-gradient-info text-white">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            {{-- END EDIT MODAL --}}

                            @endforeach
                        </div>

                        <div class="mt-5 d-flex justify-content-center">
                            {{ $reviews->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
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
        document.getElementById('lightbox-counter').textContent = (_lbIndex + 1) + ' / ' + _lbImages.length;
    }

    function lightboxKeyHandler(e) {
        if (e.key === 'ArrowLeft')  slideLightbox(-1);
        if (e.key === 'ArrowRight') slideLightbox(1);
        if (e.key === 'Escape')     closeLightbox();
    }

    // ── Nominatim Autocomplete ──
    function initNominatimAutocomplete(input) {
        let debounceTimer;
        let dropdown = null;

        function removeDropdown() {
            if (dropdown) { dropdown.remove(); dropdown = null; }
        }

        function showDropdown(results) {
            removeDropdown();
            if (!results.length) return;
            dropdown = document.createElement('ul');
            dropdown.className = 'nominatim-dropdown';
            results.forEach(function (place) {
                const li = document.createElement('li');
                li.textContent = place.display_name;
                li.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    input.value = place.display_name;
                    removeDropdown();
                });
                dropdown.appendChild(li);
            });
            input.parentNode.style.position = 'relative';
            input.parentNode.appendChild(dropdown);
        }

        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = input.value.trim();
            if (query.length < 3) { removeDropdown(); return; }
            debounceTimer = setTimeout(function () {
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1&limit=5&countrycodes=id`, {
                    headers: { 'Accept-Language': 'id' }
                })
                .then(res => res.json())
                .then(data => showDropdown(data))
                .catch(() => removeDropdown());
            }, 400);
        });

        input.addEventListener('blur', function () {
            setTimeout(removeDropdown, 200);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const addInput = document.getElementById('add-location-input');
        if (addInput) initNominatimAutocomplete(addInput);
        document.querySelectorAll('.edit-location-input').forEach(function (input) {
            initNominatimAutocomplete(input);
        });
    });
</script>

@endsection