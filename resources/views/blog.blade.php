@extends('layouts.layout')

@section('title', 'Blog')

@section('content')
<div class="container my-5">
    <h1 class="text-center mb-5">Blog</h1>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            @foreach($posts as $post)
            <div class="card mb-4">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ asset($post['image']) }}" 
                             class="img-fluid rounded-start h-100" 
                             alt="{{ $post['title'] }}"
                             style="object-fit: cover; min-height: 200px;">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post['title'] }}</h5>
                            <p class="card-text text-muted">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ \Carbon\Carbon::parse($post['date'])->format('F j, Y') }}
                            </p>
                            <p class="card-text">{{ $post['excerpt'] }}</p>
                            <a href="#" class="btn btn-primary btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection