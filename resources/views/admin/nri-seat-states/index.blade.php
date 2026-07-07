@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>NRI Seat State Wise</h4>

        <a href="{{ route('admin.nri-seat-states.create') }}"
            class="btn btn-primary">
            Add
        </a>

    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>#</th>
                <th>State</th>
                <th>No of Seats</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($items as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->state }}</td>
                <td>{{ $item->seats }}</td>

                <td>
                    <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                        {{ $item->status ? 'Active':'Inactive' }}
                    </span>
                </td>

                <td>

                    <a href="{{ route('admin.nri-seat-states.edit',$item) }}"
                        class="btn btn-sm btn-primary">
                        Edit
                    </a>

                    <form action="{{ route('admin.nri-seat-states.destroy',$item) }}"
                        method="POST" class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    {{ $items->links() }}

</div>

@endsection