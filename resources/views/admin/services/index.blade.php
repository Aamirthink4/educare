@extends('admin.layouts.master')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>Services</h4>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">Add Service</a>
        </div>


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" width="80">
                            @endif
                        </td>
                        <td>{{ $service->title }}</td>
                        <td>
                            <span class="badge {{ $service->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $service->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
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
            {{ $services->links('pagination::bootstrap-4') }}
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();

                let form = this;

                Swal.fire({
                    title: 'Delete Service?',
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
