@extends('user.layouts.main')

@push('title')
    <title>User Settings</title>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@endpush

@section('content')
<div id="layoutSidenav_content">
<div class="container-fluid px-4 py-4">

    <h1 class="mt-3 mb-4"><i class="bi bi-gear"></i> Account Settings</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- ✅ FULL FORM START --> 
    <form action="{{ route('user.settings.update') }}" method="POST">
        @csrf

        <div class="row g-4 mb-5">

            <!-- Account Information -->
            <div class="col-lg-6 col-md-12">
                <div class="card border-start border-primary border-4 h-100">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="icon-box text-primary">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <h5 class="mb-0 fw-semibold">Account Information</h5>
                        </div>
                    </div>

                    <div class="card-body pt-0">

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" 
                                value="{{ old('full_name', $billing?->full_name ?? '') }}" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" 
                                value="{{ old('email', $user->email ?? '') }}" required>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input 
                                type="tel" 
                                name="phone"
                                class="form-control" 
                                value="{{ old('phone', $user->phone ?? '') }}" 
                                required
                            >
                        </div>

                    </div>
                </div>
            </div>

            <!-- Billing Address -->
            <div class="col-lg-6 col-md-12">
                <div class="card border-start border-success border-4 h-100">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="icon-box text-success">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <h5 class="mb-0 fw-semibold">Billing Address</h5>
                        </div>
                    </div>

                    <div class="card-body pt-0">

                        <div class="row g-3">

<div class="col-md-6 col-sm-12">
    <label class="form-label">Country</label>
    <select class="form-select" name="country" required>
        @foreach($countries as $code => $name)
            <option value="{{ $code }}" {{ old('country', $billing?->country ?? '') == $code ? 'selected' : '' }}>{{ $name }}</option>
        @endforeach
    </select>
</div>

                        <!-- Pincode -->
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Pincode</label>
                            <input type="text" name="pincode" class="form-control" 
                                value="{{ old('pincode', $billing?->pincode ?? '') }}">
                        </div>
                        
                        <!-- City -->
                        <div class="col-12">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" 
                                value="{{ old('city', $billing?->city ?? '') }}">
                        </div>

                        <!-- State -->
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" 
                                value="{{ old('state', $billing?->state ?? '') }}">
                        </div>

                        <!-- Address -->
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" 
                                value="{{ old('address', $billing?->address ?? '') }}" placeholder="Near City Tower">
                        </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle-fill me-2"></i> Save All Changes
            </button>
        </div>

    </form>
    <!-- ✅ FULL FORM END -->

</div>
@endsection
