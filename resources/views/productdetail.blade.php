@extends('layouts.main')

@push('title')
<title>{{ $product_detail->p_name }}</title>
@endpush

@push('meta')
<meta name="description" content="{{ Str::limit(strip_tags($product_detail->p_description), 160) }}">
<meta property="og:title" content="{{ $product_detail->p_name }}">
<meta property="og:image" content="{{ asset('storage/' . $product_detail->p_image) }}">
<meta property="og:url" content="{{ request()->url() }}">
<meta property="og:type" content="product">
@endpush

@push('styles')
<style>
.product-card { transition: .3s; }
.product-card:hover { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(0,0,0,.1)!important; }
.qty-btn { width: 44px; height: 44px; }
@media (max-width: 576px) { .product-img { max-height: 300px; } }
</style>
@endpush

@section('content')
<div class="container my-5 text-center">
    <h1 class="fw-bold mb-3" style="font-size:2.5rem;">{{ $product_detail->p_name }}</h1>
    <hr class="w-25 mx-auto border-primary opacity-75">
</div>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      <!-- Product Card -->
      <div class="card border-0 shadow-lg rounded-4 overflow-hidden product-card">
        <div class="row g-0">

          <!-- Image -->
          <div class="col-md-6 bg-light d-flex align-items-center justify-content-center p-3">
            <img src="{{ asset('storage/' . $product_detail->p_image) }}" 
                 alt="{{ $product_detail->p_name }}" 
                 class="img-fluid rounded-4 product-img" 
                 style="object-fit: contain; max-height: 450px;">
          </div>

          <!-- Details -->
          <div class="col-md-6">
            <div class="card-body p-4">
              <h3 class="fw-bold text-dark">{{ $product_detail->p_name }}</h3>

              <!-- Rating -->
              <div class="mb-2 text-warning">
                @for($i=1;$i<=5;$i++)
                  <i class="bi {{ $i<=4 ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
                <small class="text-muted">(4.0 / 5 • 127 reviews)</small>
              </div>

              <!-- Price + Stock (NEW) -->
              <div class="d-flex align-items-center gap-3 mb-3">
                <h4 class="text-danger fw-bold mb-0">PKR {{ number_format($product_detail->p_price,2) }}</h4>
                <span class="badge bg-{{ $product_detail->p_stock > 0 ? 'success' : 'danger' }} fs-6">
                  {{ $product_detail->p_stock }} in stock
                </span>
              </div>

              <!-- Short Description -->
              <p class="text-muted mb-3">{{ Str::limit(strip_tags($product_detail->p_description), 150) }}</p>

              <!-- Stock (kept for redundancy) -->
              <p class="mb-2">
                <strong>Availability:</strong>
                @if($product_detail->p_stock>0)
                  <span class="text-success">In Stock ({{ $product_detail->p_stock }})</span>
                @else
                  <span class="text-danger">Out of Stock</span>
                @endif
              </p>

              <!-- Quantity -->
              <div class="d-flex align-items-center mb-3">
                <button class="btn btn-outline-secondary qty-btn" onclick="updateQty(-1)">-</button>
                <input id="quantity" class="form-control text-center mx-2" type="number" value="1" min="1" max="{{ $product_detail->p_stock }}" style="width:70px" readonly>
                <button class="btn btn-outline-secondary qty-btn" onclick="updateQty(1)">+</button>
              </div>

              <!-- Action Buttons -->
              <div class="d-flex gap-2">
                <button class="btn btn-warning text-dark fw-semibold flex-fill" 
                        onclick="add_to_cart()" 
                        {{ $product_detail->p_stock <= 0 ? 'disabled' : '' }}>
                  <i class="bi bi-cart-plus-fill me-1"></i> Add to Cart
                </button>

                <!-- Buy-Now button now respects stock -->
                <button class="btn btn-danger fw-semibold flex-fill" 
                        onclick="buyNow()" 
                        {{ $product_detail->p_stock <= 0 ? 'disabled' : '' }}>
                  <i class="bi bi-lightning-fill me-1"></i> Buy Now
                </button>

                <a href="{{ url('category/category1/1') }}" class="btn btn-secondary px-3">
                  <i class="bi bi-arrow-left"></i>
                </a>
              </div>

              <!-- Description -->
              <details class="mt-3">
                <summary class="text-primary">View full description</summary>
                <p class="mt-2 text-muted">{!! nl2br(e($product_detail->p_description)) !!}</p>
              </details>
            </div>
          </div>

        </div>
      </div>

      <!-- Related Products (unchanged) -->
      <div class="my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3>Related Products</h3>
          <a href="#" class="fw-semibold text-white px-3 py-1 rounded"
             style="background:linear-gradient(90deg,#ff8a00,#e52e71);text-decoration:none;">View All</a>
        </div>
        <div class="row row-cols-1 row-cols-md-3 g-4">
          @foreach ([
            ['img'=>'m1.jpeg','name'=>'Samsung Galaxy S21','price'=>119999,'old'=>139999,'link'=>'category/electronics/tv/detail'],
            ['img'=>'m4.jpeg','name'=>'Apple Mobile','price'=>13999,'old'=>17999],
            ['img'=>'m8.jpeg','name'=>'Samsung Galaxy S23','price'=>169999,'old'=>189999]
          ] as $p)
          <div class="col">
            <div class="card h-100">
              <a href="{{ url($p['link'] ?? '#') }}"><img src="{{ asset('images/mob/'.$p['img']) }}" class="card-img-top" style="height:220px;object-fit:cover;"></a>
              <div class="card-body d-flex flex-column">
                <h6><a href="{{ url($p['link'] ?? '#') }}" class="text-decoration-none text-dark">{{ $p['name'] }}</a></h6>
                <p class="text-danger fw-bold mb-1">PKR {{ number_format($p['price']) }}
                  <small class="text-muted text-decoration-line-through">PKR {{ number_format($p['old']) }}</small>
                </p>
                <button class="btn btn-primary mt-auto">Add to Cart</button>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Reviews (unchanged) -->
      <div class="card shadow-lg border-0 my-5">
        <div class="card-body">
          <h3 class="mb-4">Customer Reviews</h3>
          <div class="mb-4 border-bottom pb-3">
            <div class="d-flex align-items-center mb-2">
              <img src="https://via.placeholder.com/50" class="rounded-circle me-3">
              <div>
                <h5 class="mb-0">John Doe</h5>
                <small class="text-muted">Oct 1, 2025</small>
              </div>
            </div>
            <p>Great phone, camera is excellent, battery could improve!</p>
          </div>

          <div>
            <div class="d-flex align-items-center mb-2">
              <img src="https://via.placeholder.com/50" class="rounded-circle me-3">
              <div>
                <h5 class="mb-0">Jane Smith</h5>
                <small class="text-muted">Sep 28, 2025</small>
              </div>
            </div>
            <p>Display is vibrant and premium. Charging is super fast!</p>
          </div>
        </div>
      </div>

      <!-- Add Review (unchanged) -->
      <div class="card shadow-lg border-0 mb-5">
        <div class="card-body">
          <h3 class="mb-4">Add a Review</h3>
          <form>
            <input type="text" class="form-control mb-3" placeholder="Your Name" required>
            <textarea class="form-control mb-3" rows="4" placeholder="Write your review..." required></textarea>
            <button class="btn btn-primary">Submit Review</button>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
