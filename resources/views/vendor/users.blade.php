@extends('vendor.layouts.main')

@push('title')
    <title>Users List</title>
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

        .table .d-flex {
            gap: 0.5rem;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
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
            .pagination {
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            h1.mt-3 {
                font-size: 1.5rem;
            }
            .card-header h5 {
                font-size: 0.9rem;
            }
            .table th, .table td {
                font-size: 0.75rem;
                padding: 0.5rem;
            }
            .input-group .form-control, .input-group .btn {
                padding: 0.3rem 0.5rem;
                font-size: 0.75rem;
            }
            .form-select-sm {
                font-size: 0.75rem;
                padding: 0.2rem 0.4rem;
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
            .table th:nth-child(4), .table td:nth-child(4) {
                display: none; /* Hide Address on very small screens */
            }
            .table th:nth-child(1), .table td:nth-child(1) {
                width: 15%;
            }
            .table th:nth-child(2), .table td:nth-child(2) {
                width: 25%;
            }
            .table th:nth-child(3), .table td:nth-child(3) {
                width: 30%;
            }
            .table th:nth-child(5), .table td:nth-child(5) {
                width: 30%;
            }
            .table td:nth-child(2) {
                font-size: 0.7rem;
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
            <i class="bi bi-person-lines-fill me-2"></i>Users List
        </h1>

        <!-- Users Table -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-10 col-sm-12">
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <h3 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Users</h3>
                        <div class="d-flex align-items-center mt-3 mt-md-0 gap-3">
                            <div class="input-group w-auto">
                                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search by Customer Name or Email...">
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
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="users-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Customer Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="users-items">
                                    <tr data-user-id="1">
                                        <td>1</td>
                                        <td>Syed Ammar</td>
                                        <td>syedammar496539@gmail.com</td>
                                        <td>House #12, Street 5, Pattoki, Lahore, Pakistan</td>
                                        <td class="d-flex gap-1 flex-wrap">
                                        <a href="{{ url('vendor/order-detail') }}" class="btn btn-info btn-sm">View</a>
   
                                        <button class="btn btn-danger btn-sm" onclick="deleteUser(1)">Delete</button>
                                        </td>
                                    </tr>
                                    <tr data-user-id="2">
                                        <td>2</td>
                                        <td>Ali Khan</td>
                                        <td>alikhan@example.com</td>
                                        <td>Flat #3, Block A, Karachi, Pakistan</td>
                                        <td class="d-flex gap-1 flex-wrap">
                                        <a href="{{ url('vendor/order-detail') }}" class="btn btn-info btn-sm">View</a>
   
                                        <button class="btn btn-danger btn-sm" onclick="deleteUser(2)">Delete</button>
                                        </td>
                                    </tr>
                                    <tr data-user-id="3">
                                        <td>3</td>
                                        <td>Fatima Zahra</td>
                                        <td>fatima.zahra@example.com</td>
                                        <td>House #45, Sector 7, Islamabad, Pakistan</td>
                                        <td class="d-flex gap-1 flex-wrap">
                                          <a href="{{ url('vendor/order-detail') }}" class="btn btn-info btn-sm">View</a>
                                          <button class="btn btn-danger btn-sm" onclick="deleteUser(3)">Delete</button>
                                        </td>
                                    </tr>
                                    <tr data-user-id="4">
                                        <td>4</td>
                                        <td>Ahmed Raza</td>
                                        <td>ahmed.raza@example.com</td>
                                        <td>Street #8, Model Town, Lahore, Pakistan</td>
                                        <td class="d-flex gap-1 flex-wrap">
                                        <a href="{{ url('vendor/order-detail') }}" class="btn btn-info btn-sm">View</a>
   
                                        <button class="btn btn-danger btn-sm" onclick="deleteUser(4)">Delete</button>
                                        </td>
                                    </tr>
                                    <tr data-user-id="5">
                                        <td>5</td>
                                        <td>Sana Malik</td>
                                        <td>sana.malik@example.com</td>
                                        <td>Apartment #10, Gulberg, Karachi, Pakistan</td>
                                        <td class="d-flex gap-1 flex-wrap">
                                   <a href="{{ url('vendor/order-detail') }}" class="btn btn-info btn-sm">View</a>
      <button class="btn btn-danger btn-sm" onclick="deleteUser(5)">Delete</button>
                                        </td>
                                    </tr>
                                    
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
</div>

<script>
function viewUser(id) {
    alert(`Viewing user #${id}`);
    // Add logic to view user details (e.g., redirect to a user details page)
}

function editUser(id) {
    alert(`Editing user #${id}`);
    // Add logic to edit user (e.g., redirect to an edit form)
}

function deleteUser(id) {
    if (confirm(`Are you sure you want to delete user #${id}?`)) {
        const row = document.querySelector(`tr[data-user-id="${id}"]`);
        row.remove();
        alert(`User #${id} deleted`);
        updateTable(); // Update table after deletion
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.getElementById('users-items');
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
            const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            return name.includes(searchValue) || email.includes(searchValue);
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