@extends('frontend.layouts.master')

@section('content')

{{-- Breadcrumb --}}
<div class="about-header-area"
    style="background-image: url('{{ asset('frontend/img/bg/inner-header.png') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;">
    <img src="{{ asset('frontend/img/elements/elements1.png') }}" alt="" class="elements1 aniamtion-key-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto pt-4">
                <div class="about-inner-header heading9 text-center">
                    <h1>Facilities</h1>
                    <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Facilities</span></a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Facilities Section --}}
<div class="mission-vision-sctn">
    <div class="container">

        <div class="row g-4">

            @foreach($menus as $menu)
            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">

                    <h4>
                        <span>{{ explode(' ', $menu->title)[0] }}</span>
                        {{ implode(' ', array_slice(explode(' ', $menu->title), 1)) }}
                    </h4>

                    <p>{{ $menu->description }}</p>

                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>

@endsection