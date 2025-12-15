@extends('vendor.layouts.main')

@push('title')
    <title>Orders</title>
@endpush

@section('content')
<style>
    #layoutSidenav {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    #layoutSidenav_content {
        flex: 1;
    }
    /* Fix Layout: make content push footer to bottom */
#layoutSidenav_content {
    display: flex;
    flex-direction: column;
    min-height: 100vh; 
}

/* Main content grows */
#layoutSidenav_content main {
    flex: 1;
}

/* Footer stays at bottom */
.sb-sidenav-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
}

</style>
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

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <label for="entriesSelect" class="form-label mb-0">Show:</label>
                        <select id="entriesSelect" class="form-select form-select-sm w-auto">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Search -->
                    <div class="mb-3">
                        <div class="input-group">
                            <input type="text" id="searchInput" class="form-control" placeholder="Search by Order ID, Customer, Total, Status...">
                            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </div>

                    <!-- Responsive Table Wrapper -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0" id="orderTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Customer Name</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="orderTableBody">
                                @foreach ($orders as $order)
                                    @php
                                        $isDelivered = $order->status === 'Delivered';
                                        $isCancelled = $order->status === 'Cancelled';

                                        $statusClass = match($order->status) {
                                            'Pending'     => 'bg-warning text-dark',
                                            'Processing'  => 'bg-primary text-white',
                                            'Shipped'     => 'bg-info text-white',
                                            'On The Way'  => 'bg-info text-white',
                                            'Delivered'   => 'bg-success text-white',
                                            'Cancelled'   => 'bg-danger text-white',
                                            default       => 'bg-secondary text-white',
                                        };
                                    @endphp

                                    <tr>
                                        <th scope="row" class="fw-bold">{{ $order->order_no }}</th>
                                        <td>{{ $order->billing?->full_name ?? 'N/A' }}</td>
                                        <td class="text-center">{{ $order->items->count() }}</td>
                                        <td class="fw-bold">Rs. {{ number_format($order->total) }}</td>
                                        <td>
                                            <span class="badge {{ $statusClass }} px-3 py-2">{{ $order->status }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-wrap">

                                                {{-- Only show action buttons if NOT Delivered or Cancelled --}}
                                                @if(!$isDelivered && !$isCancelled)
                                                    <!-- Processing -->
                                                    <a href="{{ route('order.processing', $order->order_id) }}"
                                                       class="btn btn-primary btn-sm" title="Processing">
                                                        <i class="bi bi-hourglass-split"></i>
                                                    </a>

                                                    <!-- On The Way / Shipped -->
                                                    <a href="{{ route('order.ontheway', $order->order_id) }}"
                                                       class="btn btn-info btn-sm" title="Ship / On The Way">
                                                        <i class="bi bi-truck"></i>
                                                    </a>

                                                    <!-- Delivered -->
                                                    <a href="{{ route('order.delivered', $order->order_id) }}"
                                                       class="btn btn-success btn-sm" title="Mark as Delivered">
                                                        <i class="bi bi-check-circle-fill"></i>
                                                    </a>
                                                @endif


                                                @if($isDelivered)
                                                    <span class="text-success fs-5" title="Order Delivered">
                                                        <i class="bi bi-check-circle-fill"></i>
                                                    </span>
                                                @endif


                                                <a href="{{ url('vendor/order-detail', $order->order_id) }}"
                                                   class="btn btn-dark btn-sm" title="View Details">
                                                    <i class="bi bi-eye-fill"></i>
                                                </a>

                                             
                                            </div>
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

{{-- Enhanced Responsive & Clean JavaScript --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody     = document.getElementById('orderTableBody');
        const rows          = Array.from(tableBody.querySelectorAll('tr'));
        const entriesSelect = document.getElementById('entriesSelect');
        const searchInput   = document.getElementById('searchInput');
        const searchButton  = document.getElementById('searchButton');
        const pagination    = document.getElementById('pagination');

        let currentPage = 1;
        let rowsPerPage = parseInt(entriesSelect.value);
        let filteredRows = [...rows];

        const showRows = () => {
            rows.forEach(row => row.style.display = 'none');

            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            filteredRows.slice(start, end).forEach(row => row.style.display = '');
            renderPagination();
        };

        const renderPagination = () => {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            pagination.innerHTML = '';

            if (totalPages <= 1) {
                pagination.innerHTML = '<li class="page-item disabled"><span class="page-link">No pages</span></li>';
                return;
            }

            // Previous
            pagination.innerHTML += `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>
                </li>`;

            // Page numbers (smart: show max 7 pages)
            let startPage = Math.max(1, currentPage - 3);
            let endPage = Math.min(totalPages, currentPage + 3);

            if (startPage > 1) {
                pagination.innerHTML += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
                if (startPage > 2) pagination.innerHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }

            for (let i = startPage; i <= endPage; i++) {
                pagination.innerHTML += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>`;
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) pagination.innerHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                pagination.innerHTML += `<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
            }

            // Next
            pagination.innerHTML += `
                <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>
                </li>`;

            // Event delegation
            pagination.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', e => {
                    e.preventDefault();
                    const page = parseInt(link.dataset.page);
                    if (page >= 1 && page <= totalPages && page !== currentPage) {
                        currentPage = page;
                        showRows();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            });
        };

        const filterRows = () => {
            const term = searchInput.value.toLowerCase().trim();
            filteredRows = rows.filter(row => {
                const text = row.textContent.toLowerCase();
                return text.includes(term);
            });
            currentPage = 1;
            showRows();
        };

        // Event Listeners
        entriesSelect.addEventListener('change', () => {
            rowsPerPage = parseInt(entriesSelect.value);
            currentPage = 1;
            showRows();
        });

        searchButton.addEventListener('click', filterRows);
        searchInput.addEventListener('keyup', e => {
            if (e.key === 'Enter') filterRows();
        });

        // Initialize
        showRows();
    });
</script>
@endpush
@endsection