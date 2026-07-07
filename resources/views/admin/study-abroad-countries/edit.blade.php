@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit Study Abroad Country</h4>
        </div>

        <form action="{{ route('admin.study-abroad-countries.update', $study_abroad_country) }}" method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group mb-3">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $study_abroad_country->title }}" class="form-control mb-3"
                        required>
                </div>

                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" id="description" class="form-control mb-3" rows="6">
                    {!! $study_abroad_country->description !!}
                </textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Image1</label>
                    <input type="file" name="image1" class="form-control mb-3">
                    <img src="{{ asset('storage/' . $study_abroad_country->image1) }}" width="120" class="mb-3">
                </div>

                <div class="form-group mb-3">
                    <label>Image2</label>
                    <input type="file" name="image2" class="form-control mb-3">
                    <img src="{{ asset('storage/' . $study_abroad_country->image2) }}" width="120" class="mb-3">
                </div>

                <div class="form-group mb-3">
                    <label>Flag Icon</label>
                    <input type="file" name="flag" class="form-control mb-3">

                    @if($study_abroad_country->flag)
                        <img src="{{ asset('storage/' . $study_abroad_country->flag) }}" width="60">
                    @endif
                </div>

                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $study_abroad_country->status ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ !$study_abroad_country->status ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.study-abroad-countries.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
