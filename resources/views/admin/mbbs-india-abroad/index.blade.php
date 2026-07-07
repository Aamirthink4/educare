@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>MBBS India vs Abroad</h4>

        <a href="{{ route('admin.mbbs-india-abroad.create') }}"
            class="btn btn-primary">
            Add Comparison
        </a>

    </div>

    <table class="table table-bordered">

        <thead>

            <tr>
                <th>#</th>
                <th>Parameter</th>
                <th>India</th>
                <th>Abroad</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>

        </thead>

        <tbody>

            @foreach($items as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->parameter }}</td>

                <td>{{ $item->india }}</td>

                <td>{{ $item->abroad }}</td>

                <td>
                    <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                        {{ $item->status ? 'Active':'Inactive' }}
                    </span>
                </td>

                <td>

                    <a href="{{ route('admin.mbbs-india-abroad.edit',$item) }}"
                        class="btn btn-sm btn-primary">
                        Edit
                    </a>

                    <form action="{{ route('admin.mbbs-india-abroad.destroy',$item) }}"
                        method="POST"
                        class="d-inline delete-form">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="mt-3">
        {{ $items->links('pagination::bootstrap-4') }}
    </div>

</div>


@push('scripts')

<script>
    $(document).on('submit', '.delete-form', function(e) {

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Delete Record?',
            text: 'This cannot be undone',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes Delete'
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });
</script>

@endpush

@endsection