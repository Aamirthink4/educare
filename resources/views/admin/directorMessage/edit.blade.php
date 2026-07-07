@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit Director Message</h4>
        </div>

        <form action="{{ route('admin.director-message.update', $director_message) }}" method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="card-body">

                <label>Title</label>
                <input type="text" name="title" value="{{ $director_message->title }}" class="form-control mb-3" required>

                <label>Name</label>
                <input type="text" name="name" value="{{ $director_message->name }}" class="form-control mb-3"
                    required>

                <label>Position</label>
                <input type="text" name="position" value="{{ $director_message->position }}" class="form-control mb-3"
                    required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6">
                    {!! $director_message->description !!}
                </textarea>


                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3">
                <img src="{{ asset('storage/' . $director_message->image) }}" width="120" class="mb-3">

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.hero-section.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
