@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item">Payment</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-9 pt-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg border-0">
                    <div class="card-body">
                        <h2 class="mb-4">Complete Your Payment</h2>
                        <p>Order ID: {{ $order->custom_order_id }}</p>
                        <p>Total Amount: ₹{{ number_format($order->total, 2) }}</p>

                        <div id="payment-element">
                            <!-- Stripe Payment Element will be mounted here -->
                        </div>
                        <div id="payment-message" class="text-danger mt-2"></div>

                        <div class="pt-4">
                            <button type="button" class="btn btn-dark btn-block w-100" id="pay-now-btn">Pay Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script src="https://js.stripe.com/v3/"></script>
<script>
$(document).ready(function() {
    const stripe = Stripe('{{ env('STRIPE_KEY') }}');
    const clientSecret = '{{ $order->stripe_payment_intent_id ? $order->stripe_payment_intent->client_secret : '' }}';
    const orderId = '{{ $order->id }}';

    if (!clientSecret) {
        $('#payment-message').text('Error: Payment intent not found. Please try again.');
        $('#pay-now-btn').prop('disabled', true);
        return;
    }

    // Initialize Stripe Elements
    const elements = stripe.elements({
        clientSecret: clientSecret,
    });

    const paymentElement = elements.create('payment', {
        fields: {
            billingDetails: 'auto', // Optional: Collects billing details
        },
        wallets: {
            applePay: 'never', // Disable Apple Pay
            googlePay: 'never', // Disable Google Pay
        }
    });
    paymentElement.mount('#payment-element');

    $('#pay-now-btn').on('click', function() {
        $('#pay-now-btn').prop('disabled', true).text('Processing...');

        stripe.confirmPayment({
            elements,
            confirmParams: {
                return_url: '{{ route('cart.verify.payment') }}',
            },
        }).then(function(result) {
            if (result.error) {
                $('#payment-message').text(result.error.message);
                $('#pay-now-btn').prop('disabled', false).text('Pay Now');
            }
        });
    });
});
</script>
@endsection