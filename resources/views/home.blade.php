@extends('layouts.main')

@push('title')
    <title>Home Page</title>
@endpush

@section('content')
<!-- Alert Messages -->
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

<style>
/* === FIXED SLIDER CONTAINER === */
.fixed-carousel-wrapper {
    position: relative;
    width: 100%;
    height: 75vh;
    overflow: hidden;
    background: radial-gradient(circle at center, #0f2027, #203a43, #2c5364);
    display: flex;
    align-items: center;
    justify-content: center;
}

.carousel,
.carousel-inner,
.carousel-item,
.carousel-item img {
    height: 100% !important;
    width: 100% !important;
}

/* === SLIDE IMAGE === */
.carousel-img {
    height: 100%;
    width: 100%;
    object-fit: cover;
    display: block;
    transition: transform 6s ease;
}

.carousel-item.active .carousel-img {
    transform: scale(1.1);
}

/* === GRADIENT OVERLAY === */
.carousel-item::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0.3) 10%, rgba(0, 0, 0, 0.7) 100%);
    z-index: 2;
}

/* === CAPTION WITH GLASS EFFECT === */
.carousel-caption {
    position: absolute;
    bottom: 15%;
    left: 50%;
    transform: translateX(-50%);
    z-index: 3;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-radius: 12px;
    padding: 1.25rem 2.5rem;
    color: #fff;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
    animation: fadeUp 1.2s ease;
    max-width: 90%;
    text-align: center;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translate(-50%, 30px);
    }

    to {
        opacity: 1;
        transform: translate(-50%, 0);
    }
}

/* === ARROW BUTTONS === */
.carousel-control-prev,
.carousel-control-next {
    width: 60px;
    height: 60px;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px);
    transition: all 0.3s ease;
    z-index: 10;
    opacity: 0.8;
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    background: rgba(255, 255, 255, 0.35);
    opacity: 1;
}

.carousel-control-prev {
    left: 30px;
}

.carousel-control-next {
    right: 30px;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    filter: invert(1);
    width: 28px;
    height: 28px;
}

/* === INDICATORS === */
.carousel-indicators {
    bottom: 25px;
    margin: 0;
}

.carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    border: none;
    margin: 0 6px;
    transition: all 0.3s ease;
}

.carousel-indicators .active {
    background: #fff;
    transform: scale(1.4);
}

/* === SECTION SPACING === */
.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 0;
}

.view-all-btn {
    font-size: 1.1rem;
    font-weight: 600;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    color: #fff;
    text-decoration: none;
    transition: background 0.3s ease;
}

.view-all-btn:hover {
    filter: brightness(1.1);
}

/* === PRODUCT CARD === */
.product-card .card-img-top {
    height: 220px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .card-img-top {
    transform: scale(1.05);
}

.product-card .card-body {
    padding: 1.25rem;
}

.product-card .btn-primary {
    border-radius: 0.375rem;
    font-weight: 500;
}

/* === RESPONSIVE === */
@media (max-width: 992px) {
    .fixed-carousel-wrapper {
        height: 60vh;
    }

    .carousel-caption {
        bottom: 12%;
        padding: 1rem 2rem;
    }

    .carousel-caption h5 {
        font-size: 1.8rem;
    }

    .carousel-caption p {
        font-size: 1rem;
    }
}

@media (max-width: 768px) {
    .fixed-carousel-wrapper {
        height: 55vh;
    }

    .carousel-caption {
        bottom: 10%;
        padding: 0.75rem 1.5rem;
        max-width: 95%;
    }

    .carousel-caption h5 {
        font-size: 1.5rem;
    }

    .carousel-caption p {
        font-size: 0.9rem;
    }

    .carousel-control-prev {
        left: 15px;
    }

    .carousel-control-next {
        right: 15px;
    }

    .section-title {
        font-size: 1.75rem;
    }

    .view-all-btn {
        font-size: 1rem;
        padding: 0.4rem 0.8rem;
    }
}

@media (max-width: 576px) {
    .fixed-carousel-wrapper {
        height: 50vh;
    }

    .carousel-caption h5 {
        font-size: 1.3rem;
    }

    .carousel-caption p {
        font-size: 0.85rem;
        margin-bottom: 0;
    }
}
</style>

<!-- FIXED SIZE SLIDER -->
<div class="fixed-carousel-wrapper">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <!-- Indicators -->
        <div class="carousel-indicators">
            @forelse($banner as $index => $item)
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $index }}"
                class="{{ $index == 0 ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
            @empty
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-label="Slide 1"></button>
            @endforelse
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            @forelse($banner as $index => $banner)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/' . $banner->b_image) }}" class="d-block carousel-img"
                    alt="{{ $banner->b_alt ?? 'Banner Image' }}">
                <div class="carousel-caption">
                    <h5 class="display-5 fw-bold mb-2">{{ $banner->b_title ?? 'Special Deal' }}</h5>
                    <p class="lead mb-0">{{ $banner->b_description ?? 'Exclusive offers available now!' }}</p>
                </div>
            </div>
            @empty
            <div class="carousel-item active">
                <img src="{{ asset('images/default-banner.jpg') }}" class="d-block carousel-img" alt="Default Banner">
                <div class="carousel-caption">
                    <h5 class="display-5 fw-bold mb-2">Welcome!</h5>
                    <p class="lead mb-0">Add banners in admin panel.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<!-- MAIN CONTENT SECTIONS -->
