@extends('frontend.layouts.master')
@section('content')

    <!--===== breadcrumb AREA STARTS =======-->
    <div class="about-header-area"
        style="background-image: url('{{ asset('frontend/img/bg/inner-header.png') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;">
        <img src="{{ asset('frontend/img/elements/elements1.png') }}" alt="" class="elements1 aniamtion-key-1">

        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto pt-4">
                    <div class="about-inner-header heading9 text-center">
                        <h1>About Us</h1>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>About Us</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===== breadcrumb AREA ENDS =======-->


    <!--===== ABOUT AREA STARTS =======-->
    <div class="about14-section-area sp1">
        <div class="container">
            <div class="row ">
                <div class="col-lg-6">
                    <div class="about14-images-area">
                        <div class="img1 image-anime reveal">
                            <img src="{{ asset('storage/' . $about->image1) }}" alt="">
                        </div>
                        <div class="img2 reveal">
                            <img src="{{ asset('storage/' . $about->image2) }}" alt="">
                        </div>
                        <img src="assets/img/elements/elements30.png" alt="" class="elements30">
                        <img src="assets/img/elements/elements31.png" alt="" class="elements31">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-header-area heading22">
                        <h5>About Us </h5>
                        <h2>{{ $about->title }}</h2>

                        <p>{!! $about->description !!}</p>

                        <div class="images-area" data-aos="fade-left" data-aos-duration="1400">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== ABOUT AREA ENDS =======-->


    <!--===== Message from the Director AREA STARTS =======-->
    <div class="history-inner-section-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="about-all-images-area">
                        <div class="img1 image-anime">
                            <img src="{{ asset('storage/'.$director->image) }}" alt="" class="img-fluid">

                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="director-msg-box-content">
                        <h2>Message from the Director</h2>
                        <div class="dirctor-contnt">
                            <h5><strong> {{ $director->name }} </strong></h5>
                            <h6> {{ $director->position }} </h6>

                            <p>{!! $director->description !!}</p>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== Message from the Director AREA ENDS =======-->




@endsection