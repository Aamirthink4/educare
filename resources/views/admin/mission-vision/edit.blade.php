@extends('admin.layouts.master')

@section('content')
<div class="card p-4">
    <h4>Edit Mission / Vision</h4>

    <form action="{{ route('admin.mission-vision.update', $mission_vision->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Type</label>
            <select name="type" class="form-control">
                <option value="mission" {{ $mission_vision->type == 'mission' ? 'selected' : '' }}>Mission</option>
                <option value="vision" {{ $mission_vision->type == 'vision' ? 'selected' : '' }}>Vision</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ $mission_vision->title }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" id="description" class="form-control mb-3" rows="6">
                    {!! $mission_vision->description !!}
            </textarea>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ $mission_vision->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$mission_vision->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection