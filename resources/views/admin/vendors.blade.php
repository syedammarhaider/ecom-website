@extends('admin.layouts.app')

@section('content')
<div id="layoutSidenav_content">
    <div class="container-fluid px-4 py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <h1 class="mt-3 mb-4 fw-bold text-primary">Vendors List</h1>

        <div class="row justify-content-center mb-5">
            <div class="col-md-10">
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <h3 class="mb-0">Vendors</h3>

                        <div class="d-flex align-items-center mt-3 mt-md-0 gap-3">

                            <div class="input-group w-auto">
                                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search...">
                                <button class="btn btn-outline-secondary btn-sm" id="searchButton">Search</button>
                            </div>

                            <div class="d-flex">
                                <label class="form-label mb-0 me-2">Show:</label>
                                <select id="entriesSelect" class="form-select form-select-sm">
                                    <option value="2">2</option>
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="20">20</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="vendors-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Vendor Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="vendors-items">
@foreach ($vendors as $vendor)
<tr data-vendor-id="{{ $vendor->v_id }}" data-status="{{ $vendor->is_verified ? 'Verified' : 'Unverified' }}">

    <td>{{ $loop->iteration }}</td>
    <td>{{ $vendor->full_name }}</td>
    <td>{{ $vendor->email }}</td>
    <td>{{ $vendor->phone }}</td>
    <td>{{ $vendor->address }}</td>

    <td>
        @php
            $statusClass = $vendor->is_verified ? 'bg-success text-white' : 'bg-danger text-white';
        @endphp

        <span class="badge rounded-pill px-3 py-2 {{ $statusClass }}">
            {{ $vendor->is_verified ? 'Verified' : 'Unverified' }}
        </span>
    </td>

    <td class="d-flex gap-2 flex-wrap">
        @if($vendor->is_verified)
            <form action="{{ route('admin.vendor.unverify', $vendor->v_id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm shadow-sm"
                    onclick="return confirm('Are you sure you want to unverify this vendor?')"
                >
                    <i class="bi bi-x-circle me-1"></i> Unverify
                </button>
            </form>
        @else
            <form action="{{ route('admin.vendor.verify', $vendor->v_id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success btn-sm shadow-sm"
                    onclick="return confirm('Are you sure you want to verify this vendor?')"
                >
                    <i class="bi bi-check-circle me-1"></i> Verify
                </button>
            </form>
        @endif
    </td>

</tr>
@endforeach
                                </tbody>

                            </table>
                        </div>

                        <nav>
                            <ul class="pagination justify-content-center" id="pagination"></ul>
                        </nav>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</div>


<script>

// =============================
// Toggle Status Function
// =============================
function toggleStatus(id, targetStatus) {
    const row = document.querySelector(`tr[data-vendor-id="${id}"]`);
    if (!row) return;

    const badge = row.querySelector('td:nth-child(6) span');
    const unverifiedBtn = row.querySelector('.btn-danger');
    const verifiedBtn = row.querySelector('.btn-success');

    row.setAttribute('data-status', targetStatus);

    if (targetStatus === 'Verified') {
        badge.textContent = 'Verified';
        badge.className = 'badge rounded-pill px-3 py-2 bg-success text-white';

        verifiedBtn.disabled = true;
        verifiedBtn.classList.add('opacity-75');

        unverifiedBtn.disabled = false;
        unverifiedBtn.classList.remove('opacity-75');

    } else {
        badge.textContent = 'Unverified';
        badge.className = 'badge rounded-pill px-3 py-2 bg-danger text-white';

        unverifiedBtn.disabled = true;
        unverifiedBtn.classList.add('opacity-75');

        verifiedBtn.disabled = false;
        verifiedBtn.classList.remove('opacity-75');
    }
}

// =============================
// On Page Load — Initialize
// =============================
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('tr[data-vendor-id]').forEach(row => {
        const status = row.getAttribute('data-status');
        const unverifiedBtn = row.querySelector('.btn-danger');
        const verifiedBtn = row.querySelector('.btn-success');

        if (status === 'Verified') {
            verifiedBtn.disabled = true;
            verifiedBtn.classList.add('opacity-75');
        } else {
            unverifiedBtn.disabled = true;
            unverifiedBtn.classList.add('opacity-75');
        }
    });

    // Pagination + Search Setup
    initPaginationAndSearch();
});

// =============================
// Pagination + Search
// =============================
function initPaginationAndSearch() {
    const tableBody = document.getElementById('vendors-items');
    const rows = Array.from(tableBody.querySelectorAll('tr'));
    const pagination = document.getElementById('pagination');
    const entriesSelect = document.getElementById('entriesSelect');
    const searchInput = document.getElementById('searchInput');

    let currentPage = 1;
    let entriesPerPage = parseInt(entriesSelect.value);
    let filteredRows = [...rows];

    function updateTable() {
        rows.forEach(r => (r.style.display = 'none'));
        const start = (currentPage - 1) * entriesPerPage;
        const end = start + entriesPerPage;
        filteredRows.slice(start, end).forEach(r => (r.style.display = ''));
        createPagination();
    }

    function createPagination() {
        pagination.innerHTML = '';
        const totalPages = Math.ceil(filteredRows.length / entriesPerPage);
        if (totalPages <= 1) return;

        const prev = `
            <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" data-page="${currentPage - 1}">Previous</a>
            </li>`;
        pagination.innerHTML += prev;

        for (let i = 1; i <= totalPages; i++) {
            pagination.innerHTML += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" data-page="${i}">${i}</a>
                </li>`;
        }

        const next = `
            <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" data-page="${currentPage + 1}">Next</a>
            </li>`;
        pagination.innerHTML += next;

        pagination.querySelectorAll('a').forEach(a =>
            a.addEventListener('click', e => {
                const p = parseInt(a.dataset.page);
                if (p >= 1 && p <= totalPages) {
                    currentPage = p;
                    updateTable();
                }
            })
        );
    }

    function performSearch() {
        const q = searchInput.value.toLowerCase().trim();
        filteredRows = rows.filter(row =>
            row.cells[1].textContent.toLowerCase().includes(q) ||
            row.cells[2].textContent.toLowerCase().includes(q) ||
            row.cells[3].textContent.toLowerCase().includes(q)
        );
        currentPage = 1;
        updateTable();
    }

    entriesSelect.addEventListener('change', () => {
        entriesPerPage = parseInt(entriesSelect.value);
        currentPage = 1;
        updateTable();
    });

    document.getElementById('searchButton').addEventListener('click', performSearch);
    searchInput.addEventListener('keyup', e => (e.key === 'Enter' && performSearch()));

    updateTable();
}

</script>
@endsection
