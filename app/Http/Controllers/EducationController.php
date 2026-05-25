<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = [
            [
                'institution' => 'Universitas Muhammadiyah Cirebon',
                'year' => '2023 - Sekarang',
                'major' => 'Teknik Informatika',
                'description' => 'Mempelajari pemrograman, basis data, jaringan komputer, dan pengembangan web.'
            ],
            [
                'institution' => 'MA AL IRSYAD AL ISLAMIYYAH',
                'year' => '2020 - 2023',
                'major' => 'IPA',
                'description' => 'Mempelajari mata pelajaran sains seperti matematika, fisika, kimia, dan biologi.'
            ]
        ];

        return view('education', compact('educations'));
    }
}