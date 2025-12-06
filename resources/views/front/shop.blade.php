@extends('front.layouts.app')

@section('content')

<!-- Breadcrumbs -->
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0 animate__animated animate__fadeIn">
                <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
                @if($categorySlug && $subcategorySlug)
                    <li class="breadcrumb-item active">{{ $subcategorySlug }}</li>
                @endif
            </ol>
        </div>
    </div>
</section>

<!-- Shop Section -->
<section class="section-6 pt-5">
    <div class="container">
        <div class="row">            
            <!-- Sidebar -->
            <div class="col-md-3 sidebar">
                <form id="filter-form" method="GET" action="{{ url('shop') }}">
                    <input type="hidden" name="sort" value="{{ $sort }}">

                    <!-- Categories Section -->
                    <div class="sub-title mt-4 animate__animated animate__fadeInLeft">
                        <h2>Categories</h2>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="accordion accordion-flush" id="accordionExample">
                                @forelse($categories as $index => $category)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading{{ $index }}">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}">
                                                {{ $category->name }}
                                            </button>
                                        </h2>
                                        <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $categorySlug == $category->slug ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <div class="navbar-nav">
                                                    @forelse($category->subcategories as $subcategory)
                                                        <a href="{{ url('shop/' . $category->slug . '/' . $subcategory->slug) }}" class="nav-item nav-link {{ $subcategorySlug == $subcategory->slug ? 'active' : '' }}">{{ $subcategory->name }}</a>
                                                    @empty
                                                        <p class="text-muted">No subcategories available.</p>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">No categories available.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Brands Section -->
                    <div class="sub-title mt-5 animate__animated animate__fadeInLeft">
                        <h2>Brand</h2>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            @forelse($brands as $brand)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="{{ $brand->id }}" id="brand{{ $brand->id }}" name="brand[]" {{ in_array($brand->id, $selectedBrands) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="brand{{ $brand->id }}">
                                        {{ $brand->name }}
                                    </label>
                                </div>
                            @empty
                                <p class="text-muted">No brands available.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Price Section -->
                    <div class="sub-title mt-5 animate__animated animate__fadeInLeft">
                        <h2>Price</h2>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="0-100" id="price0-100" name="price[]" {{ in_array('0-100', $selectedPriceRanges) ? 'checked' : '' }}>
                                <label class="form-check-label" for="price0-100">$0-$100</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="100-200" id="price100-200" name="price[]" {{ in_array('100-200', $selectedPriceRanges) ? 'checked' : '' }}>
                                <label class="form-check-label" for="price100-200">$100-$200</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="200-500" id="price200-500" name="price[]" {{ in_array('200-500', $selectedPriceRanges) ? 'checked' : '' }}>
                                <label class="form-check-label" for="price200-500">$200-$500</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="500+" id="price500plus" name="price[]" {{ in_array('500+', $selectedPriceRanges) ? 'checked' : '' }}>
                                <label class="form-check-label" for="price500plus">$500+</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Products Section -->
            <div class="col-md-9 position-relative">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <!-- Sorting Filter Section -->
                        <div class="filter-header d-flex align-items-center justify-content-between mb-4 animate__animated animate__fadeIn position-sticky" style="top: 0; z-index: 10; background-color: #fff;">
                            <!-- Showing results count -->
                            <div>
                                Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} results
                            </div>
                            
                            <!-- Sorting dropdown -->
                            <div class="ml-2">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">Sorting</button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item {{ $sort == 'latest' ? 'active' : '' }}" href="{{ url('shop' . ($categorySlug && $subcategorySlug ? '/' . $categorySlug . '/' . $subcategorySlug : '') . '?sort=latest') }}">Latest</a>
                                        <a class="dropdown-item {{ $sort == 'price_high' ? 'active' : '' }}" href="{{ url('shop' . ($categorySlug && $subcategorySlug ? '/' . $categorySlug . '/' . $subcategorySlug : '') . '?sort=price_high') }}">Price High</a>
                                        <a class="dropdown-item {{ $sort == 'price_low' ? 'active' : '' }}" href="{{ url('shop' . ($categorySlug && $subcategorySlug ? '/' . $categorySlug . '/' . $subcategorySlug : '') . '?sort=price_low') }}">Price Low</a>
                                    </div>
                                </div>                                    
                            </div>
                        </div>
                    </div>

                    @forelse($products as $product)
                        <div class="col-md-4 col-sm-6 col-12 mb-4 animate__animated animate__zoomIn">
                            <div class="card product-card h-100 shadow-sm">
                                <div class="product-image position-relative overflow-hidden">
                                    <a href="{{ url('product/' . $product->slug) }}" class="product-img d-block">
                                        <img class="card-img-top img-fluid zoom-img" 
                                             src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image) : asset('front-assets/images/default-product.jpg') }}" 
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
                            <p class="text-center text-muted">No products available.</p>
                        </div>
                    @endforelse

                    <!-- Enhanced Pagination -->
                    @if ($products->hasPages())
                        <div class="pagination-wrapper">
                            <nav aria-label="Page navigation">
                                <ul class="pagination flex-wrap">
                                    <!-- Previous Button -->
                                    <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $products->previousPageUrl() }}&sort={{ $sort }}" rel="prev" aria-label="Previous">
                                            <span aria-hidden="true">« Previous</span>
                                        </a>
                                    </li>

                                    <!-- Page Numbers with Ellipsis -->
                                    @php
                                        $startPage = max(1, $products->currentPage() - 2);
                                        $endPage = min($products->lastPage(), $products->currentPage() + 2);
                                        
                                        if ($startPage > 1) {
                                            echo '<li class="page-item"><a class="page-link" href="' . $products->url(1) . '&sort=' . $sort . '">1</a></li>';
                                            if ($startPage > 2) {
                                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                            }
                                        }
                                    @endphp

                                    @for ($page = $startPage; $page <= $endPage; $page++)
                                        <li class="page-item {{ $products->currentPage() == $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $products->url($page) }}&sort={{ $sort }}">{{ $page }}</a>
                                        </li>
                                    @endfor

                                    @php
                                        if ($endPage < $products->lastPage()) {
                                            if ($endPage < $products->lastPage() - 1) {
                                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                            }
                                            echo '<li class="page-item"><a class="page-link" href="' . $products->url($products->lastPage()) . '&sort=' . $sort . '">' . $products->lastPage() . '</a></li>';
                                        }
                                    @endphp

                                    <!-- Next Button -->
                                    <li class="page-item {{ $products->hasMorePages() ? '' : 'disabled' }}">
                                        <a class="page-link" href="{{ $products->nextPageUrl() }}&sort={{ $sort }}" rel="next" aria-label="Next">
                                            <span aria-hidden="true">Next »</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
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
    .pagination-wrapper {
        padding: 15px 0;
        text-align: right;
    }
    .pagination {
        justify-content: flex-end !important;
    }
    @media (max-width: 767px) {
        .pagination-wrapper {
            text-align: center;
        }
        .pagination {
            justify-content: center !important;
        }
    }
    /* Ensure the filter header stays at the top */
    .filter-header {
        padding: 10px 0;
        border-bottom: 1px solid #e0e0e0;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Filter form submission on checkbox change
    $('input[name="brand[]"], input[name="price[]"]').on('change', function() {
        $('#filter-form').submit();
    });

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

                // Toast Notification for Add to Cart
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

    let $toast = $('#cartToast');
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

@endsection