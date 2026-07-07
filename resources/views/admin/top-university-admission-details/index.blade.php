@extends('admin.layouts.master')

@section('content')
<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Top MBBS Universities Abroad – Fees & Admission Details</h4>
        <a href="{{ route('admin.top-university-admission-details.create') }}" class="btn btn-primary">Add New</a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Sr. No.</th>
            <th>University Name</th>
            <th>Country</th>
            <th>Institute Type</th>
            <th>Establishment</th>
            <th>MBBS Seats</th>
            <th>Admission Process</th>
            <th>Tuition Fees</th>
            <th>Expected NEET Score</th>
            <th>Status</th>
            <th width="180">Action</th>
        </tr>
    </thead>

    <tbody>
    @foreach($items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->university_name }}</td>
            <td>{{ $item->country }}</td>
            <td>{{ $item->institute_type }}</td>
            <td>{{ $item->establishment }}</td>
            <td>{{ $item->mbbs_seats }}</td>
            <td>{{ $item->admission_process }}</td>
            <td>₹ {{ $item->tuition_fees }}</td>
            <td>{{ $item->expected_neet_score }}</td>
            <td>
                <span class="badge {{ $item->status ? 'bg-success' : 'bg-danger' }}">
                    {{ $item->status ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.top-university-admission-details.edit', $item) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('admin.top-university-admission-details.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $items->links() }}

</div>
@endsection