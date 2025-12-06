@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item">My Orders</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-9 pt-4">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg border-0">
                    <div class="card-body">
                        <h2 class="mb-4">My Orders</h2>
                        @if($orders->isEmpty())
                            <p>You have no orders yet.</p>
                        @else
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Total</th>
                                        <th>Order Status</th>
                                        <th>Payment Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>{{ $order->custom_order_id }}</td>
                                            <td>₹{{ number_format($order->total, 2) }}</td>
                                            <td>
    <span class="badge 
        {{ $order->order_status == 'delivered' ? 'bg-success' : 
        ($order->order_status == 'pending' ? 'bg-warning' :
        ($order->order_status == 'processing' ? 'bg-info' :
        ($order->order_status == 'shipping' ? 'bg-primary' : 'bg-secondary'))) }}">
        {{ ucfirst($order->order_status) ?? 'Pending' }}
    </span>
</td>

<td>
    <span class="badge
        {{ $order->payment_status == 'completed' ? 'bg-success' :
        ($order->payment_status == 'pending' ? 'bg-warning' :
        ($order->payment_status == 'processing' ? 'bg-info' : 'bg-secondary')) }}">
        {{ ucfirst($order->payment_status) ?? 'Pending' }}
    </span>
</td>
                                            <td>{{ $order->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div>
                                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} entries
                                </div>
                                <div>
                                    {{ $orders->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection