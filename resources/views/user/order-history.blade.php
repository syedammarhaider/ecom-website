@extends('user.layouts.main')

@push('title')
    <title>Order History</title>
@endpush

@php
    $user    = $user ?? auth()->user();
    $billing = $billing ?? ($user?->billing()->first());
    $orders  = \App\Models\Order::where('user_id', $user->user_id)->get();
@endphp

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Order History</h1>

            <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                <h1 class="fw-bold mb-0">Recent Orders</h1>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-table me-1"></i>
                        Order History Table
                    </div>
                    <div class="d-flex align-items-center">
                        <label for="entriesSelect" class="form-label mb-0 me-2">Show entries:</label>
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
                            <input type="text" id="searchInput" class="form-control" placeholder="Search by Order ID, Date, Total, or Status...">
                            <button class="btn btn-outline-secondary" type="button" id="searchButton">Search</button>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive shadow rounded-4">
                        <table class="table table-hover table-striped align-middle mb-0" id="orderTable">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Order ID</th>
                                    <th scope="col">Order Date</th>
                                    <th scope="col">Order Total</th>
                                    <th scope="col">Order Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>

                            <tbody id="orderTableBody">
                                @if($orders->count() > 0)
                                    @foreach($orders as $order)
                                        @php
                                            switch(strtolower($order->status)) {
                                                case 'processing':  $badgeClass = 'bg-warning text-dark'; break;
                                                case 'delivered':   $badgeClass = 'bg-success text-white'; break;
                                                case 'on the way':  $badgeClass = 'bg-info text-white'; break;
                                                case 'cancelled':   $badgeClass = 'bg-danger text-white'; break;
                                                default:            $badgeClass = 'bg-secondary text-white'; break;
                                            }
                                        @endphp
                                        <tr>
                                            <th scope="row">{{ $order->order_no }}</th>
                                            

                                            <td>{{ $order->created_at ? $order->created_at->format('Y-m-d') : '-' }}</td>

                                            <td>Rs. {{ $order->total }} ({{ $order->items->count() }} items)</td>

                                            <td>
                                                <span class="badge {{ $badgeClass }}">
                                                    {{ ucfirst($order->status) ?? 'Processing' }}
                                                </span>
                                            </td>

                                            <td>
                                                <a href="{{ url('user/detail/' . $order->order_id) }}" class="btn btn-primary btn-sm">
                                                    View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center">No orders found</td>
                                    </tr>
                                @endif
                            </tbody>

                        </table>
                    </div>

                    <br>

                    <!-- Pagination -->
                    <nav>
                        <ul class="pagination justify-content-center" id="pagination"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </main>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tableBody = document.getElementById('orderTableBody');
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            const entriesSelect = document.getElementById('entriesSelect');
            const searchInput = document.getElementById('searchInput');
            const searchButton = document.getElementById('searchButton');
            const pagination = document.getElementById('pagination');

            let currentPage = 1;
            let entriesPerPage = parseInt(entriesSelect.value);
            let filteredRows = [...rows];

            updateTable();

            entriesSelect.addEventListener('change', function() {
                entriesPerPage = parseInt(this.value);
                currentPage = 1;
                updateTable();
            });

            searchButton.addEventListener('click', performSearch);
            searchInput.addEventListener('keyup', function(event) {
                if (event.key === 'Enter') performSearch();
            });

            function performSearch() {
                let searchValue = searchInput.value.toLowerCase().replace(/,/g, '');
                filteredRows = rows.filter(row => row.textContent.toLowerCase().replace(/,/g, '').includes(searchValue));
                currentPage = 1;
                updateTable();
            }

            function updateTable() {
                rows.forEach(row => row.style.display = 'none');

                const startIndex = (currentPage - 1) * entriesPerPage;
                const endIndex = startIndex + entriesPerPage;
                filteredRows.slice(startIndex, endIndex).forEach(row => row.style.display = '');

                updatePagination();
            }

            function updatePagination() {
                const totalPages = Math.ceil(filteredRows.length / entriesPerPage);
                pagination.innerHTML = '';

                if (totalPages <= 1) return;

                const prevLi = document.createElement('li');
                prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
                prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>`;
                pagination.appendChild(prevLi);

                for (let i = 1; i <= totalPages; i++) {
                    const li = document.createElement('li');
                    li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                    li.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                    pagination.appendChild(li);
                }

                const nextLi = document.createElement('li');
                nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
                nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>`;
                pagination.appendChild(nextLi);

                pagination.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const page = parseInt(this.getAttribute('data-page'));
                        if (page >= 1 && page <= totalPages) {
                            currentPage = page;
                            updateTable();
                        }
                    });
                });
            }
        });
    </script>

@endsection
