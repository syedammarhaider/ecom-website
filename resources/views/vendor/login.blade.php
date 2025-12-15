@extends('layouts.main')

@push('title')
    <title>Vendor Login</title>
@endpush

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow p-4 w-100" style="max-width: 400px;">
    <h3 class="mb-4 text-center">Vendor Login</h3>

    <!-- Login Form -->
<form method="POST" action="{{ url('vendor/login') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input
          type="email"
          name="email"
          id="email"
          class="form-control @error('email') is-invalid @enderror"
          placeholder="vendor@example.com"
          required
          autofocus
          value="{{ old('email') }}"
        >
        @error('email')
          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input
          type="password"
          name="password"
          id="password"
          class="form-control @error('password') is-invalid @enderror"
          placeholder="Enter your password"
          required
        >
        @error('password')
          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary w-100">Login</button>

      <div class="text-center mt-3">
        <small>Don't have an account? <a href="{{ url('vendor/signup') }}">Register</a></small>
      </div>
    </form>
  </div>
</div>
@endsection
