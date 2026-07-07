@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add Country Fee</h4>
    </div>

    <form action="{{ route('admin.mbbs-country-fee.store') }}" method="POST">
        @csrf

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Country Name</label>
                <input type="text" 
                       name="country"
                       class="form-control"
                       placeholder="Enter Country Name">
            </div>

            <div class="form-group mb-3">
                <label>Total Fee</label>
                <input type="text" 
                       name="total_fee"
                       class="form-control"
                       placeholder="Enter Total Fee">
            </div>

            <div class="form-group mb-3">
                <label>Duration</label>
                <input type="text" 
                       name="duration"
                       class="form-control"
                       placeholder="Enter Duration">
            </div>

            <div class="form-group mb-3">
                <label>Medium</label>
                <input type="text" 
                       name="medium"
                       class="form-control"
                       value="English"
                       placeholder="Enter Medium">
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