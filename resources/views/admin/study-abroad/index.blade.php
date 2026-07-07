@extends('admin.layouts.master')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Study Abroad</h4>
        <a href="{{ route('admin.study-abroad.create') }}" class="btn btn-primary">
            Add Study Abroad
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Banner</th>
                <th>Banner Title</th>
                <th>MBBS Title</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($items as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($item->banner_image)
                    <img src="{{ asset('storage/'.$item->banner_image) }}" width="80">
                    @endif
                </td>

                <td>{{ $item->banner_title }}</td>

                <td>{{ $item->mbbs_admission_title }}</td>

                <td>
                    <span class="badge {{ $item->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $item->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>

                <td>

                    <a href="{{ route('admin.study-abroad.edit',$item) }}"
                        class="btn btn-primary btn-sm">Edit</a>

                    <form action="{{ route('admin.study-abroad.destroy',$item) }}"
                        method="POST" class="d-inline">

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