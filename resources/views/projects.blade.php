@extends('layouts.app')

@section('content')
<section class="projects-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">My Projects</h2>
            <p class="section-subtitle">A selection of my best work</p>
        </div>
        
        <div class="projects-grid">
            @foreach($projects as $index => $project)
            <div class="project-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="project-image">
                    <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}">
                    <div class="project-overlay">
                        <span class="project-category">{{ $project['category'] }}</span>
                        <div class="project-links">
                            <a href="#" class="btn-view">View Project</a>
                        </div>
                    </div>
                </div>
                <div class="project-info">
                    <h3 class="project-title">{{ $project['title'] }}</h3>
                    <p class="project-description">{{ $project['description'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection