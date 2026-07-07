@extends('admin.layouts.master')

@section('content')
<div class="card">

    <div class="card-header">
        <h4>Edit Top MBBS University Abroad</h4>
    </div>

    <form action="{{ route('admin.top-university-admission-details.update', $topUniversityAdmissionDetail) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group mb-3">
                <label>University Name</label>
                <input type="text" 
                    name="university_name" 
                    value="{{ $topUniversityAdmissionDetail->university_name }}" 
                    class="form-control" 
                    placeholder="Enter University Name"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Country</label>
                <input type="text" 
                    name="country" 
                    value="{{ $topUniversityAdmissionDetail->country }}" 
                    class="form-control"
                    placeholder="Enter Country"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Institute Type</label>
                <input type="text" 
                    name="institute_type" 
                    value="{{ $topUniversityAdmissionDetail->institute_type }}" 
                    class="form-control"
                    placeholder="Enter Institute Type"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Establishment Year</label>
                <input type="text" 
                    name="establishment" 
                    value="{{ $topUniversityAdmissionDetail->establishment }}" 
                    class="form-control"
                    placeholder="Enter Establishment Year"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>MBBS Seats</label>
                <input type="number" 
                    name="mbbs_seats" 
                    value="{{ $topUniversityAdmissionDetail->mbbs_seats }}" 
                    class="form-control"
                    placeholder="Enter Number of Seats"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Admission Process</label>
                <input type="text" 
                    name="admission_process" 
                    value="{{ $topUniversityAdmissionDetail->admission_process }}" 
                    class="form-control"
                    placeholder="Enter Admission Process"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Tuition Fees</label>
                <input type="text" 
                    name="tuition_fees" 
                    value="{{ $topUniversityAdmissionDetail->tuition_fees }}" 
                    class="form-control"
                    placeholder="Enter Tuition Fees"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Expected NEET Score</label>
                <input type="text" 
                    name="expected_neet_score" 
                    value="{{ $topUniversityAdmissionDetail->expected_neet_score }}" 
                    class="form-control"
                    placeholder="Enter Expected NEET Score"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $topUniversityAdmissionDetail->status ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$topUniversityAdmissionDetail->status ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Update</button>
        </div>

    </form>

</div>
@endsection