<div class="container py-5">
 
    <!-- Top Deals Section -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Top Deals</h2>
            <a href="{{ url('category/appliances') }}" class="view-all-btn"
                style="background: linear-gradient(90deg, #ff8a00, #e52e71);"
                onmouseover="this.style.background='linear-gradient(90deg, #e52e71, #ff8a00)'"
                onmouseout="this.style.background='linear-gradient(90deg, #ff8a00, #e52e71)'">
                View All
            </a>
        </div>

        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($products as $product)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 product-card">
                    <a href="{{ route('product_detail', [
                            'category' => $product->category->c_name ?? 'uncategorized',
                            'sub_category' => $product->subcategory ? $product->subcategory->c_name : 'all',
                            'product_detail' => $product->p_name
                        ]) }}" class="d-block overflow-hidden rounded-top">
                        <img src="{{ asset('storage/' . $product->p_image) }}" class="card-img-top"
                            alt="{{ $product->p_name }}">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title mb-2">
                            <a href="{{ route('product_detail', [
                            'category' => $product->category->c_name ?? 'uncategorized',
                            'sub_category' => $product->subcategory ? $product->subcategory->c_name : 'all',
                            'product_detail' => $product->p_name
                        ]) }}" class="text-decoration-none text-dark fw-semibold">
                                {{ Str::limit($product->p_name) }}
                            </a>
                        </h6>
                        <p class="mb-1 text-danger fw-bold fs-5">
                            PKR {{ number_format($product->p_price) }}
                            
                        </p>
                        <button class="btn btn-primary mt-auto">Add to Cart</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>















<!-- Best of Electronics Section -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Best of Electronics</h2>
        <a href="#" class="view-all-btn text-white px-3 py-2 rounded-2"
           style="background: linear-gradient(90deg, #0072ff, #00c6ff); transition: 0.3s;"
           onmouseover="this.style.background='linear-gradient(90deg, #00c6ff, #0072ff)'"
           onmouseout="this.style.background='linear-gradient(90deg, #0072ff, #00c6ff)'">
            View All
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse($electronics as $category)
            @foreach($category->products as $product)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 product-card">
                       <a href="{{ route('product_detail', [
    'category' => $product->category->c_name ?? 'uncategorized',
    'sub_category' => $product->subcategory->c_name ?? 'all',
    'product_detail' => $product->p_name
]) }}" class="text-decoration-none">
    <img src="{{ asset('storage/' . ($product->p_image ?? 'images/placeholder.png')) }}"
         class="card-img-top"
         alt="{{ $product->p_name }}"
         style="height: 220px; object-fit: contain; background-color: #f9f9f9; padding: 1rem;">
</a>


                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-2 text-dark">
                                {{ Str::limit($product->p_name, 35) }}
                            </h6>

                            <p class="mb-1 text-danger fw-bold fs-6">
                                PKR {{ number_format($product->p_price) }}
                            </p>

                            <div class="mt-auto">
                                <button class="btn btn-sm btn-primary w-100">
                                    <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @empty
            <div class="col-12 text-center py-4">
                <p class="text-muted">No electronics products available at the moment.</p>
            </div>
        @endforelse
    </div>
</section>





<!-- Recently Viewed Products Section -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Recently Viewed</h2>
        <button class="view-all-btn border-0 text-white px-3 py-2 rounded"
            style="background: linear-gradient(90deg, #8360c3, #2ebf91); cursor: default;"
            onmouseover="this.style.background='linear-gradient(90deg, #2ebf91, #8360c3)'"
            onmouseout="this.style.background='linear-gradient(90deg, #8360c3, #2ebf91)'">
            View All
        </button>
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach($recent as $rec)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 product-card">
                    <div class="d-block overflow-hidden rounded-top">

                        <!-- Product Link with Image -->
                        <a href="{{ route('product_detail', [
                            'category' => $rec->category->c_name ?? 'uncategorized',
                            'sub_category' => $rec->subcategory->c_name ?? 'all',
                            'product_detail' => $rec->p_name
                        ]) }}" class="text-decoration-none">
                            <img src="{{ asset('storage/' . ($rec->p_image ?? 'images/placeholder.png')) }}"
                                 class="card-img-top"
                                 alt="{{ $rec->p_name }}"
                                 style="height: 220px; object-fit: contain; background-color: #f9f9f9; padding: 1rem;">
                        </a>

                    </div>

                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title mb-2 text-dark fw-semibold">
                            {{ $rec->p_name }}
                        </h6>
                        <p class="mb-1 text-danger fw-bold fs-5">
                            PKR {{ $rec->p_price }}
                        </p>

                        <button class="btn btn-primary mt-auto">Add to Cart</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>



</div>
@endsection
