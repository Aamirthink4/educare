@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <h4>Add Top MBBS Universities Abroad</h4>

    <form method="POST"
        action="{{ route('admin.top-abroad-universities.store') }}">

        @csrf

        {{-- University Name --}}
        <div class="mb-3">
            <label class="form-label">University Name</label>
            <input type="text"
                name="university"
                class="form-control"
                placeholder="Enter University Name">
        </div>


        {{-- College Type --}}
        <div class="mb-3">
            <label class="form-label">College Type</label>
            <input type="text"
                name="college_type"
                class="form-control"
                placeholder="Enter College Type">
        </div>


        {{-- Tuition Fees --}}
        <div class="mb-3">
            <label class="form-label">Tuition Fees</label>
            <input type="text"
                name="tuition_fees"
                class="form-control"
                placeholder="Enter Tuition Fees">
        </div>


        {{-- Remarks --}}
        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <input type="text"
                name="remarks"
                class="form-control"
                placeholder="Enter Remarks">
        </div>


        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>


        <button class="btn btn-primary">
            Save
        </button>

    </form>

</div>

@endsection