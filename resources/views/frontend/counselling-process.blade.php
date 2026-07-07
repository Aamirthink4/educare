@extends('frontend.layouts.master')
@section('content')
    <!--===== breadcrumb AREA STARTS =======-->
    <div class="about-header-area"
        style="background-image: url('{{ asset('frontend/img/bg/inner-header.png') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;">
        <img src="{{ asset('frontend/img/elements/elements1.png') }}" alt="" class="elements1 aniamtion-key-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="about-inner-header heading9 text-center">
                        <h1>{{ $counselling->title }}</h1>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i>
                            <span>{{ $counselling->title }}</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== breadcrumb AREA ENDS =======-->
    <div class="blog-auhtor-section-area">
        <div class="container">
            <div class="row">

                <div class="col-lg-12">
                    <div class="blog-auhtor-sidebar-area heading2">
                        <div class="img1">
                            <img src="{{ $counselling->image ? asset('storage/' . $counselling->image) : asset('frontend/img/pro-1.png') }}"
                                alt="{{ $counselling->title }}">
                        </div>
                        <div class="stdy-content">
                            <h1>{{ $counselling->title }}</h1>
                            {!! $counselling->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
