<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>MBBS</title>
    <meta name="description" content="mbbs">
    <meta name="keywords" content="mbbs">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="{{ asset('frontend/img/favicon.png') }}" type="image/x-icon" width="20"
        height="20">
    <!--===== CSS LINK =======-->
    <link rel="stylesheet" href="{{ asset('frontend/css/plugins/bootstrap.min.css') }}" />
    <!-- <link rel="stylesheet" href="../site-assets.fontawesome.com/releases/v6.7.2/css/all.css"> -->
    <!-- <link rel="stylesheet" href="{{ asset('frontend/css/plugins/assets/css/plugins/fontawesome.css') }}"> -->
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.7.2/css/all.css">
    <!-- <link rel="stylesheet" href="{{ asset('frontend/css/plugins/fontawesome.css') }}"> -->
    <link rel="stylesheet" href="{{ asset('frontend/css/plugins/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/plugins/mobile.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/plugins/owlcarousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/plugins/sidebar.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/plugins/slick-slider.css') }}" />
    <!-- <link rel="stylesheet" href="{{ asset('frontend/css/plugins/nice-select.css') }}" /> -->
    <link rel="stylesheet" href="{{ asset('frontend/css/main.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}" />
    <!--=====  JQUERY SCRIPT LINK =======-->
    <script src="{{ asset('frontend/js/plugins/jquery-3-6-0.min.js') }}"></script>

    <link rel="stylesheet" href="web2manage/crm/validation/dist/css/bootstrapValidator.css" />
    {{--
    <link href="../cdn.jsdelivr.net/npm/sweetalert2%409.17.1/dist/sweetalert2.min.css" rel="stylesheet" /> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link rel="stylesheet" type="text/css"
        href="../cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="../cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
    {{--
    <script src="../cdn.jsdelivr.net/npm/sweetalert2%4011.1.5/dist/sweetalert2.all.min.js"></script> --}}
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"> -->
    <link rel="stylesheet" href="{{ asset('frontend/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
</head>

<body class="homepage1-body">

    <!--===== PRELOADER STARTS =======-->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="{{ asset('frontend/img/preloader.png') }}" alt=""></div>
        </div>
    </div>
    <!--===== PRELOADER ENDS =======-->
    <!--===== PROGRESS STARTS=======-->
    <div class="paginacontainer">
        <div class="progress-wrap">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
        </div>
    </div>
    <!--===== PROGRESS ENDS=======-->
    <!--=====HEADER START=======-->
    <header>

        <div class="top-hdr-wrp">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="tp-hdr-cont-dtl-bx">
                            <ul>
                                <li><i class="fa-solid fa-envelope"></i> <a href="mailto:info@educareservices.com">
                                        info@educareservices.com</a></li>
                                <li><i class="fa-solid fa-phone"></i> <a href="tel:+91-9711555141"> +91-9711555141</a>
                                </li>
                                <li>
                                    <i class="ta-icon fab fa-whatsapp me-2"></i> <a href="https://wa.me/9711555145">
                                        +91-9711555145</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tp-hdr-scl-icn">
                            <ul>
                                <li>
                                    <a href="https://www.facebook.com/share/1AxAzLgBmd/" target="_blank"><i
                                            class="fa-brands fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href=" https://www.instagram.com/educareservices1?igsh=M2gzYjViYzVlOWM0"
                                        target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/in/educare-services-2b02653b0?utm_source=share_via&utm_content=profile&utm_medium=member_android"
                                        target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                                </li>
                                <li>
                                    <a href="https://youtube.com/@educareservices-y9v?si=K93a9Qgve03PTgPD"
                                        target="_blank"><i class="fa-brands fa-youtube"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="header-area header-area-all d-none d-lg-block" id="header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 px-0">
                        <div class="header-elements">
                            <div class="site-logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('frontend/img/new_folder_img/white-logo.svg') }}"
                                        alt="logo" style="width: 200px; height: auto;" /></a>
                                </a>
                            </div>


                            <div class="main-menu-ex">
                                <ul>
                                    <li class=""><a href="{{ route('home') }}">Home</a></li>

                                    <!-- <li class=""><a href="{{ route('about.us') }}">About</a></li> -->

                                    <li class="mega-parent">
                                        <a href="javascript:void(0);">
                                            About <i class="fa-solid fa-angle-down"></i>
                                        </a>

                                        <div class="abt mega-card mega-card-sm">
                                            <div class="mega-content">
                                                <div class="mega-column">
                                                    
                                                    <div class="mega-links">
                                                        <a href="{{ route('about.us') }}" class="mega-link">About Us</a>
                                                        <a href="{{ route('mission.vision') }}" class="mega-link">Vision &amp; Mission</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                    
                                    <li class="mega-parent">
                                        <a href="{{ route('study.abroad.page') }}" class="mega-link">
                                            Study Abroad <i class="fa-solid fa-angle-down"></i>
                                        </a>

                                        <div class="mega-card">

                                            <!-- Banner Section -->
                                            <!-- <div class="mega-banner">
                                                <div class="banner-text">
                                                    <h3>MBBS Abroad</h3>
                                                    <p>Do You Have a Dream to Study MBBS Abroad?</p>
                                                    <strong>Get Counseling Now</strong>
                                                </div>
                                                <img src="{{ asset('frontend/images/doctor.png') }}" alt="MBBS">
                                            </div> -->

                                            <!-- Dynamic Countries -->
                                            <div class="mega-content">

                                                @php
                                                    $chunkedCountries = $studyCountries->chunk(
                                                        ceil($studyCountries->count() / 2),
                                                    );
                                                @endphp

                                                @foreach ($chunkedCountries as $countries)
                                                    <div class="mega-column">
                                                       
                                                        <div class="mega-links">
                                                            @foreach ($countries as $country)
                                                                <a href="{{ route('study.abroad.show', $country->id) }}"
                                                                    class="mega-link">
                                                                    {{ $country->title }}
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </div>

                                        </div>
                                    </li>
                                    <li class=""><a href="{{ route('fee.structure') }}">Fee Structure</a></li>
                                    <li class=""><a href="{{ route('abroad.quota') }}">Abroad Quota</a></li>


                                    <li class="mega-parent">
                                        <a href= "{{ route('service.menu') }}">
                                            Services <i class="fa-solid fa-angle-down"></i>
                                        </a>

                                        <div class="servc mega-card">

                                            <div class="mega-content">

                                                @php
                                                    $chunkedServices = $services->chunk(ceil($services->count() / 1));
                                                @endphp

                                                @foreach ($chunkedServices as $serviceChunk)
                                                    <div class="mega-column">
                                                       
                                                        <div class="mega-links">
                                                            @foreach ($serviceChunk as $service)
                                                                <a href="{{ route('service.details', $service->id) }}"
                                                                    class="mega-link">
                                                                    {{ $service->title }}
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </div>

                                        </div>
                                    </li>


                                    <li class=""><a href="{{ route('contact.show') }}">Contact Us</a></li>

                                </ul>

                            </div>



                            <div class="header1-buttons">
                                <div class="button">
                                    <a href="javascript:void(0);" class="header-btn1 cus-header-btn-stl"
                                        data-bs-toggle="modal" data-bs-target="#pop_form">Apply Now<span><i
                                                class="fa-solid fa-arrow-right"></i></span></a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
        </div>
    </header>
    <!--===================POPUP FORM Modal START====================-->



    <div class="modal fade" id="pop_form" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered pop_formmdl_dlg">
            <div class="modal-content">
                <button type="button" class="bttn-close" data-bs-dismiss="modal" aria-label="Close"><i
                        class="fa-solid fa-xmark"></i></button>
                <div class="modal-body">
                    <div class="contact1-section-area p-0">
                        <div class="row">
                            <div class="col-lg-5 order-1 order-lg-0 order-md-1" data-aos="zoom-out"
                                data-aos-duration="1000">
                                <div class="contact-info-area ">
                                    <div class="cont-frm-img">
                                        <img src="{{ asset('frontend/img/applyNow.webp') }}" alt="contact">
                                    </div>

                                    <div class="ms-md-4">
                                        <h3>Contact Info</h3>
                                        <div class="contact-auhtor-box">
                                            <div class="icons">
                                                <img src="{{ asset('frontend/img/icons/location2.svg') }}"
                                                    alt="" />
                                            </div>
                                            <div class="content">
                                                <h4>Our Location</h4>
                                                <a href="javascript:void(0);">Office No-1019A,
                                                    Tower-3, NX-One Greater Noida West, Delhi-NCR, UP-201318</a>
                                            </div>
                                        </div>

                                        <div class="contact-auhtor-box">
                                            <div class="icons">
                                                <img src="{{ asset('frontend/img/icons/phone2.svg') }}"
                                                    alt="" />
                                            </div>
                                            <div class="content">
                                                <h4>Phone Number</h4>
                                                <a href="tel:+91-9711555141">+91-9711555141 </a>
                                            </div>
                                        </div>

                                        <div class="contact-auhtor-box">
                                            <div class="icons">
                                                <img src="{{ asset('frontend/img/icons/phone2.svg') }}"
                                                    alt="" />
                                            </div>
                                            <div class="content">
                                                <h4>Whatsapp Number</h4>
                                                <a href="tel:+91-9711555145">+91-9711555145 </a>
                                            </div>
                                        </div>



                                        <div class="contact-auhtor-box">
                                            <div class="icons">
                                                <img src="{{ asset('frontend/img/icons/email2.svg') }}"
                                                    alt="" />
                                            </div>
                                            <div class="content">
                                                <h4>Email Address</h4>
                                                <a href="mailto:enquiry@educareservices.com">enquiry@educareservices.com
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7 order-0 order-lg-1 order-md-2 mb-lg-0 mb-2" data-aos="zoom-out"
                                data-aos-duration="1200">
                                <div class="contact1-section-area p-0 mt-4 side-enq-frm contact-boxarea">
                                    <div class="contact-boxarea mx-0">
                                        <h3>Get In Touch</h3>
                                        <form action="{{ route('apply.now') }}" method="POST"
                                            enctype="multipart/form-data" id='Bookanappointment' method="POST">
                                            @csrf
                                            <input type="hidden" name="redirect_to" value="{{ route('home') }}">
                                            <input type="hidden" name="IndexEnquiry" value="IndexEnquiry" />
                                            <input type="hidden" name="enquiryType" value="Get In Touch" />
                                            <input type="hidden" name="token"
                                                value="50f0316160f8277985e1e231c01f40296577a4b608fae34b2c9b7fc82fede466" />
                                            <div class="form-step active" id="step1">
                                                <div class="row">
                                                    {{-- Candidate Name --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Candidate Name</label>
                                                            <div class="input-area">
                                                                <!-- <span class="inpt-icn"></span> -->
                                                                <input type="text" name="name"
                                                                    value="{{ old('name') }}"
                                                                    placeholder="Full Name (as per Class 10 certificate)"
                                                                    required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Father Name --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Father Name</label>
                                                            <div class="input-area">
                                                                <input type="text" name="father_name"
                                                                    value="{{ old('father_name') }}"
                                                                    placeholder="Father's Full Name" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Date of Birth --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Date of Birth</label>
                                                            <div class="input-area">
                                                                <input type="date" name="dob"
                                                                    value="{{ old('dob') }}" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Gender --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Gender</label>
                                                            <div class="input-area">
                                                                <select name="gender" required>
                                                                    <option value="">--Select--</option>
                                                                    <option value="Male"
                                                                        {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                                                        Male</option>
                                                                    <option value="Female"
                                                                        {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                                                        Female
                                                                    </option>
                                                                    <option value="Other"
                                                                        {{ old('gender') == 'Other' ? 'selected' : '' }}>
                                                                        Other
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Nationality --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Nationality</label>
                                                            <div class="input-area">
                                                                <select name="nationality" required>
                                                                    <option value="">--Select--</option>
                                                                    <option value="Indian">Indian</option>
                                                                    <option value="Other">Other</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Category --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Category</label>
                                                            <div class="input-area">
                                                                <select name="category" required>
                                                                    <option value="">--Select--</option>
                                                                    <option>General</option>
                                                                    <option>OBC</option>
                                                                    <option>SC</option>
                                                                    <option>ST</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- PWD --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Are you a PWD?</label>
                                                            <div class="input-area">
                                                                <select name="is_pwd" required>
                                                                    <option value="">--Select--</option>
                                                                    <option value="Yes">Yes</option>
                                                                    <option value="No">No</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Phone --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Phone</label>
                                                            <div class="input-area">
                                                                <input type="number" name="phone"
                                                                    value="{{ old('phone') }}" required>
                                                            </div>
                                                            <input type="hidden" name="mob_country_code"
                                                                value="+91">
                                                        </div>
                                                    </div>

                                                    {{-- Email --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Email</label>

                                                            {{-- Email Input --}}
                                                            <div class="input-area">
                                                                <input type="email" name="email" id="email"
                                                                    value="{{ old('email') }}" required>
                                                            </div>

                                                            {{-- OTP Section --}}
                                                            <div id="otpBox"
                                                                style="display:none; margin-top:10px;">
                                                                <label>Enter OTP</label>
                                                                <div class="input-area">
                                                                    <input type="text" name="email_otp"
                                                                        id="otpInput" maxlength="6"
                                                                        placeholder="Enter 6 Digit OTP">
                                                                </div>
                                                                <small id="otpMessage" class="text-success"></small>
                                                                <small id="timer" class="text-muted"></small>
                                                            </div>

                                                            {{-- Buttons --}}
                                                            <div style="margin-top:5px;margin-bottom:10px;">
                                                                <button type="button" onclick="sendOTP()"
                                                                    id="sendOtpBtn" class="header-btn1 send-otp-btn">
                                                                    Send OTP
                                                                </button>

                                                                <button type="button" onclick="resendOTP()"
                                                                    id="resendBtn" class="header-btn1 resend-btn"
                                                                    style="display:none;">
                                                                    Resend OTP
                                                                </button>
                                                            </div>

                                                            <small id="emailMessage" class="text-danger"></small>

                                                        </div>
                                                    </div>


                                                    {{-- Parent Mobile --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Parent Mobile Number</label>
                                                            <div class="input-area">
                                                                <input type="number" name="parent_mobile"
                                                                    value="{{ old('parent_mobile') }}" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Aadhaar --}}
                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>Do you have Aadhaar?</label>
                                                            <div class="input-area">
                                                                <select name="has_aadhaar" id="aadhaar"
                                                                    onchange="checkAadhaar()">
                                                                    <option value="no">No</option>
                                                                    <option value="yes">Yes</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6" id="aadhaarInput" style="display:none;">
                                                        <div class="inpt-bx">
                                                            <label>Enter Aadhaar Number</label>
                                                            <div class="input-area">
                                                                <input type="text" name="aadhaar_number"
                                                                    maxlength="12"
                                                                    value="{{ old('aadhaar_number') }}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Study Abroad --}}
                                                    <!-- <div class="col-sm-6">
                                                            <div class="inpt-bx">
                                                                <label>Study Abroad</label>
                                                                <div class="input-area">
                                                                    <select name="country_id" class="form-select" required>
                                                                        <option value="">Select Study Abroad</option>
                                                                        @foreach ($studyCountries as $country)
<option value="{{ $country->id }}">{{ $country->title }}
                                                                            </option>
@endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                    {{-- Message --}}
                                                    <!-- <div class="col-lg-12">
                                                            <div class="inpt-bx">
                                                                <label>Write Your Message Here</label>
                                                                <div class="input-area">
                                                                    <textarea name="message" placeholder="Message">{{ old('message') }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                    {{-- Submit --}}

                                                    <div class="col-lg-12 text-end">
                                                        <!-- <button type="button" class="header-btn1" onclick="nextStep(2)"> -->
                                                        <button type="button" class="header-btn1"
                                                            onclick="validateStep1()">

                                                            Next <span><i class="fa-solid fa-arrow-right"></i></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- ================= STEP 2 ================= --}}
                                            <div class="form-step" id="step2">

                                                <div class="row">

                                                    <div class="col-lg-12">
                                                        <div class="inpt-bx">
                                                            <label>Permanent Address</label>
                                                            <div class="input-area">
                                                                <textarea name="permanent_address" id="permanent"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <label style="font-size:13px;">
                                                            <input type="checkbox" id="sameChk">
                                                            Correspondence same as Permanent
                                                        </label>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <div class="inpt-bx">
                                                            <label>Correspondence Address</label>
                                                            <div class="input-area">
                                                                <textarea name="correspondence_address" id="correspondence"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>State</label>
                                                            <div class="input-area">
                                                                <input type="text" name="state">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>District</label>
                                                            <div class="input-area">
                                                                <input type="text" name="district">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="inpt-bx">
                                                            <label>PIN Code</label>
                                                            <div class="input-area">
                                                                <input type="text" name="pincode" maxlength="6">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-12 text-end">
                                                        <button type="button" class="header-btn1"
                                                            onclick="nextStep(1)">Back</button>
                                                        <button type="button" class="header-btn1"
                                                            onclick="nextStep(3)">Next</button>
                                                    </div>

                                                </div>
                                            </div>
                                            {{-- ================= STEP 3 ================= --}}
                                            <div class="form-step" id="step3">

                                                <div class="row">

                                                    <!-- ================= Class 10 ================= -->
                                                    <div class="col-lg-12">
                                                        <h6 class="form-section-title">Class 10</h6>
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <input type="text" name="class10_board"
                                                            placeholder="Board" class="form-control">
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <input type="number" name="class10_year" placeholder="Year"
                                                            class="form-control">
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <input type="number" name="class10_percentage"
                                                            placeholder="Percentage" class="form-control">
                                                    </div>


                                                    <!-- ================= Class 12 ================= -->
                                                    <div class="col-lg-12 mt-4">
                                                        <h6 class="form-section-title">Class 12</h6>
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <input type="text" name="class12_board"
                                                            placeholder="Board" class="form-control">
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <input type="number" name="class12_year" placeholder="Year"
                                                            class="form-control">
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <input type="number" name="class12_percentage"
                                                            placeholder="Percentage" class="form-control">
                                                    </div>


                                                    <!-- ================= Subjects ================= -->
                                                    <div class="col-lg-12 mt-4">
                                                        <h6 class="form-section-title">Subjects Studied (Max 3)</h6>

                                                        <div class="multi-select">
                                                            <div class="select-box" onclick="toggleDropdown()">
                                                                <span id="selectedText">Select Subjects</span>
                                                                <span>▼</span>
                                                            </div>

                                                            <div class="checkbox-dropdown" id="dropdown">
                                                                <label><input type="checkbox" name="subjects[]"
                                                                        value="Physics">
                                                                    Physics</label>
                                                                <label><input type="checkbox" name="subjects[]"
                                                                        value="Chemistry">
                                                                    Chemistry</label>
                                                                <label><input type="checkbox" name="subjects[]"
                                                                        value="Biology">
                                                                    Biology</label>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- ================= Upload Documents ================= -->
                                                    <div class="col-lg-12 mt-4">
                                                        <h6 class="form-section-title">Upload Documents (Scanned)</h6>
                                                    </div>

                                                    <div class="col-sm-6 col-lg-6 mt-3">
                                                        <div class="upload-card">
                                                            <label>Passport-size Photograph</label>
                                                            <input type="file" name="photo"
                                                                onchange="previewFile(this)">
                                                            <div class="preview"></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-lg-6 mt-3">
                                                        <div class="upload-card">
                                                            <label>Signature</label>
                                                            <input type="file" name="signature"
                                                                onchange="previewFile(this)">
                                                            <div class="preview"></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-lg-6 mt-3">
                                                        <div class="upload-card">
                                                            <label>Left-hand Thumb Impression</label>
                                                            <input type="file" name="thumb"
                                                                onchange="previewFile(this)">
                                                            <div class="preview"></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-lg-6 mt-3">
                                                        <div class="upload-card">
                                                            <label>Class 10 Certificate</label>
                                                            <input type="file" name="class10_certificate"
                                                                onchange="previewFile(this)">
                                                            <div class="preview"></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-lg-6 mt-3">
                                                        <div class="upload-card">
                                                            <label>Category Certificate</label>
                                                            <input type="file" name="category_certificate"
                                                                onchange="previewFile(this)">
                                                            <div class="preview"></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-lg-6 mt-3">
                                                        <div class="upload-card">
                                                            <label>PwD Certificate</label>
                                                            <input type="file" name="pwd_certificate"
                                                                onchange="previewFile(this)">
                                                            <div class="preview"></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-lg-6 mt-3">
                                                        <div class="upload-card">
                                                            <label>NEET Certificate</label>
                                                            <input type="file" name="neet_certificate"
                                                                onchange="previewFile(this)">
                                                            <div class="preview"></div>
                                                        </div>
                                                    </div>

                                                    <div class="modal" id="imageModal"
                                                        onclick="this.style.display='none'">
                                                        <img id="modalImage">
                                                    </div>


                                                    <!-- ================= Buttons ================= -->
                                                    <div class="col-lg-12 text-end mt-6">
                                                        <button type="button" class="header-btn1"
                                                            onclick="nextStep(2)">
                                                            Back
                                                        </button>

                                                        <button type="submit" class="header-btn1">Submit
                                                            <!-- <span><i class="fa-solid fa-arrow-right"></i></span> -->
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

            </div>
        </div>
    </div>
    <!--=====HEADER END=======-->

    <!--=====Mobile header start=======-->
   
    <div class="mobile-header d-block d-lg-none">
    <div class="container-fluid">
        <div class="col-12">
            <div class="mobile-header-elements">
                <div class="mobile-logo">
                    <a href="{{ route('home') }}"><img
                            src="{{ asset('frontend/img/new_folder_img/logo.webp') }}" alt="logo"></a>
                </div>
                <div class="mobile-nav-icon">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>
    </div>
</div>

   <div class="mobile-sidebar d-block d-lg-none fix-mobile-menu">
    <div class="d-flex justify-content-between p-3">
        <div class="logo-m">
            <a href="{{ route('home') }}"><img src="{{ asset('frontend/img/new_folder_img/logo.webp') }}"
                    alt="logo"></a>
        </div>
        <div class="menu-close">
           <i class="fa-solid fa-xmark"></i>
        </div>
    </div>

    <div>
          <!-- ══════════════ SIDEBAR ══════════════ -->
    <div class="anurag-sidebar">

        <!-- Search -->
        <div class="as-search">
            <input type="text" placeholder="Search .....">
        </div>

        <!-- Nav -->
        <ul class="as-nav">

            <li>
                <a href="{{ route('home') }}" class="as-link">Home</a>
            </li>

            <li class="as-has-sub">
                <a href="javascript:void(0);" class="as-parent">
                    About
                    <span class="as-arrow">&#x2304;</span>
                </a>
                <ul class="as-submenu">
                    <li><a href="{{ route('about.us') }}">About Us</a></li>
                    <li><a href="{{ route('mission.vision') }}">Vision &amp; Mission</a></li>
                    
                </ul>
            </li>

            <li class="as-has-sub">
                <a href="{{ route('study.abroad.page') }}" class="as-parent">
                    Study Abroad
                    <span class="as-arrow">&#x2304;</span>
                </a>
                <ul class="as-submenu">
                      @foreach ($studyCountries as $country)
                        <li>
                            <a href="{{ route('study.abroad.show', $country->id) }}">
                                {{ $country->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>

            
            <li class="as-has-sub">
                <a href="{{ route('facilities') }}" class="as-parent">
                    Services
                    <span class="as-arrow">&#x2304;</span>
                </a>
                <ul class="as-submenu">
                    @foreach ($services as $service)
                        <li>
                            <a href="{{ route('service.details', $service->id) }}">
                                {{ $service->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
            <li>
                <a href="{{ route('fee.structure') }}"  class="as-link">
                    Fee Structure
                </a>
               
            </li>
            <li>
                <a href="{{ route('abroad.quota') }}"  class="as-link">
                    Abroad Quota
                </a>
               
            </li>

           

            <li class="">
                <a href="{{ route('contact.show') }}" class="as-link">
                    Contact Us
                    <!-- <span class="as-arrow">&#x2304;</span> -->
                </a>
                <!-- <ul class="as-submenu">
                    <li><a href="#">Faculty List</a></li>
                    <li><a href="#">Research</a></li>
                </ul> -->
            </li>

         
            

        </ul>
       <div class="p-3" >
          <div class="mobile-button hash-has-sub">
                <a href="javascript:void(0);" class="header-btn1 hash-nav" data-bs-toggle="modal" data-bs-target="#pop_form">Apply Now<span><i class="fa-solid fa-arrow-right"></i></span></a>
            </div>

            <div class="single-footer">
                <h3>Contact Info</h3>
                <div class="footer1-contact-info">
                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div class="contact-info-text hash-has-sub">
                            <a href="tel:+91-9711555145" class="hash-nav">+91-9711555145</a>
                        </div>
                    </div>
                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-info-text hash-has-sub">
                            <a href="mailto:info@educareservices.com" class="hash-nav">info@educareservices.com</a>
                        </div>
                    </div>
                    <div class="single-footer">
                        <h3>Our Location</h3>
                        <div class="contact-info-single">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="contact-info-text hash-has-sub">
                                <a href="javascript:void(0);" class="hash-nav">Delhi</a>
                            </div>
                        </div>
                    </div>
                    <div class="single-footer">
                        <h3>Social Links</h3>
                        <div class="social-links-mobile-menu">
                            <ul>
                                <li class="hash-has-sub">
                                    <a href=" https://www.facebook.com/share/1AxAzLgBmd/" target="_blank" class="hash-nav"><i class="fa-brands fa-facebook-f"></i></a>
                                </li>
                                <li class="hash-has-sub">
                                    <a href="https://www.instagram.com/educareservices1?igsh=M2gzYjViYzVlOWM0" target="_blank" class="hash-nav"><i class="fa-brands fa-instagram"></i></a>
                                </li>
                                <li class="hash-has-sub">
                                    <a href=" https://www.linkedin.com/in/educare-services-2b02653b0?utm_source=share_via&amp;utm_content=profile&amp;utm_medium=member_android" target="_blank" class="hash-nav"><i class="fa-brands fa-linkedin-in"></i></a>
                                </li>
                                <li class="hash-has-sub">
                                    <a href="https://youtube.com/@educareservices-y9v?si=K93a9Qgve03PTgPD" target="_blank" class="hash-nav"><i class="fa-brands fa-youtube"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
       </div>
        
    </div>
    <!-- ══════════════ END SIDEBAR ══════════════ -->

    </div>

    
</div>

    {{-- PAGE CONTENT --}}
    @yield('content')

    <div class="slider7-section-area">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-12">
                    <div class="slider-images-area owl-carousel">
                        <div class="img1">
                            <img src="{{ asset('frontend/img/company-1.png') }}" alt="IIBIT at Fed University"
                                title="IIBIT at Fed University">
                        </div>
                        <div class="img1">
                            <img src="{{ asset('frontend/img/company-2.png') }}" alt="HOLMES INSTITUTE"
                                title="HOLMES INSTITUTE">
                        </div>
                        <div class="img1">
                            <img src="{{ asset('frontend/img/company-3.png') }}" alt="ALBRIGHT college"
                                title="ALBRIGHT college">
                        </div>
                        <div class="img1">
                            <img src="{{ asset('frontend/img/company-5.png') }}" alt="IHNA AUSTRALIA"
                                title="IHNA AUSTRALIA">
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    {{-- <footer>
        <p>{{ setting('restaurant_name') }} © {{ date('Y') }}</p>

    </footer> --}}
    <!--===== FOOTER AREA STARTS =======-->
    <div class="footer1-section-area  bg-footer">
        <div class="testimonial-back"
            style="background-image: url('{{ asset('frontend/img/new_folder_img/footer-bg.jpg') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;">
        </div>
        <div class="container-fluid">
            <div class="row mb-4">
         <div class="col-lg-4 col-md-6">
    <div class="footer-logo-area">
        <img src="{{ asset('frontend/img/new_folder_img/white-logo.png') }}" 
             alt="Edu Care Services Logo" 
             style="width: 280px; height: auto; margin-bottom: 30px; margin-top: -26px;" />
        <p>MBBS consultant is a glorious name for student consultancy. As a leading student consultancy
            firm, it offers fast, reliable, and evidence based solutions for addressing international
            study needs.
        </p>
    </div>
</div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-logo-area1">
                        <h3 class="cus-border-bottom">Study Abroad</h3>

                        <ul class="">
                            @foreach ($studyCountries as $country)
                            <li>
                                <a href="{{ route('study.abroad.show', $country->id) }}">

                                    @if($country->flag)
                                    <img
                                        src="{{ asset('storage/' . $country->flag) }}"
                                        alt="{{ $country->title }}"
                                        width="20"
                                        height="14"
                                        style="margin-right:8px; object-fit:cover;">
                                    @endif

                                    {{ $country->title }}
                                </a>
                            </li>
                            @endforeach
                        </ul>

                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-logo-area1">
                        <h3 class="cus-border-bottom">Services</h3>
                        <ul class="foot-list">
                            @foreach ($services as $service)
                                <li>
                                    <a href="{{ route('service.details', $service->id) }}">
                                        {{ $service->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="footer-logo-area1">
                        <h3 class="cus-border-bottom">Get in touch</h3>
                        <ul class="foot-address">

                            <li>
    <a href="tel:+91-9711555141">
        <i class="fa-solid fa-phone"></i>
        <span>+91-9711555141</span>
    </a>
</li>
<li>
    <a href="https://wa.me/9711555145">
        <i class="fab fa-whatsapp me-2"></i>
        <span>+91-9711555145</span>
    </a>
</li>
<li>
    <a href="mailto:info@educareservices.com">
        <i class="fa-solid fa-envelope"></i>   <!-- envelopes ❌ → envelope ✅ -->
        <span>info@educareservices.com</span>
    </a>
</li>
<li>
    <a href="mailto:admission@educareservices.com">
        <i class="fa-solid fa-envelope"></i>
        <span>admission@educareservices.com</span>
    </a>
</li>
<li>
    <a href="#">
        <i class="fa-solid fa-location-dot"></i>
        <span>Office No-1019A, Tower-3, NX-One Greater Noida West, Delhi-NCR, UP-201318</span>
    </a>
</li>

                        </ul>
                        <div class="bttm-scl-icn ">
                            <ul>
                                <li>
                                    <a href="https://www.facebook.com/share/1AxAzLgBmd/" target="_blank"><i
                                            class="fa-brands fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.instagram.com/educareservices1?igsh=M2gzYjViYzVlOWM0"
                                        target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href=" https://www.linkedin.com/in/educare-services-2b02653b0?utm_source=share_via&utm_content=profile&utm_medium=member_android"
                                        target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                                </li>
                                <li>
                                    <a href="https://youtube.com/@educareservices-y9v?si=K93a9Qgve03PTgPD"
                                        target="_blank"><i class="fa-brands fa-youtube"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            <!-- <div class="row">
                <div class="col-lg-12">
                    {{-- <div class="copyright-area">
                        <p>Copyright © 2025 mbbs Consultants, All Rights Reserved<a href="" target="_blank"></a></p>

                    </div> --}}
                    <div class="copyright-area">
                        <p>Copyright ©<b> <a href="https://educareservices.in/" class="tran3s"
                                    style="color:white;">Educareservices</a></b> 2026. All Rights Reserved | Developed
                            by <a href="https://thinkadvertizing.com" class="tran3s" target="_blank"
                                style="color:white;">Think Advertizing
                                Media</a></p>
                    </div>
                </div>
            </div> -->
            <div class="copyright-area row align-items-center">
                <!-- Left Side -->
                <div class="col-lg-4 col-md-6 text-md-start text-center mb-2 mb-md-0">
                    <p style="margin:0; color:#fff;">
                        Designed and Developed By:
                        <a href="https://thinkadvertizing.com" target="_blank" style="color:white;">
                            Think Advertizing Media
                        </a>
                    </p>
                    <p style="margin:0; color:#fff;">
                        Digital Marketing By:
                        <a href="https://thinkadvertizing.com" target="_blank" style="color:white;">
                            Think Advertizing Media
                        </a>
                    </p>
                </div>

                <!-- Center -->
                <div class="col-lg-4 col-md-6 text-center">
                    <p style="margin:0; color:#fff;">
                        Copyright © 2026 All Rights Reserved.
                        <b>
                            <a href="https://educareservices.in/" target="_blank" style="color:#fff;">
                                Educareservices
                            </a>
                        </b>
                    </p>
                </div>

                <!-- Right Side (Optional Scroll Top Icon Area Placeholder) -->
                <div class="col-lg-4 text-lg-end text-center mt-2 mt-lg-0">
                    <!-- You can place scroll-to-top button here if needed -->
                </div>
            </div>

        </div>
    </div>
    <!--===== FOOTER AREA ENDS =======-->
    <!--===== JS SCRIPT LINK =======-->
    <script src="{{ asset('frontend/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/fontawesome.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/aos.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/counter.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/gsap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/Splitetext.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/sidebar.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/mobilemenu.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/owlcarousel.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/gsap-animation.js') }}"></script>
    <!-- <script src="{{ asset('frontend/js/plugins/nice-select.js') }}"></script> -->
    <script src="{{ asset('frontend/js/plugins/waypoints.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/slick-slider.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/circle-progress.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
    <script type="text/javascript" src="../maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="web2manage/crm/validation/dist/js/bootstrapValidator.js"></script>
    <script type="text/javascript"
        src="../cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript"
        src="../cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>

    <script>
        function nextStep(step) {
            document.querySelectorAll('.form-step').forEach(function(el) {
                el.classList.remove('active');
            });

            document.getElementById('step' + step).classList.add('active');
        }
    </script>
    <script type="text/javascript">
        $(function() {
            $('.mobile,.alternate_no').intlTelInput({
                initialCountry: "AU",
                separateDialCode: true,
            });
        });
        $('.mobile').on("blur", function() {
            var instance = $(this);
            instance.intlTelInput();
            var countryCode = instance.intlTelInput('getSelectedCountryData').dialCode; //get counrty code
            $('input[name="mob_country_code"]').val('+' + countryCode);
        });
        $('.alternate_no').on("blur", function() {
            var instance = $(this);
            instance.intlTelInput();
            var countryCode = instance.intlTelInput('getSelectedCountryData').dialCode; //get counrty code
            $('input[name="alt_mob_country_code"]').val('+' + countryCode);
        });
    </script>
    <script>
        /* STEP SWITCH */
        function showStep(n) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.getElementById('step' + n).classList.add('active');
        }

        /* OTP SYSTEM (YOUR ORIGINAL LOGIC) */
        let generatedOTP;
        let otpVerified = false;
        let countdown;
        let countdown;
        let timeLeft = 60;

        function sendOTP() {

            let email = document.getElementById("email").value;

            if (!email) {
                alert("Please enter email first");
                return;
            }

            let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch("/send-otp", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": token
                    },
                    body: JSON.stringify({
                        email: email
                    })
                })
                .then(res => res.json())
                .then(data => {

                    if (data.success) {

                        // ✅ Show success message
                        alert("OTP sent successfully");

                        // ✅ Show OTP box
                        document.getElementById("otpBox").style.display = "block";

                        // ✅ Hide Send OTP button
                        document.querySelector(".send-otp-btn").style.display = "none";

                        // ✅ Start Timer
                        startTimer();

                    } else {
                        alert("Something went wrong");
                    }

                })
                .catch(error => {
                    console.error(error);
                    alert("Server error");
                });
        }


        function startTimer() {

            timeLeft = 60;

            document.getElementById("timer").innerText =
                "OTP expires in " + timeLeft + " seconds";

            countdown = setInterval(function() {

                timeLeft--;

                if (timeLeft <= 0) {

                    clearInterval(countdown);

                    document.getElementById("timer").innerText = "OTP Expired";

                    // Show resend button
                    document.getElementById("resendBtn").style.display = "inline-block";

                } else {

                    document.getElementById("timer").innerText =
                        "OTP expires in " + timeLeft + " seconds";
                }

            }, 1000);
        }


        function resendOTP() {

            document.getElementById("resendBtn").style.display = "none";
            document.querySelector(".send-otp-btn").style.display = "inline-block";

            sendOTP();
        }


        document.getElementById("otpInput").addEventListener("blur", function() {

            let otp = this.value;
            let email = document.getElementById('email').value;

            fetch("{{ route('verify.otp') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        email: email,
                        otp: otp
                    })
                })
                .then(res => res.json())
                .then(data => {

                    if (data.success) {
                        document.getElementById("otpMessage").innerText = "OTP Verified ✅";
                    } else {
                        document.getElementById("otpMessage").innerText = data.message;
                    }

                });
        });

        document.getElementById("basicForm").addEventListener("submit", function(e) {
            e.preventDefault();
            showStep(2);
        });

        /* ADDRESS SYNC */
        const per = document.getElementById("permanent");
        const cor = document.getElementById("correspondence");
        const chk = document.getElementById("sameChk");

        chk.onchange = () => {
            if (chk.checked) {
                cor.readOnly = true;
                cor.value = per.value;
            } else {
                cor.readOnly = false;
                cor.value = "";
            }
        };

        per.oninput = () => {
            if (chk.checked) cor.value = per.value;
        };

        /* SUBJECT LIMIT */
        const checkboxes = document.querySelectorAll("#dropdown input");
        checkboxes.forEach(box => {
            box.addEventListener("change", function() {
                const checked = document.querySelectorAll("#dropdown input:checked");
                if (checked.length > 3) {
                    this.checked = false;
                    alert("Maximum 3 subjects allowed");
                    return;
                }
                const values = Array.from(checked).map(cb => cb.value);
                document.getElementById("selectedText").innerText =
                    values.length ? values.join(", ") : "Select Subjects";
            });
        });

        function toggleDropdown() {
            let dropdown = document.getElementById("dropdown");
            dropdown.style.display =
                dropdown.style.display === "block" ? "none" : "block";
        }

        /* FILE PREVIEW */
        function previewFile(input) {
            const preview = input.nextElementSibling;
            preview.innerHTML = "";
            const file = input.files[0];
            if (!file) return;

            const box = document.createElement("div");
            box.className = "file-box";

            if (file.type.startsWith("image/")) {
                const img = document.createElement("img");
                const url = URL.createObjectURL(file);
                img.src = url;

                const iconRow = document.createElement("div");
                iconRow.className = "icon-row";

                const viewBtn = document.createElement("div");
                viewBtn.className = "icon-btn view-btn";
                viewBtn.innerHTML = "👁";
                viewBtn.onclick = () => {
                    document.getElementById("modalImage").src = url;
                    document.getElementById("imageModal").style.display = "flex";
                };

                const removeBtn = document.createElement("div");
                removeBtn.className = "icon-btn remove-btn";
                removeBtn.innerHTML = "✕";
                removeBtn.onclick = () => {
                    input.value = "";
                    preview.innerHTML = "";
                };

                box.appendChild(img);
                iconRow.appendChild(viewBtn);
                iconRow.appendChild(removeBtn);
                box.appendChild(iconRow);
            }

            preview.appendChild(box);
        }



        // --------------------------------

        function checkAadhaar() {
            let value = document.getElementById("aadhaar").value;
            document.getElementById("aadhaarInput").style.display =
                value === "yes" ? "flex" : "none";
        }
    </script>

    <script>
        // Return a random number between min and max
        function randomNumber(min, max) {
            return Math.floor(Math.random() * (max - min + 1) + min);
        };
        // Generate a sum of two random numbers
        function generateCaptcha() {
            $('.captchaOperation').html([randomNumber(1, 1), '+', randomNumber(1, 10), '='].join(' '));
        };
        generateCaptcha();
        $('.resetcaptcha').on('click', function() {
            $(".captchainput").val("");
            generateCaptcha();
            $('#GetFreeDemoForm').bootstrapValidator('revalidateField', 'captcha');
            $('#mainContactUsForm').bootstrapValidator('revalidateField', 'captcha');

        });
        $('#Bookanappointment').bootstrapValidator({
            message: 'This value is not valid',
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            },
            fields: {
                name: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                email: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                mobile: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                        digits: {
                            message: 'The input is not a valid mobile number'
                        },
                    }
                },
                country: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                message: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                captcha: {
                    group: '.innr-cptch-bx',
                    validators: {
                        notEmpty: {
                            message: 'Required',

                        },
                        callback: {
                            // message: 'Wrong answer',
                            callback: function(value, validator) {
                                var items = $('.captchaOperation').html().split(' '),
                                    sum = parseInt(items[0]) + parseInt(items[2]);
                                if (sum === '') {
                                    return true;
                                }
                                if (value != sum && value != '') {
                                    console.log(sum);
                                    return {
                                        valid: false,
                                        message: 'Wrong answer'
                                    };
                                }
                                return true;
                            }
                        }
                    }
                }
            }
        }).on('success.form.bv', function(e) {
            e.preventDefault();
            var record = $('#Bookanappointment').serialize();
            $.ajax({
                type: "POST",
                url: "web2manage/crm/function/sendToMail",
                data: record,
                beforeSend: function() {
                    $(".preloader").show();
                },
                complete: function() {
                    $(".preloader").hide();
                },
                success: function(response) {
                    //  alert(response);
                    //  return false;
                    // $('#exampleModal').modal('hide');
                    $('#Bookanappointment').bootstrapValidator("resetForm", true);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: "Submited Successfuly",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location = 'thank-you.html';
                    });
                },
            });
        });
        $('#StudyAbroadEnquiry').bootstrapValidator({
            message: 'This value is not valid',
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            },
            fields: {
                name: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                email: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                mobile: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                        digits: {
                            message: 'The input is not a valid mobile number'
                        },
                    }
                },
                residenceCountry: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                city: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                country: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                service: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                message: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                captcha: {
                    group: '.innr-cptch-bx',
                    validators: {
                        notEmpty: {
                            message: 'Required',

                        },
                        callback: {
                            // message: 'Wrong answer',
                            callback: function(value, validator) {
                                var items = $('.captchaOperation').html().split(' '),
                                    sum = parseInt(items[0]) + parseInt(items[2]);
                                if (sum === '') {
                                    return true;
                                }
                                if (value != sum && value != '') {
                                    console.log(sum);
                                    return {
                                        valid: false,
                                        message: 'Wrong answer'
                                    };
                                }
                                return true;
                            }
                        }
                    }
                }
            }
        }).on('success.form.bv', function(e) {
            e.preventDefault();
            var record = $('#StudyAbroadEnquiry').serialize();
            $.ajax({
                type: "POST",
                url: "web2manage/crm/function/sendToMail",
                data: record,
                beforeSend: function() {
                    $(".preloader").show();
                },
                complete: function() {
                    $(".preloader").hide();
                },
                success: function(response) {
                    $('#StudyAbroadEnquiry').bootstrapValidator("resetForm", true);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: "Submited Successfuly",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location = 'thank-you.html';
                    });
                },
            });
        });
        $('#AustralianMigrationEnquiry').bootstrapValidator({
            message: 'This value is not valid',
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            },
            fields: {
                name: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                email: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                mobile: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                        digits: {
                            message: 'The input is not a valid mobile number'
                        },
                    }
                },
                State: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                message: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                captcha: {
                    group: '.innr-cptch-bx',
                    validators: {
                        notEmpty: {
                            message: 'Required',

                        },
                        callback: {
                            // message: 'Wrong answer',
                            callback: function(value, validator) {
                                var items = $('.captchaOperation').html().split(' '),
                                    sum = parseInt(items[0]) + parseInt(items[2]);
                                if (sum === '') {
                                    return true;
                                }
                                if (value != sum && value != '') {
                                    console.log(sum);
                                    return {
                                        valid: false,
                                        message: 'Wrong answer'
                                    };
                                }
                                return true;
                            }
                        }
                    }
                }
            }
        }).on('success.form.bv', function(e) {
            e.preventDefault();
            var record = $('#AustralianMigrationEnquiry').serialize();
            $.ajax({
                type: "POST",
                url: "web2manage/crm/function/sendToMail",
                data: record,
                beforeSend: function() {
                    $(".preloader").show();
                },
                complete: function() {
                    $(".preloader").hide();
                },
                success: function(response) {
                    $('#AustralianMigrationEnquiry').bootstrapValidator("resetForm", true);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: "Submited Successfuly",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location = 'thank-you.html';
                    });
                },
            });
        });
        $('#OurServicesEnquiry').bootstrapValidator({
            message: 'This value is not valid',
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            },
            fields: {
                name: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                email: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                mobile: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                        digits: {
                            message: 'The input is not a valid mobile number'
                        },
                    }
                },
                residenceCountry: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                service: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                message: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                captcha: {
                    validators: {
                        notEmpty: {
                            message: 'Required',

                        },
                        callback: {
                            // message: 'Wrong answer',
                            callback: function(value, validator) {
                                var items = $('.captchaOperation').html().split(' '),
                                    sum = parseInt(items[0]) + parseInt(items[2]);
                                if (sum === '') {
                                    return true;
                                }
                                if (value != sum && value != '') {
                                    console.log(sum);
                                    return {
                                        valid: false,
                                        message: 'Wrong answer'
                                    };
                                }
                                return true;
                            }
                        }
                    }
                }
            }
        }).on('success.form.bv', function(e) {
            e.preventDefault();
            var record = $('#OurServicesEnquiry').serialize();
            $.ajax({
                type: "POST",
                url: "web2manage/crm/function/sendToMail",
                data: record,
                beforeSend: function() {
                    $(".preloader").show();
                },
                complete: function() {
                    $(".preloader").hide();
                },
                success: function(response) {
                    $('#OurServicesEnquiry').bootstrapValidator("resetForm", true);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: "Submited Successfuly",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location = 'thank-you.html';
                    });
                },
            });
        });
        $('#contactus').bootstrapValidator({
            message: 'This value is not valid',
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            },
            fields: {
                name: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                email: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                mobile: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                        digits: {
                            message: 'The input is not a valid mobile number'
                        },
                    }
                },
                country: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                message: {
                    group: '.input-area',
                    validators: {
                        notEmpty: {
                            message: 'Require'
                        },
                    }
                },
                captcha: {
                    group: '.innr-cptch-bx',
                    validators: {
                        notEmpty: {
                            message: 'Required',

                        },
                        callback: {
                            // message: 'Wrong answer',
                            callback: function(value, validator) {
                                var items = $('.captchaOperation').html().split(' '),
                                    sum = parseInt(items[0]) + parseInt(items[2]);
                                if (sum === '') {
                                    return true;
                                }
                                if (value != sum && value != '') {
                                    console.log(sum);
                                    return {
                                        valid: false,
                                        message: 'Wrong answer'
                                    };
                                }
                                return true;
                            }
                        }
                    }
                }
            }
        }).on('success.form.bv', function(e) {
            e.preventDefault();
            var record = $('#contactus').serialize();
            $.ajax({
                type: "POST",
                url: "web2manage/crm/function/sendToMail",
                data: record,
                beforeSend: function() {
                    $(".preloader").show();
                },
                complete: function() {
                    $(".preloader").hide();
                },
                success: function(response) {
                    //  alert(response);
                    //  return false;
                    // $('#exampleModal').modal('hide');
                    $('#contactus').bootstrapValidator("resetForm", true);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: "Submited Successfuly",
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location = 'thank-you.html';
                    });
                },
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const per = document.getElementById("permanent");
            const cor = document.getElementById("correspondence");
            const chk = document.getElementById("sameChk");

            if (!per || !cor || !chk) return;

            chk.addEventListener("change", function() {
                if (this.checked) {
                    cor.value = per.value;
                    cor.readOnly = true;
                } else {
                    cor.readOnly = false;
                    cor.value = "";
                }
            });

            per.addEventListener("input", function() {
                if (chk.checked) {
                    cor.value = per.value;
                }
            });

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const dropdown = document.getElementById("dropdown");
            const selectedText = document.getElementById("selectedText");

            const checkboxes = dropdown.querySelectorAll("input[type='checkbox']");

            checkboxes.forEach(box => {
                box.addEventListener("change", function() {

                    const checked = dropdown.querySelectorAll("input:checked");

                    if (checked.length > 3) {
                        this.checked = false;
                        alert("Maximum 3 subjects allowed");
                        return;
                    }

                    const values = Array.from(checked).map(cb => cb.value);

                    selectedText.innerText =
                        values.length ? values.join(", ") : "Select Subjects";

                });
            });

        });
    </script>


    <script>
        window.sendOTP = function() {

            let email = document.getElementById("email").value;

            if (!email) {
                alert("Please enter email first");
                return;
            }

            let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch("/send-otp", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": token
                    },
                    body: JSON.stringify({
                        email: email
                    })
                })
                .then(res => res.json())
                .then(data => {

                    if (data.success) {

                        alert("OTP sent successfully");

                        document.getElementById("otpBox").style.display = "block";

                        document.getElementById("sendOtpBtn").style.display = "none";

                        startTimer();

                    } else {
                        alert("Something went wrong");
                    }

                })
                .catch(error => {
                    console.error(error);
                    alert("Server error");
                });
        };

        let otpVerified = false;

        document.getElementById("otpInput").addEventListener("input", function() {

            let otp = this.value;
            let email = document.getElementById("email").value;

            if (otp.length === 6) {

                let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch("/verify-otp", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": token
                        },
                        body: JSON.stringify({
                            email: email,
                            otp: otp
                        })
                    })
                    .then(res => res.json())
                    .then(data => {

                        if (data.success) {

                            otpVerified = true;

                            document.getElementById("otpMessage").innerText = "✅ OTP Verified Successfully";
                            document.getElementById("otpMessage").style.color = "green";

                            clearInterval(countdown);
                            document.getElementById("timer").innerText = "";

                            document.getElementById("email").readOnly = true;
                            document.getElementById("otpInput").readOnly = true;

                        } else {

                            otpVerified = false;

                            document.getElementById("otpMessage").innerText = data.message;
                            document.getElementById("otpMessage").style.color = "red";
                        }

                    })
                    .catch(error => {
                        console.error(error);
                        alert("Server error");
                    });
            }

        });

        function validateStep1() {

            if (!otpVerified) {
                document.getElementById("otpMessage").innerText = "Please verify OTP first";
                document.getElementById("otpMessage").style.color = "red";

                return;
            }

            nextStep(2);
        }




        window.resendOTP = function() {

            document.getElementById("resendBtn").style.display = "none";
            document.getElementById("sendOtpBtn").style.display = "inline-block";

            sendOTP();
        };


        let countdown;
        let timeLeft = 60;

        function startTimer() {

            timeLeft = 60;

            document.getElementById("timer").innerText =
                "OTP expires in " + timeLeft + " seconds";

            countdown = setInterval(function() {

                timeLeft--;

                if (timeLeft <= 0) {

                    clearInterval(countdown);

                    document.getElementById("timer").innerText = "OTP Expired";

                    document.getElementById("resendBtn").style.display = "inline-block";

                } else {

                    document.getElementById("timer").innerText =
                        "OTP expires in " + timeLeft + " seconds";
                }

            }, 1000);
        }

        function toggleDropdown() {
            let dropdown = document.getElementById("dropdown");

            if (!dropdown) return;

            dropdown.style.display =
                dropdown.style.display === "block" ? "none" : "block";
        }

        function previewFile(input) {
            const preview = input.nextElementSibling;
            preview.innerHTML = "";
            const file = input.files[0];
            if (!file) return;

            const box = document.createElement("div");
            box.className = "file-box";

            if (file.type.startsWith("image/")) {
                const img = document.createElement("img");
                const url = URL.createObjectURL(file);
                img.src = url;

                const iconRow = document.createElement("div");
                iconRow.className = "icon-row";

                const viewBtn = document.createElement("div");
                viewBtn.className = "icon-btn view-btn";
                viewBtn.innerHTML = "👁";
                viewBtn.onclick = () => {
                    document.getElementById("modalImage").src = url;
                    document.getElementById("imageModal").style.display = "flex";
                };

                const removeBtn = document.createElement("div");
                removeBtn.className = "icon-btn remove-btn";
                removeBtn.innerHTML = "✕";
                removeBtn.onclick = () => {
                    input.value = "";
                    preview.innerHTML = "";
                };

                box.appendChild(img);
                iconRow.appendChild(viewBtn);
                iconRow.appendChild(removeBtn);
                box.appendChild(iconRow);
            }

            preview.appendChild(box);
        }

        function checkAadhaar() {
            let value = document.getElementById("aadhaar").value;
            document.getElementById("aadhaarInput").style.display =
                value === "yes" ? "flex" : "none";
        }
    </script>

</body>


</html>
<script type="text/javascript">

    // ===== FIX MOBILE MENU CONTROL =====
     // ══════ ANURAG SIDEBAR JS ══════
    (function () {
        const sidebar = document.querySelector('.anurag-sidebar');
        if (!sidebar) return;

        sidebar.querySelectorAll('.as-has-sub .as-parent').forEach(function (parent) {
            parent.addEventListener('click', function (e) {
                e.preventDefault();

                const li = this.closest('.as-has-sub');
                const isOpen = li.classList.contains('as-open');

                // Close all open submenus
                sidebar.querySelectorAll('.as-has-sub.as-open').forEach(function (el) {
                    el.classList.remove('as-open');
                });

                // If it was closed, open it
                if (!isOpen) {
                    li.classList.add('as-open');
                }
            });
        });
    })();

    
    function goto(url) {

        window.location.href = url;
    }
</script>
