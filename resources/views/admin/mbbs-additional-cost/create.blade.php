@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add Additional Cost</h4>
    </div>

    <form action="{{ route('admin.mbbs-additional-cost.store') }}"
        method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text"
                    name="title"
                    class="form-control"
                    placeholder="Visa & Passport"
                    required>
            </div>


            <div class="form-group mb-3">
                <label>Amount</label>
                <input type="text"
                    name="amount"
                    class="form-control"
                    placeholder="₹5,000–₹15,000"
                    required>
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

            <a href="{{ route('admin.mbbs-additional-cost.index') }}"
                class="btn btn-secondary">
                Back
            </a>

        </div>

    </form>

</div>

@endsection