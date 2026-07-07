<table class="table table-bordered mb-0">
    <thead>
        <tr>
            <th width="80">Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Status</th>
            <th width="120">Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($menuItems as $item)
            <tr>
                <td>
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" width="60">
                    @endif
                </td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category->name }}</td>
                <td>₹{{ $item->price }}</td>
                <td>
                    <span class="badge {{ $item->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $item->status ? 'Available' : 'Unavailable' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('admin.menu-items.destroy', $item) }}" method="POST"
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
                <td colspan="6" class="text-center">No menu items found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $menuItems->links('pagination::bootstrap-4') }}
</div>
@push('scripts')
    <script>
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Delete Menu Item?',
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
