@extends('admin.layouts.master')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Service Menu</h4>
        <a href="{{ route('admin.service-menu.create') }}" class="btn btn-primary">Add Service</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Icon</th>
                <th>Description</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($menus as $menu)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $menu->title }}</td>

                    <td>{{ Str::limit($menu->description, 60) }}</td>
                    <td>
                        <span class="badge {{ $menu->status ? 'bg-success' : 'bg-danger' }}">
                            {{ $menu->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.service-menu.edit', $menu) }}" class="btn btn-sm btn-primary">Edit</a>

                        <form action="{{ route('admin.service-menu.destroy', $menu) }}" method="POST" class="d-inline delete-form">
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

    {{ $menus->links('pagination::bootstrap-4') }}
</div>
@endsection