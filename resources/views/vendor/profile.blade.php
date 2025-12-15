@extends('vendor.layouts.main')

@push('title')
<title>Vendor Profile</title>
@endpush

@push('styles')
<style>
.profile-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
}

.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
}

.card-header {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border-radius: 15px 15px 0 0;
    padding: 1.5rem;
}

.form-control,
.form-select {
    border-radius: 10px;
    transition: all .3s ease;
}

.form-control:focus,
.form-select:focus {
    border-color: #007bff;
    box-shadow: 0 0 10px rgba(0, 123, 255, .3);
    outline: none;
}

.btn-primary {
    border-radius: 12px;
    padding: .75rem 2rem;
    font-weight: 600;
    transition: all .3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0, 91, 187, .3);
}

/* Enhanced Image Section */
#image-wrapper {
    width: 180px;
    height: 180px;
    border: 5px solid #e3f2fd;
    box-shadow: 0 8px 25px rgba(0, 123, 255, .15);
    transition: all .3s ease;
    position: relative;
    overflow: hidden;
    background: #f8fbff;
}

#image-wrapper:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 30px rgba(0, 123, 255, .25);
    border-color: #007bff;
}

#preview-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: opacity .3s ease;
}

#placeholder-icon {
    font-size: 3.5rem;
    color: #bbdefb;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }

    50% {
        transform: scale(1.1);
    }

    100% {
        transform: scale(1);
    }
}

#delete-image {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(220, 53, 69, .9);
    color: white;
    border: none;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    font-size: 1rem;
    cursor: pointer;
    opacity: 0;
    transition: opacity .3s ease;
}

#image-wrapper:hover #delete-image {
    opacity: 1;
}

.image-error {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 8px;
    display: none;
}

