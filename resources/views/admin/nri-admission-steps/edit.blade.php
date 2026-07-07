@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Admission Step</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.nri-admission-steps.update',$nri_admission_step) }}">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Admission Step</label>
                <input type="text"
                    name="step"
                    value="{{ $nri_admission_step->step }}"
                    class="form-control"
                    placeholder="Enter Admission Step">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">

                    <option value="1"
                        {{ $nri_admission_step->status ? 'selected':'' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$nri_admission_step->status ? 'selected':'' }}>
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