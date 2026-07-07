@extends('frontend.layouts.master')
@section('content')
    <!--===== breadcrumb AREA STARTS =======-->
    <div class="about-header-area"
        style="background-image: url('{{ asset('frontend/img/bg/inner-header.png') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;">
        <img src="{{ asset('assets/img/elements/elements1.png') }}" alt="" class="elements1 aniamtion-key-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto pt-4">
                    <div class="about-inner-header heading9 text-center">
                        <h1>Study Abroad</h1>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> Study Abroad <i class="fa-solid fa-angle-right"></i>
                            <span>{{ $studyAbroadCountry->title }}</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== breadcrumb AREA ENDS =======-->
    <!--=====study AREA STARTS =======-->
    <div class="blog-auhtor-section-area ">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="blog-sidebar-area">

                        <div class="categories-area">
                            <h3><i class="fa-solid fa-book-open-cover"></i> Study Abroad</h3>
                            <ul>
                                @foreach (\App\Models\StudyAbroadCountry::where('status', 1)->orderBy('title')->get() as $country)
                                    <li>
                                        <a class="{{ $country->id == $studyAbroadCountry->id ? 'active' : '' }}"
                                            href="{{ route('study.abroad.show', $country->id) }}">
                                            {{ $country->title }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="others-area">
                            <h3>If you need any help contact with us</h3>

                            <div class="btn-area">
                                <a href="tel:+91-9711555141" class="header-btn1">+91-9711555141 <span><i
                                            class="fa-solid fa-arrow-right"></i></span></a>
                            </div>
                        </div>
                        <!--------enquiry------form-------wrap------end----------->

                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="accordion-bral">
                        @foreach ($studyAbroadCountry->colleges as $key => $college)
                            <div>
                                <input class="ac-input" id="ac-{{ $key }}" name="accordion-1" type="checkbox"
                                    {{ $key == 0 ? 'checked' : '' }} />

                                <label class="ac-label" for="ac-{{ $key }}">
                                    {{ $college->name }}
                                    <i> Read More</i>
                                </label>

                                <div class="article ac-content">

                                    {{-- College Images Slider --}}
                                    @if (!empty($college->images))
                                        <div class="accor-slider owl-carousel">
                                            @foreach ($college->images as $img)
                                                <div>
                                                    <div class="service-author-boxarea">
                                                        <div class="img1 image-anime">
                                                            <img src="{{ asset('storage/' . $img) }}"
                                                                alt="{{ $college->name }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    {{-- College Description --}}
                                    <div class="acc-text-wrap">
                                        <h5>{{ $college->title }}</h5>
                                        {!! $college->description !!}

                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    @endsection
