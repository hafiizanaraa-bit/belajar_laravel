<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $skills = [
            [
                'name' => 'HTML & CSS',
                'icon' => '💻'
            ],
            [
                'name' => 'JavaScript',
                'icon' => '⚡'
            ],
            [
                'name' => 'Laravel',
                'icon' => '🔥'
            ],
            [
                'name' => 'PHP',
                'icon' => '🐘'
            ],
            [
                'name' => 'Python',
                'icon' => '🐍'
            ],
            [
                'name' => 'MySQL',
                'icon' => '🛢️'
            ],
            [
                'name' => 'C#',
                'icon' => '🖥️'
            ],
            [
                'name' => 'UI/UX Design',
                'icon' => '🎨'
            ],
            [
                'name' => 'Bootstrap',
                'icon' => '📱'
            ],
            [
                'name' => 'Git & GitHub',
                'icon' => '🔧'
            ]
        ];

        return view('about', compact('skills'));
    }
}