@extends('vendor.layouts.main')

@push('title')
    <title>Add Product</title>
@endpush


@section('content')
<div class="container-fluid px-4">
<br><br>    <br><br>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
            <div class="card card-professional">
                <div class="card-header card-header-professional py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-pencil-square text-info fs-4"></i>
                        </div>
                        <h5 class="mb-0 text-dark fw-semibold">Edit Product</h5>
                    </div>
                </div>

                <div class="card-body pt-3">
                    <form id="edit-product-form" enctype="multipart/form-data">
                        <!-- Product Image Upload Section -->
                        <div class="mb-4 text-center">
                            <label for="product-image" class="form-label d-block">Product Image</label>
                            <div class="image-preview-container mb-3 d-flex justify-content-center">
                                <img id="preview-img" src="#" alt="Image Preview"
                                     class="rounded-circle border shadow-sm"
                                     style="display: none;">
                                <span id="preview-placeholder">No image selected</span>
                            </div>
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <input type="file" class="form-control form-control-sm w-auto"
                                       id="product-image" accept="image/*" name="image">
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm btn-professional"
                                        id="delete-image" disabled>
                                    Delete
                                </button>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-12 col-12">
                                <div class="row g-3">
                                    <div class="col-md-6 col-12">
                                        <label for="product-name" class="form-label">Product Name</label>
                                        <input type="text" class="form-control form-control-sm" id="product-name" name="name"
                                               placeholder="Enter product name" required>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="product-price" class="form-label">Price (PKR)</label>
                                        <input type="number" class="form-control form-control-sm" id="product-price" name="price"
                                               placeholder="Enter product price" min="0" step="0.01" required>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="product-category" class="form-label">Category</label>
                                        <select class="form-select form-select-sm" id="product-category" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="electronics">Electronics</option>
                                            <option value="clothing">Clothing</option>
                                            <option value="books">Books</option>
                                            <option value="home">Home Appliances</option>
                                            <option value="sports">Sports</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="stock-quantity" class="form-label">Stock Quantity</label>
                                        <input type="number" class="form-control form-control-sm" id="stock-quantity" name="stock_quantity"
                                               placeholder="Enter available quantity" min="0" required>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <label for="product-description" class="form-label">Product Description</label>
                                    <textarea class="form-control form-control-sm" id="product-description" name="description" rows="5"
                                              placeholder="Write product description here..." required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-info btn-sm btn-professional">
                                <i class="bi bi-save-fill me-2"></i>Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('product-image');
        const previewImg = document.getElementById('preview-img');
        const placeholder = document.getElementById('preview-placeholder');
        const deleteBtn = document.getElementById('delete-image');

        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target.result;
                previewImg.style.display = 'block';
                placeholder.style.display = 'none';
                deleteBtn.disabled = false;
            };
            reader.readAsDataURL(file);
        });

        deleteBtn.addEventListener('click', function () {
            imageInput.value = '';
            previewImg.src = '#';
            previewImg.style.display = 'none';
            placeholder.style.display = 'block';
            deleteBtn.disabled = true;
        });
    });
</script>
@endpush

@endsection



