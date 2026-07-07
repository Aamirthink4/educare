@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Restaurant Settings</h3>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Restaurant Name</label>
                        <input type="text" name="restaurant_name" value="{{ $setting->restaurant_name }}"
                            class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Contact Email</label>
                        <input type="email" name="email" value="{{ $setting->email }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" value="{{ $setting->phone }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Currency</label>
                        <input type="text" name="currency" value="{{ $setting->currency }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tax (%)</label>
                        <input type="number" step="0.01" name="tax" value="{{ $setting->tax }}"
                            class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Opening Hours</label>
                        <input type="text" name="opening_hours" value="{{ $setting->opening_hours }}"
                            class="form-control">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="2">{{ $setting->address }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Logo</label>
                        <input type="file" name="logo" class="form-control">

                        @if ($setting->logo)
                            <img src="{{ asset('storage/' . $setting->logo) }}" height="60" class="mt-2">
                        @endif
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
@endsection
