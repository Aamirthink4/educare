@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Edit Daily Offer</h4>
        </div>

        <form action="{{ route('admin.daily-offers.update', $dailyOffer) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- Menu Item --}}
                <label>Menu Item</label>
                <select name="menu_item_id" class="form-control mb-3" required>
                    <option value="">Select Menu Item</option>
                    @foreach ($menuItems as $item)
                        <option value="{{ $item->id }}" {{ $dailyOffer->menu_item_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>

                {{-- Discount --}}
                <label>Discount (%)</label>
                <input type="number" name="discount_percent" class="form-control mb-3"
                    value="{{ $dailyOffer->discount_percent }}" min="1" max="100" required>

                {{-- Offer Date --}}
                <label>Offer Date</label>
                <input type="date" name="offer_date" class="form-control mb-3"
                    value="{{ $dailyOffer->offer_date->format('Y-m-d') }}" required>

                {{-- Offer Image - --}}
                <label>Offer Image</label>
                <input type="file" name="image" class="form-control mb-3">

                @if ($dailyOffer->image)
                    <img src="{{ asset('storage/' . $dailyOffer->image) }}" width="120" class="mb-3 rounded">
                @endif

                {{-- Status --}}
                <label>Status</label>
                <select name="status" class="form-control mb-3">
                    <option value="1" {{ $dailyOffer->status ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$dailyOffer->status ? 'selected' : '' }}>Inactive</option>
                </select>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.daily-offers.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
