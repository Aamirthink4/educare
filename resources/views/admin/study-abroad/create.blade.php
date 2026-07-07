@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add Study Abroad</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.study-abroad.store') }}"
        enctype="multipart/form-data">

        @csrf

        <div class="card-body">

            <input type="file" name="banner_image"
                class="form-control mb-3">

            <input type="text"
                name="banner_title"
                class="form-control mb-3"
                placeholder="Banner Title">

            <input type="text"
                name="banner_subtitle"
                class="form-control mb-3"
                placeholder="Banner Subtitle">

            <input type="text"
                name="mbbs_admission_title"
                class="form-control mb-3"
                placeholder="MBBS Admission Title">

            <textarea name="mbbs_admission_description"
                class="form-control mb-3"
                rows="5"
                placeholder="MBBS Admission Description"></textarea>

            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">Save</button>

        </div>

    </form>

</div>

@endsection