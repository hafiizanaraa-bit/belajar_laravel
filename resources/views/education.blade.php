@extends('layouts.app')

@section('content')
<section class="education-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Education & Experience</h2>
            <p class="section-subtitle">My academic journey and professional development</p>
        </div>
        
        <div class="timeline">
            @foreach($educations as $index => $education)
            <div class="timeline-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="timeline-badge">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="timeline-card">
                    <div class="timeline-header">
                        <h3>{{ $education['institution'] }}</h3>
                        <span class="timeline-year">{{ $education['year'] }}</span>
                    </div>
                    <div class="timeline-body">
                        <h4>{{ $education['major'] }}</h4>
                        <p>{{ $education['description'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection