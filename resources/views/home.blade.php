@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="container text-center">
            <div class="profile-wrapper" data-aos="fade-up">
                <div class="profile-image">
                    <img src="{{ asset('images/profile.jpg') }}" alt="Profile" class="img-fluid">
                </div>
            </div>
            <h1 class="hero-title" data-aos="fade-up" data-aos-delay="100">
                Portfolio
                <span class="signature">Your Creator</span>
            </h1>
            <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">Graphic & Web Designer</p>
            <div class="hero-buttons" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('projects') }}" class="btn btn-primary">View Work</a>
                <a href="{{ route('about') }}" class="btn btn-outline">About Me</a>
            </div>
        </div>
    </div>
    <div class="hero-wave">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#ffffff" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</section>
@endsection