@extends('frontend.layouts.master')
@section('content')
    <!--===== breadcrumb AREA STARTS =======-->
    <div class="about-header-area"
        style="background-image: url('{{ asset('frontend/img/bg/inner-header.png') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;">
        <img src="assets/img/elements/elements1.png" alt="" class="elements1 aniamtion-key-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="about-inner-header heading9 text-center">
                        <h1>Our Services</h1>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i>
                            <span>{{ $serviceDetails->title }}</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== breadcrumb AREA ENDS =======-->
    <!--===== services AREA STARTS =======-->
    <div class="blog-auhtor-section-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="blog-sidebar-area">

                        <div class="categories-area">
                            <h3><i class="fa-solid fa-gear"></i> Our Services</h3>
                            <ul>
                                @foreach ($services as $service)
                                    <li>
                                        <a href="{{ route('service.details', $service->id) }}"
                                            class="{{ $service->id == $serviceDetails->id ? 'active' : '' }}">
                                            {{ $service->title }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>


                        <!---------enquiry-----form-----wrap-------start--------->
                        <div class="contact1-section-area p-0 mt-4 side-enq-frm">
                            <div class="contact-boxarea mx-0">
                                <h3>For Services</h3>
                                @if (session('success'))
                                    <div class="alert alert-success mb-3">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form action="{{ route('service.enquiry.store') }}" id='OurServicesEnquiry' method="POST">
                                    @csrf
                                    <input type="hidden" name="OurServicesEnquiry" value="OurServicesEnquiry" />
                                    <input type="hidden" name="enquiryType" value="For Services" />
                                    <input type="hidden" name="token"
                                        value="50f0316160f8277985e1e231c01f40296577a4b608fae34b2c9b7fc82fede466" />
                                    <div class="row">
                                        <div class="col-sm-6 col-lg-12">
                                            <div class="inpt-bx">

                                                <label>Name</label>
                                                <div class="input-area">
                                                    {{-- <span class="inpt-icn"><i class="fa-regular fa-user"></i></span> --}}
                                                    <input type="text" name="name" placeholder="Name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-lg-12">
                                            <div class="inpt-bx">

                                                <label>Email</label>
                                                <div class="input-area">
                                                    {{-- <span class="inpt-icn"><i class="fa-regular fa-envelope"></i></span> --}}
                                                    <input type="email" name="email" placeholder="Email" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-lg-12 mobile_div">
                                            <div class="inpt-bx">
                                                <label>Phone</label>
                                                <div class="input-area">
                                                    {{-- <span class="inpt-icn"><i class="fa-regular fa-phone"></i></span> --}}
                                                    <input type="text" name="phone" placeholder="Phone"
                                                        class="mobile" />
                                                </div>
                                                <input type="hidden" name="mob_country_code" class="form-control"
                                                    value="+91">
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-lg-12">
                                            <div class="inpt-bx">

                                                <label>Nationality</label>
                                                <div class="input-area">
                                                    {{-- <span class="inpt-icn"><i class="fa-regular fa-flag"></i></span> --}}
                                                    <input type="text" name="nationality" placeholder="Nationality" />
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-sm-6 col-lg-12">
                                            <div class="inpt-bx">
                                                <label>Our Services</label>
                                                <div class="input-area">
                                                    {{-- <span class="inpt-icn"><i class="fa-regular fa-gear"></i></span> --}}
                                                    <select name="service_id" class="form-select" required>
                                                        <option value="">Select Services</option>
                                                        @foreach ($services as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ $item->id == $service->id ? 'selected' : '' }}>
                                                                {{ $item->title }}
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
                                                    <textarea type="text" name="message" placeholder="Message"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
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
                    <div class="blog-auhtor-sidebar-area heading2">
                        <div class="img1">
                            <img src="{{ asset('storage/' . $serviceDetails->image) }}"
                                alt="{{ $serviceDetails->title }}">
                        </div>

                        <div class="stdy-content">
                            <h1>{{ $serviceDetails->title }}</h1>

                            {!! $serviceDetails->description !!}

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
