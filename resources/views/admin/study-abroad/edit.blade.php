@extends('admin.layouts.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Study Abroad</h4>
    </div>

    <form method="POST"
        action="{{ route('admin.study-abroad.update',$study_abroad) }}"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- Banner Image --}}
            <div class="form-group mb-3">
                <label>Banner Image</label>

                @if($study_abroad->banner_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$study_abroad->banner_image) }}"
                        width="150"
                        class="border rounded">
                </div>
                @endif

                <input type="file"
                    name="banner_image"
                    class="form-control">

            </div>

            {{-- Banner Title --}}
            <div class="form-group mb-3">
                <label>Banner Title</label>
                <input type="text"
                    name="banner_title"
                    value="{{ $study_abroad->banner_title }}"
                    class="form-control">
            </div>

            {{-- Banner Subtitle --}}
            <div class="form-group mb-3">
                <label>Banner Subtitle</label>
                <input type="text"
                    name="banner_subtitle"
                    value="{{ $study_abroad->banner_subtitle }}"
                    class="form-control">
            </div>

            {{-- MBBS Title --}}
            <div class="form-group mb-3">
                <label>MBBS Admission Title</label>
                <input type="text"
                    name="mbbs_admission_title"
                    value="{{ $study_abroad->mbbs_admission_title }}"
                    class="form-control">
            </div>

            {{-- MBBS Description --}}
            <div class="form-group mb-3">
                <label>MBBS Admission Description</label>
                <textarea name="mbbs_admission_description"
                    class="form-control"
                    rows="6">{{ $study_abroad->mbbs_admission_description }}</textarea>
            </div>

            {{-- Status --}}
            <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">

                    <option value="1"
                        {{ $study_abroad->status ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$study_abroad->status ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>
            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('admin.study-abroad.index') }}"
                class="btn btn-secondary">
                Back
            </a>

        </div>

    </form>

</div>

@endsection