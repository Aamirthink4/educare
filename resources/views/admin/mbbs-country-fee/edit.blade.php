@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Country Fee</h4>
    </div>

    <form action="{{ route('admin.mbbs-country-fee.update',$mbbs_country_fee) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Country Name</label>
                <input type="text"
                       name="country"
                       value="{{ $mbbs_country_fee->country }}"
                       class="form-control"
                       placeholder="Enter Country Name">
            </div>

            <div class="form-group mb-3">
                <label>Total Fee</label>
                <input type="text"
                       name="total_fee"
                       value="{{ $mbbs_country_fee->total_fee }}"
                       class="form-control"
                       placeholder="Enter Total Fee">
            </div>

            <div class="form-group mb-3">
                <label>Duration</label>
                <input type="text"
                       name="duration"
                       value="{{ $mbbs_country_fee->duration }}"
                       class="form-control"
                       placeholder="Enter Duration">
            </div>

            <div class="form-group mb-3">
                <label>Medium</label>
                <input type="text"
                       name="medium"
                       value="{{ $mbbs_country_fee->medium }}"
                       class="form-control"
                       placeholder="Enter Medium">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">

                    <option value="1"
                        {{ $mbbs_country_fee->status ? 'selected':'' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$mbbs_country_fee->status ? 'selected':'' }}>
                        Inactive
                    </option>

                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Update</button>
        </div>

    </form>

</div>

@endsection