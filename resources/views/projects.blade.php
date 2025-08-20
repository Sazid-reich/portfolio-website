@extends('layouts.layout')

@section('title', 'Projects')

@section('content')
<div class="container my-5">
    <h1 class="text-center mb-5">My Projects</h1>
    
    <div class="row">
        @foreach($projects as $project)
        <div class="col-lg-4 mb-4">
            <div class="card h-100 card-hover">
                <!-- Project Image -->
                <img src="{{ asset($project['image']) }}" 
                     class="card-img-top" 
                     alt="{{ $project['title'] }}"
                     style="height: 200px; object-fit: cover;">
                
                <div class="card-body">
                    <h5 class="card-title">{{ $project['title'] }}</h5>
                    <p class="card-text">{{ $project['description'] }}</p>
                    
                    <h6>Technologies Used:</h6>
                    <div class="mb-3">
                        @foreach($project['technologies'] as $tech)
                            <span class="tech-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ $project['github'] }}" class="btn btn-outline-dark btn-sm me-2" target="_blank">
                        <i class="fab fa-github"></i> Code
                    </a>
                    <a href="{{ $project['demo'] }}" class="btn btn-primary btn-sm" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Demo
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection