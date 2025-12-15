

@extends('admin.layouts.main')

@push('title')
<title>Dashboard - Admin</title>
@endpush

@php
$orderCount = App\Models\Order::count();
$orders = App\Models\Order::with('billing','items.product.category')->get();
$vendorCount = App\Models\Vendor::count();
$userCount = App\Models\User::count();

$allOrders = App\Models\Order::with('billing','items.product.category')->get();
$totalCommission = 0;
foreach ($allOrders as $order) {
  foreach ($order->items as $item) {
       $totalCommission += ($item->total * 10) / 100;
    }
}
@endphp

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #6366f1;
        --primary-hover: #4f46e5;
        --success: #10b981;
        --warning: #f59e0b;
        --info: #0ea5e9;
        --dark: #1e293b;
        --gray: #64748b;
        --light: #f8fafc;
        --border: #e2e8f0;
        --shadow-sm: 0 4px 12px rgba(0,0,0,0.06);
        --shadow: 0 10px 30px rgba(0,0,0,0.1);
        --shadow-lg: 0 20px 50px rgba(0,0,0,0.12);
        --radius: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        color: #334155;
    }

    h1 {
        font-weight: 800;
        font-size: 2.5rem;
        color: var(--dark);
        letter-spacing: -0.5px;
    }

    /* === STAT CARDS === */
    .card {
        border: none !important;
        border-radius: var(--radius);
        overflow: hidden;
        transition: var(--transition);
        box-shadow: var(--shadow);
        position: relative;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--card-color1, #6366f1), var(--card-color2, #818cf8));
    }

    .bg-primary::before   { --card-color1:#6366f1; --card-color2:#818cf8; }
    .bg-success::before   { --card-color1:#10b981; --card-color2:#34d399; }
    .bg-warning::before   { --card-color1:#f59e0b; --card-color2:#fbbf24; }
    .bg-info::before      { --card-color1:#0ea5e9; --card-color2:#22d3ee; }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }

    .card h5 {
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }

    .card h2 {
        font-size: 2.8rem;
        font-weight: 800;
        margin: 0;
    }

    /* === RECENT ORDERS SECTION === */
    .card-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-hover));
        color: white;
        padding: 1.5rem 2rem;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .card-header select {
        background: rgba(255,255,255,0.2);
        border: none;
        color: white;
        border-radius: 8px;
        padding: 0.4rem 1rem;
    }

    .card-header select:focus {
        outline: none;
        background: rgba(255,255,255,0.3);
    }

    /* === SEARCH BAR === */
    .input-group {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
    }

    #searchInput {
        border: none;
        padding: 0.9rem 1.2rem;
        font-size: 1rem;
    }

    #searchInput:focus { box-shadow: none; }

    #searchButton {
        background: var(--primary);
        color: white;
        border: none;
        padding: 0 1.8rem;
        font-weight: 600;
    }

    #searchButton:hover {
        background: var(--primary-hover);
    }

    /* === TABLE === */
    .table thead th {
        background: #f8fafc;
        color: var(--dark);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        border: none;
        border-bottom: 2px solid var(--border);
    }

    .table tbody td {
        vertical-align: middle;
        font-weight: 500;
        color: #475569;
        padding: 1rem;
    }

    .table tbody tr:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }

    /* === BADGES === */
    .badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
    }

    /* === BUTTONS === */
    .btn-primary {
        background: var(--primary);
        border: none;
        border-radius: 12px;
        padding: 0.6rem 1.4rem;
        font-weight: 600;
        font-size: 0.9rem;
        transition: var(--transition);
    }

    .btn-primary:hover {
        background: var(--primary-hover);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(99,102,241,0.3);
    }

    .btn-outline-secondary {
        border-radius: 12px;
    }

    /* View All Orders Button */
    .btn-primary[href] {
        padding: 0.8rem 2rem;
        font-size: 1rem;
    }

    /* === PAGINATION === */
    .pagination .page-link {
        border-radius: 10px;
        margin: 0 4px;
        color: var(--primary);
        border: 1px solid var(--border);
        padding: 0.6rem 1rem;
        font-weight: 600;
        transition: var(--transition);
    }

    .pagination .page-item.active .page-link {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .pagination .page-link:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .card h2 { font-size: 2.2rem; }
        h1 { font-size: 2rem; }
        .table { font-size: 0.9rem; }
    }
</style>
@endpush


@section('content')
<div id="layoutSidenav_content">
<main>
<div class="container-fluid px-4">

