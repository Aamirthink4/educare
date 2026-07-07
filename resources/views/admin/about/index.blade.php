@extends('admin.layouts.master')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>About Us</h4>
            <a href="{{ route('admin.about-us.create') }}" class="btn btn-primary">Add About</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image1</th>
                    <th>Image2</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($abouts as $about)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $about->image1) }}" width="80">
                        </td>
                        <td>
                            <img src="{{ asset('storage/' . $about->image2) }}" width="80">
                        </td>
                        <td>{{ $about->title }}</td>
                        <td>{{ Str::limit($about->description, 60) }}</td>

                        <td>
                            <span class="badge {{ $about->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $about->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.about-us.edit', $about) }}" class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.about-us.destroy', $about) }}" method="POST"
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
            {{ $abouts->links('pagination::bootstrap-4') }}
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();

                let form = this;

                Swal.fire({
                    title: 'Delete About Section?',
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
