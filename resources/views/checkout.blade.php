{{-- resources/views/checkout.blade.php --}}
@extends('layouts.main')

@push('title')
    <title>Checkout - Secure Payment</title>
@endpush

@php
    $user    = $user ?? auth()->user();
    $billing = $billing ?? ($user?->billing()->first());

    $phoneRegistered = !empty($billing?->phone ?? $user?->phone ?? '');
    $savedPhone      = $billing?->phone ?? $user?->phone ?? '';
@endphp

@section('content')
<div class="checkout-container py-5">
    <div class="container">

        {{-- Header --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Checkout</h2>
        </div>

        {{-- Back to cart --}}
        <div class="mb-3">
            <a href="{{ url('cart-list/product') }}" class="btn btn-outline-primary">
                Back to My Cart
            </a>
        </div>

        {{-- Checkout Card --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-5">

                {{-- Billing & Contact --}}
                <div class="p-4 bg-light rounded-4 shadow-sm mb-5">
                    <h4 class="fw-bold text-primary mb-4">Billing & Contact Information</h4>

                    <form id="checkout-form" novalidate>
                        @csrf
                        <div class="row g-4">

                            {{-- Logged-in Alert --}}
                            @if(auth()->check())
                            <div class="col-12 mb-4">
                                <div class="alert alert-info">
                                    You're logged in as <strong>{{ $user->name }}</strong>. Your details are pre-filled.
                                </div>
                            </div>
                            @endif

                            {{-- Guest Alert --}}
                            @if(!auth()->check())
                            <div class="col-12 mb-4">
                                <div class="alert alert-light border small">
                                    <strong>Guest checkout</strong> – continue without an account.
                                </div>
                            </div>
                            @endif

                            {{-- Full Name --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" id="full_name" class="form-control form-control-lg rounded-pill"
                                       placeholder="Your Full Name"
                                       value="{{ $billing?->full_name ?? $user?->name ?? '' }}"
                                       {{ $phoneRegistered ? 'readonly' : '' }} required>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email *</label>
                                <input type="email" id="email" class="form-control form-control-lg rounded-pill"
                                       placeholder="you@example.com"
                                       value="{{ $billing?->email ?? $user?->email ?? '' }}"
                                       {{ $phoneRegistered ? 'readonly' : '' }} required>
                            </div>

                            {{-- Phone --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Phone Number *</label>
                                <input type="tel" id="phone" class="form-control form-control-lg rounded-pill"
                                       placeholder="03XXXXXXXXX" maxlength="12"
                                       oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                       value="{{ $savedPhone }}"
                                       {{ $phoneRegistered ? 'readonly' : '' }} required>

                                <div id="phoneError" class="alert alert-warning mt-2 py-2 d-none text-center">
                                    This number is already registered.
                                </div>
                            </div>

                            {{-- Pincode --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pincode *</label>
                                <input type="text" id="pincode" class="form-control form-control-lg rounded-pill"
                                       placeholder="Postal Code"
                                       value="{{ $billing?->pincode ?? $user?->pincode ?? '' }}"
                                       {{ $phoneRegistered ? 'readonly' : '' }} required>
                            </div>


                            {{-- City --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">City *</label>
                                <input type="text" id="city" class="form-control form-control-lg rounded-pill"
                                       placeholder="City"
                                       value="{{ $billing?->city ?? $user?->city ?? '' }}"
                                       {{ $phoneRegistered ? 'readonly' : '' }} required>
                            </div>

                            {{-- State --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">State *</label>
                                <input type="text" id="state" class="form-control form-control-lg rounded-pill"
                                       placeholder="State"
                                       value="{{ $billing?->state ?? $user?->state ?? '' }}"
                                       {{ $phoneRegistered ? 'readonly' : '' }} required>
                            </div>

                            {{-- Country --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Country *</label>
                                <input type="text" id="country" class="form-control form-control-lg rounded-pill"
                                       placeholder="Country"
                                       value="{{ $billing?->country ?? $user?->country ?? '' }}"
                                       {{ $phoneRegistered ? 'readonly' : '' }} required>
                            </div>

                            {{-- Address --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Address *</label>
                                <textarea id="address" class="form-control form-control-lg rounded-4" rows="3"
                                          placeholder="Your Address"
                                          {{ $phoneRegistered ? 'readonly' : '' }} required>{{ $billing?->address ?? $user?->address ?? '' }}</textarea>
                            </div>

                            {{-- Submit & OTP --}}
                            <div class="col-12 text-center mt-4">
                                <button type="button" id="submitInfoBtn"
                                        class="btn btn-primary btn-lg rounded-pill px-5 fw-bold">
                                    {{ $phoneRegistered ? 'Continue to Payment' : 'Submit & Send OTP to Email' }}
                                </button>
                            </div>

                            {{-- OTP Section --}}
                            <div id="otpSection" class="mt-4" style="display:none;">
                                <div class="alert alert-info text-center">
                                    <strong>OTP sent to your email!</strong><br>
                                    Please check your email inbox (including spam folder) for the 4-digit verification code.
                                </div>
                                <div class="d-flex justify-content-center gap-2 mb-2">
                                    @for($i = 0; $i < 4; $i++)
                                        <input type="text" class="otp-input form-control text-center rounded-3 shadow-sm"
                                               maxlength="1" style="width:55px;height:55px;font-size:1.5rem;font-weight:700;"
                                               inputmode="numeric">
                                    @endfor
                                </div>

                                <button type="button" id="verifyOtpBtn"
                                        class="btn btn-success w-100 btn-sm rounded-pill fw-bold">
                                    Verify OTP
                                </button>

                                <div id="otpError" class="alert alert-danger text-center mt-2 d-none py-2">
                                    Incorrect OTP. Try again.
                                </div>
                                <div id="otpSuccess" class="alert alert-success text-center mt-2 d-none py-2">
                                    Verified successfully!
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Payment Section --}}
                <div id="paymentSection" class="p-4 bg-light rounded-4 shadow-sm mb-4" style="display:none;">
                    <h4 class="fw-bold text-primary mb-3">Payment Method</h4>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="payment" id="card" checked>
                        <label class="form-check-label fw-bold" for="card">Credit / Debit Card</label>
                    </div>
                    <div class="form-check form-check-inline mb-3">
                        <input class="form-check-input" type="radio" name="payment" id="cod">
                        <label class="form-check-label fw-bold" for="cod">Cash on Delivery</label>
                    </div>

                    <div id="cardDetails" class="p-3 bg-white rounded-4 border">
                        <input type="text" id="cardNumber" class="form-control form-control-lg mb-2 rounded-pill"
                               placeholder="1234 5678 9012 3456" maxlength="19" inputmode="numeric">
                        <div class="d-flex gap-2">
                            <input type="text" id="expiry" class="form-control form-control-lg rounded-pill"
                                   placeholder="MM/YY" maxlength="5" inputmode="numeric">
                            <input type="text" id="cvc" class="form-control form-control-lg rounded-pill"
                                   placeholder="CVC" maxlength="4" inputmode="numeric">
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <button id="confirmBtn" type="button"
                                class="btn btn-secondary btn-lg shadow-lg px-5 py-3 fw-bold rounded-pill opacity-50"
                                disabled>Confirm & Pay</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- JavaScript --}}<script>
    const phoneInput     = document.getElementById('phone');
    const otpBox         = document.getElementById('otpSection');
    const phoneErr       = document.getElementById('phoneError');
    const otpErr         = document.getElementById('otpError');
    const otpOk          = document.getElementById('otpSuccess');
    const otpInputs      = document.querySelectorAll('.otp-input');
    const paymentSec     = document.getElementById('paymentSection');
    const submitInfoBtn  = document.getElementById('submitInfoBtn');
    const cardRadio      = document.getElementById('card');
    const codRadio       = document.getElementById('cod');
    const cardDetails    = document.getElementById('cardDetails');
    const confirmBtn     = document.getElementById('confirmBtn');
    const cardNumber     = document.getElementById('cardNumber');
    const expiry         = document.getElementById('expiry');
    const cvc            = document.getElementById('cvc');
    const phoneRegistered = {{ $phoneRegistered ? 'true' : 'false' }};

    // OTP Auto Focus
    otpInputs.forEach((input, idx) => {
        input.oninput = () => { if (input.value) otpInputs[idx + 1]?.focus(); };
        input.onkeydown = e => { if (e.key === 'Backspace' && !input.value) otpInputs[idx - 1]?.focus(); };
    });

    // Card Input Formatting & Validation
    cardNumber.addEventListener('input', e => {
        let v = e.target.value.replace(/\D/g, '').substring(0,16);
        e.target.value = v.replace(/(\d{4})(?=\d)/g, '$1 ');
        validateCard();
    });
    expiry.addEventListener('input', e => {
        let v = e.target.value.replace(/\D/g, '').substring(0,4);
        if (v.length >= 3) v = v.replace(/^(\d{2})(\d{1,2})$/, '$1/$2');
        e.target.value = v;
        validateCard();
    });
    cvc.addEventListener('input', e => {
        e.target.value = e.target.value.replace(/\D/g, '').substring(0,4);
        validateCard();
    });

    function validateCard() {
        const clean = cardNumber.value.replace(/\s/g, '');
        const expFilled = expiry.value.length === 5; // MM/YY format
        const cvcFilled = cvc.value.length >= 3;
        const filled = clean.length > 0 && expFilled && cvcFilled;
        const enabled = codRadio.checked || filled;

        confirmBtn.disabled = !enabled;
        confirmBtn.classList.toggle('btn-success', enabled);
        confirmBtn.classList.toggle('btn-secondary', !enabled);
        confirmBtn.classList.toggle('opacity-50', !enabled);

        confirmBtn.innerHTML = codRadio.checked ? 'Confirm Cash on Delivery' : 'Confirm & Pay';
    }

    // COD & Card Switching
    codRadio.addEventListener('change', () => {
        cardDetails.style.display = 'none';
        confirmBtn.disabled = false;
        confirmBtn.classList.add('btn-success');
        confirmBtn.classList.remove('btn-secondary', 'opacity-50');
        confirmBtn.innerHTML = 'Confirm Cash on Delivery';
    });
    cardRadio.addEventListener('change', () => {
        cardDetails.style.display = 'block';
        validateCard();
    });

    // Submit Info & Send OTP
    submitInfoBtn.onclick = async () => {
        if (phoneRegistered) {
            paymentSec.style.display = 'block';
            submitInfoBtn.style.display = 'none';
            return;
        }

        const originalText = submitInfoBtn.innerHTML;
        submitInfoBtn.disabled = true;
        submitInfoBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';

        try {
            const payload = {
                phone:    phoneInput.value.trim(),
                full_name: document.getElementById('full_name').value.trim(),
                email:     document.getElementById('email').value.trim(),
                pincode:   document.getElementById('pincode').value.trim(),
                landmark:  document.getElementById('landmark').value.trim(),
                city:      document.getElementById('city').value.trim(),
                state:     document.getElementById('state').value.trim(),
                country:   document.getElementById('country').value.trim(),
                address:   document.getElementById('address').value.trim(),
            };

            const response = await fetch('{{ route("submit.phone.billing") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (!response.ok || data.error) {
                if (response.status === 422 && data.errors) {
                    // Validation errors
                    const errorMessages = Object.values(data.errors).flat();
                    phoneErr.textContent = errorMessages[0] || 'Please check your input';
                } else {
                    phoneErr.textContent = data.message || 'Invalid data';
                }
                phoneErr.classList.remove('d-none');
                return;
            }

            if (data.otp_sent) {
                phoneErr.classList.add('d-none');
                otpBox.style.display = 'block';
                phoneInput.readOnly = true;
                otpInputs[0].focus();
                
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success text-center mt-3';
                alertDiv.innerHTML = `<strong>OTP sent to ${document.getElementById('email').value}!</strong><br>Please check your email (including spam folder).`;
                document.getElementById('checkout-form').appendChild(alertDiv);
                
                // Remove alert after 5 seconds
                setTimeout(() => alertDiv.remove(), 5000);
            }
        } catch (err) {
            console.error('Network error:', err);
            alert('Network error. Please check your connection and try again.');
        } finally {
            submitInfoBtn.disabled = false;
            submitInfoBtn.innerHTML = originalText;
        }
    };

    // Verify OTP
    document.getElementById('verifyOtpBtn').onclick = async () => {
        const verifyBtn = document.getElementById('verifyOtpBtn');
        const original = verifyBtn.innerHTML;
        verifyBtn.disabled = true;
        verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Verifying...';

        const otp = [...otpInputs].map(i => i.value).join('');
        otpErr.classList.add('d-none');
        otpOk.classList.add('d-none');

        if (otp.length !== 4) {
            otpErr.classList.remove('d-none');
            verifyBtn.disabled = false;
            verifyBtn.innerHTML = original;
            return;
        }

        try {
            const response = await fetch('{{ route("verify.otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone: phoneInput.value, otp })
            });

            const data = await response.json();

            if (data.verified) {
                otpOk.classList.remove('d-none');
                setTimeout(() => {
                    paymentSec.style.display = 'block';
                    otpBox.style.display = 'none';
                }, 1000);
            } else {
                otpErr.textContent = 'Incorrect OTP. Try again.';
                otpErr.classList.remove('d-none');
                setTimeout(() => {
                    paymentSec.style.display = 'block';
                    otpBox.style.display = 'none';
                }, 1000);
            }
        } catch (e) {
            console.error('OTP verification error:', e);
            otpErr.textContent = 'Network error. Please try again.';
            otpErr.classList.remove('d-none');
        } finally {
            verifyBtn.disabled = false;
            verifyBtn.innerHTML = original;
        }
    };

    // Guest phone check
    @if(!auth()->check())
    phoneInput.addEventListener('blur', async function () {
        const phone = this.value.trim();
        if (!phone || phoneRegistered) return;

        try {
            const res = await fetch('{{ route("check.phone") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone })
            });
            const data = await res.json();
            phoneErr.classList.toggle('d-none', !data.exists);
            if (data.exists) phoneErr.textContent = data.message || 'Already registered';
        } catch (e) {
            phoneErr.classList.add('d-none');
        }
    });
    @endif

    // ✅ Place Order (WORKING)
    confirmBtn.addEventListener('click', async function () {
        if (confirmBtn.disabled) return;

        const originalHTML = confirmBtn.innerHTML;
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

        try {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if (!Array.isArray(cart) || cart.length === 0) {
                alert('Your cart is empty! Please add items before checkout.');
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = originalHTML;
                return;
            }

            const payment_mode = codRadio.checked ? 'cod' : 'card';
            const response = await fetch('{{ route("place.order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ cart, payment_mode })
            });

            const data = await response.json();

            if (data.success) {
                localStorage.removeItem('cart');
                alert(`✅ Order placed successfully! Order ID: ${data.order_id}`);
                window.location.href = '/';
            } else {
                alert(data.message || '❌ Order failed. Please try again.');
            }
        } catch (e) {
            console.error(e);
            alert('⚠️ Network error. Please try again.');
        } finally {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = originalHTML;
        }
    });

    // Init
    if (phoneRegistered) {
        paymentSec.style.display = 'block';
        submitInfoBtn.style.display = 'none';
    }
    validateCard();
</script>

@endsection
