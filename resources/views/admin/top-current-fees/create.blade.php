@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add Top University Current Fees</h4>
    </div>

    <form action="{{ route('admin.top-current-fees.store') }}" method="POST">
        @csrf

        <div class="card-body">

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
                <label>Fees (INR)</label>
                <input type="text" 
                    name="fees_inr"
                    class="form-control"
                    placeholder="Enter Fees in ₹">
            </div>

            <div class="form-group mb-3">
                <label>Fees (USD)</label>
                <input type="text" 
                    name="fees_usd"
                    class="form-control"
                    placeholder="Enter Fees in $">
            </div>

            <div class="form-group mb-3">
                <label>Year</label>
                <input type="number" 
                    name="year"
                    class="form-control"
                    placeholder="Enter Year (e.g. 2026)">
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