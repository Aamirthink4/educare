@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Conversion Point</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.nri-conversion.update',$nri_conversion) }}">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Conversion Point</label>
                <input type="text"
                    name="point"
                    value="{{ $nri_conversion->point }}"
                    class="form-control"
                    placeholder="Enter Conversion Point">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">

                    <option value="1"
                        {{ $nri_conversion->status ? 'selected':'' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$nri_conversion->status ? 'selected':'' }}>
                        Inactive
                    </option>

                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">
                Update
            </button>
        </div>

    </form>

</div>

@endsection