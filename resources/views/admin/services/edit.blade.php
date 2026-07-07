@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit Service</h4>
        </div>

        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $service->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" id="description" class="form-control mb-3">{!! $service->description !!}</textarea>
                </div>

                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control mb-3">
                    <img src="{{ asset('storage/' . $service->image) }}" width="120" class="mb-3">
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $service->status ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ !$service->status ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
