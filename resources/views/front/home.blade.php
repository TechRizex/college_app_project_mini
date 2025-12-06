    @extends('front.layouts.app')

    @section('content') 

    <section class="section-1 position-relative overflow-hidden">
    <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2700" data-bs-pause="hover">
        <!-- Indicators/Dots -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <picture>
                    <source media="(max-width: 799px)" srcset="{{ asset('front-assets/images/carousel-1-m.jpg') }}" />
                    <source media="(min-width: 800px)" srcset="{{ asset('front-assets/images/carousel-1.jpg') }}" />
                    <img src="{{ asset('front-assets/images/carousel-1.jpg') }}" alt="Kids Fashion" class="d-block w-100 carousel-image object-fit-cover" style="height: 100vh; min-height: 600px;" />
                </picture>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 animate__animated animate__fadeIn">
                    <div class="p-3 text-center animate-caption bg-dark bg-opacity-50 rounded-3">
                        <h1 class="display-4 text-white fw-bold mb-3 animate__animated animate__zoomIn animate__delay-1s">Kids Fashion</h1>
                        <p class="lead text-white mx-md-5 px-5 mb-4 animate__animated animate__fadeInUp animate__delay-1s">Explore the latest trends in kids' clothing with unbeatable style and comfort.</p>
                        <a class="btn btn-primary px-4 py-2 mt-2 animate__animated animate__bounceIn animate__delay-2s" href="{{ route('shop.index') }}">Shop Now</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <picture>
                    <source media="(max-width: 799px)" srcset="{{ asset('front-assets/images/carousel-2-m.jpg') }}" />
                    <source media="(min-width: 800px)" srcset="{{ asset('front-assets/images/carousel-2.jpg') }}" />
                    <img src="{{ asset('front-assets/images/carousel-2.jpg') }}" alt="Womens Fashion" class="d-block w-100 carousel-image object-fit-cover" style="height: 100vh; min-height: 600px;" />
                </picture>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 animate__animated animate__fadeIn">
                    <div class="p-3 text-center animate-caption bg-dark bg-opacity-50 rounded-3">
                        <h1 class="display-4 text-white fw-bold mb-3 animate__animated animate__zoomIn animate__delay-1s">Womens Fashion</h1>
                        <p class="lead text-white mx-md-5 px-5 mb-4 animate__animated animate__fadeInUp animate__delay-1s">Discover elegance and style with our curated women’s collection.</p>
                        <a class="btn btn-primary px-4 py-2 mt-2 animate__animated animate__bounceIn animate__delay-2s" href="{{ route('shop.index') }}">Shop Now</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <picture>
                    <source media="(max-width: 799px)" srcset="{{ asset('front-assets/images/carousel-3-m.jpg') }}" />
                    <source media="(min-width: 800px)" srcset="{{ asset('front-assets/images/carousel-3.jpg') }}" />
                    <img src="{{ asset('front-assets/images/carousel-3.jpg') }}" alt="Flat 70% Off" class="d-block w-100 carousel-image object-fit-cover" style="height: 100vh; min-height: 600px;" />
                </picture>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 animate__animated animate__fadeIn">
                    <div class="p-3 text-center animate-caption bg-dark bg-opacity-50 rounded-3">
                        <h1 class="display-4 text-white fw-bold mb-3 animate__animated animate__zoomIn animate__delay-1s">Flat 70% Off</h1>
                        <p class="lead text-white mx-md-5 px-5 mb-4 animate__animated animate__fadeInUp animate__delay-1s">Shop branded clothes online at unbeatable discounts!</p>
                        <a class="btn btn-primary px-4 py-2 mt-2 animate__animated animate__bounceIn animate__delay-2s" href="{{ route('shop.index') }}">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<style>
.carousel-image {
    transition: transform 0.5s ease, opacity 0.5s ease;
}
.carousel-item {
    transition: opacity 0.7s ease-in-out;
}
.carousel-item.active .carousel-image {
    transform: scale(1.05); /* Subtle zoom effect */
}

