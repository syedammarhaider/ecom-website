@extends('layouts.main')

@push('title')
    <title>Register Page</title>
@endpush

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow p-4 w-100" style="max-width: 400px;">
    <h3 class="mb-4 text-center">Create an Account</h3>

    <form action="{{ route('register.post') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label for="mobile" class="form-label">Mobile Number</label>
        <input
          type="tel"
          name="mobile"
          id="mobile"
          class="form-control @error('mobile') is-invalid @enderror"
          placeholder="+92 300 1234567"
          value="{{ old('mobile') }}"
          required
          autofocus
        >
        @error('mobile')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary w-100">Continue</button>
    </form>

    <div class="text-center mt-3">
      <small>Already have an account? <a href="{{ route('login') }}">Login</a></small>
    </div>
  </div>
</div>
@endsection
