@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>MBBS Fee Abroad</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.mbbs-fee-abroad.store') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       placeholder="Enter Title">
            </div>

            <div class="form-group mb-3">
                <label>Description</label>
                <textarea id="description" name="description"
                          class="form-control"
                          rows="4"
                          placeholder="Enter Description"></textarea>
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