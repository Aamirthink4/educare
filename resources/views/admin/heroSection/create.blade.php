@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add Hero Section</h4>
        </div>

        <form action="{{ route('admin.hero-section.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <label>Badge Text</label>
                <input type="text" name="badge_text" class="form-control mb-3" required>

                <label>Title</label>
                <input type="text" name="title" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6"></textarea>


                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3" required>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.hero-section.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
