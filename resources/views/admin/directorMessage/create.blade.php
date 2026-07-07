@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add Director Message</h4>
        </div>

        <form action="{{ route('admin.director-message.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <label>Title</label>
                <input type="text" name="title" class="form-control mb-3" required>

                <label>Name</label>
                <input type="text" name="name" class="form-control mb-3" required>

                <label>Position</label>
                <input type="text" name="position" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6"></textarea>


                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3" required>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.director-message.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
