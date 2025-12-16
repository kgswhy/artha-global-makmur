@extends('layouts.app')

@section('content')
<!-- Structured Data - Organization Schema -->
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'Organization',
  'name' => 'Artha Global Manpower',
  'alternateName' => 'PT. Artha Global Manpower',
  'url' => url('/'),
  'logo' => asset('images/favicon_io/android-chrome-512x512.png'),
  'description' => 'Professional, Transparent, and Trustworthy Indonesian Migrant Worker Placement Company. Officially licensed P3MI company.',
  'address' => [
    '@type' => 'PostalAddress',
    'addressCountry' => 'ID'
  ],
  'contactPoint' => [
    '@type' => 'ContactPoint',
    'telephone' => '+62-21-2756-6130',
    'contactType' => 'Customer Service',
    'email' => 'arthaglobal188@gmail.com'
  ],
  'sameAs' => []
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
    <!-- Hero Section with Glassmorphism -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden glass-bg-light mb-8 md:mb-12">
        <!-- Subtle pattern overlay -->
        <div class="absolute inset-0 glass-bg-pattern"></div>

        <!-- Optional: One subtle blob for depth -->
        <div class="absolute top-20 right-20 w-96 h-96 bg-[#FFBD49] rounded-full filter blur-[150px] opacity-10"></div>

        <!-- Content Container -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-16 md:py-20">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-12 items-center">
                <!-- Left Side - Glass Content Card -->
                <div class="order-2 lg:order-1 animate-fade-in-up">
                    <div class="glass-card p-8 md:p-10 space-y-4 md:space-y-5">
                        <!-- Badge -->
                        <div class="inline-flex items-center gap-2 bg-[#113B76]/10 rounded-full px-4 py-2 w-fit">
                            <span class="w-2 h-2 bg-[#FFBD49] rounded-full"></span>
                            <span class="text-xs font-semibold text-[#113B76]">Company Profile 2025</span>
                        </div>

                        <!-- Main Heading -->
                        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-display font-bold leading-tight text-[#113B76]">
                            ARTHA<br>
                            <span class="text-[#FFBD49]">GLOBAL</span><br>
                            MANPOWER
                        </h1>

                        <!-- Subtitle -->
                        <p class="text-base sm:text-lg md:text-xl text-[#113B76] font-medium leading-relaxed">
                            Professional, Transparent, and Trustworthy Indonesian Migrant Worker Placement Company
                        </p>

                        <!-- Description -->
                        <p class="text-base md:text-lg text-gray-800 leading-relaxed">
                            Officially licensed P3MI company providing comprehensive placement services to Malaysia, Singapore, Hong Kong, Taiwan, and Japan.
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-3">
                            <a href="#about" class="bg-[#FFBD49] text-[#113B76] px-7 py-3 rounded-full font-semibold text-sm md:text-base text-center hover:bg-[#ffc966] transition-all duration-200 shadow-lg">
                                Learn More
                            </a>
                            <a href="#contact" class="glass-btn text-[#113B76] px-7 py-3 font-semibold text-sm md:text-base text-center">
                                Contact Us
                            </a>
                        </div>

                        <!-- Stats -->
                        <div class="flex flex-wrap gap-4 pt-4">
                            <div class="flex items-center gap-2 bg-white/70 backdrop-blur-sm rounded-lg px-3 py-2">
                                <svg class="w-4 h-4 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs font-semibold text-[#113B76]">Licensed P3MI</span>
                            </div>
                            <div class="flex items-center gap-2 bg-white/70 backdrop-blur-sm rounded-lg px-3 py-2">
                                <svg class="w-4 h-4 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs font-semibold text-[#113B76]">5 Countries</span>
                            </div>
                            <div class="flex items-center gap-2 bg-white/70 backdrop-blur-sm rounded-lg px-3 py-2">
                                <svg class="w-4 h-4 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <span class="text-xs font-semibold text-[#113B76]">Trusted Partner</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Glass Image Frame -->
                <div class="order-1 lg:order-2 animate-[fade-in-right_0.8s_ease-out_0.2s_both]">
                    <div class="glass-card p-4 md:p-5">
                        <div class="relative rounded-2xl overflow-hidden">
                            <img src="{{ asset('images/hero-building.jpg') }}"
                                 alt="Modern Office Building"
                                 class="w-full h-auto object-cover aspect-4/5 md:aspect-3/4"
                                 loading="eager"
                                 decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 hidden md:block animate-[bounce-slow_2s_ease-in-out_infinite]">
            <div class="flex flex-col items-center gap-2 text-[#113B76]/60">
                <span class="text-xs font-semibold">Scroll</span>
                <svg class="w-5 h-5 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </div>
    </section>

    <!-- About Us Section with Glass -->
    <section id="about" class="py-14 md:py-18 glass-bg-white mb-8 md:mb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 md:mb-12 space-y-3 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-sm uppercase tracking-wider block">About Us</span>
                <h2 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-display font-bold text-[#113B76] leading-tight -tracking-tight">
                    Who We Are
                </h2>
                <div class="w-20 h-1 bg-[#FFBD49] mx-auto rounded-full"></div>
            </div>

            <div class="max-w-6xl mx-auto space-y-8">
                <!-- Introduction Glass Card -->
                <div class="grid md:grid-cols-2 gap-6 items-center fade-in-up">
                    <div class="order-2 md:order-1">
                        <div class="glass-card p-3 modern-card-hover">
                            <img src="{{ asset('images/about-us.jpeg') }}"
                                 alt="About Artha Global Manpower"
                                 class="w-full h-auto object-cover rounded-xl"
                                 loading="lazy"
                                 decoding="async">
                        </div>
                    </div>
                    <div class="order-1 md:order-2">
                        <div class="glass-card p-6 md:p-8 space-y-4">
                            <div class="inline-flex items-center gap-2 bg-[#113B76]/10 rounded-full px-4 py-2">
                                <svg class="w-4 h-4 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs font-semibold text-[#113B76]">Introduction</span>
                            </div>
                            <h3 class="text-2xl md:text-3xl font-bold text-[#113B76]">Professional Placement Services</h3>
                            <p class="text-base md:text-lg text-gray-800 leading-relaxed">
                                Artha Global Manpower is an <strong class="text-[#113B76] font-semibold">officially licensed company</strong> engaged in the placement and protection of Indonesian Migrant Workers (PMI) abroad. As a certified P3MI registered under the Ministry of Manpower, we provide professional, transparent services that prioritize worker safety and welfare.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Process Overview Glass Card -->
                <div class="relative bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-2xl p-8 md:p-10 fade-in-up">
                    <p class="text-base md:text-lg leading-relaxed font-medium text-white">
                        We conduct a selective recruitment process, provide competency training according to destination country standards, and offer language and cultural orientation. Each worker receives full assistance throughout the entire process from administration, training, departure, employment period, until return to Indonesia.
                    </p>
                </div>

                <!-- Global Reach Glass Cards -->
                <div class="fade-in-up">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl md:text-3xl font-bold text-[#113B76] mb-2">Our Global Reach</h3>
                        <p class="text-base md:text-lg text-gray-700 max-w-2xl mx-auto">Professional and reliable manpower services across multiple countries</p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6">
                        <div class="glass-card p-5 text-center modern-card-hover">
                            <div class="w-16 h-16 mx-auto mb-3 rounded-xl overflow-hidden bg-white flex items-center justify-center">
                                <img src="{{ asset('images/flags/malaysia.png') }}"
                                     alt="Malaysia"
                                     class="w-full h-full object-contain p-2"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <h4 class="font-bold text-[#113B76] text-sm md:text-base">Malaysia</h4>
                        </div>
                        <div class="glass-card p-5 text-center modern-card-hover">
                            <div class="w-16 h-16 mx-auto mb-3 rounded-xl overflow-hidden bg-white flex items-center justify-center">
                                <img src="{{ asset('images/flags/singapore.png') }}"
                                     alt="Singapore"
                                     class="w-full h-full object-contain p-2"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <h4 class="font-bold text-[#113B76] text-sm md:text-base">Singapore</h4>
                        </div>
                        <div class="glass-card p-5 text-center modern-card-hover">
                            <div class="w-16 h-16 mx-auto mb-3 rounded-xl overflow-hidden bg-white flex items-center justify-center">
                                <img src="{{ asset('images/flags/hongkong.png') }}"
                                     alt="Hong Kong"
                                     class="w-full h-full object-contain p-2"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <h4 class="font-bold text-[#113B76] text-sm md:text-base">Hong Kong</h4>
                        </div>
                        <div class="glass-card p-5 text-center modern-card-hover">
                            <div class="w-16 h-16 mx-auto mb-3 rounded-xl overflow-hidden bg-white flex items-center justify-center">
                                <img src="{{ asset('images/flags/taiwan.png') }}"
                                     alt="Taiwan"
                                     class="w-full h-full object-contain p-2"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <h4 class="font-bold text-[#113B76] text-sm md:text-base">Taiwan</h4>
                        </div>
                        <div class="glass-card p-5 text-center modern-card-hover">
                            <div class="w-16 h-16 mx-auto mb-3 rounded-xl overflow-hidden bg-white flex items-center justify-center">
                                <img src="{{ asset('images/flags/japan.png') }}"
                                     alt="Japan"
                                     class="w-full h-full object-contain p-2"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <h4 class="font-bold text-[#113B76] text-sm md:text-base">Japan</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision with Glass -->
    <section id="mission" class="py-14 md:py-18 glass-bg-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 md:mb-16 space-y-3 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-sm uppercase tracking-wider block">Our Values</span>
                <h2 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-display font-bold text-[#113B76] leading-tight -tracking-tight">
                    Mission & Vision
                </h2>
                <div class="w-20 h-1 bg-[#FFBD49] mx-auto rounded-full"></div>
            </div>

            <div class="max-w-6xl mx-auto space-y-12">
                <!-- Vision Section - Enhanced Design -->
                <div class="relative fade-in-up">
                    <div class="relative bg-gradient-to-br from-[#113B76] via-[#0f3568] to-[#0a2a4f] rounded-3xl p-8 md:p-12 overflow-hidden shadow-2xl">
                        <!-- Decorative Elements -->
                        <div class="absolute top-0 right-0 w-64 h-64 bg-[#FFBD49]/10 rounded-full blur-3xl"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-[#FFBD49]/5 rounded-full blur-3xl"></div>

                        <div class="relative z-10">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-16 h-16 bg-[#FFBD49] rounded-2xl flex items-center justify-center shadow-xl">
                                    <svg class="w-8 h-8 text-[#113B76]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-3xl md:text-4xl font-bold text-white mb-2">Vision</h3>
                                    <div class="w-16 h-1 bg-[#FFBD49] rounded-full"></div>
                                </div>
                            </div>
                            <p class="text-lg md:text-xl leading-relaxed font-medium max-w-4xl text-white">
                                To become a professional, trustworthy, and internationally standardized P3MI that prioritizes protection, quality, and the welfare of workers.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Mission Section - Enhanced Grid Layout -->
                <div class="fade-in-up fade-in-up-delay-1">
                    <div class="glass-card p-8 md:p-10">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-8 h-8 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-3xl md:text-4xl font-bold text-[#113B76] mb-2">Mission</h3>
                                <div class="w-16 h-1 bg-[#FFBD49] rounded-full"></div>
                            </div>
                        </div>

                        <!-- Mission Items Grid - 3 columns on large screens -->
                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
                            <!-- Mission 1 -->
                            <div class="group bg-gradient-to-br from-white to-gray-50/80 backdrop-blur-sm p-6 rounded-2xl border-2 border-white/60 shadow-md hover:shadow-xl hover:border-[#FFBD49]/40 transition-all duration-300 modern-card-hover">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-[#FFBD49] to-[#ffc966] rounded-xl flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                        <span class="text-[#113B76] font-bold text-lg">1</span>
                                    </div>
                                    <p class="text-black text-base leading-relaxed font-medium pt-1">Provide transparent, safe placement services compliant with regulations.</p>
                                </div>
                            </div>

                            <!-- Mission 2 -->
                            <div class="group bg-gradient-to-br from-white to-gray-50/80 backdrop-blur-sm p-6 rounded-2xl border-2 border-white/60 shadow-md hover:shadow-xl hover:border-[#FFBD49]/40 transition-all duration-300 modern-card-hover">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-[#FFBD49] to-[#ffc966] rounded-xl flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                        <span class="text-[#113B76] font-bold text-lg">2</span>
                                    </div>
                                    <p class="text-black text-base leading-relaxed font-medium pt-1">Improve worker quality through training and cultural orientation.</p>
                                </div>
                            </div>

                            <!-- Mission 3 -->
                            <div class="group bg-gradient-to-br from-white to-gray-50/80 backdrop-blur-sm p-6 rounded-2xl border-2 border-white/60 shadow-md hover:shadow-xl hover:border-[#FFBD49]/40 transition-all duration-300 modern-card-hover">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-[#FFBD49] to-[#ffc966] rounded-xl flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                        <span class="text-[#113B76] font-bold text-lg">3</span>
                                    </div>
                                    <p class="text-black text-base leading-relaxed font-medium pt-1">Offer comprehensive assistance throughout the entire process.</p>
                                </div>
                            </div>

                            <!-- Mission 4 -->
                            <div class="group bg-gradient-to-br from-white to-gray-50/80 backdrop-blur-sm p-6 rounded-2xl border-2 border-white/60 shadow-md hover:shadow-xl hover:border-[#FFBD49]/40 transition-all duration-300 modern-card-hover">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-[#FFBD49] to-[#ffc966] rounded-xl flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                        <span class="text-[#113B76] font-bold text-lg">4</span>
                                    </div>
                                    <p class="text-black text-base leading-relaxed font-medium pt-1">Ensure worker rights protection with contracts and insurance.</p>
                                </div>
                            </div>

                            <!-- Mission 5 -->
                            <div class="group bg-gradient-to-br from-white to-gray-50/80 backdrop-blur-sm p-6 rounded-2xl border-2 border-white/60 shadow-md hover:shadow-xl hover:border-[#FFBD49]/40 transition-all duration-300 modern-card-hover">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-[#FFBD49] to-[#ffc966] rounded-xl flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                        <span class="text-[#113B76] font-bold text-lg">5</span>
                                    </div>
                                    <p class="text-black text-base leading-relaxed font-medium pt-1">Establish professional partnerships for sustainable opportunities.</p>
                                </div>
                            </div>

                            <!-- Mission 6 -->
                            <div class="group bg-gradient-to-br from-white to-gray-50/80 backdrop-blur-sm p-6 rounded-2xl border-2 border-white/60 shadow-md hover:shadow-xl hover:border-[#FFBD49]/40 transition-all duration-300 modern-card-hover">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-[#FFBD49] to-[#ffc966] rounded-xl flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                        <span class="text-[#113B76] font-bold text-lg">6</span>
                                    </div>
                                    <p class="text-black text-base leading-relaxed font-medium pt-1">Promote worker and family welfare through empowerment programs.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Philosophy with Glass -->
    <section id="philosophy" class="py-14 md:py-18 glass-bg-white mb-8 md:mb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 space-y-3 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-sm uppercase tracking-wider block">Our Belief</span>
                <h2 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-display font-bold text-[#113B76] leading-tight -tracking-tight">
                    Philosophy
                </h2>
                <div class="w-20 h-1 bg-[#FFBD49] mx-auto rounded-full"></div>
            </div>

            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-2 gap-6 items-center">
                    <div class="glass-card p-3">
                        <img src="{{ asset('images/philosophy.png') }}"
                             alt="Our Philosophy"
                             class="w-full h-auto object-cover rounded-xl"
                             loading="lazy"
                             decoding="async">
                    </div>
                    <div class="space-y-4">
                        <div class="glass-card p-6 md:p-8">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-[#FFBD49] rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#113B76]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl md:text-2xl font-bold text-[#113B76]">Core Values</h3>
                            </div>
                            <p class="text-base md:text-lg text-gray-800 leading-relaxed mb-3">
                                We view our role not merely as a placement agency, but as a <strong class="text-[#113B76] font-semibold">partner in creating better futures</strong> for workers, their families, and our global partners.
                            </p>
                            <p class="text-base md:text-lg text-gray-700 leading-relaxed">
                                By prioritizing worker welfare, maintaining transparent processes, and continuously improving our services, we ensure every worker is empowered, valued, and well-prepared.
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-[#FFBD49] to-[#ffc966] rounded-xl p-5 md:p-6">
                            <blockquote class="text-[#113B76] italic text-base md:text-lg font-medium leading-relaxed">
                                "We believe that successful placement is built on <strong class="font-bold">trust, respect, and responsibility</strong>."
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- The Organization Section -->
    <section id="organization" class="py-14 md:py-18 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 md:mb-16 space-y-4 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-sm uppercase tracking-wider block">Leadership</span>
                <h2 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-display font-bold text-[#113B76] leading-tight -tracking-tight">
                    The Organization
                </h2>
                <div class="w-24 h-1 bg-[#FFBD49] mx-auto"></div>
            </div>

            <!-- Organizational Structure -->
            <div class="max-w-5xl mx-auto">
                <div class="flex flex-col items-center space-y-6 md:space-y-8">
                    <!-- Level 1: Komisaris (Top) -->
                    <div class="group bg-white rounded-2xl md:rounded-3xl shadow-xl p-6 md:p-8 text-center border-2 border-[#FFBD49] w-full max-w-sm mx-auto modern-card-hover fade-in-up">
                        <div class="relative flex justify-center mb-4">
                            <div class="relative w-32 h-32 md:w-36 md:h-36 rounded-full overflow-hidden border-4 border-[#FFBD49] shadow-xl bg-gray-100 flex items-center justify-center">
                                <img src="{{ asset('images/sumarni.jpeg') }}"
                                     alt="Sumarni - Komisaris"
                                     class="w-full h-full object-cover object-top"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-10 h-10 md:w-12 md:h-12 bg-[#FFBD49] rounded-full flex items-center justify-center shadow-lg border-4 border-white">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-[#113B76]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-[#FFBD49] to-[#ffc966] rounded-xl px-4 py-2 mb-3">
                            <p class="text-[#113B76] font-bold uppercase text-sm">Komisaris</p>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold text-[#113B76]">SUMARNI</h3>
                    </div>

                    <!-- Connector Line -->
                    <div class="w-1 h-6 md:h-8 bg-gradient-to-b from-[#FFBD49] to-[#113B76] rounded-full fade-in-up fade-in-up-delay-1"></div>

                    <!-- Level 2: Direktur Utama (Middle) -->
                    <div class="group bg-white rounded-2xl md:rounded-3xl shadow-xl p-6 md:p-8 text-center border-2 border-[#113B76] w-full max-w-sm mx-auto modern-card-hover fade-in-up fade-in-up-delay-2">
                        <div class="relative flex justify-center mb-4">
                            <div class="relative w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden border-4 border-[#113B76] shadow-xl bg-gray-100 flex items-center justify-center">
                                <img src="{{ asset('images/hariadi.jpeg') }}"
                                     alt="Hariadi - Direktur Utama"
                                     class="w-full h-full object-cover object-top"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-10 h-10 md:w-12 md:h-12 bg-[#113B76] rounded-full flex items-center justify-center shadow-lg border-4 border-white">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-[#113B76] to-[#0a2a4f] rounded-xl px-4 py-2 mb-3">
                            <p class="text-white font-bold uppercase text-sm">Direktur Utama</p>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold text-[#113B76]">HARIADI</h3>
                    </div>

                    <!-- Connector Line -->
                    <div class="w-1 h-6 md:h-8 bg-gradient-to-b from-[#FFBD49] to-[#113B76] rounded-full fade-in-up fade-in-up-delay-3"></div>

                    <!-- Level 3: Direktur (Bottom) -->
                    <div class="group bg-white rounded-2xl md:rounded-3xl shadow-xl p-6 md:p-8 text-center border-2 border-[#113B76] w-full max-w-sm mx-auto modern-card-hover fade-in-up fade-in-up-delay-4">
                        <div class="relative flex justify-center mb-4">
                            <div class="relative w-28 h-28 md:w-32 md:h-32 rounded-full overflow-hidden border-4 border-[#113B76] shadow-xl bg-gray-100 flex items-center justify-center">
                                <img src="{{ asset('images/odiah.jpeg') }}"
                                     alt="Odiah - Direktur"
                                     class="w-full h-full object-cover object-top"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-10 h-10 md:w-12 md:h-12 bg-[#113B76] rounded-full flex items-center justify-center shadow-lg border-4 border-white">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-[#113B76] to-[#0a2a4f] rounded-xl px-4 py-2 mb-3">
                            <p class="text-white font-bold uppercase text-sm">Direktur</p>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold text-[#113B76]">ODIAH</h3>
                    </div>

                    <!-- Connector Line -->
                    <div class="w-1 h-6 md:h-8 bg-gradient-to-b from-[#FFBD49] to-[#113B76] rounded-full fade-in-up fade-in-up-delay-1"></div>

                    <!-- Level 4: Staff (Bottom) -->
                    <div class="w-full fade-in-up fade-in-up-delay-2">
                        <h4 class="text-center text-xl md:text-2xl font-bold text-[#113B76] mb-6 md:mb-8">Staff</h4>
                        <div class="grid grid-cols-2 gap-6 md:gap-8 max-w-2xl mx-auto">
                            <!-- Staff 1: Staf Operasional -->
                            <div class="group bg-white rounded-2xl shadow-lg p-6 text-center border-2 border-gray-200 modern-card-hover flex flex-col">
                                <div class="relative flex justify-center mb-4">
                                    <div class="relative w-24 h-24 md:w-28 md:h-28 rounded-full overflow-hidden border-2 border-gray-300 shadow-md bg-gray-100 flex items-center justify-center group-hover:border-[#FFBD49] transition-colors">
                                        <img src="{{ asset('images/sriayem.jpeg') }}"
                                             alt="Sri Ayem - Staf Operasional"
                                             class="w-full h-full object-cover object-top"
                                             loading="lazy"
                                             decoding="async">
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center shadow-md border-2 border-white">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="bg-gray-100 rounded-lg px-4 py-2 mb-3">
                                    <p class="text-gray-700 font-bold uppercase text-xs">Staf Operasional</p>
                                </div>
                                <h3 class="text-lg md:text-xl font-bold text-[#113B76]">SRI AYEM</h3>
                            </div>

                            <!-- Staff 2: Marketing -->
                            <div class="group bg-white rounded-2xl shadow-lg p-6 text-center border-2 border-gray-200 modern-card-hover flex flex-col">
                                <div class="relative flex justify-center mb-4">
                                    <div class="relative w-24 h-24 md:w-28 md:h-28 rounded-full overflow-hidden border-2 border-gray-300 shadow-md bg-gray-100 flex items-center justify-center group-hover:border-[#FFBD49] transition-colors">
                                        <img src="{{ asset('images/maina wong.jpeg') }}"
                                             alt="Maina Wong - Marketing"
                                             class="w-full h-full object-cover object-top"
                                             loading="lazy"
                                             decoding="async">
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center shadow-md border-2 border-white">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="bg-gray-100 rounded-lg px-4 py-2 mb-3">
                                    <p class="text-gray-700 font-bold uppercase text-xs">Marketing</p>
                                </div>
                                <h3 class="text-lg md:text-xl font-bold text-[#113B76]">MAINA WONG</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process" class="py-14 md:py-18 bg-white mb-8 md:mb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 md:mb-16 space-y-4 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-sm uppercase tracking-wider block">How We Work</span>
                <h2 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-display font-bold text-[#113B76] leading-tight -tracking-tight">
                    Our Process
                </h2>
                <div class="w-24 h-1 bg-[#FFBD49] mx-auto"></div>
            </div>

            <!-- Desktop: Horizontal Timeline -->
            <div class="hidden lg:block max-w-7xl mx-auto">
                <div class="relative">
                    <!-- Timeline Line -->
                    <div class="absolute top-24 left-0 right-0 h-1 bg-gradient-to-r from-[#113B76] via-[#FFBD49] to-[#113B76]"></div>

                    <div class="grid grid-cols-4 gap-6 relative">
                        <!-- Process Card 1 -->
                        <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover fade-in-up">
                            <div class="relative mb-6">
                                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-full flex items-center justify-center shadow-xl border-4 border-white z-10">
                                    <span class="text-[#FFBD49] text-2xl font-bold">1</span>
                                </div>
                            </div>
                            <div class="relative rounded-xl overflow-hidden mb-4 h-48">
                                <img src="{{ asset('images/recruitment.jpg') }}"
                                     alt="Recruitment Process"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-3 uppercase">Recruitment</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                Our recruitment process is designed to ensure that every prospective worker meets the required standards of quality, skills, and character.
                            </p>
                        </div>

                        <!-- Process Card 2 -->
                        <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover fade-in-up fade-in-up-delay-1">
                            <div class="relative mb-6">
                                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-full flex items-center justify-center shadow-xl border-4 border-white z-10">
                                    <span class="text-[#FFBD49] text-2xl font-bold">2</span>
                                </div>
                            </div>
                            <div class="relative rounded-xl overflow-hidden mb-4 h-48">
                                <img src="{{ asset('images/contract.jpeg') }}"
                                     alt="Mobilization Contract"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-3 uppercase">Mobilization Contract</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                The Mobilization Contract outlines the formal agreement between the company and the worker regarding the preparation, deployment, and obligations related to overseas employment.
                            </p>
                        </div>

                        <!-- Process Card 3 -->
                        <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover fade-in-up fade-in-up-delay-2">
                            <div class="relative mb-6">
                                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-full flex items-center justify-center shadow-xl border-4 border-white z-10">
                                    <span class="text-[#FFBD49] text-2xl font-bold">3</span>
                                </div>
                            </div>
                            <div class="relative rounded-xl overflow-hidden mb-4 h-48">
                                <img src="{{ asset('images/health-exam.jpg') }}"
                                     alt="Health Examination"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-3 uppercase">Health Examination</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                The Health Examination is a mandatory process designed to ensure that every prospective worker is physically and mentally fit to work abroad.
                            </p>
                        </div>

                        <!-- Process Card 4 -->
                        <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover fade-in-up fade-in-up-delay-3">
                            <div class="relative mb-6">
                                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-full flex items-center justify-center shadow-xl border-4 border-white z-10">
                                    <span class="text-[#FFBD49] text-2xl font-bold">4</span>
                                </div>
                            </div>
                            <div class="relative rounded-xl overflow-hidden mb-4 h-48">
                                <img src="{{ asset('images/skill-test.jpg') }}"
                                     alt="Skill Test"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-3 uppercase">Skill Test</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                The Skill Test is an essential part of the selection process to ensure that every candidate possesses the competencies required by employers in the destination country.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile/Tablet: Vertical Stack -->
            <div class="lg:hidden space-y-6">
                <!-- Process Card 1 -->
                <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover border-l-4 border-[#113B76] fade-in-up">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-xl flex items-center justify-center shadow-lg shrink-0">
                            <span class="text-[#FFBD49] text-2xl font-bold">1</span>
                        </div>
                        <div class="flex-1">
                            <div class="relative rounded-xl overflow-hidden mb-4 h-40">
                                <img src="{{ asset('images/recruitment.jpg') }}"
                                     alt="Recruitment Process"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-2 uppercase">Recruitment</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                Our recruitment process is designed to ensure that every prospective worker meets the required standards of quality, skills, and character.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Process Card 2 -->
                <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover border-l-4 border-[#113B76] fade-in-up fade-in-up-delay-1">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-xl flex items-center justify-center shadow-lg shrink-0">
                            <span class="text-[#FFBD49] text-2xl font-bold">2</span>
                        </div>
                        <div class="flex-1">
                            <div class="relative rounded-xl overflow-hidden mb-4 h-40">
                                <img src="{{ asset('images/contract.jpg') }}"
                                     alt="Mobilization Contract"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-2 uppercase">Mobilization Contract</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                The Mobilization Contract outlines the formal agreement between the company and the worker regarding the preparation, deployment, and obligations related to overseas employment.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Process Card 3 -->
                <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover border-l-4 border-[#113B76] fade-in-up fade-in-up-delay-2">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-xl flex items-center justify-center shadow-lg shrink-0">
                            <span class="text-[#FFBD49] text-2xl font-bold">3</span>
                        </div>
                        <div class="flex-1">
                            <div class="relative rounded-xl overflow-hidden mb-4 h-40">
                                <img src="{{ asset('images/health-exam.jpg') }}"
                                     alt="Health Examination"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-2 uppercase">Health Examination</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                The Health Examination is a mandatory process designed to ensure that every prospective worker is physically and mentally fit to work abroad.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Process Card 4 -->
                <div class="group bg-white rounded-2xl shadow-xl p-6 modern-card-hover border-l-4 border-[#113B76] fade-in-up fade-in-up-delay-3">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-xl flex items-center justify-center shadow-lg shrink-0">
                            <span class="text-[#FFBD49] text-2xl font-bold">4</span>
                        </div>
                        <div class="flex-1">
                            <div class="relative rounded-xl overflow-hidden mb-4 h-40">
                                <img src="{{ asset('images/skill-test.jpg') }}"
                                     alt="Skill Test"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            </div>
                            <h3 class="text-xl font-bold text-[#113B76] mb-2 uppercase">Skill Test</h3>
                            <p class="text-gray-700 leading-relaxed text-base">
                                The Skill Test is an essential part of the selection process to ensure that every candidate possesses the competencies required by employers in the destination country.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Marketing Plan Section -->
    <section id="marketing" class="py-14 md:py-18 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-5 marketing-pattern-bg"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 md:mb-16 space-y-4 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-sm uppercase tracking-wider block">Our Network</span>
                <h2 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-display font-bold text-[#113B76] leading-tight -tracking-tight">
                    Marketing Plan
                </h2>
                <div class="w-24 h-1 bg-[#FFBD49] mx-auto"></div>
            </div>

            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center fade-in-up">
                    <div class="order-2 md:order-1">
                        <div class="relative rounded-2xl md:rounded-3xl overflow-hidden shadow-2xl modern-card-hover">
                            <img src="{{ asset('images/marketing.jpg') }}"
                                 alt="Global Market Place"
                                 class="w-full h-auto object-cover"
                                 loading="lazy"
                                 decoding="async">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        </div>
                    </div>
                    <div class="order-1 md:order-2 fade-in-up-delay-1">
                        <div class="bg-white rounded-2xl md:rounded-3xl shadow-2xl p-8 md:p-10 border border-gray-100 modern-card-hover">
                            <div class="space-y-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-xl flex items-center justify-center shadow-lg">
                                        <svg class="w-8 h-8 text-[#FFBD49]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl md:text-3xl font-bold text-[#113B76]">Global Market Place</h3>
                                </div>
                                <p class="text-base md:text-lg text-gray-700 leading-relaxed">
                                    The Market Place represents the network of destination countries, employer partners, and job sectors where Indonesian Migrant Workers can be placed. Through strong collaborations with international companies, accredited agencies, and government-recognized institutions, Artha Global Manpower ensures that workers are deployed to reputable and secure labor markets.
                                </p>
                                <div class="pt-4 border-t border-gray-200">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                                            <div class="text-3xl font-bold text-[#113B76] mb-1">5</div>
                                            <div class="text-sm text-gray-600">Countries</div>
                                        </div>
                                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                                            <div class="text-3xl font-bold text-[#FFBD49] mb-1">100+</div>
                                            <div class="text-sm text-gray-600">Partners</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Legality & Certification Section -->
    <section id="certification" class="py-14 md:py-18 bg-white mb-8 md:mb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 md:mb-16 space-y-4 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-sm uppercase tracking-wider block">Certifications</span>
                <h2 class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl font-display font-bold text-[#113B76] leading-tight -tracking-tight">
                    Legality & Certification
                </h2>
                <div class="w-24 h-1 bg-[#FFBD49] mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-8 md:gap-10 max-w-5xl mx-auto">
                <!-- Certification Card 1 -->
                <div class="group bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-3xl shadow-2xl p-8 text-white text-center modern-card-hover fade-in-up">
                    <div class="mb-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-[#FFBD49] rounded-full mb-4">
                            <svg class="w-8 h-8 text-[#113B76]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ asset('images/legality-certificate.png') }}" target="_blank" rel="noopener noreferrer" class="block mb-6">
                        <div class="relative inline-block">
                            <img src="{{ asset('images/legality-certificate.png') }}"
                                 alt="Legality of Company Certificate"
                                 class="max-w-[250px] h-auto object-contain rounded-xl shadow-2xl border-4 border-white/20 group-hover:border-[#FFBD49] transition-all duration-300"
                                 loading="lazy"
                                 decoding="async">
                        </div>
                    </a>
                    <h3 class="text-xl md:text-2xl font-bold mb-3 uppercase">Legality of Company</h3>
                    <p class="text-gray-200 leading-relaxed text-base md:text-lg mb-6">
                        Officially licensed and registered under the Ministry of Manpower of the Republic of Indonesia
                    </p>
                    <div class="flex flex-wrap gap-3 justify-center">
                        <a href="{{ asset('images/legality-certificate.png') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center bg-[#FFBD49] text-[#113B76] px-6 py-3 rounded-full font-semibold hover:bg-[#ffc966] transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View
                        </a>
                        <a href="{{ asset('document/NIB PT. ARTHA GLOBAL MANPOWER.pdf') }}"
                           download
                           class="inline-flex items-center border-2 border-white/30 text-white px-6 py-3 rounded-full font-semibold hover:bg-white/10 transition-all duration-200 gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download
                        </a>
                    </div>
                </div>

                <!-- Certification Card 2 -->
                <div class="group bg-gradient-to-br from-[#113B76] to-[#0a2a4f] rounded-3xl shadow-2xl p-8 text-white text-center modern-card-hover fade-in-up fade-in-up-delay-1">
                    <div class="mb-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-[#FFBD49] rounded-full mb-4">
                            <svg class="w-8 h-8 text-[#113B76]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ asset('images/iso-certificate.png') }}" target="_blank" rel="noopener noreferrer" class="block mb-6">
                        <div class="relative inline-block">
                            <img src="{{ asset('images/iso-certificate.png') }}"
                                 alt="ISO 9001:2015 Certificate"
                                 class="max-w-[250px] h-auto object-contain rounded-xl shadow-2xl border-4 border-white/20 group-hover:border-[#FFBD49] transition-all duration-300"
                                 loading="lazy"
                                 decoding="async">
                        </div>
                    </a>
                    <h3 class="text-xl md:text-2xl font-bold mb-3 uppercase">ISO 9001:2015</h3>
                    <p class="text-gray-200 leading-relaxed text-base md:text-lg mb-6">
                        Certified with ISO 9001:2015 Quality Management System
                    </p>
                    <div class="flex flex-wrap gap-3 justify-center">
                        <a href="{{ asset('images/iso-certificate.png') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center bg-[#FFBD49] text-[#113B76] px-6 py-3 rounded-full font-semibold hover:bg-[#ffc966] transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View
                        </a>
                        <a href="{{ asset('document/CERT ISO - PT ARTHA GLOBAL MANPOWER_250708_100911.pdf') }}"
                           download
                           class="inline-flex items-center border-2 border-white/30 text-white px-6 py-3 rounded-full font-semibold hover:bg-white/10 transition-all duration-200 gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-8 sm:py-12 md:py-18 bg-gradient-to-br from-[#113B76] to-[#0a2a4f] text-white relative overflow-hidden mb-0">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-20 w-48 h-48 sm:w-64 sm:h-64 md:w-96 md:h-96 bg-[#FFBD49] rounded-full filter blur-3xl animate-[blob_7s_infinite]"></div>
            <div class="absolute bottom-20 right-20 w-48 h-48 sm:w-64 sm:h-64 md:w-96 md:h-96 bg-[#FFBD49] rounded-full filter blur-3xl animate-[blob_7s_infinite] [animation-delay:2s]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10 md:mb-16 space-y-3 sm:space-y-4 fade-in-up">
                <span class="text-[#FFBD49] font-semibold text-xs sm:text-sm uppercase tracking-wider block">Get In Touch</span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-display font-bold text-white leading-tight -tracking-tight">
                    Contact Us
                </h2>
                <div class="w-20 sm:w-24 h-1 bg-[#FFBD49] mx-auto"></div>
            </div>

            <div class="max-w-6xl mx-auto">
                <div class="bg-white/5 backdrop-blur-xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-10 lg:p-12 border border-white/20 shadow-2xl fade-in-up fade-in-up-delay-1">
                    <div class="grid md:grid-cols-2 gap-6 sm:gap-8 md:gap-12">
                        <!-- Contact Form - Left Side -->
                        <div class="space-y-4 sm:space-y-6">
                            <div>
                                <h4 class="text-lg sm:text-xl md:text-2xl font-bold mb-1 sm:mb-2 text-[#FFBD49]">Send us a Message</h4>
                                <p class="text-gray-300 text-sm sm:text-base">Fill out the form below and we'll get back to you via WhatsApp</p>
                            </div>
                            <form action="{{ route('contact.send') }}" method="POST" class="space-y-3 sm:space-y-4">
                                @csrf

                                @if(session('success'))
                                <div class="bg-green-500/20 border border-green-500 rounded-lg sm:rounded-xl p-3 sm:p-4 text-white text-center text-xs sm:text-sm backdrop-blur-sm">
                                    <div class="flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ session('success') }}
                                    </div>
                                </div>
                                @endif

                                @if($errors->any())
                                <div class="bg-red-500/20 border border-red-500 rounded-lg sm:rounded-xl p-3 sm:p-4 text-white backdrop-blur-sm">
                                    <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm">
                                        @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                <div>
                                    <label for="name" class="block text-white font-medium mb-1.5 sm:mb-2 text-xs sm:text-sm">Name *</label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           required
                                           value="{{ old('name') }}"
                                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg sm:rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:border-[#FFBD49] focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-[#FFBD49]/50 transition-all duration-200 text-sm sm:text-base"
                                           placeholder="Your Name">
                                </div>

                                <div>
                                    <label for="email" class="block text-white font-medium mb-1.5 sm:mb-2 text-xs sm:text-sm">Email *</label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           required
                                           value="{{ old('email') }}"
                                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg sm:rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:border-[#FFBD49] focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-[#FFBD49]/50 transition-all duration-200 text-sm sm:text-base"
                                           placeholder="your.email@example.com">
                                </div>

                                <div>
                                    <label for="phone" class="block text-white font-medium mb-1.5 sm:mb-2 text-xs sm:text-sm">Phone</label>
                                    <input type="tel"
                                           id="phone"
                                           name="phone"
                                           value="{{ old('phone') }}"
                                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg sm:rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:border-[#FFBD49] focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-[#FFBD49]/50 transition-all duration-200 text-sm sm:text-base"
                                           placeholder="+62 812-3456-7890">
                                </div>

                                <div>
                                    <label for="message" class="block text-white font-medium mb-1.5 sm:mb-2 text-xs sm:text-sm">Message *</label>
                                    <textarea id="message"
                                              name="message"
                                              required
                                              rows="4"
                                              class="w-full px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg sm:rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:border-[#FFBD49] focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-[#FFBD49]/50 transition-all duration-200 resize-none text-sm sm:text-base"
                                              placeholder="Your message here...">{{ old('message') }}</textarea>
                                </div>

                                <button type="submit"
                                        class="w-full bg-[#FFBD49] text-[#113B76] px-4 sm:px-6 py-3 sm:py-4 rounded-full font-bold hover:bg-[#ffc966] transition-all duration-200 flex items-center justify-center gap-2 sm:gap-3 shadow-xl hover:shadow-2xl transform hover:scale-105 text-sm sm:text-base">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                    </svg>
                                    <span class="hidden sm:inline">Send via WhatsApp</span>
                                    <span class="sm:hidden">Send</span>
                                </button>
                            </form>
                        </div>

                        <!-- Contact Info - Right Side -->
                        <div class="space-y-4 sm:space-y-6">
                            <div>
                                <h4 class="text-lg sm:text-xl md:text-2xl font-bold mb-1 sm:mb-2 text-[#FFBD49]">Contact Information</h4>
                                <p class="text-gray-300 text-sm sm:text-base">Reach out to us through any of these channels</p>
                            </div>
                            <div class="space-y-3 sm:space-y-4">
                                <div class="group bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-white/20 hover:border-[#FFBD49]/50 hover:bg-white/15 transition-all duration-300 modern-card-hover">
                                    <div class="flex items-start gap-3 sm:gap-4">
                                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-[#FFBD49] rounded-lg sm:rounded-xl flex items-center justify-center shrink-0 shadow-lg">
                                            <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7 text-[#113B76]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-white/80 font-medium text-xs sm:text-sm md:text-base mb-0.5 sm:mb-1">Phone</p>
                                            <a href="tel:+622127566130" class="text-white font-bold text-sm sm:text-base md:text-lg hover:text-[#FFBD49] transition-colors break-all">+62 21 2756-6130</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="group bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-white/20 hover:border-[#FFBD49]/50 hover:bg-white/15 transition-all duration-300 modern-card-hover">
                                    <div class="flex items-start gap-3 sm:gap-4">
                                        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-[#FFBD49] rounded-lg sm:rounded-xl flex items-center justify-center shrink-0 shadow-lg">
                                            <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7 text-[#113B76]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-white/80 font-medium text-xs sm:text-sm md:text-base mb-0.5 sm:mb-1">Email</p>
                                            <a href="mailto:arthaglobal188@gmail.com" class="text-white font-bold text-xs sm:text-sm md:text-base hover:text-[#FFBD49] transition-colors break-all">arthaglobal188@gmail.com</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Info Card -->
                            <div class="bg-gradient-to-br from-[#FFBD49]/20 to-[#FFBD49]/10 rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-[#FFBD49]/30 backdrop-blur-sm">
                                <div class="flex items-start gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#FFBD49] shrink-0 mt-0.5 sm:mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-white font-semibold mb-0.5 sm:mb-1 text-sm sm:text-base">Business Hours</p>
                                        <p class="text-gray-200 text-xs sm:text-sm md:text-base">Monday - Friday: 9:00 AM - 5:00 PM</p>
                                        <p class="text-gray-200 text-xs sm:text-sm md:text-base">Saturday: 9:00 AM - 1:00 PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
