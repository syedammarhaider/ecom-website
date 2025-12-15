@extends('layouts.main')

@push('title')
    <title>OTP Verification</title>
@endpush

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow p-4 w-100" style="max-width: 400px;">
    <h3 class="mb-3 text-center">
      <div class="alert alert-success text-center">
        We have sent an OTP to your mobile number <strong>{{ session('register_mobile') }}</strong>. If you don't receive it, check the Laravel logs.
      </div>
    </h3>

    <form action="{{ route('register1.post') }}" method="POST">
      @csrf

      <!-- Hidden or readonly mobile field to send back if needed -->
      <input type="hidden" name="mobile" value="{{ session('register_mobile') }}">

      <div class="mb-3">
        <label for="mobile_display" class="form-label">Mobile Number</label>
        <input
          type="tel"
          id="mobile_display"
          class="form-control"
          value="{{ session('register_mobile') }}"
          readonly
        >
      </div>

      <div class="mb-3">
        <label for="otp" class="form-label">Enter OTP</label>
        <input 
          type="text" 
          name="otp" 
          id="otp" 
          class="form-control @error('otp') is-invalid @enderror" 
          placeholder="******" 
          maxlength="6" 
          required 
          autocomplete="off"
        >
        @error('otp')
          <div class="invalid-feedback">
            {{ $message }}
          </div>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary w-100">Sign Up</button>
    </form>

    <div class="text-center mt-3">
      <small>Already have an account? <a href="{{ route('login') }}">Login</a></small>
    </div>
  </div>
</div>
@endsection