<h1 class="mt-4">Dashboard - Admin</h1>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white h-100 shadow text-center p-3">
            <h5>Total Orders</h5>
            <h2>{{ $orderCount }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white h-100 shadow text-center p-3">
            <h5>Total Commission</h5>
            <h2>Rs. {{ number_format($totalCommission, 2) }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark h-100 shadow text-center p-3">
            <h5>Pending Orders</h5>
            <h2>{{ $orders->where('status','pending')->count() }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white h-100 shadow text-center p-3">
            <h5>Total Vendors</h5>
            <h2>{{ $vendorCount }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white h-100 shadow text-center p-3">
            <h5>Total Users</h5>
            <h2>{{ $userCount }}</h2>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-5 mb-3">
    <h1 class="fw-bold">Recent Orders</h1>
    <a href="{{ url('vendor/orders') }}" class="btn btn-primary">View All Orders</a>
</div>

<div class="card mb-4">
<div class="card-header d-flex justify-content-between">
    <span><i class="fas fa-table me-1"></i> Order History</span>
    <select id="entriesSelect" class="form-select form-select-sm w-auto">
        <option value="2">2</option>
        <option value="5">5</option>
        <option value="8">8</option>
        <option value="10" selected>10</option>
        <option value="20">20</option>
    </select>
</div>

<div class="card-body">
<div class="input-group mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="Search...">
    <button class="btn btn-outline-secondary" id="searchButton">Search</button>
</div>

<div class="table-responsive shadow rounded-4">
<table class="table table-hover table-striped mb-0" id="orderTable">
<thead class="table-dark">
<tr>
    <th>Order ID</th>
    <th>Date</th>
    <th>Total</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody id="orderTableBody">
@foreach ($orders as $order)
<tr>
    <th>{{ $order->order_no }}</th>
    <td>{{ $order->created_at->format('F j, Y') }}</td>
    <td>Rs. {{ number_format($order->total,2) }}</td>

    @php
        $status = strtolower($order->status ?? '');
        $badge = match ($status) {
            'pending'     => 'badge bg-warning text-dark',
            'processing'  => 'badge bg-info text-white',
            'shipped'     => 'badge bg-primary text-white',
            'delivered'   => 'badge bg-success text-white',
            'cancelled'   => 'badge bg-danger text-white',
            'returned'    => 'badge bg-secondary text-white',
            default       => 'badge bg-dark text-white',
        };
    @endphp
    <td><span class="{{ $badge }}">{{ ucfirst($status ?: 'Unknown') }}</span></td>

    <td class="d-flex justify-content-center">
        <a href="{{ url('admin/order-detail', $order->order_id) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-eye me-1"></i> View Details
        </a>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

<nav>
<ul class="pagination justify-content-center" id="pagination"></ul>
</nav>
</div>
</div>

</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
const tableBody = document.getElementById('orderTableBody');
const rows = [...tableBody.querySelectorAll('tr')];
const entriesSelect = document.getElementById('entriesSelect');
const searchInput = document.getElementById('searchInput');
const searchButton = document.getElementById('searchButton');
const pagination = document.getElementById('pagination');
let currentPage = 1;
let entriesPerPage = parseInt(entriesSelect.value);
let filteredRows = [...rows];
updateTable();
entriesSelect.addEventListener('change', () => {
    entriesPerPage = parseInt(entriesSelect.value);
    currentPage = 1;
    updateTable();
});
searchButton.addEventListener('click', search);
searchInput.addEventListener('keyup', e => e.key === 'Enter' && search());
function search() {
    let val = searchInput.value.toLowerCase().replace(/,/g,'');
    filteredRows = rows.filter(r => r.textContent.toLowerCase().replace(/,/g,'').includes(val));
    currentPage = 1;
    updateTable();
}
function updateTable() {
    rows.forEach(r => r.style.display = 'none');
    let start = (currentPage - 1) * entriesPerPage;
    let end = start + entriesPerPage;
    filteredRows.slice(start, end).forEach(r => r.style.display = '');
    updatePagination();
}
function updatePagination() {
    const totalPages = Math.ceil(filteredRows.length / entriesPerPage);
    pagination.innerHTML = '';
    if (totalPages === 0) return;
    addPage("Previous", currentPage - 1, currentPage === 1);
    for (let i = 1; i <= totalPages; i++) addPage(i, i, i === currentPage);
    addPage("Next", currentPage + 1, currentPage === totalPages);
}
function addPage(text, page, disabled) {
    const li = document.createElement('li');
    li.className = `page-item ${disabled ? 'disabled' : ''}`;
    li.innerHTML = `<a class="page-link" href="#" data-page="${page}">${text}</a>`;
    li.querySelector('a').onclick = e => { e.preventDefault(); if(!disabled){ currentPage = page; updateTable(); } };
    pagination.appendChild(li);
}
});
</script>
@endsection
