@extends('admin.layouts.master')

@section('content')
    <div class="card p-3">
        <h4>Daily Offers</h4>
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.daily-offers.create') }}" class="btn btn-primary">
                Add Daily Offers
            </a>

            <input type="text" id="search" class="form-control" placeholder="Search menu item..." style="width: 200px;">
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="80">Image</th>
                    <th>Item</th>
                    <th>Discount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($offers as $offer)
                    <tr>
                        <td>
                            @if ($offer->image)
                                <img src="{{ asset('storage/' . $offer->image) }}" width="60">
                            @endif
                        </td>
                        <td>{{ $offer->menuItem->name }}</td>
                        <td>{{ $offer->discount_percent }}%</td>
                        <td>{{ $offer->offer_date }}</td>
                        <td>{{ $offer->status ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('admin.daily-offers.edit', $offer) }}" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $offers->links() }}
    </div>
@endsection
