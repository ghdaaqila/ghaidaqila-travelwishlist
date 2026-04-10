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

    .main-container-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background-color: #fff;
    }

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

    .card-img-top {
        width: 100%;
        height: 180px;
        object-fit: cover;
        cursor: pointer;           /* pointer on hover */
        transition: opacity 0.15s;
    }

    /* .card-img-top:hover {
        opacity: 0.85;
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
        font-size: 1.1rem;
        color: var(--dark-green);
        margin: 5px 0;
    }

    .dest-meta {
        font-size: 0.8rem;
        color: var(--gray);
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

    #lightbox-overlay.active {
        display: flex;
    }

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

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card main-container-card">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold mb-0" style="color: var(--dark-green)">My Travel Bucketlist</h3>
                    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fa fa-plus me-1"></i> Add Destination
                    </button>
                </div>

                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row g-4">
                        @php $i = 1; @endphp
                        @forelse ($destinations as $destination)
                            <div class="col-sm-6 col-lg-4">
                                <div class="card destination-card">

                                    {{-- IMAGE — clickable, opens lightbox --}}
                                    @php
                                        $imgSrc = ($destination->image && file_exists(public_path($destination->image)))
                                            ? asset($destination->image)
                                            : asset('images/default.png');
                                        $imgJson = json_encode([$imgSrc]);
                                    @endphp
                                    <img src="{{ $imgSrc }}"
                                         class="card-img-top"
                                         alt="{{ $destination->name }}"
                                         onclick="openLightbox({{ $imgJson }}, 0)">

                                    <div class="card-body-custom">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge rounded-pill bg-light text-dark border">{{ $destination->category }}</span>
                                            <small class="text-muted">#{{ $i++ }}</small>
                                        </div>
                                        <h5 class="dest-title text-truncate">{{ $destination->name }}</h5>
                                        <p class="dest-meta mb-2"><i class="fa fa-map-marker me-1"></i>{{ $destination->location }}</p>
                                        <p class="small text-muted mb-0" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ $destination->description }}
                                        </p>
                                    </div>

                                    <div class="card-footer-custom">
                                        <div>
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">EST. BUDGET</small>
                                            <span class="fw-bold" style="color: var(--olive)">Rp {{ number_format($destination->estimated_budget, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="status-container mt-2">
                                            @if ($destination->status === 'wishlist')
                                                <span class="badge bg-primary bg-opacity-25 text-primary fw-semibold px-3 py-2">Wishlist</span>
                                            @else
                                                <span class="badge bg-success bg-opacity-25 text-success fw-semibold px-3 py-2">Visited</span>
                                            @endif
                                        </div>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-outline-info text-info"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $destination->id }}">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <form action="{{ route('destinations.destroy', $destination->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger text-danger"
                                                    onclick="return confirm('Delete this destination?')">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- EDIT MODAL --}}
                            <div class="modal fade" id="editModal{{ $destination->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Destination</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3 text-center">
                                                    <label class="form-label d-block">Current Image</label>
                                                    <img src="{{ $imgSrc }}" class="rounded shadow-sm" width="150">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Update Photo</label>
                                                    <input type="file" name="image" class="form-control" accept="image/*">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Destination Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $destination->name }}" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Category</label>
                                                    <select name="category" class="form-select">
                                                        @foreach ($category as $cat)
                                                            <option value="{{ $cat }}" {{ $destination->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Location</label>
                                                    <input type="text" name="location" class="form-control" value="{{ $destination->location }}">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Budget</label>
                                                    <input type="number" name="estimated_budget" class="form-control" value="{{ $destination->estimated_budget }}">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Description</label>
                                                    <textarea name="description" class="form-control" rows="3">{{ $destination->description }}</textarea>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="wishlist" {{ $destination->status == 'wishlist' ? 'selected' : '' }}>Wishlist</option>
                                                        <option value="visited"  {{ $destination->status == 'visited'  ? 'selected' : '' }}>Visited</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-gradient-dark" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-gradient-info">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            {{-- ============== END EDIT MODAL ============== --}}

                        @empty
                            <div class="col-12 text-center py-5">
                                <h4 class="text-muted">Your bucketlist is empty!</h4>
                                <p>Start by adding a new place you want to visit.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-5 d-flex justify-content-center">
                        {{ $destinations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ADD MODAL --}}
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Destination</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('destinations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Place name..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">-- Choose --</option>
                            @foreach ($category as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="City, Country...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estimated Budget</label>
                        <input type="number" name="estimated_budget" class="form-control" placeholder="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="wishlist">Wishlist</option>
                            <option value="visited">Visited</option>
                        </select>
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

{{-- ── Lightbox overlay ── --}}
<div id="lightbox-overlay" onclick="closeLightboxOnBg(event)">
    <button id="lightbox-close" onclick="closeLightbox()">×</button>
    <button class="lightbox-btn" id="lightbox-prev" onclick="slideLightbox(-1)">&#8249;</button>
    <img id="lightbox-img" src="" alt="Preview">
    <span id="lightbox-counter"></span>
    <button class="lightbox-btn" id="lightbox-next" onclick="slideLightbox(1)">&#8250;</button>
</div>

<script>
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
        // hide prev/next arrows when there's only 1 image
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