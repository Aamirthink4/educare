@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Top University Abroad</h4>
    </div>

    <form action="{{ route('admin.top-universities.update',$top_university) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>University Name</label>
                <input type="text" 
                    name="university"
                    value="{{ $top_university->university }}"
                    class="form-control"
                    placeholder="Enter University Name">
            </div>

            <div class="form-group mb-3">
                <label>Country</label>
                <input type="text" 
                    name="country"
                    value="{{ $top_university->country }}"
                    class="form-control"
                    placeholder="Enter Country">
            </div>

            <div class="form-group mb-3">
                <label>Fees</label>
                <input type="text" 
                    name="fees"
                    value="{{ $top_university->fees }}"
                    class="form-control"
                    placeholder="Enter Fees">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $top_university->status ? 'selected':'' }}>Active</option>
                    <option value="0" {{ !$top_university->status ? 'selected':'' }}>Inactive</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Update</button>
        </div>

    </form>

</div>

@endsection