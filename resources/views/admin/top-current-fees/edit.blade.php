@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Top University Current Fees</h4>
    </div>

    <form action="{{ route('admin.top-current-fees.update',$top_current_fee) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>University Name</label>
                <input type="text" 
                    name="university"
                    value="{{ $top_current_fee->university }}"
                    class="form-control"
                    placeholder="Enter University Name">
            </div>

            <div class="form-group mb-3">
                <label>Country</label>
                <input type="text" 
                    name="country"
                    value="{{ $top_current_fee->country }}"
                    class="form-control"
                    placeholder="Enter Country">
            </div>

            <div class="form-group mb-3">
                <label>Fees (INR)</label>
                <input type="text" 
                    name="fees_inr"
                    value="{{ $top_current_fee->fees_inr }}"
                    class="form-control"
                    placeholder="Enter Fees in INR">
            </div>

            <div class="form-group mb-3">
                <label>Fees (USD)</label>
                <input type="text" 
                    name="fees_usd"
                    value="{{ $top_current_fee->fees_usd }}"
                    class="form-control"
                    placeholder="Enter Fees in USD">
            </div>

            <div class="form-group mb-3">
                <label>Year</label>
                <input type="number" 
                    name="year"
                    value="{{ $top_current_fee->year }}"
                    class="form-control"
                    placeholder="Enter Year">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $top_current_fee->status ? 'selected':'' }}>Active</option>
                    <option value="0" {{ !$top_current_fee->status ? 'selected':'' }}>Inactive</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Update</button>
        </div>

    </form>

</div>

@endsection