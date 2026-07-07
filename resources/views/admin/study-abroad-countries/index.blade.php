@extends('admin.layouts.master')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>Study Abroad Countries</h4>
            <a href="{{ route('admin.study-abroad-countries.create') }}" class="btn btn-primary">Add Country</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image1</th>
                    <th>Image2</th>
                    <th>Flag</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($countries as $country)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $country->image1) }}" width="80">
                        </td>
                        <td>
                            <img src="{{ asset('storage/' . $country->image2) }}" width="80">
                        </td>
                        <td>
                            @if($country->flag)
                                <img src="{{ asset('storage/' . $country->flag) }}" width="40">
                            @endif
                        </td>
                        <td>{{ $country->title }}</td>
                        <td>{{ Str::limit($country->description, 60) }}</td>
                        <td>
                            <span class="badge {{ $country->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $country->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.study-abroad-countries.edit', $country) }}"
                                class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.study-abroad-countries.destroy', $country) }}" method="POST"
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
            {{ $countries->links('pagination::bootstrap-4') }}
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
