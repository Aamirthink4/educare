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
                        <h1>Testimonials</h1>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Testimonials</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===== breadcrumb AREA ENDS =======-->


    <section class="testimonial-pg-sctn">
    <div class="container-fluid">
        <div class="row">

            @forelse ($testimonials as $testimonial)
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="lrg-testi-box">

                        {{-- Rating --}}
                        <ul>
                            @for ($i = 1; $i <= 5; $i++)
                                <li>
                                    <i
                                        class="fa-solid fa-star {{ $i <= $testimonial->rating ? 'text-warning' : '' }}"></i>
                                </li>
                            @endfor
                        </ul>

                        {{-- Message --}}
                        <p>{!! $testimonial->message !!}</p>

                        {{-- Name Area --}}
                        <div class="name-area">
                            <div class="name-text">
                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}">
                                <div class="content">
                                    <h6>{{ $testimonial->name }}</h6>

                                    {{-- Country --}}
                                    <p>
                                        {{ optional($testimonial->studyAbroadCountry)->title }}
                                    </p>
                                </div>
                            </div>

                            <img src="{{ asset('frontend/img/icons/quito8.svg') }}" alt="icon" class="quito8">
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No testimonials available.</p>
                </div>
            @endforelse

        </div>
    </div>
</section>


@endsection