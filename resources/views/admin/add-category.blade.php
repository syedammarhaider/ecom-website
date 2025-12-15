@extends('admin.layouts.main')

@push('title')
<title>Add Category</title>
@endpush

@push('styles')

<style>
    
</style>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4 fw-bold">Add Category</h1>
            <br><br>

            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="card card-professional">
                        <div class="card-header card-header-professional py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                    <i class="bi bi-tags text-success fs-4"></i>
                                </div>
                                <h5 class="mb-0 text-dark fw-semibold">Add New Category</h5>
                            </div>
                        </div>

                        <div class="card-body pt-3">
                            <form id="add-category-form" method="POST" action="{{ url('admin/add-category') }}">
                                @csrf

                                <!-- Category Name -->
                                <div class="mb-3">
                                    <label for="category-name" class="form-label">Parent Category</label>
                                      <select name="p_c_id" class="form-select form-select-sm">
                                        <option value="0" > Select Parent Category</option>

                                        @foreach($category as $cat)
                                        <option value="{{ $cat->c_id }}" > {{ $cat->c_name }}</option>
                                        @endforeach
                                      
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="category-name" class="form-label">Category Name</label>
                                    <input type="text"
                                        class="form-control form-control-sm @error('c_name') is-invalid @enderror"
                                        id="category-name" name="c_name" placeholder="Enter category name"
                                        value="{{ old('c_name') }}" required>
                                    @error('c_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Commission -->
                                <div class="mb-3">
                                    <label for="category-commission" class="form-label">Commission (%)</label>
                                    <input type="text"
                                        class="form-control form-control-sm @error('c_commission') is-invalid @enderror"
                                        id="category-commission" name="c_commission" placeholder="Enter %"
                                        value="{{ old('c_commission') }}" required>
                                    @error('c_commission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-success btn-sm btn-professional">
                                        <i class="bi bi-plus-circle-fill me-2"></i> Add Category
                                    </button>
                                </div>
                            </form>

                            <!-- Show general success or error messages -->
                            @if(session('success'))
                            <div class="alert alert-success mt-3">{{ session('success') }}</div>
                            @endif

                            @if($errors->any())
                            <div class="alert alert-danger mt-3">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</div>
@endsection