@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add NRI Quota Content</h4>
    </div>

    <form method="POST" action="{{ route('admin.nri-quota.store') }}">
        @csrf

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text"
                    name="title"
                    class="form-control"
                    placeholder="Enter Title">
            </div>

            <div class="form-group mb-3">
                <label>Description</label>
                <textarea id="description" name="description"
                    class="form-control"
                    rows="6"
                    placeholder="Enter Description"></textarea>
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
        </div>

    </form>

</div>

@endsection