@extends('front.layouts.app')

@section('content')
<!-- Breadcrumbs -->
<section class="py-3 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/shop') }}">Shop</a></li>
                @if($category)
                    <li class="breadcrumb-item"><a href="{{ url('/category/' . $category->slug) }}">{{ $category->name }}</a></li>
                @endif
                @if($subcategory)
                    <li class="breadcrumb-item"><a href="{{ url('/category/' . $category->slug . '/' . $subcategory->slug) }}">{{ $subcategory->name }}</a></li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $product->title }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Details Section -->
<section class="section-4 pt-5 pb-5">
    <div class="container">
        <div class="row animate__animated animate__fadeIn">
            <!-- Product Image with Zoom -->
            <div class="col-md-6 mb-4">
                <div class="product-image position-relative overflow-hidden rounded shadow-sm">
                    <img class="img-fluid zoom-img" 
                         src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image) : asset('front-assets/images/default-product.jpg') }}" 
                         alt="{{ $product->title }}"
                         style="object-fit: contain; max-height: 400px; transition: transform 0.3s ease;">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-6">
                <h1 class="h4 fw-bold animate__animated animate__slideInRight">{{ $product->title }}</h1>
                
                <!-- Rating -->
                <div class="mt-2 d-flex align-items-center">
                    <div class="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $product->avg_rating ? 'text-warning' : 'text-muted' }}"></i>
                        @endfor
                    </div>
                    <span class="ms-2 text-muted">({{ $product->rating_count }} reviews)</span>
                </div>  

                <!-- Price and Discount -->
                <div class="price mt-3 d-flex align-items-center">
                    <span class="h3 text-primary animate__animated animate__pulse animate__infinite">${{ $product->price }}</span>
                    @if($product->compare_price)
                        <span class="h5 text-muted ms-2"><del>${{ $product->compare_price }}</del></span>
                        <span class="badge bg-success ms-2">{{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}% OFF</span>
                    @endif
                </div>

                <!-- Stock Info -->
                <div class="mt-2">
                    <p class="text-muted">Available Quantity: 
                        <span id="availableQty" class="fw-bold {{ $product->qty <= 5 ? 'text-danger' : 'text-success' }}">{{ $product->qty }}</span>
                        @if($product->qty <= 5 && $product->qty > 0)
                            <span class="badge bg-warning ms-2">Low Stock!</span>
                        @elseif($product->qty == 0)
                            <span class="badge bg-danger ms-2">Out of Stock</span>
                        @endif
                    </p>
                </div>

                <!-- Description -->
                <div class="mt-4">
                    <p class="text-muted">{{ $product->description ?? 'No description available.' }}</p>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4 d-flex gap-2">
                    <button id="addToCartBtn" class="btn btn-dark btn-lg add-to-cart animate__animated animate__bounceIn" data-product-id="{{ $product->id }}" {{ $product->qty == 0 ? 'disabled' : '' }}>
                        <i class="fa fa-shopping-cart"></i> Add to Cart
                    </button>
                    <button onclick="addToWishlist({{ $product->id }})" class="btn btn-outline-danger btn-lg animate__animated animate__bounceIn">
                        <i class="far fa-heart"></i> Wishlist
                    </button>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="row mt-5 animate__animated animate__fadeInUp">
            <div class="col-12">
                <h2 class="h4 fw-bold">Related Products</h2>
            </div>
            @foreach($relatedProducts as $related)
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="card product-card h-100 shadow-sm animate__animated animate__zoomIn">
                    <div class="product-image position-relative overflow-hidden">
                        <a href="{{ url('product/' . $related->slug) }}" class="product-img d-block">
                            <img class="card-img-top img-fluid" 
                                 src="{{ $related->primaryImage ? asset('storage/' . $related->primaryImage->image) : asset('front-assets/images/product-1.jpg') }}" 
                                 alt="{{ $related->title }}"
                                 style="object-fit: contain; height: 200px; transition: transform 0.3s ease;">
                        </a>
                        
                        <div class="product-action">
                            <button class="btn btn-dark btn-sm w-100 add-to-cart" data-product-id="{{ $related->id }}">
                                <i class="fa fa-shopping-cart"></i> Add To Cart
                            </button>
                        </div>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <a class="h6 link flex-grow-1 mb-2" href="{{ url('product/' . $related->slug) }}">{{ $related->title }}</a>
                        <div class="price mt-auto">
                            <span class="h5 text-primary">${{ $related->price }}</span>
                            @if($related->compare_price)
                                <span class="h6 text-muted"><del>${{ $related->compare_price }}</del></span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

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
@endsection

@section('customJs')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    .product-image:hover .zoom-img {
        transform: scale(1.1);
    }
    .product-card:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }
    .star-rating i {
        font-size: 1.2rem;
    }
    .btn-dark:hover {
        transform: scale(1.05);
        transition: transform 0.2s ease;
    }
    .position-fixed.top-0 {
        margin-top: 120px;
    }
</style>

<script>
 $(document).ready(function() {
        $('.add-to-cart').on('click', function(e) {
            e.preventDefault();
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
                    $button.prop('disabled', false);
                    $cartCount.text(response.cartCount).addClass('updated');
                    setTimeout(() => $cartCount.removeClass('updated'), 300);

                    // **Toast Notification for Add to Cart**
                    $toastBody.text(response.message)
                            .removeClass('text-danger')
                            .addClass(response.status ? 'text-success' : 'text-danger');
                    $toast.toast('show');
                },
                error: function(xhr) {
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
    

    function addToWishlist(productId) {
        let isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
        if (!isAuthenticated) {
            window.location.href = "{{ route('user.login') }}";
            return;
        }

        let $toast = $('#cartToast'); // Use the same toast container
        let $toastBody = $toast.find('.toast-body');

        $.ajax({
            url: "{{ route('wishlist.add', '') }}/" + productId,
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    let icon = $(`a[onclick="addToWishlist(${productId})"] i`);
                    icon.removeClass("far").addClass("fas text-danger");
                    $("#wishlistCount").text(response.wishlistCount);

                    // Show toast message
                    $toastBody.text(response.message)
                            .removeClass('text-danger')
                            .addClass('text-success');
                    $toast.toast('show');
                } else {
                    // Show toast message for error
                    $toastBody.text(response.message)
                            .removeClass('text-success')
                            .addClass('text-danger');
                    $toast.toast('show');
                }
            },
            error: function(xhr) {
                console.error("Error:", xhr.responseText);
            }
        });
    }
</script>
@endsection