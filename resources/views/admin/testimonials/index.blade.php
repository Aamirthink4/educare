@extends('admin.layouts.master')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>Testimonials</h4>
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
                + Add Testimonial
            </a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($testimonials as $key => $testimonial)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            @if ($testimonial->image)
                                <img src="{{ asset('storage/' . $testimonial->image) }}" width="60">
                            @endif
                        </td>
                        <td>{{ $testimonial->name }}</td>
                        <td>
                            @for ($i = 1; $i <= 5; $i++)
                                <i
                                    class="fa-solid fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                            @endfor
                        </td>



                        <td>
                            <span class="badge {{ $testimonial->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $testimonial->status ? 'Available' : 'Unavailable' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}"
                                class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST"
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
            {{ $testimonials->links('pagination::bootstrap-4') }}
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();

                let form = this;

                Swal.fire({
                    title: 'Delete Testimonial?',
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
