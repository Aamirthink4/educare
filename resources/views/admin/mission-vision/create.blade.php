@extends('admin.layouts.master')

@section('content')
<div class="card p-4">
    <h4>Add Mission / Vision</h4>

    <form action="{{ route('admin.mission-vision.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Type</label>
            <select name="type" class="form-control">
                <option value="mission">Mission</option>
                <option value="vision">Vision</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" id="description" class="form-control mb-3" rows="6"></textarea>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection