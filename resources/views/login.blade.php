@extends('layouts.main')

@push('title')
    <title>Login Page</title>
@endpush

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow p-4 w-100" style="max-width: 400px;">
    <h3 class="mb-4 text-center">Login to Your Account</h3>

    <!-- Login Form -->
    <form id="loginForm">
      @csrf

      {{-- Phone Input --}}
      <div class="mb-3" id="phoneSection">
        <label for="phone" class="form-label">Mobile Number</label>
        <input
          type="tel"
          name="phone"
          id="phone"
          class="form-control"
          placeholder="+92 300 1234567"
          maxlength="12"
          oninput="this.value=this.value.replace(/[^0-9]/g,'')"
          required
          autofocus
        >
      </div>

      {{-- OTP Input --}}
      <div class="mb-3 d-none" id="otpSection">
        <label for="otp" class="form-label">Enter OTP</label>
        <input type="text" id="otp" class="form-control" placeholder="Enter OTP">
      </div>

      <button type="button" class="btn btn-primary w-100" id="loginBtn">Request OTP</button>

      <div class="text-danger mt-2" id="loginError"></div>
    </form>

    <div class="text-center mt-3">
      <small>Don't have an account? <a href="{{ route('register') }}">Register</a></small>
    </div>

  </div>
</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const loginForm = document.getElementById('loginForm');
    const phoneInput = document.getElementById('phone');
    const otpSection = document.getElementById('otpSection');
    const otpInput = document.getElementById('otp');
    const loginBtn = document.getElementById('loginBtn');
    const loginError = document.getElementById('loginError');

    const csrfToken = "{{ csrf_token() }}";

    const handleLogin = async (e) => {
        e.preventDefault();
        loginError.textContent = '';

        // STEP 1 → CHECK PHONE (Request OTP)
        if (otpSection.classList.contains('d-none')) {

            const phone = phoneInput.value.trim();

            if (!/^[0-9]{10,12}$/.test(phone)) {
                loginError.textContent = 'Please enter a valid phone number.';
                return;
            }

            try {
                // FIXED: Added CSRF token
                const checkRes = await fetch("{{ route('check.phone') }}", {
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                    },
                    body: JSON.stringify({ phone })
                });

                const checkData = await checkRes.json();

                if (!checkData.exists) {
                    loginError.textContent = "Phone number not registered. Please register first.";
                    return;
                }

                // SEND OTP
                const sendOtp = await fetch("{{ route('authentication.verify.otp') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                    },
                    body: JSON.stringify({ phone })
                });

                const otpData = await sendOtp.json();

                if (otpData.otp_sent) {
                    otpSection.classList.remove('d-none');
                    phoneInput.disabled = true;
                    loginBtn.textContent = "Verify OTP";
                    otpInput.focus();
                } else {
                    loginError.textContent = otpData.error || "Failed to send OTP";
                }

            } catch (error) {
                loginError.textContent = "Error connecting to server.";
            }

        }

        // STEP 2 → VERIFY OTP
        else {
            const otp = otpInput.value.trim();

            const verifyRes = await fetch("{{ route('authentication.verify.otp') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json",
                },
                body: JSON.stringify({
                    phone: phoneInput.value,
                    otp: otp
                })
            });

            const verifyData = await verifyRes.json();

            if (verifyData.verified) {
                window.location.href = verifyData.dashboard_url;
            } else {
                loginError.textContent = verifyData.message || "Invalid OTP";
            }
        }
    };

    loginBtn.addEventListener('click', handleLogin);
});
</script>
@endpush
