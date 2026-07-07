<style>
    .order-status {
        min-width: 120px;
    }
</style>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Order No</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
            <th width="80">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    <strong>{{ $order->order_number }}</strong>
                </td>

                <td>
                    {{ $order->customer_name ?? 'Guest' }} <br>
                    <small class="text-muted">{{ $order->customer_phone }}</small>
                </td>

                <td>₹{{ number_format($order->total, 2) }}</td>

                <td>
                    <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>

                <td>
                    <select class="form-select form-select-sm order-status" data-id="{{ $order->id }}">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>
                            Preparing
                        </option>
                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>
                            Ready
                        </option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>
                    </select>
                </td>


                <td>{{ $order->created_at->format('d M Y') }}</td>

                <td>
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                        View
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">No orders found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $orders->links() }}
</div>
