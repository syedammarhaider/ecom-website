@extends('vendor.layouts.main')

@push('title')
<title>View Product</title>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
/* ============================
   🌐 RESPONSIVE DESIGN STYLES
   ============================ */

/* Base adjustments */
.table-responsive {
    overflow-x: auto;
}

/* Make table cells wrap text instead of overflow */
.table td,
.table th {
    vertical-align: middle;
    white-space: normal !important;
    word-wrap: break-word;
}

/* For small screens - reduce padding & font sizes */
@media (max-width: 992px) {
    .card-header h3 {
        font-size: 1.1rem;
        text-align: center;
    }

    .card-header .d-flex {
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .form-select-sm,
    .form-control {
        width: 100% !important;
    }

    #searchInput {
        font-size: .9rem;
    }

    .table th,
    .table td {
        font-size: .85rem;
        padding: .5rem .4rem;
    }

    img.rounded-3 {
        width: 80px !important;
        height: 80px !important;
    }
}

/* For tablets and smaller phones */
@media (max-width: 768px) {
    .table thead {
        display: none;
        /* hide table headers */
    }

    .table tr {
        display: block;
        margin-bottom: 1rem;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: .6rem;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    }

    .table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .6rem 1rem;
        font-size: .9rem;
    }

    .table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #555;
        flex: 1;
        text-align: left;
    }

    .table td:last-child {
        justify-content: center;
    }

    .btn-sm {
        font-size: .75rem;
        padding: .35rem .6rem;
    }

    .pagination .page-link {
        font-size: .8rem;
        padding: .3rem .5rem;
    }
}
</style>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <div class="container-fluid px-3 px-md-4 py-4">

        @session('success')
        <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endsession

        <!-- Product Table -->
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow-lg border-0 mb-4">
                    <div
                        class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center text-center text-md-start">
                        <h3 class="mb-2 mb-md-0"><i class="bi bi-box-seam me-2"></i>View Products</h3>
                        <div class="d-flex align-items-center justify-content-center mt-2 mt-md-0">
                            <label for="entriesSelect" class="form-label mb-0 me-2">Show entries:</label>
                            <select id="entriesSelect" class="form-select form-select-sm w-auto">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Search -->
                        <div class="mb-3">
                            <div class="input-group flex-column flex-sm-row">
                                <input type="text" id="searchInput" class="form-control mb-2 mb-sm-0"
                                    placeholder="Search by name, price, category, etc...">
                                <button class="btn btn-outline-secondary" type="button"
                                    id="searchButton">Search</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="product-table">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Image</th>
                                        <th scope="col">Product</th>
                                        <th scope="col" class="d-none d-sm-table-cell">Price</th>
                                        <th scope="col" class="d-none d-sm-table-cell">Category</th>
                                        <th scope="col" class="d-none d-sm-table-cell">Stock</th>
                                        <th scope="col" class="d-none d-md-table-cell">Description</th>
                                        <th scope="col" class="d-none d-md-table-cell">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="product-rows">
                                    @if ($products->count() > 0)
                                    @foreach ($products as $product)
                                    <tr data-product-id="{{ $product->id }}">
                                        <td data-label="Image" class="text-center">
                                            <div class="p-1 bg-light rounded-3 shadow-sm d-inline-block">
                                                <img src="{{ asset('storage/' . $product->p_image) }}"
                                                    alt="Product Image" class="rounded-3 border-secondary-subtle"
                                                    style="width:90px; height:90px; object-fit:cover; transition:transform 0.2s ease-in-out;"
                                                    onmouseover="this.style.transform='scale(1.05)'"
                                                    onmouseout="this.style.transform='scale(1)'">
                                            </div>
                                        </td>
                                        <td data-label="Product">{{ $product->p_name }}</td>
                                        <td data-label="Price" class="d-none d-sm-table-cell">{{ $product->p_price }}
                                        </td>
                                        <td data-label="Category" class="d-none d-sm-table-cell">
                                            {{ $product->category->c_name }}</td>
                                        <td data-label="Stock" class="d-none d-sm-table-cell">{{ $product->p_stock }}
                                        </td>
                                        <td data-label="Description" class="d-none d-md-table-cell">
                                            {{ $product->p_description }}</td>
                                        <td data-label="Action" class="d-none d-md-table-cell">
                                            <div class="d-flex flex-column flex-sm-row gap-1 justify-content-center">
                                                <a href="{{ url('vendor/edit-product',$product->p_id ) }}"
                                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-pencil me-1"></i> Edit
                                                </a>


                                                <form method="POST"
                                                    action="{{ url('vendor/delete-product', $product->p_id) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm d-flex align-items-center justify-content-center">
                                                        <i class="bi bi-trash me-1"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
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
</div><br>

{{-- JavaScript for Search, Entries, Pagination & Delete confirm --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbody = document.getElementById('product-rows');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const entriesSel = document.getElementById('entriesSelect');
    const searchInp = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchButton');
    const pagination = document.getElementById('pagination');

    let currentPage = 1;
    let perPage = parseInt(entriesSel.value);
    let filteredRows = [...rows];

    renderTable();

    entriesSel.addEventListener('change', () => {
        perPage = parseInt(entriesSel.value);
        currentPage = 1;
        renderTable();
    });

    searchBtn.addEventListener('click', performSearch);
    searchInp.addEventListener('keyup', e => {
        if (e.key === 'Enter') performSearch();
    });

    function performSearch() {
        const term = searchInp.value.toLowerCase().replace(/,/g, '');
        filteredRows = rows.filter(row => row.textContent.toLowerCase().replace(/,/g, '').includes(term));
        currentPage = 1;
        renderTable();
    }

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
                const p = parseInt(a.dataset.page);
                if (p >= 1 && p <= totalPages && p !== currentPage) {
                    currentPage = p;
                    renderTable();
                }
            });
        });
    }
});

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        const row = document.querySelector(`tr[data-product-id="${id}"]`);
        if (row) row.remove();
        const event = new Event('input');
        document.getElementById('searchInput').dispatchEvent(event);
    }
}
</script>
@endsection