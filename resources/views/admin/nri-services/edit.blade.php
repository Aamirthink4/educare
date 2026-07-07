@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <h4>Edit Service</h4>

    <form method="POST"
        action="{{ route('admin.nri-services.update',$nri_service) }}">

        @csrf
        @method('PUT')

        <label>Title</label>

        <input type="text"
            name="title"
            value="{{ $nri_service->title }}"
            class="form-control mb-3">

        <label>Description</label>

        <textarea
            name="description"
            class="form-control"
            rows="5">{{ $nri_service->description }}</textarea>

        <select name="status"
            class="form-control mt-3">

            <option value="1"
                {{ $nri_service->status ? 'selected':'' }}>
                Active
            </option>

            <option value="0"
                {{ !$nri_service->status ? 'selected':'' }}>
                Inactive
            </option>

        </select>

        <button class="btn btn-primary mt-3">
            Update
        </button>

    </form>

</div>

@endsection