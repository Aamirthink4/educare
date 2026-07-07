@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <h4>Add Service</h4>

    <form method="POST"
        action="{{ route('admin.nri-services.store') }}">

        @csrf

        <label>Title</label>

        <input type="text"
            name="title"
            class="form-control mb-3">

        <label>Description</label>

        <textarea
            name="description"
            class="form-control"
            rows="5"></textarea>

        <select name="status"
            class="form-control mt-3">

            <option value="1">Active</option>
            <option value="0">Inactive</option>

        </select>

        <button class="btn btn-primary mt-3">
            Save
        </button>

    </form>

</div>

@endsection