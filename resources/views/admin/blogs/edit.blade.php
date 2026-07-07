@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit Blog</h4>
        </div>

        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="card-body">

                <label>Title</label>
                <input type="text" name="title" value="{{ $blog->title }}" class="form-control mb-3">

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6">
                    {!! $blog->description !!}
                </textarea>

                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3">
                @if ($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}" width="120">
                @endif

                <label>Status</label>
                <select name="status" class="form-control mb-3">
                    <option value="1" {{ $blog->status ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$blog->status ? 'selected' : '' }}>Inactive</option>
                </select>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
