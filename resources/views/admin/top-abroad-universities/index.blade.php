@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Top MBBS Universities Abroad</h4>

        <a href="{{ route('admin.top-abroad-universities.create') }}"
            class="btn btn-primary">
            Add
        </a>
    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>#</th>
                <th>University</th>
                <th>College Type</th>
                <th>Tuition Fees</th>
                <th>Remarks</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($items as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->university }}</td>
                <td>{{ $item->college_type }}</td>
                <td>{{ $item->tuition_fees }}</td>
                <td>{{ $item->remarks }}</td>

                <td>
                    <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                        {{ $item->status ? 'Active':'Inactive' }}
                    </span>
                </td>

                <td>

                    <a href="{{ route('admin.top-abroad-universities.edit',$item) }}"
                        class="btn btn-sm btn-primary">
                        Edit
                    </a>

                    <form action="{{ route('admin.top-abroad-universities.destroy',$item) }}"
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