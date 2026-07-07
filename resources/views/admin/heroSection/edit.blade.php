@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit Hero Section</h4>
        </div>

        <form action="{{ route('admin.hero-section.update', $hero_section) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="card-body">
                <label>Badge Text</label>
                <input type="text" name="badge_text" value="{{ $hero_section->badge_text }}" class="form-control mb-3"
                    required>

                <label>Title</label>
                <input type="text" name="title" value="{{ $hero_section->title }}" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6">
                    {!! $hero_section->description !!}
                </textarea>

                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3">
                <img src="{{ asset('storage/' . $hero_section->image) }}" width="120" class="mb-3">

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.hero-section.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
