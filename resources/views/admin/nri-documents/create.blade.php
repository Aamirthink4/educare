@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add NRI Document</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.nri-documents.store') }}">

        @csrf

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Document Name</label>
                <input type="text"
                    name="document"
                    class="form-control"
                    placeholder="Enter Document Name">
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
            <button class="btn btn-primary">
                Save
            </button>
        </div>

    </form>

</div>

@endsection