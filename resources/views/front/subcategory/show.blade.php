@extends('front.layouts.app')

@section('content')
<!-- Breadcrumbs -->
<section class="py-3 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/shop') }}">Shop</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/category/' . $category->slug) }}">{{ $category->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $subcategory->name }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Products Section -->
<section class="section-4 py-5">
    <div class="container">
        <div class="section-title text-center mb-4">
            <h2>{{ $subcategory->name }} Products</h2>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @forelse($products as $product)
                <div class="col">
                    <div class="card product-card h-100 shadow-sm rounded-3 overflow-hidden">
                        <div class="product-image position-relative">
                            <a href="{{ url('product/' . $product->slug) }}" class="product-img d-block">
                                <img class="card-img-top img-fluid zoom-img" 
                                     src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image) : asset('front-assets/images/placeholder.jpg') }}" 
                                     alt="{{ $product->title }}"
                                     style="object-fit: contain; height: 200px; transition: transform 0.3s ease; width: 100%;">
                            </a>
                          


                        </div>      
                        <div class="card-body text-center d-flex flex-column">
                            <a class="product-title flex-grow-1 mb-2" href="{{ url('product/' . $product->slug) }}">{{ Str::limit($product->title, 40) }}</a>
                            
                                                     <!-- Rating -->
<div class="mt-2 d-flex align-items-center justify-content-center">
    <div class="star-rating align-items-center">
        @for($i = 1; $i <= 5; $i++)
            <i class="fas fa-star {{ $i <= $product->avg_rating ? 'text-warning' : 'text-muted' }}"></i>
        @endfor
    </div>
</div>
<span class="d-block text-muted text-center">({{ $product->rating_count }} reviews)</span>

                            
                            <div class="price mt-auto">
                                <span class="h5 text-primary fw-bold">${{ $product->price }}</span>
                                @if($product->compare_price)
                                    <span class="text-muted text-decoration-line-through ms-2">${{ $product->compare_price }}</span>
                                @endif  
                            </div>
                            <div class="product-action position-absolute bottom-0 start-0 w-100 p-2 d-flex justify-content-center opacity-0 transition-all">
                                <button class="btn btn-dark btn-sm w-75 add-to-cart animate__animated animate__pulse" data-product-id="{{ $product->id }}">
                                    <i class="fa fa-shopping-cart me-1"></i> Add To Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No products available.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

<!-- Toast Container -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1050">
    <div id="cartToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
        <div class="toast-header">
            <strong class="me-auto">Cart Update</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
    </div>
</div>

@section('customJs')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    /* General Styles */
    .bg-light { background: linear-gradient(135deg, #f8f9fa, #e9ecef); }
    .breadcrumb-item a { color: #007bff; text-decoration: none; }
    .breadcrumb-item.active { color: #495057; }
    .section-title h2 { font-size: 2rem; font-weight: 600; color: #333; }

    /* Product Card */
    .product-card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: none; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .product-image { overflow: hidden; position: relative; }
    .zoom-img { transition: transform 0.4s ease; }
    .product-card:hover .zoom-img { transform: scale(1.1); }
    .wishlist-btn { background: rgba(255,255,255,0.9); border: none; color: #333; }
    .wishlist-btn:hover { color: #e74c3c; }
    .product-action { transition: opacity 0.3s ease; }
    .product-card:hover .product-action { opacity: 1 !important; }
    .w-90 { width: 90%; }
    .product-title { font-size: 1rem; color: #333; text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .product-title:hover { color: #007bff; }

    /* Toast */
    #cartCount { transition: transform 0.3s ease; }
    #cartCount.updated { transform: scale(1.2); }
    .toast-body.text-success { color: #28a745 !important; }
    .toast-body.text-danger { color: #dc3545 !important; }

    /* Responsive Adjustments */
    @media (max-width: 767px) {
        .section-title h2 { font-size: 1.5rem; }
        .product-card { margin-bottom: 1.5rem; }
    }
    @media (max-width: 576px) {
        .row-cols-sm-2 > .col { flex: 0 0 100%; max-width: 100%; }
        .product-image img { height: 150px; }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    console.log('jQuery loaded:', typeof $ !== 'undefined');

    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        console.log('Add to Cart button clicked');

        let productId = $(this).data('product-id');
        let $cartCount = $('#cartCount');
        let $button = $(this);
        let $toast = $('#cartToast');
        let $toastBody = $toast.find('.toast-body');

        $button.prop('disabled', true);

        $.ajax({
            url: '{{ route("cart.add", "") }}/' + productId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log('AJAX Success:', response);
                $button.prop('disabled', false);

                $cartCount.text(response.cartCount).addClass('updated');
                setTimeout(() => $cartCount.removeClass('updated'), 300);

                $toastBody.text(response.message)
                          .removeClass('text-danger')
                          .addClass(response.status ? 'text-success' : 'text-danger');
                $toast.toast('show');
            },
            error: function(xhr) {
                console.log('AJAX Error:', xhr.responseJSON);
                $button.prop('disabled', false);

                if (xhr.status === 401) {
                    $toastBody.text('Please login to add items to cart')
                              .removeClass('text-success')
                              .addClass('text-danger');
                    $toast.toast('show');
                } else {
                    window.location.href = '{{ route("user.login") }}';
                }
            }
        });
    });
});

$(document).on('click', '.add-to-wishlist', function(e) {
    e.preventDefault();
    let productId = $(this).data('product-id');
    let $wishlistCount = $('#wishlistCount');
    let $icon = $(this).find('i');

    $.ajax({
        url: '{{ route("wishlist.add", "") }}/' + productId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            $wishlistCount.text(response.wishlistCount).addClass('updated');
            setTimeout(() => $wishlistCount.removeClass('updated'), 500);

            // Toggle wishlist icon
            if (response.status) {
                $icon.removeClass('far fa-heart').addClass('fas fa-heart text-danger');
            } else {
                $icon.removeClass('fas fa-heart text-danger').addClass('far fa-heart');
            }

            // Show toast notification
            let $toast = $('#wishlistToast');
            let $toastBody = $toast.find('.toast-body');
            $toastBody.text(response.message)
                      .removeClass('text-danger')
                      .addClass(response.status ? 'text-success' : 'text-danger');
            $toast.toast('show');
        },
        error: function(xhr) {
            console.log('AJAX Error:', xhr.responseJSON);
        }
    });
});

</script>
@endsection
 