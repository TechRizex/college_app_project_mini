@extends('admin.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Order Details</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3>Order #{{ $orderDetails['order']->id }}</h3>
                    <p>Customer: {{ $orderDetails['user']->name }}</p>
                    <p>Email: {{ $orderDetails['user']->email }}</p>
                    <p>Phone: {{ $orderDetails['user']->phone }}</p>
                    <p>Shipping Address: {{ $orderDetails['shipping_address']->address }}</p>
                </div>

                <div class="card-body">
                    <h4>Order Items</h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderDetails['order_items'] as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <h4>Order Summary</h4>
                    <p>Subtotal: ${{ number_format($orderDetails['subtotal'], 2) }}</p>
                    <p>Shipping: ${{ number_format($orderDetails['shipping'], 2) }}</p>
                    <p>Grand Total: ${{ number_format($orderDetails['grand_total'], 2) }}</p>
                </div>

                <form action="{{ route('admin.orders.updateStatus', $orderDetails['order']->id) }}" method="POST">
    @csrf
    @method('PUT') <!-- This tells Laravel to treat the request as a PUT request -->
    
    <label for="order_status">Order Status:</label>
    <select name="order_status" id="order_status" class="form-control">
        <option value="pending" {{ $orderDetails['order']->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="processing" {{ $orderDetails['order']->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="shipping" {{ $orderDetails['order']->order_status == 'shipping' ? 'selected' : '' }}>Shipping</option>
        <option value="delivered" {{ $orderDetails['order']->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
    </select>
    <button type="submit" class="btn btn-primary mt-3">Update Status</button>
</form>

            </div>
        </div>
    </section>
@endsection
