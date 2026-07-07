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
                    <h1>Fee Structure Abroad</h1>
                    <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Fee structure in Abroad</span></a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Fee structure in Abroad Section --}}


<section class="fee-struct-abroad-banner-section">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT SIDE -->

            <div class="col-lg-6 col-md-6 fee-struct-abroad-left">

                <h1 class="fee-struct-abroad-title">
                    Fees Structure for <span>MBBS Abroad</span>
                </h1>

                <div class="fee-struct-abroad-pill">

                    <div class="fee-struct-abroad-pill-icon">
                        <i class="fa-regular fa-money-bill-1"></i>
                    </div>

                    <div class="fee-struct-abroad-pill-text">
                        Cost of MBBS Abroad: ₹ 3L – 8L Per Year (Abroad)
                    </div>

                    <a href="#" class="fee-struct-abroad-pill-link text-primary">
                        Read more
                    </a>

                </div>


                <div class="fee-struct-abroad-pill">

                    <div class="fee-struct-abroad-pill-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>

                    <div class="fee-struct-abroad-pill-text">
                        Top MBBS Universities in Russia, Kazakhstan & Armenia
                    </div>

                    <a href="#" class="fee-struct-abroad-pill-link text-primary">
                        Explore Universities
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
                    MBBS Abroad Fees Structure 2026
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

<section class="fee-struct-abroad-info-section">

    <div class="container">

        @if($mbbsFeeAbroad)

        <div class="fee-struct-abroad-info-box mb-5">

            <div class="fee-struct-abroad-badge">
                MBBS FEES ABROAD
            </div>

            <h3 class="fee-struct-abroad-heading">
                {{ $mbbsFeeAbroad->title }}
            </h3>

            <hr>

            {!! $mbbsFeeAbroad->description !!}

        </div>

        @endif


        <div class="fee-struct-abroad-state-badge">
            TOP MBBS UNIVERSITIES ABROAD WITHIN YOUR BUDGET!
        </div>


        <h3 class="fee-struct-abroad-table-title">
            Top MBBS Universities Abroad Fees Structure
        </h3>


        <div class="table-responsive">

            <table class="table fee-struct-abroad-table border">

                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>University</th>
                        <th>Average Fees / Year</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($topUniversities as $key => $item)

                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            {{ $item->university }}
                            @if($item->country)
                            , {{ $item->country }}
                            @endif
                        </td>
                        <td>₹ {{ $item->fees }}</td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</section>

<section>
    <div class="container">
        <h3 class="fee-struct-abroad-table-title">
            MBBS Abroad vs India Universities Fees Comparison
        </h3>

        <div class="table-responsive">

            <table class="table fee-struct-abroad-table border">

                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>University</th>
                        <th>Country</th>
                        <th>Fees Abroad / Year</th>
                        <th>Fees India / Year</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($feeComparisons as $key => $item)

                    <tr>
                        <td>{{ $key + 1 }}</td>

                        <td>{{ $item->university }}</td>

                        <td>{{ $item->country }}</td>

                        <td>₹ {{ $item->fees_abroad }}</td>

                        <td>₹ {{ $item->fees_india }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
    </div>
</section>

<section>
    <div class="container">
        <h3 class="fee-struct-abroad-table-title">
            Top MBBS Abroad Universities Fees Structure 2026
        </h3>

        <div class="table-responsive">

            <table class="table fee-struct-abroad-table border">

                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>University Name</th>
                        <th>Fees Tuition</th>
                        <th>Total Course Fees</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($currentFees as $key => $item)

                    <tr>

                        <td>{{ $key + 1 }}</td>

                        <td>
                            {{ $item->university }}
                            @if($item->country)
                            , {{ $item->country }}
                            @endif
                        </td>

                        <td>₹ {{ $item->fees_inr }}</td>

                        <td>$ {{ $item->fees_usd }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
    </div>
</section>

<section class="mb-5">
    <div class="container">
        <div class="row">
            <h3 class="fee-struct-abroad-table-title">
                Top MBBS Universities Abroad – Fees Structure & Admission Details
            </h3>

            <div class="table-responsive">

                <table class="table fee-struct-abroad-table border">

                    <thead>

                        <tr>
                            <th>Sr. No.</th>
                            <th>University Name</th>
                            <th>Country</th>
                            <th>Institute Type</th>
                            <th>Establishment</th>
                            <th>MBBS Seats</th>
                            <th>Admission Process</th>
                            <th>Tuition Fees</th>
                            <th>Expected NEET Score</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($admissionDetails as $key => $item)

                        <tr>

                            <td>{{ $key + 1 }}</td>

                            <td>{{ $item->university_name }}</td>

                            <td>{{ $item->country }}</td>

                            <td>{{ $item->institute_type }}</td>

                            <td>{{ $item->establishment }}</td>

                            <td>{{ $item->mbbs_seats }}</td>

                            <td>{{ $item->admission_process }}</td>

                            <td>{{ $item->tuition_fees }}</td>

                            <td>{{ $item->expected_neet_score }}</td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</section>



@endsection