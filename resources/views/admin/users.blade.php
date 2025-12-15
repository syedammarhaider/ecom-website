@extends('admin.layouts.main')

@push('title')
    <title>Users List</title>
@endpush

@php
    $users = \App\Models\User::with(['billing', 'latestStatusLog'])->get();
@endphp

@section('content')
<div id="layoutSidenav_content">
    <div class="container-fluid px-4 py-4">

        <h1 class="mt-3 mb-4 fw-bold text-primary">
            <i class="bi bi-person-lines-fill me-2"></i>Users List
        </h1>

        <div class="row justify-content-center mb-5">
            <div class="col-md-10 col-sm-12">

                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header d-flex justify-content-between">
                        <span><i class="bi bi-person-lines-fill me-2"></i>Users</span>

                        <select id="entriesSelect" class="form-select form-select-sm w-auto">
                            <option value="2">2</option>
                            <option value="5">5</option>
                            <option value="8">8</option>
                            <option value="10" selected>10</option>
                            <option value="20">20</option>
                        </select>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Customer Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th>Last Status Update</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                @foreach ($users as $user)

                                    @php
                                        $status = $user->is_login == 1 ? 'Active' : 'Blocked';
                                        $badgeClass = $user->is_login == 1 ? 'bg-success' : 'bg-danger';
                                        $blockDisabled = $user->is_login == 0 ? 'disabled' : '';
                                        $unblockDisabled = $user->is_login == 1 ? 'disabled' : '';
                                    @endphp

                                    <tr data-user-id="{{ $user->user_id }}">

                                        <td>{{ $user->user_id }}</td>
                                        <td>{{ $user->billing?->full_name ?? 'N/A' }}</td>
                                        <td>{{ $user->billing?->email ?? 'N/A' }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->billing?->address ?? 'N/A' }}</td>

                                        <td>
                                            <span class="badge status-badge {{ $badgeClass }}">{{ $status }}</span>
                                        </td>

                                        <td class="status-updated text-muted small">
                                            {{ $user->latestStatusLog?->created_at?->diffForHumans() ?? 'Never' }}
                                        </td>

                                        <td class="d-flex gap-1 flex-wrap">
                                            <button class="btn btn-warning btn-sm"
                                                    onclick="toggleBlock({{ $user->user_id }}, 'block')"
                                                    {{ $blockDisabled }}>
                                                Block
                                            </button>

                                            <button class="btn btn-success btn-sm"
                                                    onclick="toggleBlock({{ $user->user_id }}, 'unblock')"
                                                    {{ $unblockDisabled }}>
                                                Unblock
                                            </button>
                                        </td>

                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
</div>

<script>
function toggleBlock(id, action) {

    const row = document.querySelector(`tr[data-user-id="${id}"]`);
    const statusBadge = row.querySelector('.status-badge');
    const statusUpdatedCell = row.querySelector('.status-updated');
    const blockButton = row.querySelector('.btn-warning');
    const unblockButton = row.querySelector('.btn-success');

    blockButton.disabled = true;
    unblockButton.disabled = true;

    fetch(`/admin/user/${action}/${id}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {

            statusBadge.textContent = data.status;
            statusBadge.className = `badge status-badge ${data.badge_class}`;
            statusUpdatedCell.textContent = data.status_changed_at_human ?? 'Just now';

            if (action === "block") {
                blockButton.disabled = true;
                unblockButton.disabled = false;

            } else {
                blockButton.disabled = false;
                unblockButton.disabled = true;
            }

            alert(data.message);
        } else {
            alert(data.message);
        }
    })
    .catch(() => {
        alert("Something went wrong!");
        blockButton.disabled = false;
        unblockButton.disabled = false;
    });
}
</script>

@endsection
