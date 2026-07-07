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
                    <h1>Facilities</h1>
                    <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Facilities</span></a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Facilities Section --}}
<div class="mission-vision-sctn">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>High-Speed</span> WiFi Campus</h4>
                    <p>Our campus is equipped with secure high-speed WiFi connectivity, enabling students to stay connected and access digital learning resources anytime.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Modern</span> Infrastructure</h4>
                    <p>The college offers a modern academic environment with well-designed classrooms, advanced equipment, and a student-friendly campus infrastructure.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Advanced</span> Laboratories</h4>
                    <p>Fully equipped laboratories provide hands-on practical training, helping students gain real-world experience and strengthen technical skills.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Spacious</span> Auditorium</h4>
                    <p>Our large auditorium hosts seminars, workshops, cultural programs, and academic events to encourage student participation and creativity.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Student</span> Cafeteria</h4>
                    <p>A clean and hygienic cafeteria provides fresh and nutritious food options, creating a comfortable space for students to relax and socialize.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Computer</span> Laboratory</h4>
                    <p>Our modern computer labs are equipped with the latest systems and software to support practical learning and digital skill development.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Safe</span> Transport Facility</h4>
                    <p>Reliable transport services ensure safe and convenient travel for students and staff from various parts of the city.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Communication</span> Lab</h4>
                    <p>Our communication lab helps students improve language, presentation, and interpersonal skills essential for academic and professional success.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="mission-vision-bx facility-card">
                    <h4><span>Digital</span> Library</h4>
                    <p>The college library offers a vast collection of books, journals, and digital resources providing a quiet and focused learning environment.</p>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection