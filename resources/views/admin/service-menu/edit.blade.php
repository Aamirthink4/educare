@extends('admin.layouts.master')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Service</h4>
    </div>

    <form action="{{ route('admin.service-menu.update', $service_menu) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">

            <label>Title</label>
            <input type="text" name="title" value="{{ $service_menu->title }}" class="form-control mb-3" required>

            <label>Description</label>
            <textarea id="description" name="description" class="form-control mb-3">{{ $service_menu->description }}</textarea>

            <label>Status</label>
            <select name="status" class="form-control mb-3">
                <option value="1" {{ $service_menu->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$service_menu->status ? 'selected' : '' }}>Inactive</option>
            </select>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.service-menu.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection