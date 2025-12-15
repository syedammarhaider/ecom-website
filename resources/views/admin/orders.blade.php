@extends('admin.layouts.main')

@push('title')
    <title>Orders</title>
@endpush

@php
$orders = App\Models\Order::with('billing', 'items.product.category')->get();
@endphp

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Orders</h1>
            <ol class="breadcrumb mb-4"></ol>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mt-5 mb-3 gap-3">
                <h1 class="fw-bold mb-0">Recent Orders</h1>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <i class="fas fa-table me-1"></i>
                        Order History Table
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <label for="entriesSelect" class="form-label mb-0">Show entries:</label>
                        <select id="entriesSelect" class="form-select form-select-sm w-auto">
                            <option value="2">2</option>
                            <option value="5">5</option>
                            <option value="8">8</option>
                            <option value="10" selected>10</option>
                            <option value="20">20</option>
                        </select>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Search -->
                    <div class="mb-3">
                        <div class="input-group">
                            <input type="text" id="searchInput" class="form-control"
                                   placeholder="Search by Order ID, Customer, Total, or Status...">
                            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                Search
                            </button>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                       
                    <table class="table table-hover table-striped align-middle mb-0" id="orderTable">
    <thead class="table-dark">
        <tr class="text-center">
            <th scope="col">Order ID</th>
            <th scope="col">Customer Name</th>
            <th scope="col">Total</th>
            <th scope="col">Commission (%)</th>
            <th scope="col">Status</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody id="orderTableBody " class="text-center">
      @foreach ($orders as $order)
@php
    $statusClass = match($order->status) {
        'Pending'   => 'bg-warning text-dark',
        'Processing'=> 'bg-info text-dark',
        'Shipped'   => 'bg-primary',
        'Delivered' => 'bg-success',
        'Cancelled' => 'bg-danger',
        default     => 'bg-secondary',
    };
@endphp

<tr>
    <th scope="row">{{ $order->order_no }}</th>

    <td>{{ $order->billing->full_name ?? 'N/A' }}</td>

    <td>Rs. {{ number_format($order->total, 2) }}</td>
<td>
    @php
        $commissionTotal = 0;

        foreach ($order->items as $item) {
            $commissionTotal += ($item->total * 10) / 100;
        }
    @endphp

    {{ number_format($commissionTotal, 2) }}
</td>



    <td>
        <span class="badge {{ $statusClass }}">
            {{ $order->status }}
        </span>
    </td>

    

    <td class="d-flex justify-content-center align-items-center">
        <a href="{{ url('admin/order-detail', $order->order_id) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-eye me-1"></i> View Details
        </a>
    </td>
</tr>
@endforeach

    </tbody>
</table>

                    </div>

                    <br>

                    <!-- Pagination -->
                    <nav aria-label="Order pagination">
                        <ul class="pagination justify-content-center" id="pagination"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </main>
</div>
</div>
<br><br>
{{-- ==== JavaScript ==== --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody   = document.getElementById('orderTableBody');
        const rows        = Array.from(tableBody.querySelectorAll('tr'));
        const entriesSel  = document.getElementById('entriesSelect');
        const searchInp   = document.getElementById('searchInput');
        const searchBtn   = document.getElementById('searchButton');
        const pagination  = document.getElementById('pagination');

        let currentPage   = 1;
        let perPage       = +entriesSel.value;
        let filteredRows  = [...rows];

        const render = () => {
            rows.forEach(r => r.style.display = 'none');

            const start = (currentPage - 1) * perPage;
            const end   = start + perPage;
            filteredRows.slice(start, end).forEach(r => r.style.display = '');

            renderPagination();
        };

        const renderPagination = () => {
            const totalPages = Math.ceil(filteredRows.length / perPage);
            pagination.innerHTML = '';

            // Previous
            pagination.insertAdjacentHTML('beforeend', `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>
                </li>
            `);

            // Page Numbers
            for (let i = 1; i <= totalPages; i++) {
                pagination.insertAdjacentHTML('beforeend', `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `);
            }

            // Next
            pagination.insertAdjacentHTML('beforeend', `
                <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>
                </li>
            `);

            // Attach click events
            pagination.querySelectorAll('a').forEach(a => {
                a.addEventListener('click', e => {
                    e.preventDefault();
                    const p = +a.dataset.page;
                    if (p >= 1 && p <= totalPages) {
                        currentPage = p;
                        render();
                    }
                });
            });
        };

        const search = () => {
            const term = searchInp.value.toLowerCase().replace(/,/g, '');
            filteredRows = rows.filter(r => {
                const txt = r.textContent.toLowerCase().replace(/,/g, '');
                return txt.includes(term);
            });
            currentPage = 1;
            render();
        };

        // Event Listeners
        entriesSel.addEventListener('change', () => {
            perPage = +entriesSel.value;
            currentPage = 1;
            render();
        });

        searchBtn.addEventListener('click', search);
        searchInp.addEventListener('keyup', e => e.key === 'Enter' && search());

        // Initial Render
        render();
    });
</script>
@endsection