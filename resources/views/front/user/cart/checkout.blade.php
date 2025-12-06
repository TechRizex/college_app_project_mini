@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a class="white-text" href="{{ route('products') }}">Shop</a></li>
                <li class="breadcrumb-item">Checkout</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-9 pt-4">
    <div class="container">
        @if($cart && count($cart) > 0)
            <form id="checkout-form">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="sub-title">
                            <h2>Shipping Address</h2>
                        </div>
                        <div class="card shadow-lg border-0 mb-3">
                            <div class="card-body">
                                <div class="mb-3">
                                    <button type="button" class="btn btn-primary" id="fetch-addresses">Fetch Saved Addresses</button>
                                    <div id="address-select-container" style="display: none;">
                                        @if($shippingAddresses->count() > 0)
                                            <label class="form-label mt-3">Select Existing Address</label>
                                            <select name="existing_address" id="existing_address" class="form-control">
                                                <option value="">Select an address</option>
                                                @foreach($shippingAddresses as $address)
                                                    <option value="{{ $address->id }}"
                                                            {{ $address->is_default ? 'selected' : '' }}>
                                                        {{ $address->first_name }} {{ $address->last_name }}, 
                                                        {{ $address->address }}, {{ $address->city }}
                                                        {{ $address->is_default ? '(Default)' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-lg border-0">
                            <div class="card-body checkout-form">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="first_name" id="first_name" class="form-control" 
                                                   placeholder="First Name" 
                                                   value="{{ old('first_name', $defaultAddress?->first_name ?? Auth::user()?->name) }}" required>
                                            @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="last_name" id="last_name" class="form-control" 
                                                   placeholder="Last Name" 
                                                   value="{{ old('last_name', $defaultAddress?->last_name) }}" required>
                                            @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="email" name="email" id="email" class="form-control" 
                                                   placeholder="Email" 
                                                   value="{{ old('email', $defaultAddress?->email ?? Auth::user()?->email) }}" required>
                                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <select name="country" id="country" class="form-control" required>
                                                <option value="">Select a Country</option>
                                                <option value="IN" {{ old('country', $defaultAddress?->country) == 'IN' ? 'selected' : '' }}>India</option>
                                                <option value="UK" {{ old('country', $defaultAddress?->country) == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                                            </select>
                                            @error('country') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <textarea name="address" id="address" cols="30" rows="3" 
                                                      placeholder="Address" class="form-control" required>{{ old('address', $defaultAddress?->address) }}</textarea>
                                            @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="apartment" id="apartment" class="form-control" 
                                                   placeholder="Apartment, suite, unit, etc. (optional)" 
                                                   value="{{ old('apartment', $defaultAddress?->apartment) }}">
                                        </div>            
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <input type="text" name="city" id="city" class="form-control" 
                                                   placeholder="City" 
                                                   value="{{ old('city', $defaultAddress?->city) }}" required>
                                            @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <input type="text" name="state" id="state" class="form-control" 
                                                   placeholder="State" 
                                                   value="{{ old('state', $defaultAddress?->state) }}" required>
                                            @error('state') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <input type="text" name="zip" id="zip" class="form-control" 
                                                   placeholder="Zip" 
                                                   value="{{ old('zip', $defaultAddress?->zip) }}" required>
                                            @error('zip') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="tel" name="mobile" id="mobile" class="form-control" 
                                                   placeholder="Mobile No." 
                                                   value="{{ old('mobile', $defaultAddress?->mobile) }}" required>
                                            @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <textarea name="order_notes" id="order_notes" cols="30" rows="2" 
                                                      placeholder="Order Notes (optional)" class="form-control">{{ old('order_notes', $defaultAddress?->order_notes) }}</textarea>
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="save_address" name="save_address">
                                            <label class="form-check-label" for="save_address">Save this address for future use</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>    
                    </div>
                    <div class="col-md-4">
                        <div class="sub-title">
                            <h2>Order Summary</h2>
                        </div>                    
                        <div class="card cart-summery">
                            <div class="card-body">
                                @php $subtotal = 0; @endphp
                                @foreach($cart as $item)
                                    <div class="d-flex justify-content-between pb-2">
                                        <div class="h6">{{ $item['title'] }} X {{ $item['quantity'] }}</div>
                                        <div class="h6">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                    </div>
                                    @php $subtotal += $item['price'] * $item['quantity']; @endphp
                                @endforeach
                                <div class="d-flex justify-content-between summery-end">
                                    <div class="h6"><strong>Subtotal</strong></div>
                                    <div class="h6"><strong>₹{{ number_format($subtotal, 2) }}</strong></div>
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <div class="h6"><strong>Shipping</strong></div>
                                    <div class="h6"><strong>₹20.00</strong></div>
                                </div>
                                <div class="d-flex justify-content-between mt-2 summery-end">
                                    <div class="h5"><strong>Total</strong></div>
                                    <div class="h5"><strong>₹{{ number_format($subtotal + 20, 2) }}</strong></div>
                                    <input type="hidden" id="total_amount" value="{{ $subtotal + 20 }}">
                                </div>                            
                            </div>
                        </div>   
                        <div class="card payment-form">                        
                            <h3 class="card-title h5 mb-3">Payment Method</h3>
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label class="form-label">Select Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-control" required>
                                        <option value="">Select an option</option>
                                        <option value="stripe">Stripe</option>
                                    </select>
                                    @error('payment_method') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="pt-4">
                                    <button type="submit" class="btn-dark btn btn-block w-100" id="pay-now-btn">Pay Now</button>
                                </div>
                            </div>                        
                        </div>
                    </div>
                </div>
            </form>
        @else
            <div class="col-12">
                <p>Your cart is empty.</p>
                <a href="{{ url('/') }}" class="btn btn-primary">Continue Shopping</a>
            </div>
        @endif
    </div>
</section>
@endsection

@section('customJs')
<script src="https://js.stripe.com/v3/"></script>
<script>
$(document).ready(function() {
    $('#fetch-addresses').on('click', function() {
        $('#address-select-container').toggle();
        if ($('#address-select-container').is(':visible') && @json($shippingAddresses).length > 0) {
            $('#existing_address').trigger('change');
        }
    });

    $('#existing_address').on('change', function() {
        const addressId = $(this).val();
        if (addressId) {
            const address = @json($shippingAddresses).find(a => a.id == addressId);
            $('#first_name').val(address.first_name);
            $('#last_name').val(address.last_name);
            $('#email').val(address.email);
            $('#country').val(address.country);
            $('#address').val(address.address);
            $('#apartment').val(address.apartment || '');
            $('#city').val(address.city);
            $('#state').val(address.state);
            $('#zip').val(address.zip);
            $('#mobile').val(address.mobile);
            $('#order_notes').val(address.order_notes || '');
            $('#save_address').prop('checked', false);
        }
    });

    $('#payment_method').on('change', function() {
        const isStripe = this.value === 'stripe';
        $('#stripe-payment-fields').toggle(isStripe);
    });

    $('#checkout-form').on('submit', function(e) {
        e.preventDefault();
        const paymentMethod = $('#payment_method').val();

        if (paymentMethod !== 'stripe') {
            alert('Only Stripe is supported at this time.');
            return;
        }

        $('#pay-now-btn').prop('disabled', true).text('Processing...');

        $.ajax({
            url: '{{ route('cart.checkout.process') }}',
            method: 'POST',
            data: $('#checkout-form').serialize(),
            success: function(response) {
                if (response.redirect) {
                    window.location.href = response.redirect;
                } else {
                    $('#pay-now-btn').prop('disabled', false).text('Pay Now');
                    alert('Failed to proceed to payment. Please try again.');
                }
            },
            error: function(xhr) {
                $('#pay-now-btn').prop('disabled', false).text('Pay Now');
                alert('Error: ' + (xhr.responseJSON?.message || 'An error occurred. Please try again.'));
            }
        });
    });
});
</script>
@endsection