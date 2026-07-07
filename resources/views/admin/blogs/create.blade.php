@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add Blog</h4>
        </div>

        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">

                <label>Title</label>
                <input type="text" name="title" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="short_description" id="description" class="form-control mb-3"></textarea>

                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3">

                <label>Status</label>
                <select name="status" class="form-control mb-3">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@endsection
