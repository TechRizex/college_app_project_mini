@extends('admin.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Orders</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <form method="GET" action="{{ route('admin.orders.index') }}">
                        <div class="card-tools">
                            <div class="input-group" style="width: 250px;">
                                <input type="text" name="table_search" 
                                       class="form-control float-right" 
                                       placeholder="Search" 
                                       value="{{ request('table_search') }}">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Custom Order ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Order Status</th>
                                <th>Payment Status</th>
                                <th>Total</th>
                                <th>Date Purchased</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->order_id) }}">
                                            OR{{ $order->order_id }}
                                        </a>
                                    </td>
                                    <td>{{ $order->custom_order_id }}</td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td>{{ $order->email }}</td>
                                    <td>{{ $order->phone }}</td>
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
                                        <span class="badge {{ $order->payment_status == 'completed' ? 'bg-success' : ($order->payment_status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $order->payment_status ?? 'Pending' }}
                                        </span>
                                    </td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center">No orders found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer clearfix">
                    {{ $orders->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </section>
@endsection