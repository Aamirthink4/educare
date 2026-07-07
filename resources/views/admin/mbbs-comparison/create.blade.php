@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add Comparison Data</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.mbbs-comparison.store') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label>University Name</label>
                <input type="text" 
                       name="university"
                       class="form-control"
                       placeholder="Enter University Name">
            </div>

            <div class="form-group mb-3">
                <label>Country</label>
                <input type="text" 
                       name="country"
                       class="form-control"
                       placeholder="Enter Country">
            </div>

            <div class="form-group mb-3">
                <label>Fees Abroad / Year</label>
                <input type="text" 
                       name="fees_abroad"
                       class="form-control"
                       placeholder="Enter Fees Abroad">
            </div>

            <div class="form-group mb-3">
                <label>Fees India / Year</label>
                <input type="text" 
                       name="fees_india"
                       class="form-control"
                       placeholder="Enter Fees India">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <button class="btn btn-primary mt-3">Save</button>

        </form>
    </div>

</div>

@endsection