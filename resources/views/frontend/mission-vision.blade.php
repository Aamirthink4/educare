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
                    <h1>Vision & Mission</h1>
                    <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Vision & Mission</span></a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Mission Vision Section --}}
<div class="mission-vision-sctn">
    <div class="container">
        <div class="row">

            {{-- Mission --}}
            <div class="col-lg-6 col-sm-6 col-12">
                <div class="mission-vision-bx">
                    <h4><span>Our </span> Mission</h4>

                    @foreach($missions as $mission)
                        <!-- <h5>{{ $mission->title }}</h5> -->
                        <p>{!! $mission->description !!}</p>
                    @endforeach

                </div>
            </div>

            {{-- Vision --}}
            <div class="col-lg-6 col-sm-6 col-12">
                <div class="mission-vision-bx">
                    <h4><span>Our </span> Vision</h4>

                    @foreach($visions as $vision)
                        <!-- <h5>{{ $vision->title }}</h5> -->
                        <p>{!! $vision->description !!}</p>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</div>

@endsection