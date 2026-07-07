@extends('frontend.layouts.master')
@section('content')

    <!--=====Mobile header end=======-->
    <!--===== breadcrumb AREA STARTS =======-->
    <div class="about-header-area"
        style="background-image: url('{{ asset('frontend/img/bg/inner-header.png') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;">
        <img src="{{ asset('frontend/img/elements/elements1.png') }}" alt="" class="elements1 aniamtion-key-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto pt-4">
                    <div class="about-inner-header heading9 text-center">
                        <h1>Blog Details</h1>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Blog Details</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== breadcrumb AREA ENDS =======-->
    <div class="blog-auhtor-section-area sp1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 order-lg-1 order-2">
                    <div class="blog-auhtor-sidebar-area heading2">
                        <div class="tags-area">
                            <div class="img1">
                                <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}">
                            </div>

                            <ul class="blog-bdge-bx">
                                <li>
                                    <a href="javascript:void(0);">
                                        <i class="fa-regular fa-user"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <i class="fa-regular fa-calendar-days"></i>
                                        {{ \Carbon\Carbon::parse($blog->created_at)->format('d F Y') }}
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="blog-content-wrp">
                            <h1>{{ $blog->title }}</h1>

                            {!! $blog->description !!}
                        </div>

                    </div>
                </div>
                <div class="col-lg-4 order-lg-2 order-1">
                    <div class="blog-sidebar-area">
                        <div class="search-area">
                            <h3>Search</h3>
                            <form>
                                <input type="text" placeholder="Search..." value="" name="keyword">
                                <button type="submit" name="Blog"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>
                        <div class="posts-area">
                            <h3>Recent Post</h3>

                            <div class="multi-blg-sidebr">
                                @foreach($recentBlogs as $recent)
                                <div class="post-auhtor-area">
                                    <div class="img1">
                                        <img src="{{ asset('storage/'.$recent->image) }}" alt="{{ $recent->title }}">
                                    </div>

                                    <div class="content">
                                        <a href="{{ route('blog.details', $recent->slug) }}" class="date">
                                            <i class="fa-regular fa-calendar-days"></i>
                                            {{ \Carbon\Carbon::parse($recent->created_at)->format('d M Y') }}
                                        </a>

                                        <a href="{{ route('blog.details', $recent->slug) }}" class="head">
                                            {{ Str::limit($recent->title, 60) }}
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="others-area">
                            <h3>If You Need Any Help Contact With Us</h3>
                            <div class="btn-area">
                                <a href="tel:+91-787878787" class="header-btn1">+91-787878787<span><i
                                            class="fa-solid fa-arrow-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection