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
                        <h1>Contact Us</h1>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Contact
                                Us</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--===== breadcrumb AREA ENDS =======-->


    <!--===== CONTACT AREA STARTS =======-->
    <div class="contact1-section-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 m-auto">
                    <div class="contact-header-area text-center heading2">

                        <h2 class="text-anime-style-3">Get In Touch With Us Today</h2>
                        <p>
                            We're here to help! If you have any questions or would like to
                            discuss <br class="d-md-block d-none" />

                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-5" data-aos="zoom-out" data-aos-duration="1000">
                    <div class="contact-info-area ">



                        <div class="cont-frm-img">
                            <img src="{{ asset('frontend/img/applyNow.webp') }}" alt="contact">
                        </div>

                        <div class="ms-md-4">

                            <h3>Contact Info</h3>


                            <div class="contact-auhtor-box">
                                <div class="icons">
                                    <img src="{{ asset('frontend/img/icons/location2.svg') }}" alt="" />
                                </div>
                                <div class="content">
                                    <h4>Our Location</h4>
                                    <a href="javascript:void(0);">Level 2, 89 King William Street, Adelaide, SA,
                                        Australia, 5000</a>
                                </div>
                            </div>

                            <div class="contact-auhtor-box">
                                <div class="icons">
                                    <img src="{{ asset('frontend/img/icons/phone2.svg') }}" alt="" />
                                </div>
                                <div class="content">
                                    <h4>Phone Number</h4>
                                    <a href="tel:+91-9711555141">+91-9711555141 </a>
                                </div>
                            </div>

                            <div class="contact-auhtor-box">
                                <div class="icons">
                                    <img src="{{ asset('frontend/img/icons/phone2.svg') }}" alt="" />
                                </div>
                                <div class="content">
                                    <h4>Whatsapp Number</h4>
                                    <a href="tel:+91-9711555145">+91-9711555145 </a>
                                </div>
                            </div>

                            <div class="contact-auhtor-box">
                                <div class="icons">
                                    <img src="{{ asset('frontend/img/icons/email2.svg') }}" alt="" />
                                </div>
                                <div class="content">
                                    <h4>Email Address</h4>
                                    <a href="mailto:enquiry@educareservices.com">enquiry@educareservices.com </a>
                                    <a href="mailto:admission@educareservices.com">admission@educareservices.com </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="zoom-out" data-aos-duration="1200">
                    <div class="contact1-section-area p-0 mt-4 side-enq-frm contact-boxarea">
                        <div class="contact-boxarea mx-0">


                            <h3>Get In Touch</h3>
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger mb-4">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('contact.store') }}" method="POST" id="contactus">
                                @csrf
                                <input type="hidden" name="redirect_to" value="{{ route('contact.show') }}">
                                <input type="hidden" name="IndexEnquiry" value="IndexEnquiry" />
                                <input type="hidden" name="enquiryType" value="Contact Us" />
                                <input type="hidden" name="token"
                                    value="50f0316160f8277985e1e231c01f40296577a4b608fae34b2c9b7fc82fede466" />
                                <div class="row">
                                    <div class="col-sm-6 col-lg-6">
                                        <div class="inpt-bx">

                                            <label>Name</label>
                                            <div class="input-area">
                                                <!-- <span class="inpt-icn"><i class="fa-regular fa-user"></i></span> -->
                                                <input type="text" name="name" value="{{ old('name') }}"
                                                    placeholder=" Name">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-lg-6">
                                        <div class="inpt-bx">

                                            <label>Email</label>
                                            <div class="input-area">
                                                <!-- <span class="inpt-icn"><i class="fa-regular fa-envelope"></i></span> -->
                                                <input type="email" name="email" value="{{ old('email') }}"
                                                    placeholder="Email" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-lg-6">
                                        <div class="inpt-bx">
                                            <label>Phone</label>
                                            <div class="input-area">
                                                <!-- <span class="inpt-icn"><i class="fa-regular fa-phone"></i></span> -->
                                                <input type="text" name="phone" value="{{ old('phone') }}"
                                                    placeholder="Phone" class="mobile" />
                                            </div>
                                            <input type="hidden" name="mob_country_code" class="form-control"
                                                value="+91">
                                        </div>
                                    </div>



                                    <div class="col-sm-6 col-lg-6">
                                        <div class="inpt-bx">
                                            <label>Study Abroad</label>
                                            <div class="input-area">
                                                <!-- <span class="inpt-icn"><i class="fa-regular fa-gear"></i></span> -->
                                                <select name="country_id" class="form-select" required>
                                                    <option value="">Select Study Abroad</option>
                                                    @foreach ($studyCountries as $country)
                                                        <option value="{{ $country->id }}">
                                                            {{ $country->title }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-12">
                                        <div class="inpt-bx">
                                            <label>Write Your Message Here</label>
                                            <div class="input-area">
                                                <textarea type="text" name="message" value="{{ old('message') }}" placeholder="Message"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="col-sm-6 col-lg-12">
                                                        <div class="input-area">
                                                            <div class="row">
                                                                <div class="col-lg-4">
                                                                    <div class="inpt-bx">
                                                                        <label for="captcha-input">Enter Captcha</label>
                                                                    </div>
                                                                </div>
                                                                <div class="cptcha-wrp">
                                                                    <div class="innr-cptch-bx">
                                                                        <label class="control-label captchaOperation"> </label>
                                                                    </div>
                                                                    <div class="innr-cptch-bx">
                                                                        <input type="text" class="form-control captchainput"
                                                                            placeholder="Captcha" name="captcha" />
                                                                    </div>
                                                                    <div class="innr-cptch-bx">
                                                                        <i class="fa-regular fa-refresh resetcaptcha"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div> -->
                                    <div class="col-lg-12 text-end">
                                        <div class="input-area">
                                            <button class="header-btn1">Submit <span><i
                                                        class="fa-solid fa-arrow-right"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--===== CONTACT AREA ENDS =======-->


@endsection
