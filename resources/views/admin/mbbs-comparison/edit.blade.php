@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Comparison Data</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.mbbs-comparison.update',$mbbs_comparison) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>University Name</label>
                <input type="text"
                       name="university"
                       value="{{ $mbbs_comparison->university }}"
                       class="form-control"
                       placeholder="Enter University Name">
            </div>

            <div class="form-group mb-3">
                <label>Country</label>
                <input type="text"
                       name="country"
                       value="{{ $mbbs_comparison->country }}"
                       class="form-control"
                       placeholder="Enter Country">
            </div>

            <div class="form-group mb-3">
                <label>Fees Abroad / Year</label>
                <input type="text"
                       name="fees_abroad"
                       value="{{ $mbbs_comparison->fees_abroad }}"
                       class="form-control"
                       placeholder="Enter Fees Abroad">
            </div>

            <div class="form-group mb-3">
                <label>Fees India / Year</label>
                <input type="text"
                       name="fees_india"
                       value="{{ $mbbs_comparison->fees_india }}"
                       class="form-control"
                       placeholder="Enter Fees India">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $mbbs_comparison->status ? 'selected':'' }}>Active</option>
                    <option value="0" {{ !$mbbs_comparison->status ? 'selected':'' }}>Inactive</option>
                </select>
            </div>

            <button class="btn btn-primary mt-3">Update</button>

        </form>
    </div>

</div>

@endsection