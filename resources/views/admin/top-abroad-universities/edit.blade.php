@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <h4>Edit Top Universities</h4>

    <form method="POST"
        action="{{ route('admin.top-abroad-universities.update',$top_abroad_university) }}">

        @csrf
        @method('PUT')


        {{-- University Name --}}
        <div class="mb-3">
            <label class="form-label">University Name</label>
            <input type="text"
                name="university"
                value="{{ $top_abroad_university->university }}"
                class="form-control">
        </div>


        {{-- College Type --}}
        <div class="mb-3">
            <label class="form-label">College Type</label>
            <input type="text"
                name="college_type"
                value="{{ $top_abroad_university->college_type }}"
                class="form-control">
        </div>


        {{-- Tuition Fees --}}
        <div class="mb-3">
            <label class="form-label">Tuition Fees</label>
            <input type="text"
                name="tuition_fees"
                value="{{ $top_abroad_university->tuition_fees }}"
                class="form-control">
        </div>


        {{-- Remarks --}}
        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <input type="text"
                name="remarks"
                value="{{ $top_abroad_university->remarks }}"
                class="form-control">
        </div>


        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">

                <option value="1"
                    {{ $top_abroad_university->status ? 'selected':'' }}>
                    Active
                </option>

                <option value="0"
                    {{ !$top_abroad_university->status ? 'selected':'' }}>
                    Inactive
                </option>

            </select>
        </div>


        <button class="btn btn-primary">
            Update
        </button>

    </form>

</div>

@endsection