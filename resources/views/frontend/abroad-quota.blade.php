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
                    <h1>Abroad Quota</h1>
                    <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Abroad Quota</span></a>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="abroad quota fee-struct-abroad-banner-section">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT SIDE -->

            <div class="col-lg-6 col-md-6 fee-struct-abroad-left">

                <h1 class="fee-struct-abroad-title">
                    MBBS Admission for <span> Abroad Quota</span>
                </h1>

                <div class="fee-struct-abroad-pill">

                    <div class="fee-struct-abroad-pill-icon">
                        <i class="fa-regular fa-money-bill-1"></i>
                    </div>

                    <div class="fee-struct-abroad-pill-text">
                        Eligibility Criteria: 12th PCB with 50% Markks
                    </div>

                    <a href="#" class="fee-struct-abroad-pill-link text-primary">
                        Check Your Eligibility
                    </a>

                </div>


                <div class="fee-struct-abroad-pill">

                    <div class="fee-struct-abroad-pill-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>

                    <div class="fee-struct-abroad-pill-text">
                        Total seats available in Private medical colleges: 15% to 25%
                    </div>

                    <a href="#" class="fee-struct-abroad-pill-link text-primary">
                        Check Your eligibility
                    </a>

                </div>


                <div class="fee-struct-abroad-contact">


                    <div class="fee-struct-abroad-phone-icon">
                        <i class="fa-regular fa-phone"></i>
                    </div>

                    <p>
                        Need help for MBBS Abroad Admission? Contact us now.
                    </p>

                </div>


                <ul class="fee-struct-abroad-links">

                    <li>
                        MBBS Colleges and Seats in Russia
                        <a href="#">Click Here</a>
                    </li>

                    <li>
                        Kazakhstan MBBS Universities Fee Structure
                        <a href="#">Click Here</a>
                    </li>

                    <li>
                        Armenia MBBS Universities Fee Structure
                        <a href="#">Click Here</a>
                    </li>

                    <li>
                        MBBS Abroad Admission Process 2026
                        <a href="#">Click Here</a>
                    </li>

                </ul>

            </div>


            <!-- RIGHT SIDE -->

            <div class="col-lg-6 col-md-6 fee-struct-abroad-right">

                <h2 class="fee-struct-abroad-right-title">
                    MBBS Admission NRI Quota
                </h2>

                <p class="fee-struct-abroad-right-subtitle">
                    Study MBBS in Russia, Kazakhstan & Armenia
                </p>

                <a href="#" class="fee-struct-abroad-contact-btn">
                    Contact us →
                </a>

            </div>

        </div>

    </div>

</section>


{{-- Abroad Quota Section --}}
<section class="abroad-quota-sections py-5">

    <div class="container">

        <!-- Pills Navigation -->

        <div class="abroad-pill-nav">

            <a href="#foreign-students" class="abroad-pill active">Foreign Quota Universities</a>
            <a href="#eligibility" class="abroad-pill">Eligibility Criteria</a>
            <a href="#documents" class="abroad-pill">Documents Required For Counselling</a>
            <a href="#admission" class="abroad-pill">MBBS Admission for NRI Student</a>
            <a href="#quota" class="abroad-pill">NRI Quota - Private & Govt. Colleges</a>
            <a href="#seats" class="abroad-pill">Medical Seats for NRI</a>

        </div>


        <!-- Section 1 -->

        <div id="foreign-students" class="abroad-section-box">
            @if(isset($nriQuota) && $nriQuota->count())

            @foreach($nriQuota as $item)

            <div class="abroad-section-box">

                <div class="abroad-section-title">
                    {{ $item->title }}
                </div>

                <p>
                    {!! $item->description !!}
                </p>

            </div>

            @endforeach

            @endif

            <div class="text-center mb-4 mt-5">

                <span class="quota-title-pill">
                    TOP MBBS UNIVERSITIES ABROAD – ADMISSION OVERVIEW
                </span>

            </div>

            <div class="table-responsive">

                <table class="table quota-table">

                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Top Abroad Medical Universities</th>
                            <th>College Type</th>
                            <th>Tuition Fees</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($topUniversities as $key => $item)

                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $item->university }}</td>
                            <td>{{ $item->college_type }}</td>
                            <td>{{ $item->tuition_fees }}</td>
                            <td>{{ $item->remarks }}</td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>


            </div>


            <!-- Section 2 -->

            <div id="eligibility" class="abroad-section-box">

                <div class="abroad-section-title">
                    MBBS NRI QUOTA ELIGIBILITY CRITERION
                </div>

                <ol>

                    @foreach($eligibilities as $item)

                    <li>{{ $item->point }}</li>

                    @endforeach

                </ol>

            </div>


            <!-- Section 3 -->

            <div id="documents" class="abroad-section-box">

                <div class="abroad-section-title">
                    DOCUMENTS REQUIRED FOR MBBS IN INDIA FOR NRI QUOTA
                </div>

                <ol>

                    @foreach($documents as $item)

                    <li>{{ $item->document }}</li>

                    @endforeach

                </ol>

            </div>


            <!-- Section 4 -->

            <div id="admission" class="abroad-section-box">

                <div class="abroad-section-title">
                    MBBS ADMISSION FOR NRI STUDENT
                </div>

                <p>
                    Here's a step-by-step guide to MBBS admission process for NRI students.
                </p>

                <ol>

                    @foreach($admissionSteps as $item)

                    <li>{{ $item->step }}</li>

                    @endforeach

                </ol>

            </div>


        </div>


        <!-- Section 5 -->
        <div class="container">
            <div id="quota" class="abroad-section-box">

                <div class="text-center mb-4">

                    <span class="quota-title-pill">
                        TOTAL NRI SEATS IN PRIVATE MEDICAL COLLEGES
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="table quota-table">

                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>States</th>
                                <th>No. of Seats</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($seatStates as $key => $item)

                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td>{{ $item->state }}</td>
                                <td>{{ $item->seats }}</td>
                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        </div>





</section>

<!-- Section 6 -->
<section id="seats" class="nri-seats-section py-5">

    <div class="container">

        <div class="row">

            <div class="col-lg-12">

                <!-- Block 1 -->

                <div class="text-center mb-4">

                    <span class="nri-pill-title">
                        MEDIPEDIA SIMPLIFIES THE SELECTION PROCESS BY
                    </span>

                </div>

                <ul class="nri-seat-list">

                    @foreach($medipediaProcesses as $item)

                    <li>{{ $item->point }}</li>

                    @endforeach

                </ul>



                <!-- Block 2 -->

                <div class="text-center mt-5 mb-4">

                    <span class="nri-pill-title">
                        MEDIPEDIA ENSURES THE HIGHEST CONVERSION RATIO UNDER NRI QUOTA
                    </span>

                </div>

                <ul class="nri-seat-list">

                    @foreach($nriConversions as $item)

                    <li>{{ $item->point }}</li>

                    @endforeach

                </ul>



                <!-- Block 3 -->

                <div class="text-center mt-5 mb-4">

                    <span class="nri-pill-title">
                        OUR COMPREHENSIVE SERVICES
                    </span>

                </div>

                @foreach($nriServices as $key => $service)

                <p>

                    <strong>{{ $key+1 }}. {{ $service->title }}:</strong>

                    {{ $service->description }}

                </p>

                @endforeach

            </div>

        </div>

    </div>

</section>


@endsection