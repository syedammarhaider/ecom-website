@extends('user.layouts.main')

@push('title')
    <title>Order Details</title>
@endpush

@php
    $user    = $user ?? auth()->user();
    $billing = $billing ?? ($user?->billing()->first());
    $phoneRegistered = !empty($billing?->phone ?? $user?->phone ?? '');
    $savedPhone      = $billing?->phone ?? $user?->phone ?? '';
    $billing =App\Models\Billing::where('user_id', $user->user_id)->first();
    $orders = \App\Models\Order::where('user_id', $user->user_id)->get();
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* Enhanced Responsiveness */
        @media (max-width: 768px) {
            .progress-steps button {
                width: 1.5rem !important;
                height: 1.5rem !important;
                font-size: 0.7rem !important;
            }
            .progress-steps .step-label {
                font-size: 0.7rem !important;
            }
            .card-header h5 {
                font-size: 1rem;
            }
            .table th h3, .table td {
                font-size: 0.9rem;
            }
        }
        .step-label {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 0.5rem;
            white-space: nowrap;
            font-size: 0.8rem;
            color: #333;
        }
    </style>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <div class="container-fluid px-4 py-4">
        <!-- Header -->
        <h1 class="mt-3 mb-4 fw-bold text-primary">
            <i class="bi bi-receipt me-2"></i>Order Details 
            <small class="text-muted fs-6 fw-normal">{{ $order->created_at->format('F j, Y') }}</small>
        </h1>

        <div class="row g-4 mb-5">
            <!-- Billing Details -->
            <div class="col-lg-6 col-md-12">
                <div class="card border-start border-primary border-4 shadow-sm bg-white h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="bi bi-person-badge text-primary fs-5"></i>
                            </div>
                            <h5 class="mb-0 text-dark fw-semibold">Billing Information</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="d-flex align-items-start mb-4">
                            <i class="bi bi-geo-alt-fill text-primary mt-1 me-3 fs-5"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Delivery Address</small>
                                <p class="mb-0 fw-medium text-dark">{{$billing->address}}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <i class="bi bi-envelope-fill text-primary mt-1 me-3 fs-5"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Email Address</small>
                                <p class="mb-0 fw-medium text-dark">{{$billing->email}}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <i class="bi bi-telephone-fill text-primary mt-1 me-3 fs-5"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Contact Number</small>
                                <p class="mb-0 fw-medium text-dark">{{$user->phone}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-6 col-md-12">
                <div class="card border-start border-success border-4 shadow-sm bg-white h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="bi bi-clipboard-check text-success fs-5"></i>
                            </div>
                            <h5 class="mb-0 text-dark fw-semibold">Order Summary</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-hash text-secondary me-2"></i>
                                <span class="text-muted">{{$order->order_id}}</span>
                            </div>
                            <span class="fw-bold text-dark">{{$order->order_no}}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-credit-card text-secondary me-2"></i>
                                <span class="text-muted">Payment Method</span>
                            </div>
                            <span class="badge bg-info-subtle text-info fw-medium px-3 py-2 rounded-pill">
                                <i class="bi bi-cash-coin me-1"></i>{{$order->payment_mode}}
                            </span>
                        </div>
                        
                        <hr class="my-4 border-secondary-subtle">
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-medium text-dark">{{$order->total}}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Discount</span>
                            <span class="text-danger fw-medium">- {{$order->discount}}</span>
                        </div>
                        
                        <hr class="my-3 border-secondary-subtle">
                        
                        <div class="d-flex justify-content-between align-items-center bg-light-subtle p-3 rounded-3">
                            <span class="fw-bold text-dark">Total Amount</span>
                            <span class="fw-bold fs-4 text-success">{{$order->total}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5-Step Order Progress -->
        <div class="row mb-5 justify-content-center">
            <div class="col-lg-10">
                <div class="position-relative m-4">
                    <div class="progress" role="progressbar" aria-label="Progress" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100" style="height: 1px;">
                        <div class="progress-bar bg-success" style="width: 65%"></div>
                    </div>

                    <!-- Step Buttons -->
                    <button type="button" class="position-absolute top-0 start-0 translate-middle btn btn-sm btn-success rounded-pill progress-steps" style="width: 2.5rem; height:2.5rem; z-index: 2;" title="Ordered">
                        <i class="bi bi-cart-check-fill"></i>
                    </button>
                    <div class="step-label start-0">Ordered</div>

                    <button type="button" class="position-absolute top-0 start-25 translate-middle btn btn-sm btn-success rounded-pill progress-steps" style="width: 2.5rem; height:2.5rem; z-index: 2;" title="Processing">
                        <i class="bi bi-gear-fill"></i>
                    </button>
                    <div class="step-label start-25">Processing</div>

                    <button type="button" class="position-absolute top-0 start-50 translate-middle btn btn-sm btn-primary rounded-pill progress-steps" style="width: 2.5rem; height:2.5rem; z-index: 2;" title="Shipped">
                        <i class="bi bi-truck"></i>
                    </button>
                    <div class="step-label start-50">Shipped</div>

                    <button type="button" class="position-absolute top-0 start-75 translate-middle btn btn-sm btn-secondary rounded-pill progress-steps" style="width: 2.5rem; height:2.5rem; z-index: 2;" title="Out for Delivery">
                        <i class="bi bi-bicycle"></i>
                    </button>
                    <div class="step-label start-75">Out for Delivery</div>

                    <button type="button" class="position-absolute top-0 start-100 translate-middle btn btn-sm btn-secondary rounded-pill progress-steps" style="width: 2.5rem; height:2.5rem; z-index: 2;" title="Delivered">
                        <i class="bi bi-check-lg"></i>
                    </button>
                    <div class="step-label start-100">Delivered</div>
                </div>
            </div>
        </div>

        <!-- Status Alert -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 col-md-10">
                <div class="alert alert-info border-0 bg-info bg-opacity-10 rounded-3 d-flex align-items-center px-4 py-3 shadow-sm" role="alert">
                    <i class="bi bi-info-circle-fill me-3 text-info fs-4"></i>
                    <div>
                        <span class="fw-medium text-dark">Your order is currently being shipped.</span><br>
                        <small class="text-muted">Expected delivery: <span class="text-primary fw-semibold">2–3 business days</span></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart Table -->
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <h3 class="mb-0"><i class="bi bi-cart4 me-2"></i>Order Items</h3>
                        <div class="d-flex align-items-center mt-3 mt-md-0">
                            <label for="entriesSelect" class="form-label mb-0 me-2">Show entries:</label>
                            <select id="entriesSelect" class="form-select form-select-sm w-auto">
                                <option value="2">2</option>
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="20">20</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="input-group">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by Product Name, Price, etc...">
                                <button class="btn btn-outline-secondary" type="button" id="searchButton">Search</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="cart-table">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="cart-items">
                                    @foreach($order->items as $order)
                                    <tr data-product-id="1">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($order->image ?? 'images/default.jpg') }}" alt="Product 1" class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                <span>{{ $order->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $order->price }}</td>
                                        <td>
                                            <div class="input-group input-group-sm" style="width: 120px;">
                                                <button class="btn btn-outline-secondary" type="button" onclick="changeQuantity(1, -1)">-</button>
                                                <input type="number" id="qty-1" class="form-control text-center" value="1" min="1" readonly>
                                                <button class="btn btn-outline-secondary" type="button" onclick="changeQuantity(1, 1)">+</button>
                                            </div>
                                        </td>
                                        <td id="subtotal-1">{{ $order->price }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <nav>
                            <ul class="pagination justify-content-center" id="pagination"></ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    function changeQuantity(id, change) {
        const qtyInput = document.getElementById(`qty-${id}`);
        let qty = parseInt(qtyInput.value) + change;
        if (qty < 1) qty = 1;
        qtyInput.value = qty;
        updateSubtotal(id);
    }

    function updateSubtotal(id) {
        const qty = parseInt(document.getElementById(`qty-${id}`).value);
        const priceText = document.querySelector(`tr[data-product-id="${id}"] td:nth-child(2)`).textContent.replace(/[^0-9]/g, '');
        const price = parseInt(priceText);
        const subtotal = qty * price;
        document.getElementById(`subtotal-${id}`).textContent = `PKR ${subtotal.toLocaleString()}`;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.getElementById('cart-items');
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
            const searchValue = searchInput.value.toLowerCase().replace(/,/g, '');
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
