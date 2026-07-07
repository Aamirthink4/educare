@extends('admin.layouts.master')

@section('content')
<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Country Wise MBBS Fee</h4>
        <a href="{{ route('admin.mbbs-country-fee.create') }}" class="btn btn-primary">
            Add Country Fee
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Country</th>
                <th>Total Fee</th>
                <th>Duration</th>
                <th>Medium</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($items as $item)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->country }}</td>
                <td>{{ $item->total_fee }}</td>
                <td>{{ $item->duration }}</td>
                <td>{{ $item->medium }}</td>

                <td>
                    <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                        {{ $item->status ? 'Active':'Inactive' }}
                    </span>
                </td>

                <td>

                    <a href="{{ route('admin.mbbs-country-fee.edit',$item) }}"
                        class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('admin.mbbs-country-fee.destroy',$item) }}"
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