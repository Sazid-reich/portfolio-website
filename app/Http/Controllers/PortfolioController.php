<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        $skills = [
            'PHP/Laravel',
            'JavaScript/Vue.js',
            'MySQL/PostgreSQL',
            'HTML/CSS',
            'Git/GitHub',
            'RESTful APIs'
        ];
        
        // Add profile image
        $profileData = [
            'image' => 'images/profile/avatar.jpg',
            'name' => 'Your Name',
            'title' => 'Full Stack Developer',
            'bio' => 'Passionate about creating innovative web solutions that make a difference.'
        ];
        
        return view('about', compact('skills', 'profileData'));
    }

    public function projects()
    {
        $projects = [
            [
                'title' => 'E-commerce Platform',
                'description' => 'A full-featured e-commerce website built with Laravel and Vue.js',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Stripe API'],
                'github' => 'https://github.com/username/ecommerce-project',
                'demo' => 'https://demo-ecommerce.com',
                'image' => 'images/projects/project1.jpg' // Add image path
            ],
            [
                'title' => 'Task Management App',
                'description' => 'A collaborative task management application with real-time updates',
                'technologies' => ['Laravel', 'WebSockets', 'Redis', 'Bootstrap'],
                'github' => 'https://github.com/username/task-manager',
                'demo' => 'https://demo-tasks.com',
                'image' => 'images/projects/project2.jpg' // Add image path
            ],
            [
                'title' => 'Blog CMS',
                'description' => 'A content management system for blogging with admin panel',
                'technologies' => ['Laravel', 'TinyMCE', 'MySQL', 'Bootstrap'],
                'github' => 'https://github.com/username/blog-cms',
                'demo' => 'https://demo-blog.com',
                'image' => 'images/projects/project3.jpg' // Add image path
            ]
        ];

        return view('projects', compact('projects'));
    }

    public function blog()
    {
        $posts = [
            [
                'title' => 'Getting Started with Laravel 10',
                'excerpt' => 'Learn the fundamentals of Laravel 10 and build your first web application.',
                'date' => '2024-01-15',
                'slug' => 'getting-started-laravel-10',
                'image' => 'images/blog/post1.jpg' // Add image path
            ],
            [
                'title' => 'Best Practices for API Development',
                'excerpt' => 'Essential guidelines for creating robust and scalable REST APIs.',
                'date' => '2024-01-10',
                'slug' => 'api-development-best-practices',
                'image' => 'images/blog/post2.jpg' // Add image path
            ],
            [
                'title' => 'Database Optimization Tips',
                'excerpt' => 'Improve your database performance with these proven optimization techniques.',
                'date' => '2024-01-05',
                'slug' => 'database-optimization-tips',
                'image' => 'images/blog/post3.jpg' // Reuse image or add new one
            ]
        ];

        return view('blog', compact('posts'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function submitContact(Request $request)
    {
        return redirect()->route('contact')->with('success', 'Message sent successfully!');
    }
}