@extends('admin.layouts.master')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Application Details</h4>
    </div>

    <div class="card-body">

        <p><strong>Name:</strong> {{ $application->name }}</p>
        <p><strong>Father Name:</strong> {{ $application->father_name }}</p>
        <p><strong>DOB:</strong> {{ $application->dob }}</p>
        <p><strong>Gender:</strong> {{ $application->gender }}</p>
        <p><strong>Nationality:</strong> {{ $application->nationality }}</p>
        <p><strong>Category:</strong> {{ $application->category }}</p>        
        <p><strong>PwD:</strong> {{ $application->is_pwd }}</p>
        <p><strong>Phone:</strong> {{ $application->phone }}</p>
        <p><strong>Email:</strong> {{ $application->email }}</p>
        <p><strong>Parent Mobile:</strong> {{ $application->parent_mobile }}</p>
        <p><strong>Aadhaar No.:</strong> {{ $application->aadhaar_numbetr ?? '' }}</p>
        <p><strong>Permanent Address:</strong> {{ $application->permanent_address }}</p>
        <p><strong>Correspondence Address:</strong> {{ $application->correspondence_address }}</p>
        <p><strong>State:</strong> {{ $application->state }}</p>
        <p><strong>District:</strong> {{ $application->district }}</p>
        <p><strong>Pincode:</strong> {{ $application->pincode }}</p>
        <p><strong>Class 10 Board :</strong> {{ $application->class10_board }}</p>
        <p><strong>Class 10 Year:</strong> {{ $application->class10_year }}</p>
        <p><strong>Class 10 Percentage:</strong> {{ $application->class10_percentage }}</p>
        <p><strong>Class 12 Board:</strong> {{ $application->class12_board }}</p>
        <p><strong>Class 12 Year:</strong> {{ $application->class12_year }}</p>
        <p><strong>Class 12 Percentage:</strong> {{ $application->class12_percentage }}</p>
        <p><strong>Subjects:</strong> {{ $application->Subjects }}</p>
        <hr>

        <h5>Uploaded Documents</h5>

        @if($application->photo)
            <p>Photo: <a href="{{ asset('storage/'.$application->photo) }}" target="_blank">View</a></p>
        @endif
        @if($application->signature)
            <p>Signature: <a href="{{ asset('storage/'.$application->signature) }}" target="_blank">View</a></p>
        @endif
        @if($application->thumb)
            <p>Thumb: <a href="{{ asset('storage/'.$application->thumb) }}" target="_blank">View</a></p>
        @endif

        @if($application->class10_certificate)
            <p>Class 10 Certificate: 
                <a href="{{ asset('storage/'.$application->class10_certificate) }}" target="_blank">
                    View
                </a>
            </p>
        @endif
        @if($application->category_certificate)
            <p>Category Certificate: 
                <a href="{{ asset('storage/'.$application->category_certificate) }}" target="_blank">
                    View
                </a>
            </p>
        @endif
        @if($application->neet_certificate)
            <p>Neet Certificate: 
                <a href="{{ asset('storage/'.$application->neet_certificate) }}" target="_blank">
                    View
                </a>
            </p>
        @endif
        @if($application->pwd_certificate)
            <p>PwD Certificate: 
                <a href="{{ asset('storage/'.$application->pwd_certificate) }}" target="_blank">
                    View
                </a>
            </p>
        @endif

    </div>
</div>
@endsection