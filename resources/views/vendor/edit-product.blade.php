@extends('vendor.layouts.main')

@push('title')
<title>Edit Product</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main class="container-fluid px-4 py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-header bg-light d-flex align-items-center">
                        <i class="bi bi-pencil-square text-info fs-4 me-2"></i>
                        <h5 class="mb-0 fw-semibold">Edit Product</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ url('vendor/edit-product', $product->p_id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- image  -->

                            <div class="d-flex justify-content-center mt-5">
                                <div class="text-center">
                                    <div class="mb-3"> <img id="preview-img"
                                            src="{{ $product->p_image ? asset('storage/' . $product->p_image) : '' }}"
                                            style="width:155px; height:155px; object-fit:cover;"
                                            class="rounded-circle border shadow-sm {{ $product->p_image ? '' : 'd-none' }}">
                                    </div>
                                    <div class="mt-3"> <label for="image" class="btn btn-dark">Choose Image</label>
                                        <input type="file" name="p_image" class="form-control d-none" id="image"
                                            accept="image/*"> </div>
                                </div>
                            </div> <br>

                             <!-- Product Fields  -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" value="{{ $product->p_name }}" name="p_name"
                                        class="form-control form-control-sm" placeholder="Enter product name" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Price (PKR)</label>
                                    <input type="number" value="{{ $product->p_price }}" name="p_price"
                                        class="form-control form-control-sm" min="0" step="0.01"
                                        placeholder="Enter price" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Category</label>
                                    <select name="c_id" class="form-select form-select-sm" required>
                                        <option value="" disabled>Select Category</option>
                                        @foreach($category as $cat)
                                        <option value="{{ $cat->c_id }}"
                                            {{ $cat->c_id == $product->c_id ? 'selected' : '' }}>
                                            {{ $cat->c_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Stock Quantity</label>
                                    <input type="number" value="{{ $product->p_stock }}" name="p_stock"
                                        class="form-control form-control-sm" min="0" placeholder="Enter quantity"
                                        required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Product Description</label>
                                    <textarea name="p_description" class="form-control form-control-sm" rows="4"
                                        placeholder="Write product description..."
                                        required>{{ $product->p_description }}</textarea>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-info btn-sm">
                                    <i class="bi bi-save-fill me-2"></i> Update Product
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
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('p_image');
    const img = document.getElementById('preview-img');
    const placeholder = document.getElementById('preview-placeholder');
    const delBtn = document.getElementById('delete-image');

    input.addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = ev => {
            img.src = ev.target.result;
            img.classList.remove('d-none');
            placeholder.style.display = 'none';
            delBtn.disabled = false;
        };
        reader.readAsDataURL(file);
    });

    delBtn.addEventListener('click', () => {
        input.value = '';
        img.src = '#';
        img.classList.add('d-none');
        placeholder.style.display = 'block';
        delBtn.disabled = true;
    });
});
</script>

<style>
/* Make footer stay at bottom */
html,
body {
    height: 100%;
    margin: 0;
}

#layoutSidenav_content {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Custom styles */
.border-dashed {
    border-style: dashed !important;
}

.upload-box {
    border: 2px dashed #17a2b8;
    transition: all 0.3s ease;
}

.upload-box:hover {
    background-color: #e8f5f9;
    border-color: #138496;
}

#preview-img {
    border: 3px solid #17a2b8 !important;
    transition: transform .3s ease, box-shadow .3s ease;
}

#preview-img:hover {
    transform: scale(1.07);
    box-shadow: 0 6px 15px rgba(23, 162, 184, 0.4);
}
</style>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>
@endpush