/* Responsive height adjustments */
@media (max-width: 991px) {
    .carousel-image {
        height: 80vh; /* Slightly shorter on tablets */
        min-height: 450px;
    }
}
@media (max-width: 576px) {
    .carousel-image {
        height: 70vh; /* Shorter on mobile for usability */
        min-height: 400px;
    }
    .display-4 {
        font-size: 1.8rem; /* Smaller heading */
    }
    .lead {
        font-size: 0.9rem; /* Smaller paragraph */
    }
    .carousel-caption .btn {
        font-size: 0.9rem;
        padding: 0.5rem 1.5rem; /* Smaller button */
    }
}
    </style>
    <!-- Services Section -->
    <section class="section-2 py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="box shadow-lg d-flex align-items-center p-3">
                        <div class="fa icon fa-check text-primary me-3"></div>
                        <h5 class="font-weight-semi-bold m-0">Quality Product</h5>
                    </div>                    
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="box shadow-lg d-flex align-items-center p-3">
                        <div class="fa icon fa-shipping-fast text-primary me-3"></div>
                        <h5 class="font-weight-semi-bold m-0">Free Shipping</h5>
                    </div>                    
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="box shadow-lg d-flex align-items-center p-3">
                        <div class="fa icon fa-exchange-alt text-primary me-3"></div>
                        <h5 class="font-weight-semi-bold m-0">14-Day Return</h5>
                    </div>                    
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="box shadow-lg d-flex align-items-center p-3">
                        <div class="fa icon fa-phone-volume text-primary me-3"></div>
                        <h5 class="font-weight-semi-bold m-0">24/7 Support</h5>
                    </div>                    
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section-3 py-5">
        <div class="container">
            <div class="section-title">
                <h2>Categories</h2>
            </div>           
            <div class="row pb-3">
                @php
                    $categories = getCategories();
                @endphp
                @forelse($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <a href="{{ url('category/' . $category->slug) }}" class="text-decoration-none">
                            <div class="cat-card d-flex align-items-center">
                                <div class="left">
                                    <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('front-assets/images/cat-1.jpg') }}" alt="{{ $category->name }}" class="img-fluid">
                                </div>
                                <div class="right">
                                    <div class="cat-data">
                                        <h2>{{ $category->name }}</h2>
                                        <p>{{ $category->total_products }} Products</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center">No categories available.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- Featured Products Section -->
    <section class="section-4 pt-5">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
            </div>    
            <div class="row pb-3">
                @php
                    $products = getFeaturedProducts();
                @endphp
                @forelse($products as $product)
                    <div class="col-md-3 col-sm-6 col-12 mb-4 animate__animated animate__zoomIn">
                        <div class="card product-card h-100 shadow-sm">
                            <div class="product-image position-relative overflow-hidden">
                                <a href="{{ url('product/' . $product->slug) }}" class="product-img d-block">
                                    <img class="card-img-top img-fluid zoom-img" 
                                        src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image) : asset('front-assets/images/product-1.jpg') }}" 
                                        alt="{{ $product->title }}" 
                                        style="object-fit: contain; height: 200px; transition: transform 0.3s ease;">
                                </a>
                                <a class="whishlist position-absolute top-0 end-0 p-2" href="javascript:void(0);" 
    onclick="addToWishlist({{ $product->id }})" data-product-id="{{ $product->id }}">
        <i class="far fa-heart"></i>
    </a>
                                <div class="product-action">
                                    <button class="btn btn-dark btn-sm w-100 add-to-cart" data-product-id="{{ $product->id }}">
                                        <i class="fa fa-shopping-cart"></i> Add To Cart
                                    </button>                            
                                </div>
                            </div>                        
                            <div class="card-body text-center d-flex flex-column">
                                <a class="h6 link flex-grow-1 mb-2" href="{{ url('product/' . $product->slug) }}">{{ $product->title }}</a>
                                
                                <!-- Rating -->
                                <div class="star-rating mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $product->avg_rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                    <span class="text-muted small">({{ $product->rating_count }})</span>
                                </div>

                                <!-- Price and Discount -->
                                <div class="price mt-auto"> 
                                    @if($product->active_discount)
                                        <span class="h5 text-primary">
                                            ${{ $product->active_discount->discounted_price ?? number_format($product->price * (1 - $product->active_discount->discount_percentage / 100), 2) }}
                                        </span>
                                        <span class="h6 text-muted"><del>${{ $product->price }}</del></span>
                                        <span class="badge bg-success ms-2">{{ $product->active_discount->discount_percentage }}% OFF</span>
                                    @else
                                        <span class="h5 text-primary"><strong>${{ $product->price }}</strong></span>
                                        @if($product->compare_price)
                                            <span class="h6 text-muted"><del>${{ $product->compare_price }}</del></span>
                                        @endif
                                    @endif
                                </div>
                            </div>                        
                        </div>                                               
                    </div>  
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">No featured products available.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Latest Products Section -->
    <section class="section-4 pt-5">
        <div class="container">
            <div class="section-title">
                <h2>Latest Products</h2>
            </div>    
            <div class="row pb-3">
                @php
                    $products = getLatestProducts();
                @endphp
                @forelse($products as $product)
                    <div class="col-md-3 col-sm-6 col-12 mb-4 animate__animated animate__zoomIn">
                        <div class="card product-card h-100 shadow-sm">
                            <div class="product-image position-relative overflow-hidden">
                                <a href="{{ url('product/' . $product->slug) }}" class="product-img d-block">
                                    <img class="card-img-top img-fluid zoom-img" 
                                        src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image) : asset('front-assets/images/product-1.jpg') }}" 
                                        alt="{{ $product->title }}" 
                                        style="object-fit: contain; height: 200px; transition: transform 0.3s ease;">
                                </a>
                                <a class="whishlist position-absolute top-0 end-0 p-2" href="javascript:void(0);" 
    onclick="addToWishlist({{ $product->id }})" data-product-id="{{ $product->id }}">
        <i class="far fa-heart"></i>
    </a>
                                <div class="product-action">
                                    <button class="btn btn-dark btn-sm w-100 add-to-cart" data-product-id="{{ $product->id }}">
                                        <i class="fa fa-shopping-cart"></i> Add To Cart
                                    </button>                            
                                </div>
                            </div>                        
                            <div class="card-body text-center d-flex flex-column">
                                <a class="h6 link flex-grow-1 mb-2" href="{{ url('product/' . $product->slug) }}">{{ $product->title }}</a>
                                
                                <!-- Rating -->
                                <div class="star-rating mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $product->avg_rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                    <span class="text-muted small">({{ $product->rating_count }})</span>
                                </div>

                                <!-- Price and Discount -->
                                <div class="price mt-auto">
                                    @if($product->active_discount)
                                        <span class="h5 text-primary">
                                            ${{ $product->active_discount->discounted_price ?? number_format($product->price * (1 - $product->active_discount->discount_percentage / 100), 2) }}
                                        </span>
                                        <span class="h6 text-muted"><del>${{ $product->price }}</del></span>
                                        <span class="badge bg-success ms-2">{{ $product->active_discount->discount_percentage }}% OFF</span>
                                    @else
                                        <span class="h5 text-primary"><strong>${{ $product->price }}</strong></span>
                                        @if($product->compare_price)
                                            <span class="h6 text-muted"><del>${{ $product->compare_price }}</del></span>
                                        @endif
                                    @endif
                                </div>
                            </div>                        
                        </div>                                               
                    </div>  
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">No latest products available.</p>
                    </div>
                @endforelse
            </div>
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

    @section('customJs')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        .product-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }
        .product-image:hover .zoom-img {
            transform: scale(1.1);
        }
        .star-rating i {
            font-size: 1rem;
        }
        .btn-dark:hover {
            transform: scale(1.05);
            transition: transform 0.2s ease;
        }
        .position-fixed.top-0 {
            margin-top: 120px; /* Adjust based on header height */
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