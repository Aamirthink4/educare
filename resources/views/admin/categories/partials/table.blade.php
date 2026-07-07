<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Status</th>
            <th width="150">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($categories as $category)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <span class="badge {{ $category->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $category->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                        class="d-inline delete-form">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger delete-btn">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">No categories found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $categories->links('pagination::bootstrap-4') }}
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
