@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add College</h4>
        </div>

        <form action="{{ route('admin.colleges.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <select name="study_abroad_country_id" class="form-control mb-3" required>
                    <option value="">Select Country</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}">{{ $country->title }}</option>
                    @endforeach
                </select>

                <input type="text" name="name" class="form-control mb-3" placeholder="College Name" required>

                <input type="text" name="title" class="form-control mb-3" placeholder="Title" required>

                <textarea name="description" id="description" class="form-control mb-3"></textarea>

                <input type="file" name="images[]" multiple class="form-control mb-3">

                <select name="status" class="form-control mb-3">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>


            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.colleges.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
