@props(['vendor'])

@if($vendor->is_verified)
    <span class="badge bg-success">Verified</span>
@else
    <span class="badge bg-warning">Pending Verification</span>
@endif