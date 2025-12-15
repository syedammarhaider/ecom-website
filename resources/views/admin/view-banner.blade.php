@extends('admin.layouts.main')

@push('title')
<title>Banner Inages</title>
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
</style>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <div class="container-fluid px-4 py-4">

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
                    <div
                        class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <h3 class="mb-0"><i class="bi bi-tags me-2"></i>View Website Banners</h3>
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
                                <input type="text" id="searchInput" class="form-control"
                                    placeholder="Search by Image name...">
                                <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                    <i class="bi bi-search"></i> Search
                                </button>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="category-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr No</th>
                                        <th>Banner Image</th>
                                        <th>Alt text</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($banners as $banner )


                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $banner->b_image) }}"
                                                alt="{{ $banner->b_alt }}" class="img-thumbnail me-3"
                                                style="width: 150px; height: 70px; object-fit: cover;">
                                        </td>
                                        <td>{{ $banner->b_alt }}</td>
                                        <td>
                                            <form action="{{ url('admin/delete-banner/' . $banner->b_id) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No categories found.</td>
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
</div><br><br>

{{-- Scripts --}}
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
        filteredRows = rows.filter(r => r.cells[1]?.textContent.toLowerCase().includes(term));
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

// Delete confirmation
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this category?')) {
        window.location.href = '/admin/delete-category/' + id;
    }
}
</script>
@endsection