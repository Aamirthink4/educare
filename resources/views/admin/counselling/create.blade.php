@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add Counselling</h4>
        </div>

        <form action="{{ route('admin.counselling.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <label>Step Number</label>
                <input type="number" name="step_number" class="form-control mb-3"
                    placeholder="Enter step number (e.g. 1, 2, 3)" required>


                <label>Title</label>
                <input type="text" name="title" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6"></textarea>


                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3" required>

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
                <a href="{{ route('admin.counselling.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
