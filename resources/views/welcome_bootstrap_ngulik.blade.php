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
    /* CARD UPGRADE (Option 1 - Soft Elevated) */
    .card {
        background-color: #FFFFFF; /* clean white */
        border: 1px solid #E5E7EB; /* soft gray border */
        border-radius: 16px; /* smoother corners */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); /* soft shadow */
        overflow: hidden; /* keeps header clean */
    }

    /* CARD HEADER */
    .card-header {
        background-color: #FFFFFF;
        border-bottom: 1px solid #E5E7EB;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 16px 20px;
    }

    /* CARD BODY */
    .card-body {
        padding: 20px;
    }

    /* TABLE POLISH (optional but makes it nicer) */
    .table {
        border-radius: 12px;
        overflow: hidden;
    }

    .table thead {
        background-color: #F9FAFB;
    }

    .table th {
        border-bottom: 1px solid #E5E7EB;
        font-weight: 600;
    }

    .table td {
        vertical-align: middle;
    }

    /* BUTTON (so it matches the clean style) */
    .btn-gradient-success {
        background: linear-gradient(135deg, #34D399, #10B981);
        border: none;
        color: white;
    }

    .btn-gradient-success:hover {
        opacity: 0.9;
    }
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Destination') }}</div>

                <div class="card-body">
                    @session('success')
                    <div class="alert alert-success" role="alert">{{ $value }}</div>
                    @endsession

                    {{-- ADD BUTTON --}}
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
                        <button type="button" class="btn btn-outline-success btn-fw"
                            data-bs-toggle="modal" data-bs-target="#addModal">
                            + Add
                        </button>
                    </div>

                    {{-- ADD MODAL --}}
                    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Add Destination</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('destinations.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">

                                        <div class="mb-2">
                                            <label for="image" class="form-label">Input Image</label>
                                            <input type="file" name="image"
                                                class="form-control @error('image') is-invalid @enderror"
                                                id="image" accept="image/*">
                                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="mb-2">
                                            <label for="name" class="form-label">Nama Tempat</label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                id="name" placeholder="where do you wanna go?...">
                                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="mb-2">
                                            <label for="category" class="form-label">Kategori</label>
                                            <select name="category"
                                                class="form-control @error('category') is-invalid @enderror">
                                                <option value="">-- Pilih Kategori --</option>
                                                @foreach ($category as $id => $cat)
                                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                                @endforeach
                                            </select>
                                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="mb-2">
                                            <label for="description" class="form-label">Keterangan</label>
                                            <input type="text" name="description"
                                                class="form-control @error('description') is-invalid @enderror"
                                                id="description" placeholder="why do you wanna go here?...">
                                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="mb-2">
                                            <label for="location" class="form-label">Lokasi</label>
                                            <input type="text" name="location"
                                                class="form-control @error('location') is-invalid @enderror"
                                                id="location" placeholder="where is it?...">
                                            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="mb-2">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status"
                                                class="form-control @error('status') is-invalid @enderror">
                                                <option value="">-- Pilih Status --</option>
                                                <option value="wishlist">Wishlist</option>
                                                <option value="visited">Visited</option>
                                            </select>
                                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="mb-2">
                                            <label for="estimated_budget" class="form-label">Budget</label>
                                            <input type="number" name="estimated_budget"
                                                class="form-control @error('estimated_budget') is-invalid @enderror"
                                                id="estimated_budget" placeholder="berapa duit?...">
                                            @error('estimated_budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    {{-- =================== END ADD MODAL =================== --}}

                    {{-- TABLE --}}
                    <div class="table-responsive">
                        <table class="table table-striped mt-4">
                            <thead>
                                <tr>
                                    <th width="80px">No</th>
                                    <th>Image</th>
                                    <th>Destinasi</th>
                                    <th>Kategori</th>
                                    <th>Keterangan</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Budget</th>
                                    <th width="120px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp
                                @forelse ($destinations as $destination)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>
                                            @if($destination->image && file_exists(public_path($destination->image)))
                                                <img src="{{ asset($destination->image) }}" alt="{{ $destination->name }}"
                                                    width="60" height="80" style="object-fit: cover;">
                                            @else
                                                <img src="{{ asset('images/default.png') }}" alt="default cover"
                                                    width="60" height="80" style="object-fit: cover;">
                                            @endif
                                        </td>
                                        <td>{{ $destination->name }}</td>
                                        <td>{{ $destination->category }}</td>
                                        <td>{{ $destination->description }}</td>
                                        <td>{{ $destination->location }}</td>
                                        <td>
                                            @if ($destination->status === 'wishlist')
                                                <span class="badge bg-primary bg-opacity-25 text-primary fw-semibold px-3 py-2">
                                                    Wishlist
                                                </span>
                                            @else
                                                <span class="badge bg-success bg-opacity-25 text-success fw-semibold px-3 py-2">
                                                    Visited
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $destination->estimated_budget }}</td>

                                        <td class="text-center">

                                            {{-- EDIT BUTTON --}}
                                            <button type="button" class="btn btn-outline-info btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $destination->id }}">
                                                <i class="fa fa-edit"></i>
                                            </button>

                                            {{-- DELETE FORM --}}
                                            <form action="{{ route('destinations.destroy', $destination->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete"
                                                    onclick="return confirm('Are you sure you want to delete this record?')">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>

                                    {{-- ================ EDIT MODAL (per row) ================ --}}
                                    <div class="modal fade" id="editModal{{ $destination->id }}"
                                        tabindex="-1"
                                        aria-labelledby="editModalLabel{{ $destination->id }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel{{ $destination->id }}">
                                                        Edit Destination
                                                    </h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('destinations.update', $destination->id) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">

                                                        <div class="mb-3">
                                                            <label class="form-label">Current Image</label><br>
                                                            @if($destination->image && file_exists(public_path($destination->image)))
                                                                <img src="{{ asset($destination->image) }}" alt="image"
                                                                    width="100" style="object-fit: cover;">
                                                            @else
                                                                <img src="{{ asset('images/default.png') }}" alt="default"
                                                                    width="100" style="object-fit: cover;">
                                                            @endif
                                                        </div>

                                                        <div class="mb-2">
                                                            <label for="image_{{ $destination->id }}" class="form-label">Change Image</label>
                                                            <input type="file" name="image"
                                                                id="image_{{ $destination->id }}"
                                                                accept="image/*" class="form-control">
                                                        </div>

                                                        <div class="mb-2">
                                                            <label for="name_{{ $destination->id }}" class="form-label">Nama Tempat</label>
                                                            <input type="text" name="name"
                                                                class="form-control @error('name') is-invalid @enderror"
                                                                id="name_{{ $destination->id }}"
                                                                value="{{ old('name', $destination->name) }}"
                                                                placeholder="where do you wanna go?...">
                                                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                        </div>

                                                        <div class="mb-2">
                                                            <label class="form-label">Category</label>
                                                            <select name="category"
                                                                class="form-control @error('category') is-invalid @enderror">
                                                                @foreach ($category as $id => $cat)
                                                                    <option value="{{ $cat }}"
                                                                        {{ old('category', $destination->category) == $cat ? 'selected' : '' }}>
                                                                        {{ $cat }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                        </div>

                                                        <div class="mb-2">
                                                            <label for="description_{{ $destination->id }}" class="form-label">Description</label>
                                                            <input type="text" name="description"
                                                                class="form-control @error('description') is-invalid @enderror"
                                                                id="description_{{ $destination->id }}"
                                                                value="{{ old('description', $destination->description) }}"
                                                                placeholder="...">
                                                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                        </div>

                                                        <div class="mb-2">
                                                            <label for="location_{{ $destination->id }}" class="form-label">Lokasi</label>
                                                            <input type="text" name="location"
                                                                class="form-control @error('location') is-invalid @enderror"
                                                                id="location_{{ $destination->id }}"
                                                                value="{{ old('location', $destination->location) }}"
                                                                placeholder="...">
                                                            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                        </div>

                                                        <div class="mb-2">
                                                            <label for="status_{{ $destination->id }}" class="form-label">Status</label>
                                                            <select name="status"
                                                                class="form-control @error('status') is-invalid @enderror"
                                                                id="status_{{ $destination->id }}">
                                                                <option value="wishlist"
                                                                    {{ old('status', $destination->status) == 'wishlist' ? 'selected' : '' }}>
                                                                    Wishlist
                                                                </option>
                                                                <option value="visited"
                                                                    {{ old('status', $destination->status) == 'visited' ? 'selected' : '' }}>
                                                                    Visited
                                                                </option>
                                                            </select>
                                                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                        </div>

                                                        <div class="mb-2">
                                                            <label for="budget_{{ $destination->id }}" class="form-label">Budget</label>
                                                            <input type="number" name="estimated_budget"
                                                                class="form-control @error('estimated_budget') is-invalid @enderror"
                                                                id="budget_{{ $destination->id }}"
                                                                value="{{ old('estimated_budget', $destination->estimated_budget) }}"
                                                                placeholder="insert budget...">
                                                            @error('estimated_budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-gradient-dark"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-gradient-info">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- ============== END EDIT MODAL ============== --}}

                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No Data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $destinations->links() }}

                </div>
            </div>
        </div>
    </div>
</div>
@endsection