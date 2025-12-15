@extends('admin.layouts.main')

@push('title')
<title>View Categories</title>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    @media (max-width: 768px) {
        .card-header h3 {
            font-size: 1rem;
        }
        .table th,
        .table td {
            font-size: .9rem;
        }
        .btn-sm {
            font-size: .75rem;
            padding: .25rem .4rem;
        }
    }

    /* Custom Table Styling */
    .table th {
        background-color: #f8f9fa;
        color: #343a40;
        font-weight: 600;
        text-transform: uppercase;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f7ff;
        transition: background-color 0.2s ease-in-out;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.4em 0.6em;
        border-radius: 0.5rem;
    }

    .action-buttons .btn {
        margin-right: 5px;
    }
</style>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <div class="container-fluid px-4 py-4">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-lg border-0 mb-4">

                    <!-- Header -->
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <h3 class="mb-0">
                            <i class="bi bi-tags me-2"></i> View Categories
                        </h3>
                        <div class="d-flex align-items-center mt-3 mt-md-0">
                            <label for="entriesSelect" class="form-label mb-0 me-2">Show entries:</label>
                            <select id="entriesSelect" class="form-select form-select-sm w-auto">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="card-body">

                        <!-- Search -->
                        <div class="mb-3">
                            <div class="input-group">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by category name...">
                                <button class="btn btn-outline-primary" type="button" id="searchButton">
                                    <i class="bi bi-search"></i> Search
                                </button>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="category-table">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th>Sr No</th>
                                        <th>Parent Category</th>
                                        <th>Category Name</th>
                                        <th>Commission %</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($category as $index => $cat)
                                        <tr class="text-center">
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if ($cat->parentCategory)
                                                    <span class="badge bg-info text-dark">
                                                        <i class="bi bi-diagram-3 me-1"></i> {{ $cat->parentCategory->c_name }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-dash-circle me-1"></i> 
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ $cat->c_name }}</td>
                                            <td>{{ $cat->c_commission }}%</td>
                                            <td class="action-buttons">
                                                <a href="{{ url('admin/edit-category/' . $cat->c_id) }}" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <form action="{{ url('admin/delete-category/' . $cat->c_id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">
                                                <i class="bi bi-exclamation-circle"></i> No categories found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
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
<br>
<br>
<br>

{{-- Pagination + Search Script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('#category-table tbody');
    const rows = Array.from(tableBody.querySelectorAll('tr'));
    const entriesSelect = document.getElementById('entriesSelect');
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const pagination = document.getElementById('pagination');

    let currentPage = 1;
    let perPage = parseInt(entriesSelect.value);
    let filteredRows = [...rows];

    function renderTable() {
        rows.forEach(r => r.style.display = 'none');
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;
        filteredRows.slice(start, end).forEach(r => r.style.display = '');
        renderPagination();
    }

    function renderPagination() {
        const totalPages = Math.ceil(filteredRows.length / perPage);
        pagination.innerHTML = '';

        if (totalPages <= 1) return;

        const prev = `<li class="page-item ${currentPage===1?'disabled':''}">
                        <a class="page-link" href="#" data-page="${currentPage-1}">Previous</a>
                      </li>`;
        pagination.insertAdjacentHTML('beforeend', prev);

        for (let i = 1; i <= totalPages; i++) {
            const active = i === currentPage ? 'active' : '';
            const li = `<li class="page-item ${active}">
                          <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>`;
            pagination.insertAdjacentHTML('beforeend', li);
        }

        const next = `<li class="page-item ${currentPage===totalPages?'disabled':''}">
                        <a class="page-link" href="#" data-page="${currentPage+1}">Next</a>
                      </li>`;
        pagination.insertAdjacentHTML('beforeend', next);

        pagination.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const page = parseInt(a.dataset.page);
                if (page >= 1 && page <= totalPages && page !== currentPage) {
                    currentPage = page;
                    renderTable();
                }
            });
        });
    }

    function performSearch() {
        const term = searchInput.value.toLowerCase().trim();
        filteredRows = rows.filter(r => r.cells[2]?.textContent.toLowerCase().includes(term));
        currentPage = 1;
        renderTable();
    }

    entriesSelect.addEventListener('change', () => {
        perPage = parseInt(entriesSelect.value);
        currentPage = 1;
        renderTable();
    });

    searchButton.addEventListener('click', performSearch);
    searchInput.addEventListener('keyup', e => {
        if (e.key === 'Enter') performSearch();
    });

    renderTable();
});
</script>
@endsection
