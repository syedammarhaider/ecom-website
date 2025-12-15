<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vendor Register</title>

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
  <div class="card shadow p-4 w-100" style="max-width: 700px;">
    <h3 class="mb-4 text-center">Create Your Vendor Account</h3>

    <form method="POST" action="{{ url('vendor/signup') }}">
      @csrf

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- Row 1: Full Name + Phone Number -->
      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="full_name" class="form-label">Full Name</label>
          <input
            type="text"
            name="full_name"
            id="full_name"
            class="form-control"
            placeholder="Enter your full name"
            value="{{ old('full_name') }}"
            required
          >
        </div>

        <div class="col-md-6 mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <input
            type="tel"
            name="phone"
            id="phone"
            class="form-control"
            placeholder="Entre mobile"
            value="{{ old('phone') }}"
            required
          >
        </div>
      </div>

      <!-- Row 2: Email + Password -->
      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input
            type="email"
            name="email"
            id="email"
            class="form-control"
            placeholder="Enter your email"
            value="{{ old('email') }}"
            required
          >
        </div>

        <div class="col-md-6 mb-3">
          <label for="password" class="form-label">Password</label>
          <input
            type="password"
            name="password"
            id="password"
            class="form-control"
            placeholder="**********"
            required
          >
        </div>
      </div>

      <!-- Row 3: Confirm Password -->
      <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input
          type="password"
          name="password_confirmation"
          id="password_confirmation"
          class="form-control"
          placeholder="********"
          required
        >
      </div>

      <!-- Row 3: Address -->
      <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea 
          name="address" 
          id="address" 
          rows="2" 
          class="form-control" 
          placeholder="Enter your  address"
          required>{{ old('address') }}</textarea>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="btn btn-primary w-100 mt-2">Sign Up</button>
    </form>

    <div class="text-center mt-3">
      <small>
        Already have an account?
        <a href="{{ url('vendor/login') }}">Login here</a>
      </small>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    console.log('Form submitting...');
    // Let the form submit normally
});
</script>

</body>
</html>
