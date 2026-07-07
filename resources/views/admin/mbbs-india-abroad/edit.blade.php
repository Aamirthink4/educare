@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit India vs Abroad</h4>
    </div>

    <form action="{{ route('admin.mbbs-india-abroad.update',$mbbs_india_abroad) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Parameter</label>
                <input type="text"
                    name="parameter"
                    value="{{ $mbbs_india_abroad->parameter }}"
                    class="form-control"
                    required>
            </div>


            <div class="form-group mb-3">
                <label>India</label>
                <input type="text"
                    name="india"
                    value="{{ $mbbs_india_abroad->india }}"
                    class="form-control"
                    required>
            </div>


            <div class="form-group mb-3">
                <label>Abroad</label>
                <input type="text"
                    name="abroad"
                    value="{{ $mbbs_india_abroad->abroad }}"
                    class="form-control"
                    required>
            </div>


            <div class="form-group mb-3">

                <label>Status</label>

                <select name="status" class="form-control">

                    <option value="1"
                        {{ $mbbs_india_abroad->status ? 'selected':'' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$mbbs_india_abroad->status ? 'selected':'' }}>
                        Inactive
                    </option>

                </select>

            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('admin.mbbs-india-abroad.index') }}"
                class="btn btn-secondary">
                Back
            </a>

        </div>

    </form>

</div>

@endsection