@extends('front.layouts.app')

@section('content')
<!-- Breadcrumbs -->
<section class="py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/shop') }}">Shop</a></li>
                <li class="breadcrumb-item active" aria-current="page">Search: {{ $query }}</li>
            </ol>
        </nav>
    </div>
</section>
<!-- Search Results Section -->
<section class="section-4 pt-5">
    <div class="container">
        <div class="section-title">
            <h2>Search Results for "{{ $query }}"</h2>
        </div>
        <div class="row pb-3">
            @forelse($products as $product)
                <div class="col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card product-card h-100">
                        <div class="product-image position-relative">
                            <a href="{{ url('product/' . $product->slug) }}" class="product-img d-block">
                                <img class="card-img-top img-fluid" 
                                     src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image) : asset('front-assets/images/product-1.jpg') }}" 
                                     alt="{{ $product->title }}" 
                                     style="object-fit: contain; height: 200px;">
                            </a>
                            <div class="product-action">
                                <button class="btn btn-dark btn-sm w-100 add-to-cart" data-product-id="{{ $product->id }}">
                                    <i class="fa fa-shopping-cart"></i> Add To Cart
                                </button>
                            </div>
                        </div>
                        <div class="card-body text-center d-flex flex-column">
                            <!-- Rating -->
                            <div class="mt-2 d-flex align-items-center justify-content-center">
                                <div class="star-rating align-items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $product->avg_rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <span class="d-block text-muted text-center">({{ $product->rating_count }} reviews)</span>
                            <a class="h6 link flex-grow-1 mb-2" href="{{ url('product/' . $product->slug) }}">
                                <div>{{ $product->title }}</div>
                            </a>
                            <div class="price mt-auto">
                                <span class="h5"><strong>${{ $product->price }}</strong></span>
                                @if($product->compare_price)
                                    <span class="h6 text-underline"><del>${{ $product->compare_price }}</del></span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">No products found for "{{ $query }}".</p>
                </div>
            @endforelse

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="col-12 mt-4">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <!-- Previous Button -->
                            <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $products->appends(['query' => $query])->previousPageUrl() }}" 
                                   aria-label="Previous">
                                    <span aria-hidden="true">«</span>
                                </a>
                            </li>

                            <!-- Page Numbers -->
                            @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                <li class="page-item {{ $products->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url . '&query=' . urlencode($query) }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                            <!-- Next Button -->
                            <li class="page-item {{ $products->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $products->appends(['query' => $query])->nextPageUrl() }}" 
                                   aria-label="Next">
                                    <span aria-hidden="true">»</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@section('customJs')
<style>
    .cart-message {
        position: absolute;
        top: 40px;
        right: 0;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 14px;
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
        z-index: 1050;
    }
    .cart-message.show {
        opacity: 1;
    }
    .cart-message.success {
        background-color: #28a745;
        color: white;
    }
    .cart-message.error {
        background-color: #dc3545;
        color: white;
    }
    #cartCount {
        transition: transform 0.3s ease;
    }
    #cartCount.updated {
        transform: scale(1.2);
    }
    .pagination .page-link {
        color: #333;
        border: 1px solid #ddd;
        margin: 0 2px;
        padding: 8px 16px;
    }
    .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #ddd;
    }
    .pagination .page-link:hover {
        background-color: #f8f9fa;
        color: #007bff;
    }
</style>
<script>
$(document).ready(function() {
    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        let productId = $(this).data('product-id');
        let $notification = $('#cartNotification');
        let $cartCount = $('#cartCount');
        let $button = $(this);

        $button.prop('disabled', true);

        $.ajax({
            url: '{{ route("cart.add", "") }}/' + productId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                $button.prop('disabled', false);
                $notification.removeClass('success error show').hide();

                if (response.status) {
                    $notification.addClass('cart-message success')
                                 .text(response.message)
                                 .show()
                                 .addClass('show');
                    $cartCount.text(response.cartCount)
                              .addClass('updated');
                    setTimeout(() => $cartCount.removeClass('updated'), 300);
                } else {
                    $notification.addClass('cart-message error')
                                 .text(response.message)
                                 .show()
                                 .addClass('show');
                }

                setTimeout(function() {
                    $notification.removeClass('show').fadeOut();
                }, 3000);
            },
            error: function(xhr) {
                $button.prop('disabled', false);
                $notification.removeClass('success error show')
                             .addClass('cart-message error')
                             .text('Error: ' + (xhr.responseJSON?.message || 'Unknown error'))
                             .show()
                             .addClass('show');
                setTimeout(function() {
                    $notification.removeClass('show').fadeOut();
                }, 3000);
            }
        });
    });
});
</script>
@endsection