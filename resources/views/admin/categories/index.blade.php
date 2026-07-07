@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4>Categories</h4>

        <div class = "d-flex justify-content-between mb-3">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                Add Category
            </a>
            <input type="text" id="search" class="form-control" placeholder="Search category..." style="width: 200px;">

        </div>



        <div class="card-body" id="category-table" style="padding:0px;">
            @include('admin.categories.partials.table')
        </div>

    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {

                // Search
                $('#search').on('keyup', function() {
                    fetchCategories(1);
                });

                // Pagination click
                $(document).on('click', '.pagination a', function(e) {
                    e.preventDefault();
                    let page = $(this).attr('href').split('page=')[1];
                    fetchCategories(page);
                });

                function fetchCategories(page) {
                    $.ajax({
                        url: "{{ route('admin.categories.index') }}",
                        data: {
                            search: $('#search').val(),
                            page: page
                        },
                        success: function(data) {
                            $('#category-table').html(data);
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
