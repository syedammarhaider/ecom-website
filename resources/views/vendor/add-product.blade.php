@extends('vendor.layouts.main')

@push('title')
<title>Add Product</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main class="container-fluid px-4">
        <h1 class="mt-4 fw-bold text-success">Add Product</h1>
        {{-- Success Alert --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row justify-content-center mt-4">
            <div class="col-lg-8">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-header bg-light d-flex align-items-center">
                        <i class="bi bi-box-seam text-success fs-4 me-2"></i>
                        <h5 class="mb-0 fw-semibold">Add New Product</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ url('vendor/add-product') }}" enctype="multipart/form-data">
                            @csrf

                            {{-- Product Image --}}
                            <div class="d-flex justify-content-center mt-4">
                                <div class="text-center position-relative">
                                    <div class="position-relative mb-3">
                                        <div id="image-wrapper"
                                            class="rounded-circle border shadow-sm bg-light d-flex align-items-center justify-content-center"
                                            style="width:160px; height:160px; overflow:hidden;">
                                            <img id="preview-img" src="#" alt="Preview"
                                                class="w-100 h-100 object-fit-cover d-none">
                                            <i id="placeholder-icon" class="bi bi-image text-secondary fs-1"></i>
                                        </div>

                                        <!-- Delete Button -->
                                        <button type="button" id="delete-image"
                                            class="btn btn-sm btn-danger position-absolute top-0 end-0 translate-middle"
                                            style="display:none;">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    <!-- Choose Image Button -->
                                    <label for="p_image" class="btn btn-success btn-sm px-3">
                                        <i class="bi bi-upload me-1"></i> Choose Image
                                    </label>
                                    <input type="file" name="p_image" id="p_image" class="d-none" accept="image/*">
                                </div>
                            </div>
                            <br>

                            {{-- Product Fields --}}
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="p_name" class="form-control form-control-sm"
                                        placeholder="Enter product name" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Price (PKR)</label>
                                    <input type="number" name="p_price" class="form-control form-control-sm"
                                        placeholder="Enter price" min="0" required>
                                </div>

                                <!-- Category -->
                                <div class="col-md-6">
                                    <label class="form-label">Category</label>
                                    <select name="c_id" id="category" class="form-select form-select-sm" required>
                                        <option value="">Select Category</option>
                                        @foreach($category as $cat)
                                            @if(is_null($cat->parent_id)) <!-- Only main categories -->
                                                <option value="{{ $cat->c_id }}">{{ $cat->c_name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                              

                                <div class="col-md-6">
                                    <label class="form-label">Stock Quantity</label>
                                    <input type="number" name="p_stock" class="form-control form-control-sm"
                                        placeholder="Enter quantity" min="0" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Product Description</label>
                                    <textarea name="p_description" class="form-control form-control-sm" rows="4"
                                        placeholder="Write product description..." required></textarea>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i> Add Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</div>
<br><br><br>

{{-- Image Preview Script --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('p_image');
    const img = document.getElementById('preview-img');
    const placeholder = document.getElementById('placeholder-icon');
    const delBtn = document.getElementById('delete-image');

    input.addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = ev => {
            img.src = ev.target.result;
            img.classList.remove('d-none');
            placeholder.style.display = 'none';
            delBtn.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    delBtn.addEventListener('click', () => {
        input.value = '';
        img.src = '#';
        img.classList.add('d-none');
        placeholder.style.display = 'block';
        delBtn.style.display = 'none';
    });

    // === Subcategory AJAX ===
    const categorySelect = document.getElementById('category');
    const subcategorySelect = document.getElementById('subcategory');

    categorySelect.addEventListener('change', function() {
        const categoryId = this.value;
        subcategorySelect.innerHTML = '<option value="">Loading...</option>';

        if (!categoryId) {
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
            return;
        }

        fetch(`/vendor/get-subcategories/${categoryId}`)
            .then(response => response.json())
            .then(data => {
                subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
                data.forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub.c_id;
                    option.textContent = sub.c_name;
                    subcategorySelect.appendChild(option);
                });
            })
            .catch(() => {
                subcategorySelect.innerHTML = '<option value="">Error loading</option>';
            });
    });
});
</script>

{{-- Styles --}}
<style>
.border-dashed {
    border-style: dashed !important;
}

#preview-img {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

#preview-img:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
}
</style>
@endsection