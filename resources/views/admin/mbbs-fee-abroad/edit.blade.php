@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>MBBS Fee Abroad</h4>
    </div>

    <form action="{{ route('admin.mbbs-fee-abroad.update',$mbbs_fee_abroad) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text"
                    name="title"
                    value="{{ $mbbs_fee_abroad->title }}"
                    class="form-control"
                    placeholder="Enter Title">
            </div>

            <div class="form-group mb-3">
                <label>Description</label>
                <textarea id="description" name="description"
                    class="form-control"
                    rows="4"
                    placeholder="Enter Description">{{ $mbbs_fee_abroad->description }}</textarea>
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $mbbs_fee_abroad->status ? 'selected':'' }}>Active</option>
                    <option value="0" {{ !$mbbs_fee_abroad->status ? 'selected':'' }}>Inactive</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Update</button>
        </div>

    </form>

</div>

@endsection