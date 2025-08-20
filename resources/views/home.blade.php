@extends('layouts.layout')

@section('title', 'Home')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), 
                    url('{{ asset("images/hero-bg.jpg") }}') center/cover;
        color: white;
        padding: 120px 0;
        position: relative;
    }
    
    .stats-section {
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
        padding: 60px 0;
    }
    
    .stat-card {
        text-align: center;
        padding: 30px;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: bold;
        color: #667eea;
    }
    
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #667eea;
        transform: translateX(-50%);
    }
    
    .timeline-item {
        margin-bottom: 50px;
        position: relative;
    }
    
    .timeline-content {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        position: relative;
        width: 45%;
    }
    
    .timeline-item:nth-child(odd) .timeline-content {
        margin-left: auto;
    }
    
    .timeline-item:nth-child(even) .timeline-content {
        margin-right: auto;
    }
    
    .testimonial-section {
        background: #f8f9fa;
        padding: 60px 0;
    }
    
    .testimonial-card {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .cta-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0;
    }
    
    .tech-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }
    
    .tech-card:hover .tech-icon {
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-3 mb-4 animate__animated animate__fadeInDown">Welcome to My Portfolio</h1>
        <p class="lead mb-4 fs-4">Full Stack Developer | Laravel Enthusiast | Problem Solver</p>
        <p class="mb-5">Crafting digital experiences that make a difference, one line of code at a time.</p>
        <a href="{{ route('projects') }}" class="btn btn-light btn-lg me-3 mb-3">
            <i class="fas fa-laptop-code me-2"></i>View My Work
        </a>
        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg mb-3">
            <i class="fas fa-envelope me-2"></i>Get In Touch
        </a>
        <div class="mt-5">
            <a href="#about-preview" class="text-white">
                <i class="fas fa-chevron-down fa-2x"></i>
            </a>
        </div>
    </div>
</div>

<!-- About Preview Section -->
<div id="about-preview" class="container my-5 py-5">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4">
            <h2 class="display-5 mb-4">Hi, I'm <span class="text-primary">Sazid Saleem</span></h2>
            <p class="lead">A passionate full-stack developer with 3+ years of experience creating innovative web solutions.</p>
            <p>I specialize in Laravel, Vue.js, and modern web technologies. My goal is to bridge the gap between technical complexity and user-friendly design, creating applications that are both powerful and intuitive.</p>
            <div class="row mt-4">
                <div class="col-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <span>Clean Code Advocate</span>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <span>Performance Focused</span>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <span>Team Collaborator</span>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <span>Problem Solver</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('about') }}" class="btn btn-primary btn-lg mt-3">
                <i class="fas fa-user me-2"></i>Learn More About Me
            </a>
        </div>
        <div class="col-lg-6 text-center">
            <img src="{{ asset('images/profile/avatar.jpg') }}" 
                 alt="Sazid Saleem" 
                 class="img-fluid rounded-circle shadow-lg"
                 style="width: 350px; height: 350px; object-fit: cover;">
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number">50+</div>
                    <h5>Projects Completed</h5>
                    <p class="text-muted">Successfully delivered projects across various industries</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number">3+</div>
                    <h5>Years Experience</h5>
                    <p class="text-muted">Professional development experience</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number">25+</div>
                    <h5>Happy Clients</h5>
                    <p class="text-muted">Satisfied clients worldwide</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number">100%</div>
                    <h5>Success Rate</h5>
                    <p class="text-muted">On-time project delivery</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="display-5 mb-3">What I Do</h2>
        <p class="lead">Comprehensive web development services tailored to your needs</p>
    </div>
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card h-100 card-hover tech-card">
                <div class="card-body text-center">
                    <i class="fas fa-code tech-icon text-primary"></i>
                    <h5 class="card-title">Full Stack Development</h5>
                    <p class="card-text">End-to-end web application development using modern frameworks like Laravel, Vue.js, and React. From concept to deployment.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="fas fa-check text-success me-2"></i>Backend API Development</li>
                        <li><i class="fas fa-check text-success me-2"></i>Frontend User Interfaces</li>
                        <li><i class="fas fa-check text-success me-2"></i>Database Design</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card h-100 card-hover tech-card">
                <div class="card-body text-center">
                    <i class="fas fa-mobile-alt tech-icon text-success"></i>
                    <h5 class="card-title">Responsive Web Design</h5>
                    <p class="card-text">Creating beautiful, responsive websites that work flawlessly across all devices and browsers.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="fas fa-check text-success me-2"></i>Mobile-First Design</li>
                        <li><i class="fas fa-check text-success me-2"></i>Cross-Browser Compatibility</li>
                        <li><i class="fas fa-check text-success me-2"></i>Performance Optimization</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card h-100 card-hover tech-card">
                <div class="card-body text-center">
                    <i class="fas fa-database tech-icon text-info"></i>
                    <h5 class="card-title">Database Solutions</h5>
                    <p class="card-text">Designing and optimizing database structures for maximum performance and scalability.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="fas fa-check text-success me-2"></i>Database Architecture</li>
                        <li><i class="fas fa-check text-success me-2"></i>Query Optimization</li>
                        <li><i class="fas fa-check text-success me-2"></i>Data Migration</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Technologies Section -->
<div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 mb-3">Technologies I Work With</h2>
            <p class="lead">Staying up-to-date with the latest tools and technologies</p>
        </div>
        <div class="row text-center">
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <i class="fab fa-laravel fa-3x text-danger mb-3"></i>
                <h6>Laravel</h6>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <i class="fab fa-vue fa-3x text-success mb-3"></i>
                <h6>Vue.js</h6>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <i class="fab fa-js-square fa-3x text-warning mb-3"></i>
                <h6>JavaScript</h6>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <i class="fab fa-php fa-3x text-primary mb-3"></i>
                <h6>PHP</h6>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <i class="fas fa-database fa-3x text-secondary mb-3"></i>
                <h6>MySQL</h6>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <i class="fab fa-git-alt fa-3x text-danger mb-3"></i>
                <h6>Git</h6>
            </div>
        </div>
    </div>
</div>

<!-- Featured Projects Section -->
<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="display-5 mb-3">Featured Projects</h2>
        <p class="lead">A showcase of my recent work</p>
    </div>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-hover">
                <img src="{{ asset('images/projects/project1.jpg') }}" 
                     class="card-img-top" 
                     alt="E-commerce Platform"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="card-title">E-commerce Platform</h6>
                    <p class="card-text">Full-featured online store with payment integration.</p>
                    <div class="d-flex justify-content-between">
                        <span class="badge bg-primary">Laravel</span>
                        <span class="badge bg-success">Vue.js</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-hover">
                <img src="{{ asset('images/projects/project2.jpg') }}" 
                     class="card-img-top" 
                     alt="Task Management"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="card-title">Task Management App</h6>
                    <p class="card-text">Collaborative project management tool.</p>
                    <div class="d-flex justify-content-between">
                        <span class="badge bg-primary">Laravel</span>
                        <span class="badge bg-info">WebSocket</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-hover">
                <img src="{{ asset('images/projects/project3.jpg') }}" 
                     class="card-img-top" 
                     alt="CMS System"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="card-title">Content Management System</h6>
                    <p class="card-text">Custom CMS with advanced features.</p>
                    <div class="d-flex justify-content-between">
                        <span class="badge bg-primary">Laravel</span>
                        <span class="badge bg-warning">MySQL</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('projects') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-eye me-2"></i>View All Projects
        </a>
    </div>
</div>

<!-- Experience Timeline -->
<div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 mb-3">My Journey</h2>
            <p class="lead">Professional experience and milestones</p>
        </div>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-content">
                    <h5>Senior Full Stack Developer</h5>
                    <p class="text-muted">2023 - Present</p>
                    <p>Leading development of enterprise web applications using Laravel and Vue.js. Mentoring junior developers and implementing best practices.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <h5>Full Stack Developer</h5>
                    <p class="text-muted">2022 - 2023</p>
                    <p>Developed and maintained multiple client projects. Specialized in API development and database optimization.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <h5>Junior Developer</h5>
                    <p class="text-muted">2021 - 2022</p>
                    <p>Started my professional journey, focusing on PHP and Laravel development. Built foundation in web development principles.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="testimonial-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 mb-3">What Clients Say</h2>
            <p class="lead">Testimonials from satisfied clients</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="mb-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <p class="mb-3">"Exceptional work! Delivered exactly what we needed on time and within budget. Highly recommended for any Laravel project."</p>
                    <div class="d-flex align-items-center">
                    
                        <div>
                            <h6 class="mb-0">John Smith</h6>
                            <small class="text-muted">CEO, Tech Company</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="mb-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <p class="mb-3">"Professional, reliable, and skilled. The website exceeded our expectations and has significantly improved our business."</p>
                    <div class="d-flex align-items-center">
                        
                        <div>
                            <h6 class="mb-0">Sarah Johnson</h6>
                            <small class="text-muted">Marketing Director</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="mb-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <p class="mb-3">"Outstanding developer with great communication skills. Will definitely work with him again on future projects."</p>
                    <div class="d-flex align-items-center">
                        
                        <div>
                            <h6 class="mb-0">Mike Davis</h6>
                            <small class="text-muted">Startup Founder</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Blog Posts -->
<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="display-5 mb-3">Latest From My Blog</h2>
        <p class="lead">Insights, tutorials, and thoughts on web development</p>
    </div>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-hover">
                <img src="{{ asset('images/blog/post1.jpg') }}" 
                     class="card-img-top" 
                     alt="Blog Post"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="card-title">Getting Started with Laravel 10</h6>
                    <p class="card-text">A comprehensive guide to Laravel 10's new features...</p>
                    <small class="text-muted">January 15, 2024</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-hover">
                <img src="{{ asset('images/blog/post2.jpg') }}" 
                     class="card-img-top" 
                     alt="Blog Post"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="card-title">API Development Best Practices</h6>
                    <p class="card-text">Essential guidelines for creating robust APIs...</p>
                    <small class="text-muted">January 10, 2024</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-hover">
                <img src="{{ asset('images/blog/post3.jpg') }}" 
                     class="card-img-top" 
                     alt="Blog Post"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="card-title">Database Optimization Tips</h6>
                    <p class="card-text">Improve your database performance with these tips...</p>
                    <small class="text-muted">January 5, 2024</small>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('blog') }}" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-blog me-2"></i>Read All Posts
        </a>
    </div>
</div>

<!-- Call to Action Section -->
<div class="cta-section text-center">
    <div class="container">
        <h2 class="display-5 mb-4">Ready to Start Your Project?</h2>
        <p class="lead mb-5">Let's work together to bring your ideas to life with modern web technologies.</p>
        <div class="row justify-content-center mb-5">
            <div class="col-md-4 mb-3">
                <i class="fas fa-comments fa-3x mb-3"></i>
                <h5>Free Consultation</h5>
                <p>Discuss your project requirements</p>
            </div>
            <div class="col-md-4 mb-3">
                <i class="fas fa-rocket fa-3x mb-3"></i>
                <h5>Quick Turnaround</h5>
                <p>Fast and efficient development</p>
            </div>
            <div class="col-md-4 mb-3">
                <i class="fas fa-handshake fa-3x mb-3"></i>
                <h5>Long-term Support</h5>
                <p>Ongoing maintenance and updates</p>
            </div>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg me-3 mb-3">
            <i class="fas fa-envelope me-2"></i>Get Started Today
        </a>
        <a href="{{ route('projects') }}" class="btn btn-outline-light btn-lg mb-3">
            <i class="fas fa-eye me-2"></i>View My Work
        </a>
    </div>
</div>
@endsection