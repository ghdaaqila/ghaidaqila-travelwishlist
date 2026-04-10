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

    /* THE MAIN OUTER CARD */
    .main-container-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background-color: #fff;
    }

    /* MINI CATEGORY CARDS */
    .category-mini-card {
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 1.25rem;
        transition: all 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* .category-mini-card:hover {
        border-color: var(--olive);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    } */

    .cat-name {
        font-weight: 700;
        color: var(--dark-green);
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .cat-number {
        font-size: 0.75rem;
        color: var(--gray);
        font-weight: 600;
    }

    .action-bar {
        margin-top: 1rem;
        padding-top: 0.75rem;
        border-top: 1px dashed #eee;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card main-container-card">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold mb-0" style="color: var(--dark-green)">Category List</h3>
                        <small class="text-muted">Manage your travel tags</small>
                    </div>
                    
                    {{-- YOUR ADD BUTTON --}}
                    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fa fa-plus me-1"></i>New Category
                    </button>
                </div>

                <div git commit -m "first commit"ass="card-body p-4">
                    @session('success')
                        <div class="alert alert-success border-0 shadow-sm">{{ $value }}</div>
                    @endsession

                    {{-- SIMPLE CARD GRID --}}
                    <div class="row g-3">
                        @php $i = 1; @endphp
                        @forelse ($categories as $category)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="category-mini-card">
                                    <div>
                                        <div class="cat-number">#{{ $i++ }}</div>
                                        <div class="cat-name">{{ $category->category }}</div>
                                    </div>
                                    
                                    <div class="action-bar">
                                        {{-- EDIT BUTTON --}}
                                        <button class="btn btn-outline-info text-info" 
                                                data-bs-toggle="modal" data-bs-target="#editModal{{ $category->id }}">
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        {{-- DELETE FORM --}}
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger text-danger" 
                                                    onclick="return confirm('Delete category?')">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- MODAL EDIT --}}
                            <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="fw-bold">Edit Category</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('categories.update', $category->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <input type="text" name="category" class="form-control" value="{{ $category->category }}">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-gradient-dark" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-gradient-info text-white">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <div class="col-12 text-center py-5">
                                <p class="text-muted">No categories added yet.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-5">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL ADD --}}
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="fw-bold">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="text" name="category" class="form-control" placeholder="Category name...">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gradient-dark" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-gradient-success">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection