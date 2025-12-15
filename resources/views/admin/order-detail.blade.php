@extends('admin.layouts.main')

@push('title')
    <title>Order Details</title>
@endpush

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* Base styles for all screens */
        body {
            font-size: 16px;
            line-height: 1.5;
        }

        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .card {
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .progress-steps .btn {
            width: 2.5rem;
            height: 2.5rem;
            font-size: 1rem;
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

        .table .d-flex {
            gap: 0.5rem;
        }

        .badge-status {
            font-size: 0.85rem;
            padding: 0.4em 0.8em;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .progress-steps .btn {
                width: 2rem;
                height: 2rem;
                font-size: 0.9rem;
            }
            .step-label {
                font-size: 0.75rem;
            }
            .card-header h5 {
                font-size: 1.2rem;
            }
            .table th, .table td {
                font-size: 0.9rem;
            }
            .input-group, .form-select-sm {
                font-size: 0.9rem;
            }
            .btn-sm {
                padding: 0.35rem 0.6rem;
            }
        }

        @media (max-width: 768px) {
            .progress-steps .btn {
                width: 1.75rem;
                height: 1.75rem;
                font-size: 0.8rem;
            }
            .progress-steps .step-label {
                font-size: 0.65rem;
            }
            .card-header h5 {
                font-size: 1rem;
            }
            .table th, .table td {
                font-size: 0.85rem;
            }
            .input-group, .form-select-sm {
                font-size: 0.85rem;
            }
            .input-group .form-control, .input-group .btn {
                padding: 0.4rem 0.6rem;
            }
            .form-select-sm {
                padding: 0.3rem 0.5rem;
            }
            .card-header .d-flex {
                flex-direction: column;
                gap: 0.5rem;
            }
            .btn-sm {
                font-size: 0.75rem;
                padding: 0.3rem 0.5rem;
            }
            .table-responsive {
                font-size: 0.8rem;
            }
            .table img {
                width: 50px;
                height: 50px;
            }
            .table td:nth-child(1) span {
                font-size: 0.8rem;
            }
            .pagination {
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            h1.mt-3 {
                font-size: 1.5rem;
            }
            h1 small {
                font-size: 0.75rem;
            }
            .card-header h5 {
                font-size: 0.9rem;
            }
            .progress-steps .btn {
                width: 1.5rem;
                height: 1.5rem;
                font-size: 0.7rem;
            }
            .step-label {
                font-size: 0.6rem;
            }
            .table th, .table td {
                font-size: 0.75rem;
                padding: 0.5rem;
            }
            .table img {
                width: 40px;
                height: 40px;
            }
            .input-group .form-control, .input-group .btn {
                padding: 0.3rem 0.5rem;
                font-size: 0.75rem;
            }
            .form-select-sm {
                font-size: 0.75rem;
                padding: 0.2rem 0.4rem;
            }
            .alert {
                font-size: 0.8rem;
                padding: 0.75rem;
            }
            .alert .fs-4 {
                font-size: 1.25rem !important;
            }
            .progress {
                top: 24px;
                left: 5%;
                width: 90%;
            }
            .btn-sm {
                font-size: 0.7rem;
                padding: 0.25rem 0.4rem;
            }
            .pagination .page-link {
                padding: 0.3rem 0.5rem;
                font-size: 0.75rem;
            }
        }

        @media (max-width: 400px) {
            .table th:nth-child(3), .table td:nth-child(3),
            .table th:nth-child(4), .table td:nth-child(4) {
                display: none;
            }
            .table th:nth-child(1), .table td:nth-child(1) {
                width: 40%;
            }
            .table th:nth-child(5), .table td:nth-child(5) {
                width: 30%;
            }
            .table th:nth-child(6), .table td:nth-child(6) {
                width: 30%;
            }
            .table td:nth-child(1) span {
                font-size: 0.7rem;
            }
            .table img {
                width: 35px;
                height: 35px;
            }
            .progress-steps .step-label {
                font-size: 0.55rem;
            }
            .card-body {
                padding: 0.75rem;
            }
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

        <!-- Customer & Order Summary -->
        <div class="row g-4 mb-5">
            <!-- Customer Information -->
            <div class="col-lg-6 col-md-12">
                <div class="card border-start border-primary border-4 shadow-sm bg-white h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="bi bi-person-badge text-primary fs-5"></i>
                            </div>
                            <h5 class="mb-0 text-dark fw-semibold">Customer Information</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="d-flex align-items-start mb-4">
                            <i class="bi bi-person-fill text-primary mt-1 me-3 fs-5"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Customer Name</small>
                                <p class="mb-0 fw-medium text-dark">{{ $order->billing->full_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <i class="bi bi-envelope-fill text-primary mt-1 me-3 fs-5"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Email Address</small>
                                <p class="mb-0 fw-medium text-dark">{{ $order->billing->email ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <i class="bi bi-telephone-fill text-primary mt-1 me-3 fs-5"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Phone Number</small>
                                <p class="mb-0 fw-medium text-dark">{{ $order->user->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <i class="bi bi-geo-alt-fill text-primary mt-1 me-3 fs-5"></i>
                            <div>
                                <small class="text-muted d-block mb-1">Shipping Address</small>
                                <p class="mb-0 fw-medium text-dark">{{ $order->billing->address ?? 'N/A' }}</p>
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
                                <span class="text-muted">Order ID</span>
                            </div>
                            <span class="fw-bold text-dark">{{ $order->order_no }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-credit-card text-secondary me-2"></i>
                                <span class="text-muted">Payment Method</span>
                            </div>
                            <span class="badge bg-info-subtle text-info fw-medium px-3 py-2 rounded-pill">
                                <i class="bi bi-cash-coin me-1"></i>{{ $order->payment_mode }}
                            </span>
                        </div>

                        @php
                            $statusClass = match($order->status) {
                                'Pending'    => 'bg-warning text-dark',
                                'Processing' => 'bg-info text-dark',
                                'Shipped'    => 'bg-primary',
                                'Delivered'  => 'bg-success',
                                'Cancelled'  => 'bg-danger',
                                default      => 'bg-secondary',
                            };
                        @endphp

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-wallet2 text-secondary me-2"></i>
                                <span class="text-muted">Payment Status</span>
                            </div>
                            <span class="badge {{ $statusClass }} fw-medium px-3 py-2 rounded-pill">
                                {{ $order->status }}
                            </span>
                        </div>

                        <hr class="my-4 border-secondary-subtle">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-medium text-dark">Rs. {{ number_format($order->total, 2) }}</span>
                        </div>
                      
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Shipping Fee</span>
                            <span class="text-success fw-medium">Free</span>
                        </div>
                        <hr class="my-3 border-secondary-subtle">
                        <div class="d-flex justify-content-between align-items-center bg-light-subtle p-3 rounded-3">
                            <span class="fw-bold text-dark">Total Amount</span>
                            <span class="fw-bold fs-4 text-success">Rs. {{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic 5-Step Order Progress -->
        <div class="row mb-5 justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="p-4 position-relative">
                    <!-- Progress Line -->
                    <div class="progress" style="height: 4px; position: absolute; top: 28px; left: 8%; width: 84%;">
                        @php
                            $progressWidth = match($order->status) {
                                'Pending'    => '0%',
                                'Processing' => '25%',
                                'Shipped'    => '50%',
                                'Out for Delivery' => '75%',
                                'Delivered'  => '100%',
                                'Cancelled'  => '0%',
                                default      => '0%',
                            };
                            
                            $progressColor = match($order->status) {
                                'Pending'    => 'bg-warning',
                                'Processing' => 'bg-info',
                                'Shipped'    => 'bg-primary',
                                'Out for Delivery' => 'bg-warning',
                                'Delivered'  => 'bg-success',
                                'Cancelled'  => 'bg-danger',
                                default      => 'bg-secondary',
                            };
                        @endphp
                        <div class="progress-bar {{ $progressColor }}" style="width: {{ $progressWidth }};"></div>
                    </div>
                    
                    <!-- Step Circles -->
                    <div class="d-flex justify-content-between text-center position-relative progress-steps" style="z-index: 2;">
                        @php
                            $steps = [
                                [
                                    'icon' => 'bi-cart-check-fill',
                                    'label' => 'Ordered',
                                    'status' => 'Pending'
                                ],
                                [
                                    'icon' => 'bi-gear-fill',
                                    'label' => 'Processing',
                                    'status' => 'Processing'
                                ],
                                [
                                    'icon' => 'bi-truck',
                                    'label' => 'Shipped',
                                    'status' => 'Shipped'
                                ],
                                [
                                    'icon' => 'bi-bicycle',
                                    'label' => 'Out for Delivery',
                                    'status' => 'Out for Delivery'
                                ],
                                [
                                    'icon' => 'bi-check-lg',
                                    'label' => 'Delivered',
                                    'status' => 'Delivered'
                                ]
                            ];
                            
                            $currentStatusIndex = array_search($order->status, array_column($steps, 'status'));
                            $currentStatusIndex = $currentStatusIndex !== false ? $currentStatusIndex : -1;
                        @endphp
                        
                        @foreach($steps as $index => $step)
                            @php
                                $isCompleted = $index <= $currentStatusIndex;
                                $isCurrent = $index === $currentStatusIndex;
                                $isCancelled = $order->status === 'Cancelled';
                                
                                if ($isCancelled) {
                                    $btnClass = 'btn-danger';
                                } elseif ($isCompleted) {
                                    $btnClass = 'btn-success';
                                } elseif ($isCurrent) {
                                    $btnClass = match($order->status) {
                                        'Pending' => 'btn-warning',
                                        'Processing' => 'btn-info',
                                        'Shipped' => 'btn-primary',
                                        'Out for Delivery' => 'btn-warning',
                                        'Delivered' => 'btn-success',
                                        default => 'btn-secondary'
                                    };
                                } else {
                                    $btnClass = 'btn-secondary';
                                }
                            @endphp
                            <div>
                                <button class="btn btn-sm {{ $btnClass }} rounded-pill">
                                    <i class="bi {{ $step['icon'] }}"></i>
                                </button>
                                <div class="step-label fw-medium">{{ $step['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Status Alert -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 col-md-10 col-sm-12">
                @php
                    $alertConfig = match($order->status) {
                        'Pending' => [
                            'class' => 'alert-warning border-warning bg-warning bg-opacity-10',
                            'icon' => 'bi-clock-fill text-warning',
                            'title' => 'Your order is pending confirmation.',
                            'message' => 'We are reviewing your order details.'
                        ],
                        'Processing' => [
                            'class' => 'alert-info border-info bg-info bg-opacity-10',
                            'icon' => 'bi-gear-fill text-info',
                            'title' => 'Your order is being processed.',
                            'message' => 'Preparing your items for shipment.'
                        ],
                        'Shipped' => [
                            'class' => 'alert-primary border-primary bg-primary bg-opacity-10',
                            'icon' => 'bi-truck text-primary',
                            'title' => 'Your order has been shipped.',
                            'message' => 'Expected delivery: <span class="text-primary fw-semibold">2-3 business days</span>'
                        ],
                        'Out for Delivery' => [
                            'class' => 'alert-warning border-warning bg-warning bg-opacity-10',
                            'icon' => 'bi-bicycle text-warning',
                            'title' => 'Your order is out for delivery.',
                            'message' => 'Expected delivery: <span class="text-primary fw-semibold">Today</span>'
                        ],
                        'Delivered' => [
                            'class' => 'alert-success border-success bg-success bg-opacity-10',
                            'icon' => 'bi-check-circle-fill text-success',
                            'title' => 'Your order has been delivered.',
                            'message' => 'Thank you for shopping with us!'
                        ],
                        'Cancelled' => [
                            'class' => 'alert-danger border-danger bg-danger bg-opacity-10',
                            'icon' => 'bi-x-circle-fill text-danger',
                            'title' => 'Your order has been cancelled.',
                            'message' => 'Please contact support for any questions.'
                        ],
                        default => [
                            'class' => 'alert-secondary border-secondary bg-secondary bg-opacity-10',
                            'icon' => 'bi-info-circle-fill text-secondary',
                            'title' => 'Order status update.',
                            'message' => 'We are processing your order.'
                        ]
                    };
                @endphp
                <div class="alert {{ $alertConfig['class'] }} border-0 rounded-3 d-flex align-items-center px-4 py-3 shadow-sm" role="alert">
                    <i class="bi {{ $alertConfig['icon'] }} me-3 fs-4"></i>
                    <div>
                        <span class="fw-medium text-dark">{{ $alertConfig['title'] }}</span><br>
                        <small class="text-muted">{!! $alertConfig['message'] !!}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items Table -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-10 col-sm-12">
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <h3 class="mb-0"><i class="bi bi-cart4 me-2"></i>Order Items</h3>
                        <div class="d-flex align-items-center mt-3 mt-md-0 gap-3">
                            <div class="input-group w-auto">
                                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search by Product Name...">
                                <button class="btn btn-outline-secondary btn-sm" type="button" id="searchButton">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                            <div class="d-flex align-items-center">
                                <label for="entriesSelect" class="form-label mb-0 me-2">Show:</label>
                                <select id="entriesSelect" class="form-select form-select-sm w-auto">
                                    <option value="2">2</option>
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="20">20</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <nav>
                        <ul class="pagination justify-content-center" id="pagination"></ul>
                    </nav>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="cart-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody id="cart-items">
                                    @foreach ($order->items as $item)
                                    <tr data-product-id="1">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($item->image) }}"
                                                     alt="Product 1"
                                                     class="img-thumbnail me-3"
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                                <span>{{ $item->name }}</span>
                                            </div>
                                        </td>

                                        <td>PKR {{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>PKR {{ number_format($item->total, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
function updateStatus(id, status) {
    const statusElement = document.getElementById(`status-${id}`);
    const row = document.querySelector(`tr[data-product-id="${id}"]`);
    statusElement.textContent = status;
    statusElement.classList.remove('bg-warning', 'bg-info', 'bg-success', 'bg-danger', 'text-dark');
    
    if (status === 'Cancelled') {
        statusElement.classList.add('bg-danger', 'text-white');
        row.classList.add('table-danger');
    } else if (status === 'Delivered') {
        statusElement.classList.add('bg-success', 'text-white');
        row.classList.add('table-success');
    } else if (status === 'Shipped') {
        statusElement.classList.add('bg-info', 'text-white');
        row.classList.add('table-info');
    } else {
        statusElement.classList.add('bg-warning', 'text-dark');
    }
    alert(`Product #${id} status updated to ${status}`);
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
        if (event.key === 'Enter') {
            performSearch();
        }
    });
    
    function performSearch() {
        const searchValue = searchInput.value.toLowerCase().trim();
        filteredRows = rows.filter(row => {
            const product = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
            const price = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const status = row.querySelector('td:nth-child(5) .badge').textContent.toLowerCase();
            return product.includes(searchValue) || price.includes(searchValue) || status.includes(searchValue);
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

    // Adjust table layout on window resize
    window.addEventListener('resize', function() {
        updateTable();
    });
});
</script>
@endsection