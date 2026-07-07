@extends('admin.layouts.master')

@section('content')
<div class="card">
    
    <div class="card-header d-flex justify-content-between">
    <h4>Apply Now Details</h4>
    <a href="{{ route('admin.apply-now.export') }}" 
       class="btn btn-success btn-sm">
        Export Excel
    </a>
</div>

    <div class="card-body">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>DOB</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($applications as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $app->name }}</td>
                    <td>{{ $app->phone }}</td>
                    <td>{{ $app->email }}</td>
                    <td>{{ $app->dob }}</td>
                    <td>{{ $app->category }}</td>
                    <td>
                        <a href="{{ route('admin.apply-now.show',$app->id) }}" class="btn btn-info btn-sm">View</a>

                        <form action="{{ route('admin.apply-now.destroy',$app->id) }}" 
                              method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this application?')" 
                                    class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $applications->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection