<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = (object)[
            'name' => 'YourLname, Firstname',
            'title' => 'Full Stack Web Developer',
            'email' => 'your.email@example.com',
            'bio' => "I build clean, accessible web apps using Laravel & modern JS.",
            'avatar' => 'avatar.jpg', // put this file inside public/images
        ];

        $projects = [
            [
                'title' => 'TaskMaster',
                'description' => 'Task manager with Laravel and Livewire.',
                'repo_url' => 'https://github.com/yourusername/taskmaster',
            ],
            [
                'title' => 'GadgetGrove Store',
                'description' => 'E-commerce store built with Laravel + Tailwind.',
                'repo_url' => 'https://github.com/yourusername/gadgetgrove',
            ],
            [
                'title' => 'Static Blog',
                'description' => 'Blog engine with Markdown + static export.',
                'repo_url' => 'https://github.com/yourusername/static-blog',
            ]
        ];

        return view('portfolio.index', compact('profile','projects'));
    }
}
