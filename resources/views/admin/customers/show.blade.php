@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4>Customer Details</h4>

        <div class="mb-3">
            <p><strong>Name:</strong> {{ $customer->customer_name ?? 'Guest' }}</p>
            <p><strong>Phone:</strong> {{ $customer->customer_phone }}</p>
        </div>

        <h5>Order History</h5>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order No</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th width="80">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>₹{{ number_format($order->total, 2) }}</td>
                        <td>
                            <span class="badge bg-info">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-secondary">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->links() }}

        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary mt-3">
            Back
        </a>
    </div>
@endsection
