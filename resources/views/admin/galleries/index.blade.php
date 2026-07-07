@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4>Gallery</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
                Add Image
            </a>
        </div>

        <div class="row">
            @foreach ($galleries as $gallery)
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm">
                        <img src="{{ asset('storage/' . $gallery->images) }}" class="card-img-top"
                            style="height:180px;object-fit:cover;">

                        <div class="card-body p-2 text-center">
                            <p class="mb-1">{{ $gallery->title }}</p>

                            <span class="badge bg-{{ $gallery->status ? 'success' : 'danger' }}">
                                {{ $gallery->status ? 'Active' : 'Inactive' }}
                            </span>

                            <div class="mt-2">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                    class="btn btn-sm btn-primary">Edit</a>

                                <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST"
                                    class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $galleries->links('pagination::bootstrap-4') }}
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();

                let form = this;

                Swal.fire({
                    title: 'Delete Category?',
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
