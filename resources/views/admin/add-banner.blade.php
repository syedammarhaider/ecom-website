@extends('admin.layouts.main')

@push('title')
<title>Add Banner</title>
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
            <h1 class="mt-4 fw-bold">Add Website Banner</h1>
            <br><br>
  <!-- Show general success or error messages -->
                            @if(session('success'))
                            <div class="alert alert-success mt-3">{{ session('success') }}</div>
                            @endif
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="card card-professional">
                        <div class="card-header card-header-professional py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                    <i class="bi bi-image text-success fs-4"></i>
                                </div>
                                <h5 class="mb-0 text-dark fw-semibold">Add Banner Image</h5>
                            </div>
                        </div>

                        <div class="card-body pt-3">
                            <form id="add-banner-form" method="POST" action="{{ url('admin/add-banner') }}" enctype="multipart/form-data">
                                @csrf

                                <!-- Banner Image -->
                                <div class="mb-3">
                                    <label for="banner-image" class="form-label">Banner Image</label>
                                    <input type="file"
                                        class="form-control form-control-sm @error('banner') is-invalid @enderror"
                                        id="banner-image" name="banner" required>
                                    @error('banner')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Image Alt Text -->
                                <div class="mb-3">
                                    <label for="image-alt" class="form-label">Image Alt Text</label>
                                    <input type="text"
                                        class="form-control form-control-sm @error('alt') is-invalid @enderror"
                                        id="image-alt" name="alt" placeholder="Enter image alt text"
                                        value="{{ old('alt') }}" required>
                                    @error('alt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-success btn-sm btn-professional">
                                        <i class="bi bi-plus-circle-fill me-2"></i> Add Banner
                                    </button>
                                </div>
                            </form>

                          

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
