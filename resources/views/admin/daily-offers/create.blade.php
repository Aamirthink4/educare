@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Add Daily Offer</h4>
        </div>

        <form action="{{ route('admin.daily-offers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">

                <label>Menu Item</label>
                <select name="menu_item_id" class="form-control mb-3">
                    <option value="">Select Menu Item</option>
                    @foreach ($menuItems as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>

                <label>Discount (%)</label>
                <input type="number" name="discount_percent" class="form-control mb-3">

                <label>Offer Date</label>
                <input type="date" name="offer_date" class="form-control mb-3">

                <label>Offer Image</label>
                <input type="file" name="image" class="form-control mb-3" accept="image/*">


                <label>Status</label>
                <select name="status" class="form-control mb-3">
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
