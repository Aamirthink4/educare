@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Menu Item</h3>
        </div>

        <form action="{{ route('admin.menu-items.update', $menuItem) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $menuItem->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Item Name</label>
                    <input type="text" name="name" value="{{ $menuItem->name }}" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" value="{{ $menuItem->price }}" class="form-control"
                        required>
                </div>

                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $menuItem->description }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control">
                    @if ($menuItem->image)
                        <img src="{{ asset('storage/' . $menuItem->image) }}" width="80" class="mt-2">
                    @endif
                </div>

                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $menuItem->status ? 'selected' : '' }}>
                            Available
                        </option>
                        <option value="0" {{ !$menuItem->status ? 'selected' : '' }}>
                            Unavailable
                        </option>
                    </select>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.menu-items.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
