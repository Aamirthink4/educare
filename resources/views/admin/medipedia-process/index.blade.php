@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">

        <h4>Medipedia Selection Process</h4>

        <a href="{{ route('admin.medipedia-process.create') }}"
            class="btn btn-primary">
            Add
        </a>

    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>#</th>
                <th>Point</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($items as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->point }}</td>

                <td>
                    <span class="badge {{ $item->status ? 'bg-success':'bg-danger' }}">
                        {{ $item->status ? 'Active':'Inactive' }}
                    </span>
                </td>

                <td>

                    <a href="{{ route('admin.medipedia-process.edit',$item) }}"
                        class="btn btn-sm btn-primary">
                        Edit
                    </a>

                    <form action="{{ route('admin.medipedia-process.destroy',$item) }}"
                        method="POST"
                        class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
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