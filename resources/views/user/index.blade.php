@extends('user.layouts.main')

@push('title')
    <title>Dashboard - User</title>
@endpush

@section('content')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Dashboard - User</h1>
                <ol class="breadcrumb mb-4">
                </ol>

                <div class="row">
                   <!-- Image Card -->
<div class="col-xl-6 col-md-6 mb-4">
    <div class="card bg-primary text-white h-100">
        <div class="card-body d-flex align-items-center justify-content-center">
            <img src="{{ asset('images/s2.jpg') }}"  
                 style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 5px solid red;" 
                 alt="User Image">
        </div>
        <div class="text-center mb-3 mt-2">{{ $billing ? $billing->full_name : 'N/A' }}</div>
    </div>
</div>

                    <!-- Billing Details Card -->
                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <h5 class="mb-3">Billing Details</h5>
                                <p class="mb-1"><strong>Address:</strong> {{ $billing ? $billing->address : 'N/A' }}</p>
                                <p class="mb-1"><strong>Email:</strong> {{ $billing ? $billing->email : 'N/A' }}</p>
                                <p class="mb-3"><strong>Phone:</strong> {{ $user ? $user->phone : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Section -->
                <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                    <h1 class="fw-bold mb-0">Recent Orders</h1>
                    <a href="{{ url('user/order-history') }}" class="btn btn-primary">View All Orders</a>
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
    @if($orders->count() > 0)
        @foreach($orders as $order)
        <tr>
            <th scope="row">{{ $order->order_no }}</th>
            <td>{{ $order->created_at ? $order->created_at->format('d-m-Y') : '-' }}</td>
            <td>Rs. {{ $order->total }}</td>
            @php
                switch(strtolower($order->status)) {
                    case 'processing':
                        $badgeClass = 'bg-warning text-dark';
                        break;
                    case 'delivered':
                        $badgeClass = 'bg-success text-white';
                        break;
                    case 'on the way':
                        $badgeClass = 'bg-info text-white';
                        break;
                    case 'cancelled':
                        $badgeClass = 'bg-danger text-white';
                        break;
                    default:
                        $badgeClass = 'bg-secondary text-white';
                        break;
                }
            @endphp
            <td><span class="badge {{ $badgeClass }}">{{ $order->status ?? 'Processing' }}</span></td>
            <td><a href="{{ url('user/detail/' . $order->order_id) }}" class="btn btn-primary btn-sm">View Details</a></td>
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
                            <ul class="pagination justify-content-center" id="pagination">
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </main>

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
                if (event.key === 'Enter') {
                    performSearch();
                }
            });
            
            function performSearch() {
                let searchValue = searchInput.value.toLowerCase();
                searchValue = searchValue.replace(/,/g, '');
                
                filteredRows = rows.filter(row => {
                    const text = row.textContent.toLowerCase().replace(/,/g, '');
                    return text.includes(searchValue);
                });
                
                currentPage = 1;
                updateTable();
            }
            
            function updateTable() {
                rows.forEach(row => row.style.display = 'none');
                
                const startIndex = (currentPage - 1) * entriesPerPage;
                const endIndex = startIndex + entriesPerPage;
                const pageRows = filteredRows.slice(startIndex, endIndex);
                
                pageRows.forEach(row => row.style.display = '');
                
                updatePagination();
            }
            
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
