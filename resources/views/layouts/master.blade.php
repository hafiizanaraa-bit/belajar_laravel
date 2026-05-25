<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('judul', 'Portofolio') - Zahra Arin</title>
    
    <!-- Fonts & CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        
        /* Warna Maroon Aesthetic */
        :root {
            --maroon-dark: #5C1A1A;
            --maroon: #800000;
            --maroon-medium: #A52A2A;
            --maroon-light: #CD5C5C;
            --maroon-soft: #FDF5F5;
            --maroon-gold: #B8860B;
        }
        
        body {
            background: linear-gradient(135deg, #FFF9F9 0%, #FDF5F5 50%, #FFF5F5 100%);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #F0E0E0;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--maroon);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--maroon-dark);
        }
        
        /* Navbar Active */
        .nav-active {
            color: var(--maroon) !important;
            border-bottom: 2px solid var(--maroon);
        }
        
        /* Smooth Transition */
        .transition-slow {
            transition: all 0.4s ease;
        }
        
        /* Gradient Maroon */
        .gradient-maroon {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-medium) 50%, var(--maroon-dark) 100%);
        }
        
        .gradient-maroon-hover:hover {
            background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 50%, var(--maroon-medium) 100%);
        }
        
        .gradient-maroon-light {
            background: linear-gradient(135deg, rgba(128,0,0,0.05) 0%, rgba(165,42,42,0.05) 100%);
        }
        
        .text-gradient-maroon {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-medium) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Card Hover Effect */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px -10px rgba(128, 0, 0, 0.2);
        }
        
        /* Skill Circle */
        .skill-circle {
            width: 100px;
            height: 100px;
        }
        
        /* Button Style */
        .btn-maroon {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-medium) 100%);
            transition: all 0.3s ease;
        }
        
        .btn-maroon:hover {
            background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(128, 0, 0, 0.3);
        }
        
        /* Profile Image */
        .profile-img {
            width: 280px;
            height: 280px;
            object-fit: cover;
            border-radius: 30px;
            border: 4px solid var(--maroon);
            box-shadow: 0 25px 40px rgba(128, 0, 0, 0.2);
            transition: all 0.4s ease;
        }
        
        .profile-img:hover {
            transform: scale(1.02);
            border-color: var(--maroon-gold);
        }
        
        /* Background Blob */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.15;
            z-index: 0;
        }
        
        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>
</head>
<body class="overflow-x-hidden">
    
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-2xl font-bold font-serif text-gradient-maroon">
                    Zahra<span class="text-maroon">.</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="nav-link text-gray-700 hover:text-maroon font-medium transition-all duration-300 {{ request()->routeIs('home') ? 'nav-active' : '' }}">
                        <i class="fas fa-home mr-1"></i> Beranda
                    </a>
                    <a href="{{ route('tentang') }}" class="nav-link text-gray-700 hover:text-maroon font-medium transition-all duration-300 {{ request()->routeIs('tentang') ? 'nav-active' : '' }}">
                        <i class="fas fa-user mr-1"></i> Tentang
                    </a>
                    <a href="{{ route('pendidikan') }}" class="nav-link text-gray-700 hover:text-maroon font-medium transition-all duration-300 {{ request()->routeIs('pendidikan') ? 'nav-active' : '' }}">
                        <i class="fas fa-graduation-cap mr-1"></i> Pendidikan
                    </a>
                    <a href="{{ route('proyek') }}" class="nav-link text-gray-700 hover:text-maroon font-medium transition-all duration-300 {{ request()->routeIs('proyek') ? 'nav-active' : '' }}">
                        <i class="fas fa-code mr-1"></i> Proyek
                    </a>
                </div>
                
                <!-- Contact Button -->
                <div class="hidden md:block">
                    <a href="#kontak" class="btn-maroon text-white px-5 py-2 rounded-full text-sm font-semibold shadow-md">
                        Hubungi Saya
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="menu-toggle" class="text-gray-700 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-maroon/10">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-maroon font-medium">Beranda</a>
                <a href="{{ route('tentang') }}" class="block py-2 text-gray-700 hover:text-maroon font-medium">Tentang</a>
                <a href="{{ route('pendidikan') }}" class="block py-2 text-gray-700 hover:text-maroon font-medium">Pendidikan</a>
                <a href="{{ route('proyek') }}" class="block py-2 text-gray-700 hover:text-maroon font-medium">Proyek</a>
                <a href="#" class="block py-2 text-maroon font-semibold">Hubungi Saya</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('konten')
    </main>

    <!-- Footer -->
    <footer class="gradient-maroon text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8 text-center md:text-left">
                <div>
                    <h3 class="text-2xl font-serif font-bold mb-3">Zahra Arin</h3>
                    <p class="text-rose-200">Sarjana Teknik & Full Stack Developer</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-rose-200">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('tentang') }}" class="hover:text-white transition">Tentang</a></li>
                        <li><a href="{{ route('pendidikan') }}" class="hover:text-white transition">Pendidikan</a></li>
                        <li><a href="{{ route('proyek') }}" class="hover:text-white transition">Proyek</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Ikuti Saya</h4>
                    <div class="flex justify-center md:justify-start space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-maroon transition-all">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-maroon transition-all">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white hover:text-maroon transition-all">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/20 mt-8 pt-8 text-center text-rose-200 text-sm">
                <p>&copy; 2024 Zahra Arin. All rights reserved. | Dibuat dengan <i class="fas fa-heart text-rose-300"></i> di Bandung</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
        
        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-lg', 'bg-white/95');
            } else {
                nav.classList.remove('shadow-lg', 'bg-white/95');
                nav.classList.add('bg-white/80');
            }
        });
    </script>
</body>
</html>