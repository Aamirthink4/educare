@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit College</h4>
        </div>

        <form action="{{ route('admin.colleges.update', $college) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- Country --}}
                <div class="form-group mb-3">
                    <label>Study Abroad Country</label>
                    <select name="study_abroad_country_id" class="form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"
                                {{ $college->study_abroad_country_id == $country->id ? 'selected' : '' }}>
                                {{ $country->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Name --}}
                <div class="form-group mb-3">
                    <label>College Name</label>
                    <input type="text" name="name" value="{{ $college->name }}" class="form-control" required>
                </div>

                {{-- Title --}}
                <div class="form-group mb-3">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $college->title }}" class="form-control" required>
                </div>

                {{-- Description --}}
                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" id="description" class="form-control" rows="6">{!! $college->description !!}</textarea>
                </div>

                {{-- Upload Images --}}
                <div class="form-group mb-3">
                    <label>Add More Images</label>
                    <input type="file" name="images[]" class="form-control" multiple>
                </div>

                {{-- Status --}}
                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $college->status ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ !$college->status ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.colleges.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
        @if (!empty($college->images))
            <div class="card mt-3">
                <div class="card-body">
                    <label>Existing Images</label>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($college->images as $img)
                            <div style="position: relative;">
                                <img src="{{ asset('storage/' . $img) }}" width="120" class="rounded border">

                                <form action="{{ route('admin.colleges.image.delete', $college) }}" method="POST"
                                    style="position:absolute; top:0; right:0;">
                                    @csrf
                                    @method('DELETE')

                                    <input type="hidden" name="image" value="{{ $img }}">

                                    <button type="submit" class="btn btn-danger btn-sm">×</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    </div>
@endsection
