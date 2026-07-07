@extends('admin.layouts.master')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Add Service</h4>
    </div>

    <form action="{{ route('admin.service-menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-body">
            <label>Title</label>
            <input type="text" name="title" class="form-control mb-3" required>

            <label>Description</label>
            <textarea id="description" name="description" class="form-control mb-3" rows="5"></textarea>

            <label>Status</label>
            <select name="status" class="form-control mb-3">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('admin.service-menu.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection