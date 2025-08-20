@extends('layouts.layout')

@section('title', 'About Me')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="text-center mb-5">About Me</h1>
            
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <img src="{{ asset($profileData['image']) }}" 
                         alt="{{ $profileData['name'] }}" 
                         class="rounded-circle img-fluid mb-3 shadow"
                         style="width: 200px; height: 200px; object-fit: cover;">
                </div>
                <div class="col-md-8">
                    <h3>{{ $profileData['title'] }}</h3>
                    <p class="lead">{{ $profileData['bio'] }}</p>
                    <p>I'm a dedicated full stack developer with expertise in modern web technologies. I love turning complex problems into simple, beautiful, and intuitive solutions. When I'm not coding, you can find me exploring new technologies, contributing to open source projects, or enjoying a good cup of coffee.</p>
                    
                    <h5 class="mt-4">Skills & Technologies</h5>
                    <div class="mb-3">
                        @foreach($skills as $skill)
                            <span class="tech-badge">{{ $skill }}</span>
                        @endforeach
                    </div>
                    
                    <a href="{{ route('contact') }}" class="btn btn-primary">Let's Work Together</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection