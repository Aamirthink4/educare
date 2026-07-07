@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4>Edit Testimonial</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Country --}}
                    <div class="mb-3">
                        <label>Study Abroad Country</label>
                        <select name="study_abroad_country_id" class="form-control" required>
                            <option value="">Select Country</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}"
                                    {{ $testimonial->study_abroad_country_id == $country->id ? 'selected' : '' }}>
                                    {{ $country->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ $testimonial->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Message *</label>
                        <textarea name="message" id="description" rows="4" class="form-control" required>
{{ $testimonial->message }}
                    </textarea>
                    </div>

                    <div class="mb-3">
                        <label>Rating *</label>
                        <select name="rating" class="form-control">
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ $testimonial->rating == $i ? 'selected' : '' }}>
                                    {{ $i }} Star
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Image</label><br>
                        @if ($testimonial->image)
                            <img src="{{ asset('storage/' . $testimonial->image) }}" width="80" class="mb-2">
                        @endif
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $testimonial->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$testimonial->status ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <button class="btn btn-success">Update Testimonial</button>
                </form>
            </div>
        </div>
    </div>
@endsection
