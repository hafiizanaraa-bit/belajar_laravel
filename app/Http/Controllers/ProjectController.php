<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = [
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk mengelola data mahasiswa, jadwal kuliah, nilai, dan absensi menggunakan Laravel dan MySQL.',
                'image' => '/images/project1.jpg',
                'category' => 'Web Development'
            ],
            [
                'title' => 'Aplikasi Kasir Desktop',
                'description' => 'Aplikasi kasir menggunakan C# Windows Forms dengan fitur transaksi, laporan penjualan, dan database SQL Server.',
                'image' => '/images/project2.jpg',
                'category' => 'Desktop Application'
            ],
            [
                'title' => 'Website Portfolio Responsive',
                'description' => 'Website portfolio modern menggunakan HTML, CSS, Bootstrap, dan JavaScript dengan tampilan responsive.',
                'image' => '/images/project3.jpg',
                'category' => 'Frontend Development'
            ],
            [
                'title' => 'Machine Learning Prediksi Nilai',
                'description' => 'Project machine learning menggunakan Python dan Scikit-Learn untuk memprediksi hasil belajar mahasiswa.',
                'image' => '/images/project4.jpg',
                'category' => 'Artificial Intelligence'
            ],
            [
                'title' => 'Aplikasi To-Do List Android',
                'description' => 'Aplikasi Android sederhana untuk manajemen tugas harian menggunakan Kotlin dan Firebase.',
                'image' => '/images/project5.jpg',
                'category' => 'Mobile Development'
            ],
            [
                'title' => 'Simulasi Jaringan Komputer',
                'description' => 'Perancangan topologi jaringan LAN menggunakan Cisco Packet Tracer dengan konfigurasi router dan switch.',
                'image' => '/images/project6.jpg',
                'category' => 'Computer Networking'
            ]
        ];

        return view('projects', compact('projects'));
    }
}