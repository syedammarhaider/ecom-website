@extends('layouts.main')

@push('title')
<title>Sub Category Page</title>
@endpush

@section('content')

<!-- Sub Category Heading Section -->
<div class="container my-5 text-center">
    <div class="d-flex flex-column align-items-center mb-5">
        @if($subcat->parentCategory)
<h1 class="fw-bold mb-0" style="font-size:2.5rem;">
    {{ $subcat->parentCategory->c_name }} &nbsp;/&nbsp; {{ $subcat->c_name }}
</h1>
        @else
            <h1 class="fw-bold mb-0" style="font-size:2.5rem;">{{$subcat->c_name}}</h1>
        @endif
        <hr class="w-25 mt-3 border-primary opacity-75">
    </div>
</div>

<!-- Products Section -->
<div class="container my-5">
    @if ($products->count() > 0)
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach ($products as $product)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        
                        <a href="{{ route('product_detail', [
                            'category' => isset($isParentCategory) ? $subcat->c_name : $subcat->parentCategory->c_name,
                            'sub_category' => isset($isParentCategory) ? 'all' : $subcat->c_name,
                            'product_detail' => $product->p_name
                        ]) }}">
                         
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
                            @if(isset($product->p_stock))
                                
                            @endif
                            <button class="btn btn-primary mt-auto" 
                                    onclick="addToCart('{{ $product->p_name }}', {{ $product->p_price }})">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="alert alert-danger text-center mt-4 mb-4 pt-2">Data Not Found!</p>
    @endif
</div>

<script>
function addToCart(name, price) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let item = cart.find(i => i.name === name);
    if (item) item.quantity++;
    else cart.push({ name, price, quantity: 1 });
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`${name} added to cart!`);
}
</script>

@endsection
