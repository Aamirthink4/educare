@extends('admin.layouts.master')

@section('content')
<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>MBBS Abroad vs India Fees Comparison</h4>
        <a href="{{ route('admin.mbbs-comparison.create') }}" class="btn btn-primary">
            Add 
        </a>
    </div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>University</th>
            <th>Country</th>
            <th>Fees Abroad</th>
            <th>Fees India</th>
            <th>Status</th>
            <th width="180">Action</th>
        </tr>
    </thead>

    <tbody>
    @foreach($items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->university }}</td>
            <td>{{ $item->country }}</td>
            <td>₹ {{ $item->fees_abroad }}</td>
            <td>₹ {{ $item->fees_india }}</td>

            <td>
                <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                    {{ $item->status ? 'Active':'Inactive' }}
                </span>
            </td>

            <td>
                <a href="{{ route('admin.mbbs-comparison.edit',$item) }}"
                    class="btn btn-sm btn-primary">Edit</a>

                <form action="{{ route('admin.mbbs-comparison.destroy',$item) }}"
                    method="POST" class="d-inline">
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