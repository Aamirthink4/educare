@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Add Gallery Image</h3>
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


        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <div class="form-group mb-3">
                    <label>Title (Optional)</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Special Dish">
                </div>

                <div class="form-group mb-3">
                    <label>Menu Item <span class="text-danger">*</span></label>
                    <select name="menu_item_id" class="form-control" required>
                        <option value="">-- Select Menu Item --</option>
                        @foreach ($menuItems as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>


                <div class="form-group mb-3">
                    <label>Image <span class="text-danger">*</span></label>
                    <input type="file" name="images[]" multiple>
                </div>

                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
