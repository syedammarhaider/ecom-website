@extends('vendor.layouts.main')

@push('title')
    <title>Dashboard - Vendor</title>
@endpush

@section('content')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="mt-4">Dashboard - Vendor</h1>
                    <div>
                        Verification Status: 
                        @if($vendor && $vendor->is_verified)
                            <span class="badge bg-success">Verified</span>
                        @else
                            <span class="badge bg-warning">Pending Verification</span>
                        @endif
                    </div>
                </div>
                <ol class="breadcrumb mb-4">
                </ol>

                @if(session('error'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                  

                <div class="row">
    <!-- Total Orders -->
    <div class="col-md-4 mb-4">
        <div class="card bg-primary text-white h-100 shadow">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="mb-3">Total Orders</h5>
                <h2 class="fw-bold">{{ $totalOrders }}</h2> 
            </div>
        </div>
    </div>

    <!-- Total Sales -->
    <div class="col-md-4 mb-4">
        <div class="card bg-success text-white h-100 shadow">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="mb-3">Total Sales</h5>
                <h2 class="fw-bold">Rs. {{ number_format($totalSales) }}</h2> 
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="col-md-4 mb-4">
        <div class="card bg-warning text-dark h-100 shadow">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="mb-3">Pending Orders</h5>
                <h2 class="fw-bold">{{ $pendingOrders }}</h2> 
            </div>
        </div>
    </div>
</div>


                <!-- Recent Orders Section -->
                <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                    <h1 class="fw-bold mb-0">Recent Orders</h1>
                    <a href="{{ url('vendor/orders') }}" class="btn btn-primary">View All Orders</a>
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
                        <!-- Search Input and Button -->
                        <div class="mb-3">
                            <div class="input-group">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by Order ID, Date, Total, or Status...">
                                <button class="btn btn-outline-secondary" type="button" id="searchButton">Search</button>
                            </div>
                        </div>

                        <div class="table-responsive shadow rounded-4">
                            <table id="orderTable" class="table table-hover table-striped align-middle mb-0">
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

                              @foreach ($orders as $order)
    @php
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
        <th scope="row">{{ $order->order_no }}</th>
        <td>{{ $order->billing ? $order->billing->created_at->format('Y-m-d') : 'N/A' }}</td>
        <td>Rs. {{ number_format($order->total) }}</td>
        <td><span class="badge {{ $statusClass }}">{{ $order->status }}</span></td>
        <td><a href="{{ url('vendor/order-detail', $order->order_id) }}" class="btn btn-primary btn-sm">View Details</a></td>
    </tr>
@endforeach
                              
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <!-- Pagination -->
                        <nav>
                            <ul class="pagination justify-content-center" id="pagination">
                                <!-- Pagination links will be injected here via JS -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </main>
    

    <!-- JavaScript for Table Functionality (Entries, Search, Pagination) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize variables
            const tableBody = document.getElementById('orderTableBody');
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            const entriesSelect = document.getElementById('entriesSelect');
            const searchInput = document.getElementById('searchInput');
            const searchButton = document.getElementById('searchButton');
            const pagination = document.getElementById('pagination');
            
            let currentPage = 1;
            let entriesPerPage = parseInt(entriesSelect.value);
            let filteredRows = [...rows];
            
            // Initialize the table
            updateTable();
            
            // Event listeners
            entriesSelect.addEventListener('change', function() {
                entriesPerPage = parseInt(this.value);
                currentPage = 1;
                updateTable();
            });
            
            searchButton.addEventListener('click', performSearch);
            searchInput.addEventListener('keyup', function(event) {
                if (event.key === 'Enter') {
                    performSearch();
                }
            });
            
            // Search function that handles commas
            function performSearch() {
                let searchValue = searchInput.value.toLowerCase();
                
                // Remove commas from search value for better matching
                searchValue = searchValue.replace(/,/g, '');
                
                filteredRows = rows.filter(row => {
                    const text = row.textContent.toLowerCase().replace(/,/g, '');
                    return text.includes(searchValue);
                });
                
                currentPage = 1;
                updateTable();
            }
            
            // Update table display and pagination
            function updateTable() {
                // Hide all rows initially
                rows.forEach(row => row.style.display = 'none');
                
                // Calculate pagination
                const startIndex = (currentPage - 1) * entriesPerPage;
                const endIndex = startIndex + entriesPerPage;
                const pageRows = filteredRows.slice(startIndex, endIndex);
                
                // Show rows for current page
                pageRows.forEach(row => row.style.display = '');
                
                    // Update pagination
                updatePagination();
            }
            
            // Update pagination controls
            function updatePagination() {
                const totalPages = Math.ceil(filteredRows.length / entriesPerPage);
                pagination.innerHTML = '';
                
                if (totalPages === 0) return;
                
                const prevLi = document.createElement('li');
                prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
                prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>`;
                pagination.appendChild(prevLi);
                
                let startPage = Math.max(1, currentPage - 2);
                let endPage = Math.min(totalPages, currentPage + 2);
                for (let i = startPage; i <= endPage; i++) {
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
                        if (page >= 1 && page <= totalPages && page !== currentPage) {
                            currentPage = page;
                            updateTable();
                        }
                    });
                });
            }
        });
    </script>
@endsection