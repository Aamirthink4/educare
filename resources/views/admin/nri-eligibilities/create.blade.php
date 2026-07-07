@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add NRI Eligibility</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.nri-eligibilities.store') }}">

        @csrf

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Eligibility Point</label>
                <input type="text"
                    name="point"
                    class="form-control"
                    placeholder="Enter Eligibility Point">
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