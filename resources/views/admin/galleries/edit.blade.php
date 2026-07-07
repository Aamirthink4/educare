@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Gallery Image</h3>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group mb-3">
                    <label>Title (Optional)</label>
                    <input type="text" name="title" value="{{ $gallery->title }}" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Menu Item <span class="text-danger">*</span></label>
                    <select name="menu_item_id" class="form-control" required>
                        <option value="">-- Select Menu Item --</option>
                        @foreach ($menuItems as $item)
                            <option value="{{ $item->id }}" {{ $gallery->menu_item_id == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Image</label><br>
                    @if ($gallery->images)
                        <img src="{{ asset('storage/' . $gallery->images) }}" width="100" class="mb-2">
                    @endif
                    <input type="file" name="images" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $gallery->status ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ !$gallery->status ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
