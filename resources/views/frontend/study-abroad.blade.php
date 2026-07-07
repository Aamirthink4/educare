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
                    <h1>Study Abroad</h1>
                    <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Study Abroad</span></a>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Study Abroad Section --}}
<div class="study-abroad-section py-3">
    <div class="container">
        <div class="row">
            <div class="col-md-6">



                <div class="study-abroad-content py-3 h-100 d-flex align-items-center">
                    <div>
                        <h1 id="study-abroad-title">{{ $studyAbroad->banner_title ?? '' }}</h1>
                        <p id="study-abroad-subtitle">{{ $studyAbroad->banner_subtitle ?? '' }}</p>
                    </div>

                </div>


            </div>
            <div class="col-md-6">
                <div class="right-banner-image-study-abroad">
                   <img src="{{ asset('storage/' . $studyAbroad->banner_image) }}"  alt="study abroad image">
                </div>
            </div>
        </div>
    </div>


</div>
<section class="scroll-fix-section my-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="newcard">

                    <div class="study-india-card">

                        <div class="study-india-label">
                            MBBS ADMISSION IN ABROAD
                        </div>

                        <h3 class="study-india-title">
                           {{ $studyAbroad->mbbs_admission_title ?? '' }}
                        </h3>

                        <p>
                            {!! $studyAbroad->mbbs_admission_description ?? '' !!}
                        </p>

                        
                    </div>

                </div>
            </div>
        </div>
        <div class="row mt-5">

            <div class="col-12 col-lg-8">



                <div class="parent-class my-3">
                    <p class="mb-4">
                        Studying MBBS abroad is one of the most affordable pathways for Indian students to become doctors.
                        While private medical colleges in India charge ₹50 Lakhs to ₹1.5 Crore, MBBS abroad fees typically
                        range between ₹15 Lakhs to ₹40 Lakhs for the full 6-year program including tuition, hostel and food.
                    </p>

                    <div class="text-center mb-4">
                        <span class="fee-heading">
                            COUNTRY-WISE MBBS ABROAD FEE COMPARISON (2026)
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table fee-table">
                            <thead>
                                <tr>
                                    <th>Country</th>
                                    <th>Total 6 Years</th>
                                    <th>Duration</th>
                                    <th>Medium</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($countryFees as $fee)

                                <tr>
                                    <td>{{ $fee->country }}</td>
                                    <td>{{ $fee->total_fee }}</td>
                                    <td>{{ $fee->duration }}</td>
                                    <td>{{ $fee->medium }}</td>
                                </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <!-- ADDITIONAL COSTS -->
                    <div class="text-center my-4">
                        <span class="section-title">ADDITIONAL COSTS BEYOND TUITION</span>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="table custom-table">
                            <tbody>

                                @foreach($additionalCosts as $cost)

                                <tr>
                                    <td>{{ $cost->title }}</td>
                                    <td>{{ $cost->amount }}</td>
                                </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>


                    <!-- INDIA VS ABROAD -->
                    <div class="text-center my-4">
                        <span class="section-title">MBBS INDIA VS ABROAD – COST COMPARISON</span>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="table fee-table custom-table">

                            <thead>
                                <tr>
                                    <th>Parameter</th>
                                    <th>India (Private)</th>
                                    <th>Abroad</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($indiaAbroad as $item)

                                <tr>
                                    <td>{{ $item->parameter }}</td>
                                    <td>{{ $item->india }}</td>
                                    <td>{{ $item->abroad }}</td>
                                </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>

                </div>



                <!-- EDUCATION LOAN -->
                <!-- <div class="text-center my-4">
<span class="section-title">EDUCATION LOANS FOR MBBS ABROAD</span>
</div>

<ul class="loan-list mb-5">

<li>SBI Scholar Loan</li>
<li>Bank of Baroda</li>
<li>PNB Saraswati</li>
<li>HDFC Credila</li>
<li>Axis Bank</li>
<li>ICICI Bank</li>

</ul> -->
            </div>

            <div class="col-12 col-lg-4">
                <div class="contact1-section-area p-0 side-enq-frm contact-boxarea">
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
                                <div class="col-sm-12 col-lg-12">
                                    <div class="inpt-bx">

                                        <label>Name</label>
                                        <div class="input-area">
                                            <!-- <span class="inpt-icn"><i class="fa-regular fa-user"></i></span> -->
                                            <input type="text" name="name" value="{{ old('name') }}"
                                                placeholder=" Name">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-lg-12">
                                    <div class="inpt-bx">

                                        <label>Email</label>
                                        <div class="input-area">
                                            <!-- <span class="inpt-icn"><i class="fa-regular fa-envelope"></i></span> -->
                                            <input type="email" name="email" value="{{ old('email') }}"
                                                placeholder="Email" />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-lg-12">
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



                                <div class="col-sm-12 col-lg-12">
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
                                <div class="col-sm-12 col-lg-12">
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
</section>

<section class="study-abroad">

    <div class="container">

        <div class="study-abroad-header text-center">

            <span class="study-abroad-label">
                CHECK OUT OUR FAQ SECTION TO SEE IF WE CAN HELP
            </span>

            <h2 class="study-abroad-title">
                Frequently Asked Questions – MBBS Abroad Fees
            </h2>

        </div>


        <div class="accordion study-abroad-accordion" id="studyAbroadFaq">


            <div class="accordion-item study-abroad-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed study-abroad-btn"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1">

                        What is the cheapest country for MBBS abroad?

                    </button>

                </h2>

                <div id="faq1" class="accordion-collapse collapse"
                    data-bs-parent="#studyAbroadFaq">

                    <div class="accordion-body">

                        Countries like Russia, Kyrgyzstan and Uzbekistan offer some of the
                        lowest MBBS fees ranging between ₹15–25 Lakhs for the full program.

                    </div>

                </div>

            </div>



            <div class="accordion-item study-abroad-item">

                <h2 class="accordion-header">

                    <button class="accordion-button study-abroad-btn"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq2">

                        Are there hidden charges in MBBS abroad fees?

                    </button>

                </h2>

                <div id="faq2" class="accordion-collapse collapse show"
                    data-bs-parent="#studyAbroadFaq">

                    <div class="accordion-body">

                        At Medipedia Overseas, we guarantee 100% transparency. The complete
                        fee breakup including tuition, hostel, food, visa and insurance
                        is shared during the first counseling session.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


@endsection