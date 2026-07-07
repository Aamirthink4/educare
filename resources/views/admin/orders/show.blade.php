@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4>Order Details</h4>

        <div class="row mt-3">
            <div class="col-md-4">
                <p><strong>Order No:</strong> {{ $order->order_number }}</p>
                <p><strong>Customer:</strong> {{ $order->customer_name ?? 'Guest' }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>

                <p>
                    <strong>Status:</strong>
                    <span class="badge bg-info">{{ ucfirst($order->status) }}</span>
                </p>

                <p>
                    <strong>Payment:</strong>
                    <span class="badge bg-success">{{ ucfirst($order->payment_status) }}</span>
                </p>
            </div>

            <div class="col-md-8">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->menuItem->name }}</td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>₹{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-end">
                    <h5>Total: ₹{{ number_format($order->total, 2) }}</h5>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">
            Back
        </a>
    </div>
@endsection
