@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit NRI Quota</h4>
    </div>

    <form method="POST" action="{{ route('admin.nri-quota.update',$nri_quota) }}">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text"
                    name="title"
                    value="{{ $nri_quota->title }}"
                    class="form-control"
                    placeholder="Enter Title">
            </div>

            <div class="form-group mb-3">
                <label>Description</label>
                <textarea id="description" name="description"
                    class="form-control"
                    rows="6"
                    placeholder="Enter Description">{{ $nri_quota->description }}</textarea>
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $nri_quota->status ? 'selected':'' }}>Active</option>
                    <option value="0" {{ !$nri_quota->status ? 'selected':'' }}>Inactive</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Update</button>
        </div>

    </form>

</div>

@endsection