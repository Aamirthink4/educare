@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit About Us</h4>
        </div>

        <form action="{{ route('admin.about-us.update', $about) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <label>Title</label>
                <input type="text" name="title" value="{{ $about->title }}" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6">
                    {!! $about->description !!}
                </textarea>

                <div class="mb-3">
                    <label>Image1</label>
                    <input type="file" name="image1" class="form-control mb-3">
                    <img src="{{ asset('storage/' . $about->image1) }}" width="120" class="mb-3">
                </div>

                <div class="mb-3">
                    <label>Image2</label>
                    <input type="file" name="image2" class="form-control mb-3">
                    <img src="{{ asset('storage/' . $about->image2) }}" width="120" class="mb-3">
                </div>
                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $about->status ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ !$about->status ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.about-us.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
