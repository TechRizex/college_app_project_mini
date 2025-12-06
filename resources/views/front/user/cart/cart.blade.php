@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a class="white-text" href="{{ route('products') }}">Shop</a></li>
                <li class="breadcrumb-item">Cart</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-9 pt-4">
    <div class="container">
        <div class="row">
            @if(session('cart') && count(session('cart')) > 0)
                <div class="col-md-8">
                    <div class="table-responsive">
                        <table class="table" id="cart">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $subtotal = 0; @endphp
                                @foreach($cart as $key => $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('storage/' . $item['image']) }}" width="50" height="50" class="cart-img">
                                                <h2 class="ms-3 mb-0">{{ $item['title'] }}</h2>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item['price'], 2) }}</td>
                                        <td>
                                            <div class="input-group quantity mx-auto" style="width: 100px;">
                                                <div class="input-group-btn">
                                                    <button class="btn btn-sm btn-dark btn-minus p-2 pt-1 pb-1" data-product-id="{{ $key }}">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </div>
                                                <input type="text" class="form-control form-control-sm border-0 text-center" 
                                                       value="{{ $item['quantity'] }}" readonly>
                                                <div class="input-group-btn">
                                                    <button class="btn btn-sm btn-dark btn-plus p-2 pt-1 pb-1" data-product-id="{{ $key }}">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-danger remove-from-cart" data-product-id="{{ $key }}">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @php $subtotal += $item['price'] * $item['quantity']; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-4">            
                    <div class="card cart-summery">
                        <div class="sub-title">
                            <h2 class="bg-white">Cart Summary</h2>
                        </div> 
                        <div class="card-body">
                            <div class="d-flex justify-content-between pb-2">
                                <div>Subtotal</div>
                                <div>${{ number_format($subtotal, 2) }}</div>
                            </div>
                            <div class="d-flex justify-content-between pb-2">
                                <div>Shipping</div>
                                <div>$20.00</div>
                            </div>
                            <div class="d-flex justify-content-between summery-end">
                                <div>Total</div>
                                <div>${{ number_format($subtotal + 20, 2) }}</div>
                            </div>
                            <div class="pt-5">
                                <a href="{{ route('cart.checkout') }}" class="btn-dark btn btn-block w-100">Proceed to Checkout</a>
                            </div>
                        </div>
                    </div>     
                    <div class="input-group apply-coupan mt-4">
                        <input type="text" placeholder="Coupon Code" class="form-control">
                        <button class="btn btn-dark" type="button" id="button-addon2">Apply Coupon</button>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('cart.reset') }}" class="btn btn-warning w-100">Reset Cart</a>
                    </div>
                </div>
            @else
                <div class="col-12">
                    <p>Your cart is empty.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary">Continue Shopping</a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

<style>
.cart-img {
    width: 50px;
    height: 50px;
    object-fit: contain;
    display: block;
}
h2 {
    font-size: 1.25rem;
}
</style>

@section('customJs')
<script>
$(document).ready(function() {
    // Remove item
    $('.remove-from-cart').on('click', function(e) {
        e.preventDefault();
        let productId = $(this).data('product-id');
        
        $.ajax({
            url: '{{ route("cart.remove", "") }}/' + productId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status) {
                    alert(response.message);
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                alert("An error occurred. Please try again.");
            }
        });
    });

    // Decrease quantity
    $('.btn-minus').on('click', function(e) {
        e.preventDefault();
        let productId = $(this).data('product-id');
        updateQuantity(productId, 'decrease');
    });

    // Increase quantity
    $('.btn-plus').on('click', function(e) {
        e.preventDefault();
        let productId = $(this).data('product-id');
        updateQuantity(productId, 'increase');
    });

    function updateQuantity(productId, action) {
        $.ajax({
            url: '{{ route("cart.update") }}', // You'll need to add this route
            type: 'POST',
            data: {
                product_id: productId,
                action: action,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(response) {
                if (response.status) {
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                alert("An error occurred. Please try again.");
            }
        });
    }
});
</script>
@endsection