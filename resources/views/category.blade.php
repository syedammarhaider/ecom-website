@extends('layouts.main')

@push('styles')
<style>
    .hover-effect {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .card-title {
        color: #333;
        transition: color 0.2s ease-in-out;
    }
    .hover-effect:hover .card-title {
        color: #0d6efd;
    }
</style>
@endpush

@push('title')
    <title>Category Page</title>
@endpush

@section('content')

<!-- Category Heading Section -->
<div class="container my-5 text-center">
    <div class="d-flex flex-column align-items-center mb-5">
        <h1 class="fw-bold mb-0" style="font-size:2.5rem;">
            {{ $category->c_name }}
        </h1>
        <hr class="w-25 mt-3 border-primary opacity-75">
    </div>
</div>

<div class="container my-5">
    @if ($category->products->count() > 0)
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach ($category->products as $product)
                <div class="col">
                    <div class="card h-100 shadow-sm hover-effect">
                        <a href="#">
                            <img src="{{ asset('storage/' . $product->p_image) }}"
                                 class="card-img-top"
                                 alt="{{ $product->p_name }}"
                                 style="height:220px;object-fit:cover;">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">
                                <a href="#" class="text-decoration-none text-dark">{{ $product->p_name }}</a>
                            </h6>
                            <p class="mb-1 text-danger fw-bold">
                                PKR {{ number_format($product->p_price) }}
                                @if ($product->old_price)
                                    <small class="text-muted text-decoration-line-through">
                                        PKR {{ number_format($product->old_price) }}
                                    </small>
                                @endif
                            </p>
                            <p class="text-success mb-3 fw-medium">
                                Remaining Stock: {{ $product->p_stock }}
                            </p>
                            <button class="btn btn-primary mt-auto">Add to Cart</button>
                        </div>
                    </div>
                </div>
            @endforeach
            
        </div>
    @else
        <p class="alert alert-danger text-center mt-4 mb-4 pt-2">Data Not Found!</p>
    @endif
</div>

@endsection
