@extends('admin.layouts.master')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Service Enquiries</h3>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Service</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enquiries as $enquiry)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $enquiry->name }}</td>
                    <td>{{ $enquiry->email }}</td>
                    <td>{{ $enquiry->service->title ?? '-' }}</td>
                    <td>{{ $enquiry->phone }}</td>
                    <td>{{ $enquiry->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.service.enquiries.show',$enquiry->id) }}"
                           class="btn btn-sm btn-primary">View</a>

                        <form action="{{ route('admin.service.enquiries.destroy',$enquiry->id) }}"
                              method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this enquiry?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $enquiries->links() }}
    </div>
</div>
@endsection
