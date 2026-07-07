@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add India vs Abroad</h4>
    </div>

    <form action="{{ route('admin.mbbs-india-abroad.store') }}"
        method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Parameter</label>
                <input type="text"
                    name="parameter"
                    class="form-control"
                    placeholder="Total Fee"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>India</label>
                <input type="text"
                    name="india"
                    class="form-control"
                    placeholder="₹60L – ₹1Cr"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Abroad</label>
                <input type="text"
                    name="abroad"
                    class="form-control"
                    placeholder="₹20L – ₹35L"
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

            <a href="{{ route('admin.mbbs-india-abroad.index') }}"
                class="btn btn-secondary">
                Back
            </a>

        </div>

    </form>

</div>

@endsection