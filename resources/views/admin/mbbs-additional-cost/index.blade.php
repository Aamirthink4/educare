@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Additional Costs Beyond Tuition</h4>

        <a href="{{ route('admin.mbbs-additional-cost.create') }}"
            class="btn btn-primary">
            Add Additional Cost
        </a>

    </div>

    <table class="table table-bordered">

        <thead>

            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Amount</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>

        </thead>

        <tbody>

            @foreach($items as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->title }}</td>

                <td>{{ $item->amount }}</td>

                <td>
                    <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                        {{ $item->status ? 'Active':'Inactive' }}
                    </span>
                </td>

                <td>

                    <a href="{{ route('admin.mbbs-additional-cost.edit',$item) }}"
                        class="btn btn-sm btn-primary">
                        Edit
                    </a>

                    <form action="{{ route('admin.mbbs-additional-cost.destroy',$item) }}"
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
            text: "This action cannot be undone",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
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