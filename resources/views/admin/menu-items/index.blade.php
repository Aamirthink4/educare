@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4>Menu Items</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">
                Add Menu Item
            </a>

            <input type="text" id="search" class="form-control" placeholder="Search menu item..." style="width: 200px;">
        </div>

        <div class="card-body" id="menu-item-table" style="padding:0px;">
            @include('admin.menu-items.partials.table')
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                $('#search').on('keyup', function() {
                    fetchMenuItems(1);
                });

                $(document).on('click', '.pagination a', function(e) {
                    e.preventDefault();
                    let page = $(this).attr('href').split('page=')[1];
                    fetchMenuItems(page);
                });

                function fetchMenuItems(page) {
                    $.ajax({
                        url: "{{ route('admin.menu-items.index') }}",
                        data: {
                            search: $('#search').val(),
                            page: page
                        },
                        success: function(data) {
                            $('#menu-item-table').html(data);
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
