@extends('admin.layouts.master')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>Colleges</h4>
            <a href="{{ route('admin.colleges.create') }}" class="btn btn-primary">Add College</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Country Name</th>
                    <th>Name</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($colleges as $college)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $college->country->title }}</td>
                        <td>{{ $college->name }}</td>

                        <td>{{ $college->title }}</td>
                        <td>{{ Str::limit($college->description, 60) }}</td>
                        <td>
                            <span class="badge {{ $college->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $college->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.colleges.edit', $college) }}" class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.colleges.destroy', $college) }}" method="POST"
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
            {{ $colleges->links('pagination::bootstrap-4') }}
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();

                let form = this;

                Swal.fire({
                    title: 'Delete Country?',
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