<script>
let price = {{ $product_detail->p_price }},
    stock = {{ $product_detail->p_stock }},
    name = "{{ $product_detail->p_name }}",
    image = "{{ asset('storage/'.$product_detail->p_image) }}";

function updateQty(c){
    let q = document.getElementById('quantity');
    q.value = Math.min(Math.max(+q.value + c, 1), stock);
}

function add_to_cart(){
    let qty = +document.getElementById('quantity').value;
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let i = cart.findIndex(x => x.product_name === name);

    if(i > -1){
        cart[i].quantity += qty;
        cart[i].total_price = cart[i].quantity * cart[i].product_price;
    } else {
        cart.push({product_name: name, product_price: price, quantity: qty, total_price: price*qty, image_url: image});
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    alert('Product added to cart!');
}

function buyNow(){ 
    // Add to cart first, then go to checkout
    let qty = +document.getElementById('quantity').value;
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let i = cart.findIndex(x => x.product_name === name);

    if(i > -1){
        cart[i].quantity += qty;
        cart[i].total_price = cart[i].quantity * cart[i].product_price;
    } else {
        cart.push({product_name: name, product_price: price, quantity: qty, total_price: price*qty, image_url: image});
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    window.location.href = '{{ url("checkout/product") }}';
}
</script>

@endsection