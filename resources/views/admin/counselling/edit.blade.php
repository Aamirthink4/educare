@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit Counselling</h4>
        </div>

        <form action="{{ route('admin.counselling.update', $counselling) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <label>Step Number</label>
                <input type="number" name="step_number" class="form-control mb-3"
                    value="{{ old('step_number', $counselling->step_number) }}" required>

                <label>Title</label>
                <input type="text" name="title" value="{{ $counselling->title }}" class="form-control mb-3" required>

                <label>Description</label>
                <textarea name="description" id="description" class="form-control mb-3" rows="6">
                    {!! $counselling->description !!}
                </textarea>


                <label>Image</label>
                <input type="file" name="image" class="form-control mb-3">
                <img src="{{ asset('storage/' . $counselling->image) }}" width="120" class="mb-3">

                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $counselling->status ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ !$counselling->status ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.counselling.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
