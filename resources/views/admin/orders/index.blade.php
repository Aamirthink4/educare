@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4>Orders</h4>

        <div class="d-flex justify-content-between mb-3">
            <div></div> {{-- No add button for orders --}}

            <input type="text" id="search" class="form-control" placeholder="Search order..." style="width: 220px;">
        </div>

        <div class="card-body" id="order-table" style="padding:0px;">
            @include('admin.orders.partials.table')
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                $('#search').on('keyup', function() {
                    fetchOrders(1);
                });

                $(document).on('click', '.pagination a', function(e) {
                    e.preventDefault();
                    let page = $(this).attr('href').split('page=')[1];
                    fetchOrders(page);
                });

                function fetchOrders(page) {
                    $.ajax({
                        url: "{{ route('admin.orders.index') }}",
                        data: {
                            search: $('#search').val(),
                            page: page
                        },
                        success: function(data) {
                            $('#order-table').html(data);
                        }
                    });
                }
            });
        </script>
        <script>
            $(document).on('change', '.order-status', function() {
                let status = $(this).val();
                let orderId = $(this).data('id');

                $.ajax({
                    url: `/admin/orders/${orderId}/status`,
                    type: 'PATCH',
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: status
                    },
                    success: function(response) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 2000
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Unable to update order status'
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection
