@extends('admin.layouts.main')

@push('title')
<title>Edit Category</title>
@endpush

@push('styles')
<style>
.card-professional {
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, .1);
    border-left: 5px solid #28a745;
}

.card-header-professional {
    background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
    border-bottom: 1px solid rgba(0, 0, 0, .05);
}

.form-control {
    border-radius: 8px;
    transition: border-color .3s ease, box-shadow .3s ease;
}

.form-control:focus {
    border-color: #28a745;
    box-shadow: 0 0 8px rgba(40, 167, 69, .2);
}

.btn-professional {
    border-radius: 8px;
    transition: background-color .3s ease, transform .2s ease;
}

.btn-professional:hover {
    transform: translateY(-2px);
}
</style>
@endpush
@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4 fw-bold">Edit Category</h1>
            <br><br>

            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="card card-professional">
                        <div class="card-header card-header-professional py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                    <i class="bi bi-tags text-success fs-4"></i>
                                </div>
                                <h5 class="mb-0 text-dark fw-semibold">Edit Category</h5>
                            </div>
                        </div>

                        <div class="card-body pt-3">

                            {{-- ✅ Show Validation Errors --}}
                            @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                            @endif

                            {{-- ✅ Show Success Message --}}
                            @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                            @endif

                            <form id="edit-category-form" method="POST"
                                action="{{ url('admin/edit-category', $category->c_id) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="category-name" class="form-label">Parent Category</label>
                                    <select name="p_c_id" class="form-select form-select-sm">
                                        <option value="0"> Select Parent Category</option>

                                        @foreach ($p_category as $cat)
                                        <option value="{{ $cat->c_id }}" @if ($cat->c_id == $category->p_c_id) selected
                                            @endif >
                                            {{ $cat->c_name }}
                                        </option>
                                        @endforeach

                                    </select>
                                </div>
                                <!-- Category Name -->
                                <div class="mb-3">
                                    <label for="category-name" class="form-label">Edit Category Name</label>
                                    <input type="text"
                                        class="form-control form-control-sm @error('c_name') is-invalid @enderror"
                                        id="category-name" name="c_name" value="{{ old('c_name', $category->c_name) }}"
                                        placeholder="Enter category name" required>
                                    @error('c_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Commission -->
                                <div class="mb-3">
                                    <label for="category-commission" class="form-label">Commission (%)</label>
                                    <input type="number"
                                        class="form-control form-control-sm @error('c_commission') is-invalid @enderror"
                                        id="category-commission" name="c_commission"
                                        value="{{ old('c_commission', $category->c_commission) }}" placeholder="Enter %"
                                        required>
                                    @error('c_commission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-success btn-sm btn-professional">
                                        <i class="bi bi-pencil-fill me-2"></i> Edit Category
                                    </button>
                                </div>
                            </form>
                        </div> <!-- End card-body -->
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</div>
@endsection