.section-icon {
    background-color: rgba(255, 255, 255, .2);
    padding: 10px;
    border-radius: 50%;
}
</style>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <div class="container-fluid px-4 py-4">

        <!-- Header -->
        <h1 class="mt-3 mb-5 fw-bold text-primary text-center">
            <i class="bi bi-gear me-2"></i>Vendor Profile Settings
        </h1>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row justify-content-center">
            <form method="POST" action="{{ url('vendor/profile') }}" enctype="multipart/form-data" id="basic-form">
                @csrf
                @method('PUT')

                {{-- ==== 1. BASIC INFORMATION + IMAGE ==== --}}
                <div class="col-12 mb-5">
                    <div class="card profile-card border-0 shadow-sm">
                        <div class="card-header d-flex align-items-center">
                            <div class="section-icon me-3">
                                <i class="bi bi-person-badge fs-4"></i>
                            </div>
                            <h5 class="mb-0 fw-semibold">Basic Information</h5>
                        </div>

                        <div class="card-body p-4">
                            <div class="row g-4 align-items-center">
                                {{-- Left Side: Form Fields --}}
                                <div class="col-lg-7 order-lg-1 order-2">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Identification Number</label>
                                            <input type="text" name="id_number" class="form-control"
                                                value="{{ $vendor->id_number }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Business Name</label>
                                            <input type="text" name="business_name" class="form-control"
                                                value="{{ $vendor->business_name }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Username</label>
                                            <input type="text" name="full_name" class="form-control"
                                                value="{{ old('full_name', $vendor->full_name ?? '') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Email Address</label>
                                            <input type="email" name="email" class="form-control"
                                                value="{{ old('email', $vendor->email ?? '') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Phone Number</label>
                                            <input type="tel" name="phone" class="form-control"
                                                value="{{ old('phone', $vendor->phone ?? '') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">Address</label>
                                            <textarea name="address" class="form-control" rows="1"
                                                required>{{ old('address', $vendor->address ?? '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                {{-- Right Side: Image Upload --}}
                               <div class="col-lg-5 d-flex justify-content-center">
    <div class="text-center position-relative">
        <div id="image-wrapper"
            class="mx-auto rounded-circle border shadow-sm bg-light d-flex align-items-center justify-content-center position-relative"
            style="width: 160px; height: 160px; overflow: hidden;">
            
            <img id="preview-img"
                src="{{ $vendor->image ? asset('storage/' . $vendor->image) : '' }}"
                alt="Profile"
                class="w-100 h-100 {{ $vendor->image ? '' : 'd-none' }}"
                style="object-fit: cover;">

            <i id="placeholder-icon"
                class="bi bi-image text-secondary fs-1 {{ $vendor->image ? 'd-none' : '' }}"></i>

            
        </div>

        <label for="p_image" class="btn btn-success btn-sm px-4 mt-3">
            <i class="bi bi-upload me-1"></i> Change Image
        </label>
        <input type="file" name="p_image" id="p_image" class="d-none" accept="image/*">

        <div id="image-error" class="text-danger small mt-2" style="display: none;">
            This field is required.
        </div>
    </div>
</div>



                            </div>
                        </div>
                    </div>
                </div>

                {{-- ==== 2. BUSINESS INFORMATION ==== --}}
                <div class="col-12 mb-4">
                    <div class="card profile-card border-0 shadow-sm">
                        <div class="card-header d-flex align-items-center">
                            <div class="section-icon me-3">
                                <i class="bi bi-briefcase fs-4"></i>
                            </div>
                            <h5 class="mb-0 fw-semibold">Business Information</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Business Type</label>
                                    <select name="business_type" class="form-select" required>
                                        <option value="" disabled>Select Type</option>
                                        <option value="Solo" {{ $vendor->business_type == 'Solo' ? 'selected' : '' }}>
                                            Solo</option>
                                        <option value="Partnership"
                                            {{ $vendor->business_type == 'Partnership' ? 'selected' : '' }}>Partnership
                                        </option>
                                        <option value="Corporation"
                                            {{ $vendor->business_type == 'Corporation' ? 'selected' : '' }}>Corporation
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">GST Number</label>
                                    <input type="text" name="gst_number" class="form-control"
                                        value="{{ $vendor->gst_number }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Business Category</label>
                                    <input type="text" name="business_category" class="form-control"
                                        value="{{ $vendor->business_category }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ==== 3. PAYMENT INFORMATION ==== --}}
                <div class="col-12 mb-4">
                    <div class="card profile-card border-0 shadow-sm">
                        <div class="card-header d-flex align-items-center">
                            <div class="section-icon me-3">
                                <i class="bi bi-credit-card fs-4"></i>
                            </div>
                            <h5 class="mb-0 fw-semibold">Payment Information</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Bank Account Number</label>
                                    <input type="text" name="bank_account_number" class="form-control"
                                        value="{{ $vendor->bank_account_no }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Preferred Payment Method</label>
                                    <select name="payment_method" class="form-select" required>
                                        <option value="Bank Account"
                                            {{ $vendor->payment_method == 'Bank Account' ? 'selected' : '' }}>Bank
                                            Account</option>
                                        <option value="E-Wallet"
                                            {{ $vendor->payment_method == 'E-Wallet' ? 'selected' : '' }}>E-Wallet
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ==== SAVE BUTTON ==== --}}
                <div class="col-12 text-center mt-4">
                    <div class="d-grid col-md-6 mx-auto">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle me-2"></i>Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div><br><br><br>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('p_image');
    const img = document.getElementById('preview-img');
    const placeholder = document.getElementById('placeholder-icon');
    const deleteBtn = document.getElementById('delete-image');
    const errorMsg = document.getElementById('image-error');
    const form = document.getElementById('basic-form');
    let hasImage = {
        {
            $vendor - > profile_image ? 'true' : 'false'
        }
    };

    // Image preview on change
    input.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (ev) => {
            img.src = ev.target.result;
            img.classList.remove('d-none');
            placeholder.classList.add('d-none');
            deleteBtn.style.opacity = '1';
            hasImage = true;
            errorMsg.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });

    // Delete image
    deleteBtn.addEventListener('click', () => {
        input.value = '';
        img.src = '';
        img.classList.add('d-none');
        placeholder.classList.remove('d-none');
        deleteBtn.style.opacity = '0';
        hasImage = false;
    });

    // Form submission validation
    form.addEventListener('submit', (e) => {
        if (!hasImage && !input.files.length && !{
                {
                    $vendor - > profile_image ? 'true' : 'false'
                }
            }) {
            e.preventDefault();
            errorMsg.style.display = 'block';
            document.getElementById('image-wrapper').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });

    // Initial state
    if (img.src && img.src !== window.location.href) {
        placeholder.classList.add('d-none');
        deleteBtn.style.opacity = '1';
    }
});
</script>
@endpush
@endsection