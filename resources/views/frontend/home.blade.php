@extends('frontend.layouts.master')
@section('content')
    <!--===== HERO AREA STARTS =======-->
    <div class="hero1-section-area" style="background-image: url('{{ asset('frontend/img/back-1.png') }}');">
        <img src="{{ asset('frontend/img/elements/elements1.png') }}" alt="" class="elements1 aniamtion-key-1" />
        <div class="container">
            <div class="row align-text-top">
                <div class="col-lg-6 col-md-6  order-2 order-lg-1">
                    <div class="header-main-content heading1">
                        {{-- <h5>#Trusted by Students. Powered by Experience. Focused on Your Future.</h5> --}}
                        <h5>{{ $heroSection->badge_text ?? '' }}</h5>
                        {{-- <h1 class="text-anime-style-3">Choose mbbs, because even geniuses need a visas </h1> --}}
                        <h1 class="text-anime-style-3">{{ $heroSection->title }} </h1>
                        <p data-aos="fade-left" data-aos-duration="1000">
                            {!! $heroSection->description !!}
                        </p>
                        <div class="btn-area" data-aos="fade-left" data-aos-duration="1200">
                            <a href="#" class="header-btn1">Become a Student
                                <span><i class="fa-solid fa-arrow-right"></i></span></a>
                            <a href="#" class="header-btn2">Become a partner<span><i
                                        class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 order-1 order-lg-2">
                    <div class="header-images-area">
                        <div class="main-images-area">
                            <div class="img1">
                                <img src="{{ $heroSection && $heroSection->image
                                    ? asset('storage/' . $heroSection->image)
                                    : asset('frontend/img/banner-img.png') }}"
                                    alt="Hero Image" data-aos="zoom-in" data-aos-duration="1000" />
                            </div>
                            <div class="mobile-show desktop-hide" >
                                 <div class="mobile-button hash-has-sub pt-5">
                                    <a href="javascript:void(0);" class="header-btn1 hash-nav" data-bs-toggle="modal" data-bs-target="#pop_form">Apply Now<span><i class="fa-solid fa-arrow-right"></i></span></a>
                                </div>
                            </div>
                            <!-- <div class="img2">
                                 <img src="{{ asset('frontend/img/bg/header-imgbg10.png') }}" alt="" />
                            </div>  -->
                            <!-- <div class="icons-area">
                                <img src="{{ asset('frontend/img/new_folder_img/australia-flag.png') }}" alt=""
                                    class="sound-icons1 aniamtion-key-1" />
                                <img src="{{ asset('frontend/img/new_folder_img/usa-flag.png') }}" alt=""
                                    class="lite-icons1 aniamtion-key-1" />
                            </div> -->
                            <!-- <div class="auhtor-icons">
                                <img src="{{ asset('frontend/img/elements/elements2.png') }}" alt=""
                                    class="elements2" />
                                <img src="{{ asset('frontend/img/elements/elements3.png') }}" alt=""
                                    class="elements3" />
                            </div> -->
                            <!-- <div class="auhtor-images">
                                <img src="{{ asset('frontend/img/new_folder_img/uk-flag.png') }}" alt=""
                                    class="header-author-img2 aniamtion-key-2" />
                                <img src="{{ asset('frontend/img/new_folder_img/canada-flag.png') }}" alt=""
                                    class="header-author-img1 aniamtion-key-2" />
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== HERO AREA ENDS =======-->
    <!--===== ABOUT AREA STARTS =======-->
    <div class="about14-section-area sp1">
        <div class="container">
            <div class="row ">
                <div class="col-lg-6">
                    <div class="about14-images-area">
                        <div class="img1 image-anime reveal">
                            {{-- <img src="{{ asset('frontend/img/about-1.jpg') }}" alt=""> --}}
                            <img src="{{ $about && $about->image1 ? asset('storage/' . $about->image1) : asset('frontend/img/about-1.jpg') }}"
                                alt="">
                        </div>
                        <div class="img2 reveal">
                            <img src="{{ $about && $about->image2 ? asset('storage/' . $about->image2) : asset('frontend/img/about-2.jpg') }}"
                                alt="">
                        </div>
                        <img src="{{ asset('frontend/img/elements/elements30.png') }}" alt="" class="elements30">
                        <img src="{{ asset('frontend/img/elements/elements31.png') }}" alt="" class="elements31">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-header-area heading22">
                        <h5>About Us </h5>
                        <h2 class="">{{ $about->title }}</h2>
                        <p>{!! $about->description !!}</p>
                        <div class="images-area" data-aos="fade-left" data-aos-duration="1400">
                            <a href="{{ route('about.us') }}" class="header-btn1">Read More
                                <span><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== ABOUT AREA ENDS =======-->

    <!------counselling---process---wrap---start--------->
    <div class="work11-section-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 m-auto">
                    <div class="team2-header-area text-center heading2">

                        <h2 class="text-anime-style-3">Our Counselling Process: Simple & Effective Steps</h2>
                    </div>
                </div>
            </div>
            <div class="row mt-lg-5 mt-4">
                <div class="counselling-slider-area owl-carousel">
                    @foreach ($counselling as $item)
                        <div class="" data-aos="zoom-in" data-aos-duration="800">
                            <div class="service-author-boxarea">
                                <h4>{{ $item->step_number }}</h4>
                                <div class="img1 image-anime">
                                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('frontend/img/pro-1.png') }}"
                                        alt="{{ $item->title }}">
                                </div>
                                <div class="content-area">
                                    <h6><a href="{{ route('counselling.process', $item->id) }}">{{ $item->title }}</a>
                                    </h6>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 120) }}</p>

                                </div>
                            </div>
                        </div>
                    @endforeach
                    {{-- <div class="" data-aos="zoom-in" data-aos-duration="800">
                        <div class="service-author-boxarea">
                            <h4>2</h4>
                            <div class="img1 image-anime">
                                <img src="{{ asset('frontend/img/pro-2.png') }}" alt="">
                            </div>
                            <div class="content-area">
                                <h6><a href="counselling-process.html">Personalized Counselling</a></h6>
                                <p>Get expert guidance on courses, universities, and migration options.</p>

                            </div>
                        </div>
                    </div>
                    <div class="" data-aos="zoom-in" data-aos-duration="800">
                        <div class="service-author-boxarea">
                            <h4>3</h4>
                            <div class="img1 image-anime">
                                <img src="{{ asset('frontend/img/pro-3.png') }}" alt="">
                            </div>
                            <div class="content-area">
                                <h6><a href="counselling-process.html">Application Support</a></h6>
                                <p>Prepare and submit strong applications for courses, visas, and scholarships.</p>

                            </div>
                        </div>
                    </div>
                    <div class="" data-aos="zoom-in" data-aos-duration="800">
                        <div class="service-author-boxarea">
                            <h4>4</h4>
                            <div class="img1 image-anime">
                                <img src="{{ asset('frontend/img/pro-4.png') }}" alt="">
                            </div>
                            <div class="content-area">
                                <h6><a href="counselling-process.html">Visa Assistance</a></h6>
                                <p>Navigate visa requirements with professional support.</p>

                            </div>
                        </div>
                    </div>
                    <div class="" data-aos="zoom-in" data-aos-duration="800">
                        <div class="service-author-boxarea">
                            <h4>5</h4>
                            <div class="img1 image-anime">
                                <img src="{{ asset('frontend/img/pro-5.png') }}" alt="">
                            </div>
                            <div class="content-area">
                                <h6><a href="counselling-process.html">Pre-Departure & Settlement</a></h6>
                                <p>Receive practical advice on accommodation, health cover, and life abroad.</p>

                            </div>
                        </div>
                    </div>
                    <div class="" data-aos="zoom-in" data-aos-duration="800">
                        <div class="service-author-boxarea">
                            <h4>6</h4>
                            <div class="img1 image-anime">
                                <img src="{{ asset('frontend/img/pro-6.png') }}" alt="">
                            </div>
                            <div class="content-area">
                                <h6><a href="counselling-process.html">Ongoing Support</a></h6>
                                <p>Stay connected with us for continuous support throughout your journey.</p>

                            </div>
                        </div>
                    </div> --}}

                </div>
            </div>
        </div>
    </div>
    <!-------counselling-----process--wrap---end--------->


    <!--===== CTA AREA STARTS =======-->
    <div class="cta8-section-area">
        <img src="{{ asset('frontend/img/bg/cta-bg1.png') }}" alt="" class="cta-bg1 aniamtion-key-2">
        <img src="{{ asset('frontend/img/bg/cta-bg2.png') }}" alt="" class="cta-bg2 aniamtion-key-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 offset-lg-3">
                    <div class="cta-header-area heading2">
                        <h2 class="text-anime-style-3">Connect with Your counsellor Today!</h2>

                        <p>Ready to plan your future? Our experienced counsellors are here to guide you every step of
                            the way.
                            Whether it&#39;s education, career, or immigration advice, connect with us today for
                            personalized support
                            and expert guidance you can trust.</p>
                        <div class="btn-area text-center" data-aos="fade-up" data-aos-duration="1200">
                            <a href="javascript:void(0);" class="header-btn1 white-btn1" data-bs-toggle="modal"
                                data-bs-target="#pop_form">Apply Now <span><i
                                        class="fa-solid fa-arrow-right"></i></span></a>

                        </div>
                    </div>
                </div>
            </div>
            <img src="{{ asset('frontend/img/counsellor.png') }}" alt="shape" class="cta-one__image-one" />
        </div>
    </div>
    <!--===== CTA AREA ENDS =======-->

    <!--===== study destination =======-->
    <div class="team-inner-section-area  mb-2 study-destination_wrap m-5 p-2 pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 m-auto">
                    <div class="team2-header-area text-center heading2">
                        <h2 class="text-anime-style-3">Study Abroad Destinations</h2>
                        <p>At MBBS and Migration Consultants, we open the doors to world-class education opportunities
                            across
                            leading global destinations. Whether you&rsquo;re seeking quality education, multicultural
                            experiences, or
                            career-ready qualifications, we help you find the right path in your dream country.</p>
                    </div>
                </div>
            </div>
            <div class="row ">

                <div class="destination_slider owl-carousel">
                    @foreach ($studyAbroad as $country)
                        <div class="ft-portfolio-slider-item wow fadeInUp" data-wow-delay="0ms"
                            data-wow-duration="1500ms">
                            <div class="ft-service-innerbox-3 position-relative">
                                <div class="ft-service-img position-relative">
                                    <img src="{{ $country->image1 ? asset('storage/' . $country->image1) : asset('frontend/img/default-country.jpg') }}"
                                        alt="{{ $country->title }}">
                                </div>
                                <div class="ft-service-text-icon position-relative">
                                    <div
                                        class="ft-service-icon d-flex align-items-center justify-content-center position-absolute">
                                        <img src="{{ $country->image2 ? asset('storage/' . $country->image2) : asset('frontend/img/default-country.jpg') }}"
                                            alt="{{ $country->title }}">
                                    </div>
                                    <div class="ft-service-text position-relative headline pera-content">
                                        <h3>{{ $country->title }}</h3>
                                        <p>
                                            {{ \Illuminate\Support\Str::limit(strip_tags($country->description), 160) }}
                                        </p>
                                    </div>
                                    <div class="more-btn">
                                        <a class="d-flex align-items-center justify-content-center text-uppercase"
                                            href="{{ route('study.abroad.show', $country->id) }}">Read
                                            more <span><i class="fa-solid fa-arrow-right"></i></span></a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>
                <!-- ***** -->
            </div>
        </div>
    </div>
    <!--===== study destination ENDS =======-->

    <!-----services----wrap----start------->

    <div class="work4-section-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="work2-header text-center heading6">

                        <h2 class="text-anime-style-3">Our Services</h2>
                    </div>
                </div>
            </div>
            <div class="row mt-4 all-boxes-area">
                <div class="service-slider-area owl-carousel">


                    @foreach ($services as $service)
                        <a href="{{ route('service.details', $service->id) }}">
                            <div class="work-process-area" data-aos="fade-up" data-aos-duration="800">

                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}">

                                <div class="content-area">
                                    <h6>{{ $service->title }}</h6>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 160) }}
                                    </p>
                                </div>

                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>


    <!-- <div class="work4-section-area">
                                                                                                                                              <div class="container-fluid">
                                                                                                                                                <div class="row">
                                                                                                                                                  <div class="col-lg-8 m-auto">
                                                                                                                                                    <div class="work2-header text-center heading6">

                                                                                                                                                      <h2 class="text-anime-style-3">Our Services</h2>
                                                                                                                                                    </div>
                                                                                                                                                  </div>
                                                                                                                                                </div>


                                                                                                                                                <div class="all-boxes-area">
                                                                                                                                                  <div class="row">
                                                                                                                                                            <div class="col-lg-3">
                                                                                                                                                      <a href="international-student-counselling.php">
                                                                                                                                                        <div class="work-process-area" data-aos="fade-up" data-aos-duretion="800">

                                                                                                                                                          <div class="content-area">
                                                                                                                                                            <h6>International Student Counselling</h6>
                                                                                                                                                            <p><em>Personalised Guidance for Your Global Education Journey</em></p>

                                                                                                                                            <p>Navigating the vast world of international education can be overwhelming. Our qualified counsellors provide one-on-one guidance to help you choose the right course, institution, and destination based on your goals, budget, and academic background.</p>
                                                                                                                                                          </div>
                                                                                                                                                        </div>
                                                                                                                                                      </a>
                                                                                                                                                    </div>
                                                                                                                                                            <div class="col-lg-3">
                                                                                                                                                      <a href="international-student-counselling.php">
                                                                                                                                                        <div class="work-process-area" data-aos="fade-up" data-aos-duretion="800">

                                                                                                                                                          <div class="content-area">
                                                                                                                                                            <h6>International Study Application Process</h6>
                                                                                                                                                            <p><em>Error-Free Applications with Higher Success Rates</em></p>

                                                                                                                                            <p>Our experienced team ensures your application is accurate, complete, and strategically presented to meet each institution&rsquo;s expectations. We guide you every step of the way &mdash; from selecting the right institution to submitting all required documents.</p>
                                                                                                                                                          </div>
                                                                                                                                                        </div>
                                                                                                                                                      </a>
                                                                                                                                                    </div>
                                                                                                                                                            <div class="col-lg-3">
                                                                                                                                                      <a href="international-student-counselling.php">
                                                                                                                                                        <div class="work-process-area" data-aos="fade-up" data-aos-duretion="800">

                                                                                                                                                          <div class="content-area">
                                                                                                                                                            <h6>International Student Visa Assistance</h6>
                                                                                                                                                            <p><em>Trusted Guidance for Smooth Visa Approvals</em></p>

                                                                                                                                            <p>Visa applications can be tricky, but with mbbs, you&rsquo;re never alone. We provide accurate and updated visa guidance tailored to the latest immigration laws and requirements of each country.</p>
                                                                                                                                                          </div>
                                                                                                                                                        </div>
                                                                                                                                                      </a>
                                                                                                                                                    </div>
                                                                                                                                                            <div class="col-lg-3">
                                                                                                                                                      <a href="international-student-counselling.php">
                                                                                                                                                        <div class="work-process-area" data-aos="fade-up" data-aos-duretion="800">

                                                                                                                                                          <div class="content-area">
                                                                                                                                                            <h6>University Scholarship Assistance</h6>
                                                                                                                                                            <p><em>Making International Education More Affordable</em></p>

                                                                                                                                            <p>We connect you with scholarships offered by universities and governments to reduce the financial burden of studying abroad.</p>
                                                                                                                                                          </div>
                                                                                                                                                        </div>
                                                                                                                                                      </a>
                                                                                                                                                    </div>
                                                                                                                                                            <div class="col-lg-3">
                                                                                                                                                      <a href="international-student-counselling.php">
                                                                                                                                                        <div class="work-process-area" data-aos="fade-up" data-aos-duretion="800">

                                                                                                                                                          <div class="content-area">
                                                                                                                                                            <h6>Accommodation and Settlement Support</h6>
                                                                                                                                                            <p><em>Feel at Home, Away from Home</em></p>

                                                                                                                                            <p>Securing safe and affordable housing is crucial when moving abroad. We help you find the right place to stay and prepare for a smooth transition.</p>
                                                                                                                                                          </div>
                                                                                                                                                        </div>
                                                                                                                                                      </a>
                                                                                                                                                    </div>
                                                                                                                                                            <div class="col-lg-3">
                                                                                                                                                      <a href="international-student-counselling.php">
                                                                                                                                                        <div class="work-process-area" data-aos="fade-up" data-aos-duretion="800">

                                                                                                                                                          <div class="content-area">
                                                                                                                                                            <h6>Overseas Student Health Cover </h6>
                                                                                                                                                            <p><em>You&rsquo;re Health and Safety Come First</em></p>

                                                                                                                                            <p>Many countries mandate health insurance for international students. We help you find the best policy that suits your study duration and coverage needs.</p>
                                                                                                                                                          </div>
                                                                                                                                                        </div>
                                                                                                                                                      </a>
                                                                                                                                                    </div>
                                                                                                                                                            <div class="col-lg-3">
                                                                                                                                                      <a href="international-student-counselling.php">
                                                                                                                                                        <div class="work-process-area" data-aos="fade-up" data-aos-duretion="800">

                                                                                                                                                          <div class="content-area">
                                                                                                                                                            <h6>Post-Study Departure & Ongoing Support</h6>
                                                                                                                                                            <p><em>Support That Continues Beyond the Classroom</em></p>

                                                                                                                                            <p>We prepare you for what&rsquo;s next &mdash; whether it&rsquo;s returning home, starting a job, or applying for residency.</p>
                                                                                                                                                          </div>
                                                                                                                                                        </div>
                                                                                                                                                      </a>
                                                                                                                                                    </div>
                                                                                                                                                          </div>
                                                                                                                                                </div>
                                                                                                                                              </div>
                                                                                                                                            </div> -->
    <!-------services------wrap-----end-------->
    <!--===== TESTIMONIAL AREA STARTS =======-->
    <div class="testimonial13-section-area">
        <div class="container">

            {{-- Heading --}}
            <div class="row">
                <div class="col-lg-12 m-auto">
                    <div class="testimonial13-header heading20 space-margin60 m-auto">
                        <h2 class="text-center mb-3 text-anime-style-3" style="margin:auto;">Success Stories</h2>
                        <p>
                            At MBBS, we measure our success by your success. Our clients have secured admissions to
                            world-class universities, won prestigious scholarships, and successfully settled in their dream
                            destinations.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Slider --}}
            <div class="row">
                <div class="col-lg-12 mt-4">
                    <div class="testimonial13-slider owl-carousel">

                        @foreach ($testimonials as $testimonial)
                            <div class="testimonial13-boxrea">

                                {{-- Rating --}}
                                <ul>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <li>
                                            <i
                                                class="fa-solid fa-star {{ $i <= $testimonial->rating ? '' : 'text-muted' }}"></i>
                                        </li>
                                    @endfor
                                </ul>

                                {{-- Message --}}
                                <p>
                                    {!! Str::limit($testimonial->message, 280) !!}
                                </p>

                                {{-- Name Area --}}
                                <div class="name-area">
                                    <div class="name-text">
                                        <img src="{{ asset('storage/' . $testimonial->image) }}"
                                            alt="{{ $testimonial->name }}">
                                        <div class="content">
                                            <h6>{{ $testimonial->name }}</h6>
                                            <p>
                                                {{ optional($testimonial->country)->title ?? 'Student' }}
                                            </p>
                                        </div>
                                    </div>

                                    <img src="{{ asset('frontend/img/icons/quito8.svg') }}" alt="icon"
                                        class="quito8">
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>

                {{-- View More --}}
                <div class="col-lg-12 text-center">
                    <div class="white-btn">
                        <a href="{{ route('testimonials') }}" class="header-btn1 cus-header-btn-stl">
                            View More
                            <span><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!--===== TESTIMONIAL AREA ENDS =======-->

    <!----------=================BLOG=======SECTION========START=================------------->
    <section class="blog-sctn cus-blog">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-lg-12 m-auto">
                    <div class="blog-hedaer-area heading2 text-center">
                        <img src="{{ asset('frontend/img/elements/star2.png') }}" alt=""
                            class="star2 keyframe5" />
                        <img src="{{ asset('frontend/img/elements/star2.png') }}" alt=""
                            class="star3 keyframe5" />
                        <h2 class="text-anime-style-3 mb-0" style="margin-bottom: 9px !important;">
                            Latest MBBS Updates
                        </h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="blog-slider owl-carousel" data-aos="fade-up" data-aos-duration="900">

                    @foreach ($blogs as $blog)
                        <div class="single-slider">
                            <div class="blog-card">
                                <div class="blg-crd-img">
                                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                                </div>

                                <ul class="tags">
                                    <li>
                                        <i class="fa-regular fa-calendar-days"></i>
                                        {{ \Carbon\Carbon::parse($blog->published_at)->format('d M Y') }}
                                    </li>
                                    <li>
                                        <i class="fa-regular fa-user"></i>
                                        {{ $blog->author }}
                                    </li>
                                </ul>

                                <div class="blog1-border"></div>

                                <h4>{{ Str::limit($blog->title, 70) }}</h4>

                                <a href="{{ route('blog.details', $blog->slug) }}" class="learn">
                                    Learn More
                                    <span><i class="fa-solid fa-arrow-right"></i></span>
                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>

    <!----------==============BLOG=======SECTION============END================--------------->
    <!--===== university logo STARTS =======-->

    <!--===== university logo ENDS =======-->







    </div>
@endsection
