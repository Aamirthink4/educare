@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Additional Cost</h4>
    </div>

    <form action="{{ route('admin.mbbs-additional-cost.update',$mbbs_additional_cost) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text"
                    name="title"
                    value="{{ $mbbs_additional_cost->title }}"
                    class="form-control"
                    required>
            </div>


            <div class="form-group mb-3">
                <label>Amount</label>
                <input type="text"
                    name="amount"
                    value="{{ $mbbs_additional_cost->amount }}"
                    class="form-control"
                    required>
            </div>


            <div class="form-group mb-3">

                <label>Status</label>

                <select name="status" class="form-control">

                    <option value="1"
                        {{ $mbbs_additional_cost->status ? 'selected':'' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$mbbs_additional_cost->status ? 'selected':'' }}>
                        Inactive
                    </option>

                </select>

            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('admin.mbbs-additional-cost.index') }}"
                class="btn btn-secondary">
                Back
            </a>

        </div>

    </form>

</div>

@endsection