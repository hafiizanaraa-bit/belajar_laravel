@extends('layouts.app')

@section('content')
<section class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-image">
                    <img src="{{ asset('images/about.jpg') }}" alt="About Me" class="img-fluid">
                    <div class="image-overlay"></div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="about-content">
                    <h2 class="section-title">About Me</h2>
                    <p class="about-text">
                        Mahasiswa S1 Teknik Informatika Semester 6 yang memiliki minat besar di bidang Front-end dan Back-end Development serta aktif mengembangkan kemampuan dalam pengembangan aplikasi web modern. Memahami dasar pengembangan web menggunakan HTML, CSS, JavaScript, PHP, dan framework Laravel, serta memiliki kemampuan dalam membangun tampilan antarmuka yang responsif dan logika sistem back-end berbasis database.
                    </p>
                    <p class="about-text">
                        Memiliki semangat belajar yang tinggi, mampu bekerja secara individu maupun tim, serta antusias untuk mengembangkan kemampuan teknis dan profesional melalui program magang maupun proyek pengembangan perangkat lunak.
                    </p>
                    
                    <div class="skills-section">
                        <h3 class="skills-title">My Skills</h3>
                        <div class="skills-grid">
                            @foreach($skills as $skill)
                            <div class="skill-item">
                                <span class="skill-icon">{{ $skill['icon'] }}</span>
                                <span class="skill-name">{{ $skill['name'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection