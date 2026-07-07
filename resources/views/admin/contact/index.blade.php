@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Contact Messages</h4>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Country</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $msg)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $msg->name }}</td>
                            <td>{{ $msg->email }}</td>
                            <td>{{ $msg->phone }}</td>
                            <td>{{ $msg->country->title ?? '' }}</td>
                            <td>{{ $msg->message }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $messages->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
