@extends('admin.layouts.master')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Service Enquiry Details</h3>
    </div>

    <div class="card-body">
        <p><strong>Name:</strong> {{ $enquiry->name }}</p>
        <p><strong>Email:</strong> {{ $enquiry->email }}</p>
        <p><strong>Phone:</strong> {{ $enquiry->phone }}</p>
        <p><strong>Nationality:</strong> {{ $enquiry->nationality }}</p>
        <p><strong>Service:</strong> {{ $enquiry->service->title ?? '-' }}</p>
        <p><strong>Message:</strong> {{ $enquiry->message }}</p>

        <a href="{{ route('admin.service.enquiries.index') }}"
           class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
