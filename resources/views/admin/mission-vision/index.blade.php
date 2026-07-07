@extends('admin.layouts.master')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Mission & Vision</h4>
        <a href="{{ route('admin.mission-vision.create') }}" class="btn btn-primary">+ Add</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Type</th>
                <th>Title</th>
                <th>Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $key => $item)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ ucfirst($item->type) }}</td>
                <td>{{ $item->title }}</td>
                <td>
                    <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                        {{ $item->status ? 'Active':'Inactive' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.mission-vision.edit',$item->id) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('admin.mission-vision.destroy',$item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $items->links() }}
</div>
@endsection