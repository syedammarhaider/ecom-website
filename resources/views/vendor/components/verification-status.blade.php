{{-- Blade snippet to show vendor verification status --}}

@if(auth()->guard('vendor')->check())
    @php
        $vendor = auth()->guard('vendor')->user();
    @endphp

    <div class="verification-status">
        @if($vendor->is_verified)
            <span class="text-green-600 font-semibold">Verified</span>
        @else
            <span class="text-red-600 font-semibold">Unverified</span>
        @endif
    </div>
@endif
