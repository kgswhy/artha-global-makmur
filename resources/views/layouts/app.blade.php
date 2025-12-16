<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Artha Global Manpower - Professional, Transparent, and Trustworthy Indonesian Migrant Worker Placement Company. Officially licensed P3MI company providing placement services to Malaysia, Singapore, Hong Kong, and Taiwan.">
    <meta name="keywords" content="Artha Global Manpower, P3MI, Indonesian Migrant Workers, Manpower Placement, Recruitment, Malaysia, Singapore, Hong Kong, Taiwan, Worker Placement Company">
    <meta name="author" content="Artha Global Manpower">
    <meta name="robots" content="index, follow">
    <meta name="language" content="Indonesian">
    <meta name="revisit-after" content="7 days">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Artha Global Manpower - Professional Indonesian Migrant Worker Placement Company">
    <meta property="og:description" content="Professional, Transparent, and Trustworthy Indonesian Migrant Worker Placement Company. Officially licensed P3MI company.">
    <meta property="og:image" content="{{ asset('images/favicon_io/android-chrome-512x512.png') }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Artha Global Manpower">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Artha Global Manpower - Professional Indonesian Migrant Worker Placement Company">
    <meta name="twitter:description" content="Professional, Transparent, and Trustworthy Indonesian Migrant Worker Placement Company">
    <meta name="twitter:image" content="{{ asset('images/favicon_io/android-chrome-512x512.png') }}">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url('/') }}">

    <title>Artha Global Manpower - Professional Indonesian Migrant Worker Placement Company | P3MI</title>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon_io/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon_io/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon_io/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('images/favicon_io/site.webmanifest') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon_io/favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Only keep essential inline styles - all animations and utilities are in app.css */
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        html {
            scroll-behavior: auto; /* Let JS handle smooth scroll for better control */
        }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">
    <!-- Navigation -->
    <!-- Glassmorphic Navigation -->
    <nav id="main-nav" class="glass-nav sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-18">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-2 md:space-x-3 group">
                    <img src="{{ asset('images/favicon_io/android-chrome-192x192.png') }}"
                         alt="Artha Global Manpower Logo"
                         class="h-10 w-10 md:h-11 md:w-11 object-contain transition-transform duration-300 group-hover:scale-105">
                    <div class="text-white font-bold tracking-wide uppercase">
                        <div class="text-base sm:text-lg md:text-xl leading-tight">ARTHA</div>
                        <div class="text-xs sm:text-sm font-light hidden sm:block text-gray-200">GLOBAL MANPOWER</div>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <ul class="hidden md:flex space-x-1 items-center">
                    <li>
                        <a href="#about" class="nav-link text-white text-sm font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="#mission" class="nav-link text-white text-sm font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">
                            Mission
                        </a>
                    </li>
                    <li>
                        <a href="#philosophy" class="nav-link text-white text-sm font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">
                            Philosophy
                        </a>
                    </li>
                    <li>
                        <a href="#organization" class="nav-link text-white text-sm font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">
                            Team
                        </a>
                    </li>
                    <li>
                        <a href="#process" class="nav-link text-white text-sm font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">
                            Process
                        </a>
                    </li>
                    <li class="ml-2">
                        <a href="#contact" class="bg-[#FFBD49] text-[#113B76] px-5 py-2 rounded-full text-sm font-semibold hover:bg-[#ffc966] transition-all duration-200 shadow-lg">
                            Contact
                        </a>
                    </li>
                </ul>

                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-white focus:outline-none p-2 rounded-lg hover:bg-white/10 transition-all">
                    <svg id="menu-icon" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="close-icon" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Glass Menu -->
        <div id="mobile-menu" class="hidden md:hidden mobile-glass-menu">
            <div class="px-4 pt-3 pb-5 space-y-2 animate-[fadeIn_0.3s_ease-out]">
                <a href="#about" class="mobile-nav-link block text-white text-sm font-medium py-2.5 px-4 rounded-lg hover:bg-white/10 transition-all duration-200">
                    About
                </a>
                <a href="#mission" class="mobile-nav-link block text-white text-sm font-medium py-2.5 px-4 rounded-lg hover:bg-white/10 transition-all duration-200">
                    Mission & Vision
                </a>
                <a href="#philosophy" class="mobile-nav-link block text-white text-sm font-medium py-2.5 px-4 rounded-lg hover:bg-white/10 transition-all duration-200">
                    Philosophy
                </a>
                <a href="#organization" class="mobile-nav-link block text-white text-sm font-medium py-2.5 px-4 rounded-lg hover:bg-white/10 transition-all duration-200">
                    Team
                </a>
                <a href="#process" class="mobile-nav-link block text-white text-sm font-medium py-2.5 px-4 rounded-lg hover:bg-white/10 transition-all duration-200">
                    Process
                </a>
                <a href="#contact" class="block bg-[#FFBD49] text-[#113B76] text-sm font-semibold py-2.5 px-4 rounded-lg text-center mt-3 hover:bg-[#ffc966] transition-all duration-200">
                    Contact Us
                </a>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Clean Footer -->
    <footer class="bg-gradient-to-b from-[#0a2a4f] to-[#113B76] text-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-12">
            <!-- Main Footer Content -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 mb-8">
                <!-- Company Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('images/favicon_io/android-chrome-192x192.png') }}"
                             alt="Artha Global Manpower Logo"
                             class="h-12 w-12 md:h-14 md:w-14 object-contain">
                        <h3 class="text-2xl md:text-3xl font-display font-bold tracking-wide uppercase">ARTHA GLOBAL<br>MANPOWER</h3>
                    </div>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed max-w-md">
                        Professional, Transparent, and Trustworthy Indonesian Migrant Worker Placement Company. Officially licensed P3MI company.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="tel:+622127566130" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg transition-all duration-200 border border-white/20 hover:border-[#FFBD49]/50">
                            <svg class="w-5 h-5 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="text-sm font-medium">Call Us</span>
                        </a>
                        <a href="mailto:arthaglobal188@gmail.com" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg transition-all duration-200 border border-white/20 hover:border-[#FFBD49]/50">
                            <svg class="w-5 h-5 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-sm font-medium">Email Us</span>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="space-y-4">
                    <h4 class="text-lg font-bold text-[#FFBD49] mb-4">Quick Links</h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="#about" class="text-gray-300 hover:text-[#FFBD49] transition-colors duration-200 text-sm flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-[#FFBD49] rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                About Us
                            </a>
                        </li>
                        <li>
                            <a href="#mission" class="text-gray-300 hover:text-[#FFBD49] transition-colors duration-200 text-sm flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-[#FFBD49] rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Mission & Vision
                            </a>
                        </li>
                        <li>
                            <a href="#process" class="text-gray-300 hover:text-[#FFBD49] transition-colors duration-200 text-sm flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-[#FFBD49] rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Our Process
                            </a>
                        </li>
                        <li>
                            <a href="#certification" class="text-gray-300 hover:text-[#FFBD49] transition-colors duration-200 text-sm flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-[#FFBD49] rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Certifications
                            </a>
                        </li>
                        <li>
                            <a href="#contact" class="text-gray-300 hover:text-[#FFBD49] transition-colors duration-200 text-sm flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-[#FFBD49] rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="space-y-4">
                    <h4 class="text-lg font-bold text-[#FFBD49] mb-4">Contact Info</h4>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-[#FFBD49]/20 rounded-lg flex items-center justify-center shrink-0 mt-1">
                                <svg class="w-5 h-5 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs mb-1">Phone</p>
                                <a href="tel:+622127566130" class="text-white font-semibold hover:text-[#FFBD49] transition-colors text-sm md:text-base">+62 21 2756-6130</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-[#FFBD49]/20 rounded-lg flex items-center justify-center shrink-0 mt-1">
                                <svg class="w-5 h-5 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs mb-1">Email</p>
                                <a href="mailto:arthaglobal188@gmail.com" class="text-white font-semibold hover:text-[#FFBD49] transition-colors text-sm md:text-base break-all">arthaglobal188@gmail.com</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white/20 pt-6 md:pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-gray-300 text-xs sm:text-sm text-center md:text-left">
                        © 2025 <span class="text-[#FFBD49] font-semibold">Artha Global Manpower</span>. All rights reserved.
                    </p>
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <span>Licensed P3MI Company</span>
                        <span class="w-1 h-1 bg-[#FFBD49] rounded-full"></span>
                        <span>ISO 9001:2015 Certified</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Top Button -->
        <button id="back-to-top" class="fixed bottom-8 right-8 w-12 h-12 bg-[#FFBD49] text-[#113B76] rounded-full shadow-2xl hover:bg-[#ffc966] transition-all duration-300 transform hover:scale-110 opacity-0 pointer-events-none z-50 flex items-center justify-center group">
            <svg class="w-6 h-6 transform group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
            </svg>
        </button>
    </footer>
</body>
</html>
