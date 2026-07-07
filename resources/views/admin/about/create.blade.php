@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add About Us</h4>
        </div>

        <form action="{{ route('admin.about-us.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <label>Title</label>
                <input type="text" name="title" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6"></textarea>


                {{-- Image 1 --}}
                <label>Image 1</label>
                <input type="file" name="image1" class="form-control mb-3" required>

                {{-- Image 2 --}}
                <label>Image 2</label>
                <input type="file" name="image2" class="form-control mb-3">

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
                <a href="{{ route('admin.about-us.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
