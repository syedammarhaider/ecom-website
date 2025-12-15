@extends('layouts.main')

@push('title')
<title>Cart List</title>
@endpush

@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-cart-fill me-2"></i>My Cart
        </h2>
        <p class="text-muted">Review your selected items and proceed to checkout</p>
    </div>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body">
            <!-- Cart Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center" id="cart-table">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Subtotal</th>
                            <th scope="col">Remove</th>
                        </tr>
                    </thead>
                    <tbody id="cart-body">
                        <!-- Cart items injected by JS -->
                    </tbody>
                </table>
            </div>

            <!-- Empty Cart Message -->
            <div id="empty-cart-message" class="text-center my-5" style="display: none;">
                <p class="fs-4 text-muted">Your cart is currently empty</p>
                <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg mt-2">
                    <i class="bi bi-arrow-left-circle me-2"></i> Continue Shopping
                </a>
            </div>

            <!-- Price Summary Right Aligned -->
            <div class="d-flex justify-content-end mt-4">
                <div id="price-summary" class="card shadow-sm border-0 rounded-4 bg-light p-4" style="width:50%; display:none;">
                    <h5 class="mb-3 fw-bold text-primary">Price Summary</h5>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span id="subtotal">PKR 0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>GST (15%)</span>
                            <span id="gst">PKR 0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Delivery Charges</span>
                            <span id="delivery" class="text-success fw-bold">Free</span>
                        </li>
                    </ul>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center fs-5 fw-bold">
                        <span>Total</span>
                        <span id="total" class="text-success">PKR 0</span>
                    </div>
                    <div class="d-grid mt-4">
                        <a href="{{ url('checkout/product') }}" class="btn btn-success btn-lg fw-bold mb-2">
                            <i class="bi bi-box-arrow-right me-2"></i> Proceed to Checkout
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-lg fw-bold" style="background-color:#ff6f61; color:white; border:none;">
                            <i class="bi bi-arrow-left-circle me-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const loadCart = () => {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    document.getElementById('cart-table').style.display = cart.length ? 'table' : 'none';
    document.getElementById('price-summary').style.display = cart.length ? 'block' : 'none';
    document.getElementById('empty-cart-message').style.display = cart.length ? 'none' : 'block';

    let subtotal = 0;
    document.getElementById('cart-body').innerHTML = cart.map((item, i) => {
        let s = item.product_price * item.quantity;
        subtotal += s;
        return `<tr class="align-middle">
            <td><div class="d-flex align-items-center gap-3">
                <img src="${item.image_url}" alt="${item.product_name}" style="width:70px;height:70px;object-fit:cover" class="rounded-3 shadow-sm">
                <span class="fw-semibold">${item.product_name}</span>
            </div></td>
            <td class="fw-bold text-primary">PKR ${item.product_price.toLocaleString()}</td>
            <td>${item.quantity}</td>
            <td class="fw-semibold text-success">PKR ${s.toLocaleString()}</td>
            <td><button class="btn btn-danger btn-sm shadow-sm" onclick="removeFromCart(${i})"><i class="bi bi-trash-fill"></i></button></td>
        </tr>`;
    }).join('');

    let gst = subtotal * 0.15,
        total = subtotal + gst;

    document.getElementById('subtotal').innerText = `PKR ${subtotal.toLocaleString()}`;
    document.getElementById('gst').innerText = `PKR ${gst.toLocaleString()}`;
    document.getElementById('delivery').innerText = 'Free';
    document.getElementById('total').innerText = `PKR ${total.toLocaleString()}`;
};

const removeFromCart = i => {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(i, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
};

window.addEventListener('DOMContentLoaded', loadCart);
</script>
@endsection
