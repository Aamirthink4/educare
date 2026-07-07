@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit NRI Seat State</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.nri-seat-states.update',$nri_seat_state) }}">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>State Name</label>
                <input type="text"
                    name="state"
                    value="{{ $nri_seat_state->state }}"
                    class="form-control"
                    placeholder="Enter State Name">
            </div>

            <div class="form-group mb-3">
                <label>Number of Seats</label>
                <input type="number"
                    name="seats"
                    value="{{ $nri_seat_state->seats }}"
                    class="form-control"
                    placeholder="Enter Number of Seats">
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">

                    <option value="1"
                        {{ $nri_seat_state->status ? 'selected':'' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$nri_seat_state->status ? 'selected':'' }}>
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