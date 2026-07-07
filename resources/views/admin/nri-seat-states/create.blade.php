@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add NRI Seat State</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.nri-seat-states.store') }}">

        @csrf

        <div class="card-body">

            <div class="form-group mb-3">
                <label>State Name</label>
                <input type="text"
                    name="state"
                    class="form-control"
                    placeholder="Enter State Name">
            </div>

            <div class="form-group mb-3">
                <label>Number of Seats</label>
                <input type="number"
                    name="seats"
                    class="form-control"
                    placeholder="Enter Number of Seats">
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