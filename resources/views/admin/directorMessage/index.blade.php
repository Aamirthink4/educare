@extends('admin.layouts.master')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>Director Message</h4>
            <a href="{{ route('admin.director-message.create') }}" class="btn btn-primary">Add Director Message</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Description</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($details as $detail)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $detail->image) }}" width="80">
                        </td>
                        <td>{{ $detail->title }}</td>
                        <td>{{ $detail->name }}</td>
                        <td>{{ $detail->position }}</td>
                        <td>{{ Str::limit($detail->description, 60) }}</td>

                        <td>
                            <a href="{{ route('admin.director-message.edit', $detail) }}"
                                class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.director-message.destroy', $detail) }}" method="POST"
                                class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger delete-btn">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $details->links('pagination::bootstrap-4') }}
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();

                let form = this;

                Swal.fire({
                    title: 'Delete Hero Section?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        </script>
    @endpush
@endsection
