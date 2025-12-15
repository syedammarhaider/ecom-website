<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vendor Forgot Password</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #6e8efb, #a777e3);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border: none;
      border-radius: 15px;
      background: #fff;
    }
    .btn-primary {
      background: linear-gradient(45deg, #6e8efb, #a777e3);
      border: none;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background: linear-gradient(45deg, #a777e3, #6e8efb);
      transform: translateY(-2px);
    }
    a {
      color: #6e8efb;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4 w-100" style="max-width: 450px;">
      <h3 class="mb-4 text-center">Vendor Forgot Password</h3>

      <form method="POST" action="{{ url('vendor/forgot-password') }}">
        @csrf

        <!-- Mobile Number -->
        <div class="mb-3">
          <label for="mobile" class="form-label">Phone Number</label>
          <input 
            type="tel" 
            name="mobile" 
            id="mobile" 
            class="form-control @error('mobile') is-invalid @enderror" 
            placeholder="+92 300 1234567" 
            value="{{ old('mobile') }}" 
            required
          >
          @error('mobile')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- New Password -->
        <div class="mb-3">
          <label for="new_password" class="form-label">New Password</label>
          <input 
            type="password" 
            name="new_password" 
            id="new_password" 
            class="form-control @error('new_password') is-invalid @enderror" 
            placeholder="******" 
            required
          >
          @error('new_password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Confirm Password</label>
          <input 
            type="password" 
            name="confirm_password" 
            id="confirm_password" 
            class="form-control @error('confirm_password') is-invalid @enderror" 
            placeholder="******" 
            required
          >
          @error('confirm_password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary w-100 mt-2">Change Password</button>
      </form>

      <div class="text-center mt-3">
        <small>Have an account? 
          <a href="{{ url('vendor/login') }}">Login</a>
        </small>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
