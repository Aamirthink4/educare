@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add Study Abroad Country</h4>
        </div>

        <form action="{{ route('admin.study-abroad-countries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <label>Title</label>
                <input type="text" name="title" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3"></textarea>

                <label>Image 1</label>
                <input type="file" name="image1" class="form-control mb-3" required>

                <label>Image 2</label>
                <input type="file" name="image2" class="form-control mb-3">

                <label>Flag Icon</label>
                <input type="file" name="flag" class="form-control mb-3">

                <label>Status</label>
                <select name="status" class="form-control mb-3">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>


            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.study-abroad-countries.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
