<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strait Shipping & Logistics - FZE | Global Maritime Solutions</title>
    <link rel="icon" href="{{ asset('images/icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'strait-navy': '#0a2342',
                        'strait-blue': '#0b85b1',
                        'strait-blue-dark': '#086b8d',
                        'strait-sky': '#57c3e8',
                        'strait-white': '#ffffff',
                        'strait-soft': '#f4f8fb',
                        'strait-mist': '#dbeaf2',
                        'strait-slate': '#6c7b88',
                        'strait-silver': '#b8c7d3',
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'orbitron': ['Orbitron', 'sans-serif'],
                        'jakarta': ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'slide-up': 'slideUp 0.8s ease-out forwards',
                        'fade-in': 'fadeIn 1s ease-out forwards',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            },
                        },
                        slideUp: {
                            '0%': {
                                transform: 'translateY(30px)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'translateY(0)',
                                opacity: '1'
                            },
                        },
                        fadeIn: {
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            },
                        },
                        glow: {
                            '0%': {
                                boxShadow: '0 0 5px #0b85b1, 0 0 10px #0b85b1'
                            },
                            '100%': {
                                boxShadow: '0 0 20px #57c3e8, 0 0 30px #57c3e8'
                            },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #0a2342;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #0b85b1, #57c3e8);
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #ffffff;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.18);
        }

        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #dbeaf2 35%, #57c3e8 70%, #0b85b1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .grid-pattern {
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(87, 195, 232, 0.08) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        .hover-lift {
            transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
        }

        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(11, 133, 177, 0.22);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: linear-gradient(90deg, #0ea5e9, #0284c7);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .container-ship {
            animation: float 6s ease-in-out infinite;
        }

        .gradient-border {
            position: relative;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .gradient-border::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.6), rgba(87, 195, 232, 0.45), rgba(11, 133, 177, 0.15));
            z-index: -1;
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .gradient-border:hover::before {
            opacity: 1;
        }

        .hero-scroll-indicator {
            position: absolute;
            left: 50%;
            bottom: 22px;
            transform: translateX(-50%);
            z-index: 30;
        }

        .hero-stats-wrap {
            position: relative;
            z-index: 20;
            margin-bottom: 90px;
        }

        @media (max-width: 768px) {
            .hero-stats-wrap {
                margin-bottom: 110px;
            }

            .hero-scroll-indicator {
                bottom: 18px;
            }
        }

        .hero-bg-slider {
            overflow: hidden;
        }

        .hero-bg-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 0;
            transform: scale(1.03);
            transition: opacity 1s ease, transform 6s ease;
            filter: brightness(1.05) saturate(1.1) contrast(1.05);
        }

        .hero-bg-slide.active {
            opacity: 1;
            transform: scale(1);
        }

        .hero-dot {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.35);
            transition: all 0.3s ease;
        }

        .hero-dot.active {
            width: 34px;
            background: #ffffff;
            border-color: #ffffff;
        }

        #heroSliderContent {
            transition: opacity 0.45s ease, transform 0.45s ease;
        }

        #heroSliderContent.is-changing {
            opacity: 0;
            transform: translateY(14px);
        }

        #navbar {
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        #navbar.nav-scrolled {
            background: rgba(10, 35, 66, 0.88) !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        #navbar.nav-scrolled .nav-menu-link {
            color: #ffffff !important;
        }

        #navbar.nav-scrolled .nav-menu-link:hover {
            color: #7dd3fc !important;
        }

        #navbar.nav-scrolled #brandTitle {
            color: #ffffff !important;
        }

        #navbar.nav-scrolled #brandSubtitle {
            color: #dbeaf2 !important;
        }

        #navbar.nav-scrolled #mobileMenuBtn {
            color: #ffffff !important;
        }
    </style>
</head>

<body class="font-inter bg-strait-navy text-white overflow-x-hidden">

    <!-- Navigation -->
    <nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 bg-transparent border-0 shadow-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <a href="{{ url('/') }}" class="flex items-center gap-4">
                    <div class="bg-white/95 rounded-2xl p-2 shadow-lg shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Strait Shipping & Logistics - FZE" class="h-12 md:h-14 w-auto object-contain">
                    </div>

                    <div class="hidden sm:block">
                        <h1 id="brandTitle" class="font-jakarta text-white text-xl md:text-[1.8rem] font-extrabold leading-none tracking-tight transition-colors duration-300">
                            Strait Shipping & Logistics
                        </h1>
                        <p id="brandSubtitle" class="text-strait-mist text-xs md:text-sm tracking-[0.35em] mt-1 uppercase transition-colors duration-300">
                            FZE
                        </p>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="#home" class="nav-link nav-menu-link text-[15px] font-semibold tracking-wide text-white hover:text-strait-sky transition">HOME</a>
                    <a href="#services" class="nav-link nav-menu-link text-[15px] font-semibold tracking-wide text-white hover:text-strait-sky transition">SERVICES</a>
                    <a href="#about" class="nav-link nav-menu-link text-[15px] font-semibold tracking-wide text-white hover:text-strait-sky transition">ABOUT</a>
                    <a href="#tracking" class="nav-link nav-menu-link text-[15px] font-semibold tracking-wide text-white hover:text-strait-sky transition">TRACKING</a>
                    <a href="#contact" class="nav-link nav-menu-link text-[15px] font-semibold tracking-wide text-white hover:text-strait-sky transition">CONTACT</a>
                </div>

                <button id="mobileMenuBtn" class="md:hidden text-white text-2xl transition-colors duration-300" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-effect border-t border-white/10">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="#home" class="block py-2 text-white hover:text-strait-sky">HOME</a>
                <a href="#services" class="block py-2 text-white hover:text-strait-sky">SERVICES</a>
                <a href="#about" class="block py-2 text-white hover:text-strait-sky">ABOUT</a>
                <a href="#tracking" class="block py-2 text-white hover:text-strait-sky">TRACKING</a>
                <a href="#contact" class="block py-2 text-white hover:text-strait-sky">CONTACT</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Slider -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-strait-navy">

        <!-- Background Image Slider -->
        <div class="hero-bg-slider absolute inset-0 z-0">
            <div class="hero-bg-slide active" data-bg="{{ asset('images/hero/slide1.jpg') }}"></div>
            <div class="hero-bg-slide" data-bg="{{ asset('images/hero/slide2.jpg') }}"></div>
            <div class="hero-bg-slide" data-bg="{{ asset('images/hero/slide3.jpg') }}"></div>

            <div class="absolute inset-0 bg-gradient-to-b from-strait-navy/55 via-strait-navy/45 to-strait-navy/65"></div>
            <div class="absolute inset-0 grid-pattern opacity-30"></div>

            <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full blur-3xl animate-pulse-slow"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-strait-sky/20 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 2s;"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center pt-32 md:pt-36 pb-10 w-full">

            <div class="relative z-20 w-full">
                <div class="max-w-5xl mx-auto text-center px-4">

                    <!-- Slider Content -->
                    <div id="heroSliderContent" class="reveal active">
                        <div class="inline-flex items-center px-5 py-2.5 rounded-full bg-white/10 border border-white/20 mb-6 animate-fade-in shadow-lg">
                            <span class="w-2.5 h-2.5 bg-white rounded-full mr-2 animate-pulse"></span>
                            <span id="heroBadge" class="text-sm font-semibold text-strait-soft tracking-[0.18em]">
                                GLOBAL LOGISTICS SOLUTIONS
                            </span>
                        </div>

                        <h1 id="heroTitle" class="font-orbitron text-4xl md:text-6xl lg:text-7xl font-black mb-6 leading-tight">
                            <span class="block text-white">NAVIGATING</span>
                            <span class="block text-gradient">THE FUTURE</span>
                        </h1>

                        <p id="heroDesc" class="text-lg md:text-1xl text-strait-mist max-w-3xl mx-auto mb-10 font-light leading-relaxed">
                            Premium shipping and logistics services across the Strait.
                            Connecting continents with precision, speed, and reliability.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                            <a id="heroBtn1" href="#tracking" class="group relative px-8 py-4 bg-white text-strait-navy rounded-xl font-semibold overflow-hidden hover-lift shadow-lg">
                                <span class="relative z-10 flex items-center gap-2">
                                    TRACK SHIPMENT
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-white to-strait-soft opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </a>

                            <a id="heroBtn2" href="#services" class="px-8 py-4 border border-white/30 bg-white/5 rounded-xl font-semibold text-white hover:bg-white/10 transition-all hover-lift">
                                EXPLORE SERVICES
                            </a>
                        </div>
                    </div>

                    <!-- Dots -->
                    <div class="flex justify-center items-center gap-3 mt-10">
                        <button class="hero-dot active" data-slide="0"></button>
                        <button class="hero-dot" data-slide="1"></button>
                        <button class="hero-dot" data-slide="2"></button>
                    </div>

                    <!-- Arrows -->
                    <button id="heroPrev" class="absolute left-2 md:left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 border border-white/20 text-white hover:bg-white/20 transition-all z-30">
                        <i class="fas fa-chevron-left"></i>
                    </button>

                    <button id="heroNext" class="absolute right-2 md:right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 border border-white/20 text-white hover:bg-white/20 transition-all z-30">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Floating Stats -->
            <div class="hero-stats-wrap mt-20 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto reveal active">
                <div class="glass-effect rounded-2xl p-6 text-center hover-lift border border-white/10">
                    <div class="text-3xl font-orbitron font-bold text-white mb-1">500+</div>
                    <div class="text-sm text-strait-mist">Vessels Managed</div>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center hover-lift border border-white/10">
                    <div class="text-3xl font-orbitron font-bold text-strait-blue mb-1">50+</div>
                    <div class="text-sm text-strait-mist">Countries Served</div>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center hover-lift border border-white/10">
                    <div class="text-3xl font-orbitron font-bold text-strait-blue mb-1">99%</div>
                    <div class="text-sm text-strait-mist">On-Time Delivery</div>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center hover-lift border border-white/10">
                    <div class="text-3xl font-orbitron font-bold text-strait-blue mb-1">24/7</div>
                    <div class="text-sm text-strait-mist">Support Center</div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="hero-scroll-indicator animate-bounce">
            <div class="w-12 h-12 rounded-full border border-white/20 bg-white/10 backdrop-blur-md flex items-center justify-center shadow-lg">
                <i class="fas fa-chevron-down text-white text-lg"></i>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="relative py-24 bg-strait-navy">
        <div class="absolute inset-0 grid-pattern opacity-20"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <h2 class="font-orbitron text-4xl md:text-5xl font-bold mb-4">
                    OUR <span class="text-strait-blue">SERVICES</span>
                </h2>
                <p class="text-strait-silver max-w-2xl mx-auto">
                    Comprehensive maritime and logistics solutions tailored to your business needs
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="gradient-border p-8 rounded-2xl hover-lift reveal group">
                    <div class="w-16 h-16 bg-white/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-white/15 transition-colors border border-white/10">
                        <i class="fas fa-ship text-3xl text-strait-sky"></i>
                    </div>
                    <h3 class="font-orbitron text-xl font-bold mb-3 text-white">Ocean Freight</h3>
                    <p class="text-strait-silver mb-4">Full container load (FCL) and less than container load (LCL) shipping solutions worldwide with real-time tracking.</p>
                    <a href="#" class="text-white font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                        Learn More <i class="fas fa-arrow-right text-strait-sky"></i>
                    </a>
                </div>

                <!-- Service 2 -->
                <div class="gradient-border p-8 rounded-2xl hover-lift reveal group" style="transition-delay: 100ms;">
                    <div class="w-16 h-16 bg-strait-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-strait-blue/40 transition-colors">
                        <i class="fas fa-plane text-3xl text-strait-blue"></i>
                    </div>
                    <h3 class="font-orbitron text-xl font-bold mb-3 text-white">Air Freight</h3>
                    <p class="text-strait-silver mb-4">Express air cargo services for time-sensitive shipments with priority handling and customs clearance.</p>
                    <a href="#" class="text-strait-blue font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 3 -->
                <div class="gradient-border p-8 rounded-2xl hover-lift reveal group" style="transition-delay: 200ms;">
                    <div class="w-16 h-16 bg-strait-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-strait-blue/40 transition-colors">
                        <i class="fas fa-warehouse text-3xl text-strait-blue"></i>
                    </div>
                    <h3 class="font-orbitron text-xl font-bold mb-3 text-white">Warehousing</h3>
                    <p class="text-strait-silver mb-4">State-of-the-art storage facilities with inventory management, pick & pack, and distribution services.</p>
                    <a href="#" class="text-strait-blue font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 4 -->
                <div class="gradient-border p-8 rounded-2xl hover-lift reveal group">
                    <div class="w-16 h-16 bg-strait-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-strait-blue/40 transition-colors">
                        <i class="fas fa-truck text-3xl text-strait-blue"></i>
                    </div>
                    <h3 class="font-orbitron text-xl font-bold mb-3 text-white">Land Transport</h3>
                    <p class="text-strait-silver mb-4">Seamless inland transportation with dedicated fleet for container hauling and last-mile delivery.</p>
                    <a href="#" class="text-strait-blue font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 5 -->
                <div class="gradient-border p-8 rounded-2xl hover-lift reveal group" style="transition-delay: 100ms;">
                    <div class="w-16 h-16 bg-strait-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-strait-blue/40 transition-colors">
                        <i class="fas fa-boxes text-3xl text-strait-blue"></i>
                    </div>
                    <h3 class="font-orbitron text-xl font-bold mb-3 text-white">Project Cargo</h3>
                    <p class="text-strait-silver mb-4">Specialized handling for oversized, heavy-lift, and complex project cargo with end-to-end solutions.</p>
                    <a href="#" class="text-strait-blue font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 6 -->
                <div class="gradient-border p-8 rounded-2xl hover-lift reveal group" style="transition-delay: 200ms;">
                    <div class="w-16 h-16 bg-strait-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-strait-blue/40 transition-colors">
                        <i class="fas fa-file-contract text-3xl text-strait-blue"></i>
                    </div>
                    <h3 class="font-orbitron text-xl font-bold mb-3 text-white">Customs Broker</h3>
                    <p class="text-strait-silver mb-4">Expert customs clearance services ensuring compliance and speedy processing at all major ports.</p>
                    <a href="#" class="text-strait-blue font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section with Parallax -->
    <section id="about" class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-strait-navy to-strait-blue/30"></div>

        <!-- Animated Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 -left-20 w-96 h-96 bg-strait-blue/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-strait-cyan/10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="reveal">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-strait-blue/20 border border-strait-blue/40 mb-6">
                        <span class="text-sm font-medium text-strait-cyan tracking-wider">ABOUT US</span>
                    </div>
                    <h2 class="font-orbitron text-4xl md:text-5xl font-bold mb-6">
                        PIONEERING <span class="text-strait-blue">MARITIME</span> EXCELLENCE
                    </h2>
                    <p class="text-strait-silver text-lg mb-6 leading-relaxed">
                        Strait Shipping & Logistics - FZE is a premier maritime logistics company based in the heart of the world's busiest shipping lanes. With over two decades of experience, we've established ourselves as the bridge between continents.
                    </p>
                    <p class="text-strait-silver text-lg mb-8 leading-relaxed">
                        Our state-of-the-art fleet, combined with cutting-edge technology and a dedicated team of maritime professionals, ensures that your cargo reaches its destination safely, on time, every time.
                    </p>

                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-strait-blue text-xl"></i>
                            <span class="text-white font-medium">ISO 9001 Certified</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-strait-blue text-xl"></i>
                            <span class="text-white font-medium">IATA Accredited</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-strait-blue text-xl"></i>
                            <span class="text-white font-medium">FIATA Member</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-strait-blue text-xl"></i>
                            <span class="text-white font-medium">Green Logistics</span>
                        </div>
                    </div>

                    <a href="#contact" class="inline-flex items-center gap-2 px-8 py-4 bg-strait-blue rounded-lg font-semibold text-white hover:bg-strait-blue/80 transition-all hover-lift">
                        GET IN TOUCH <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="relative reveal">
                    <div class="relative rounded-2xl overflow-hidden glass-effect p-2">
                        <div class="aspect-square rounded-xl bg-gradient-to-br from-strait-blue/20 to-strait-navy flex items-center justify-center relative overflow-hidden">
                            <!-- Abstract Container Ship Visualization -->
                            <div class="absolute inset-0 grid-pattern opacity-50"></div>
                            <div class="container-ship relative z-10">
                                <i class="fas fa-ship text-9xl text-strait-blue/80"></i>
                            </div>
                            <!-- Decorative Elements -->
                            <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-strait-blue/30 to-transparent"></div>
                            <div class="absolute top-4 right-4 w-20 h-20 border-2 border-strait-cyan/30 rounded-full animate-spin" style="animation-duration: 10s;"></div>
                        </div>
                    </div>

                    <!-- Floating Badge -->
                    <div class="absolute -bottom-6 -left-6 glass-effect rounded-xl p-4 animate-float">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-strait-blue rounded-full flex items-center justify-center">
                                <i class="fas fa-award text-white text-xl"></i>
                            </div>
                            <div>
                                <div class="font-orbitron font-bold text-white">20+ Years</div>
                                <div class="text-sm text-strait-silver">Experience</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tracking Section -->
    <section id="tracking" class="relative py-24 bg-strait-navy">
        <div class="absolute inset-0 grid-pattern opacity-20"></div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 reveal">
                <h2 class="font-orbitron text-4xl md:text-5xl font-bold mb-4">
                    TRACK YOUR <span class="text-strait-blue">SHIPMENT</span>
                </h2>
                <p class="text-strait-silver">
                    Real-time tracking for your cargo across the globe
                </p>
            </div>

            <div class="glass-effect rounded-3xl p-8 md:p-12 reveal">
                <div class="flex flex-col md:flex-row gap-4 mb-8">
                    <input type="text" placeholder="Enter Container / Bill of Lading / Booking Number"
                        class="flex-1 px-6 py-4 bg-strait-navy/50 border border-strait-blue/30 rounded-xl text-white placeholder-strait-silver focus:outline-none focus:border-strait-blue transition-colors">
                    <button class="px-8 py-4 bg-strait-blue rounded-xl font-semibold text-white hover:bg-strait-blue/80 transition-all hover-lift flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i> TRACK NOW
                    </button>
                </div>

                <!-- Sample Tracking Result (Hidden by default, shown for demo) -->
                <div class="border-t border-strait-blue/20 pt-8 mt-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <div class="text-sm text-strait-silver mb-1">Shipment ID</div>
                            <div class="font-orbitron font-bold text-xl text-white">STR-2024-8842</div>
                        </div>
                        <div class="px-4 py-2 bg-green-500/20 border border-green-500/40 rounded-full">
                            <span class="text-green-400 font-semibold text-sm">IN TRANSIT</span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="relative mb-8">
                        <div class="h-2 bg-strait-navy rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-strait-blue to-strait-cyan w-3/4 rounded-full relative">
                                <div class="absolute right-0 top-1/2 transform -translate-y-1/2 w-4 h-4 bg-white rounded-full shadow-lg animate-pulse"></div>
                            </div>
                        </div>
                        <div class="flex justify-between mt-2 text-sm text-strait-silver">
                            <span>Shanghai, CN</span>
                            <span class="text-strait-cyan">At Sea</span>
                            <span>Dubai, UAE</span>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="space-y-4">
                        <div class="flex gap-4 items-start">
                            <div class="w-3 h-3 bg-strait-blue rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="font-semibold text-white">Departed Port of Loading</div>
                                <div class="text-sm text-strait-silver">Shanghai, China - March 28, 2024 08:30</div>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-3 h-3 bg-strait-blue rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="font-semibold text-white">Vessel Departed</div>
                                <div class="text-sm text-strait-silver">Container Ship MSC Gulsun - March 29, 2024 14:00</div>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-3 h-3 bg-strait-cyan rounded-full mt-2 flex-shrink-0 animate-pulse"></div>
                            <div>
                                <div class="font-semibold text-white">In Transit - Strait of Hormuz</div>
                                <div class="text-sm text-strait-silver">Expected: April 2, 2024 09:00</div>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start opacity-50">
                            <div class="w-3 h-3 bg-strait-slate rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="font-semibold text-white">Arrive Port of Destination</div>
                                <div class="text-sm text-strait-silver">Jebel Ali, Dubai - Expected April 3, 2024</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="relative py-24 bg-gradient-to-b from-strait-navy to-strait-blue/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16">
                <div class="reveal">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-strait-blue/20 border border-strait-blue/40 mb-6">
                        <span class="text-sm font-medium text-strait-cyan tracking-wider">CONTACT US</span>
                    </div>
                    <h2 class="font-orbitron text-4xl md:text-5xl font-bold mb-6">
                        LET'S <span class="text-strait-blue">CONNECT</span>
                    </h2>
                    <p class="text-strait-silver text-lg mb-8">
                        Ready to ship? Our logistics experts are available 24/7 to handle your inquiries and provide customized solutions.
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-strait-blue/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-strait-blue text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white mb-1">Headquarters</h4>
                                <p class="text-strait-silver">Strait Shipping Tower, Jebel Ali Free Zone<br>Dubai, United Arab Emirates</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-strait-blue/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-strait-blue text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white mb-1">Phone</h4>
                                <p class="text-strait-silver">+971 4 123 4567<br>+971 4 123 4568</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-strait-blue/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-strait-blue text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white mb-1">Email</h4>
                                <p class="text-strait-silver">info@straitshipping.ae<br>operations@straitshipping.ae</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="flex gap-4 mt-8">
                        <a href="#" class="w-12 h-12 bg-strait-blue/20 rounded-xl flex items-center justify-center text-strait-cyan hover:bg-strait-blue hover:text-white transition-all hover-lift">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-strait-blue/20 rounded-xl flex items-center justify-center text-strait-cyan hover:bg-strait-blue hover:text-white transition-all hover-lift">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-strait-blue/20 rounded-xl flex items-center justify-center text-strait-cyan hover:bg-strait-blue hover:text-white transition-all hover-lift">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-strait-blue/20 rounded-xl flex items-center justify-center text-strait-cyan hover:bg-strait-blue hover:text-white transition-all hover-lift">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>

                <div class="glass-effect rounded-3xl p-8 reveal">
                    <form class="space-y-6" onsubmit="event.preventDefault(); showNotification();">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-strait-cyan mb-2">First Name</label>
                                <input type="text" class="w-full px-4 py-3 bg-strait-navy/50 border border-strait-blue/30 rounded-xl text-white placeholder-strait-silver focus:outline-none focus:border-strait-blue transition-colors" placeholder="John">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-strait-cyan mb-2">Last Name</label>
                                <input type="text" class="w-full px-4 py-3 bg-strait-navy/50 border border-strait-blue/30 rounded-xl text-white placeholder-strait-silver focus:outline-none focus:border-strait-blue transition-colors" placeholder="Doe">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-strait-cyan mb-2">Email Address</label>
                            <input type="email" class="w-full px-4 py-3 bg-strait-navy/50 border border-strait-blue/30 rounded-xl text-white placeholder-strait-silver focus:outline-none focus:border-strait-blue transition-colors" placeholder="john@company.com">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-strait-cyan mb-2">Company</label>
                            <input type="text" class="w-full px-4 py-3 bg-strait-navy/50 border border-strait-blue/30 rounded-xl text-white placeholder-strait-silver focus:outline-none focus:border-strait-blue transition-colors" placeholder="Your Company Name">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-strait-cyan mb-2">Service Required</label>
                            <select class="w-full px-4 py-3 bg-strait-navy/50 border border-strait-blue/30 rounded-xl text-white focus:outline-none focus:border-strait-blue transition-colors">
                                <option value="">Select a Service</option>
                                <option value="ocean">Ocean Freight</option>
                                <option value="air">Air Freight</option>
                                <option value="land">Land Transport</option>
                                <option value="warehousing">Warehousing</option>
                                <option value="project">Project Cargo</option>
                                <option value="customs">Customs Brokerage</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-strait-cyan mb-2">Message</label>
                            <textarea rows="4" class="w-full px-4 py-3 bg-strait-navy/50 border border-strait-blue/30 rounded-xl text-white placeholder-strait-silver focus:outline-none focus:border-strait-blue transition-colors" placeholder="Tell us about your shipping requirements..."></textarea>
                        </div>

                        <button type="submit" class="w-full py-4 bg-strait-blue rounded-xl font-semibold text-white hover:bg-strait-blue/80 transition-all hover-lift flex items-center justify-center gap-2">
                            SEND MESSAGE <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-strait-navy border-t border-strait-blue/20 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div>
                    <a href="{{ url('/') }}" class="flex items-start gap-4 mb-6">
                        <div class="bg-white rounded-2xl p-2 shadow-lg shrink-0">
                            <img src="{{ asset('images/logo.png') }}" alt="Strait Shipping & Logistics - FZE" class="h-14 w-auto object-contain">
                        </div>
                        <div>
                            <h3 class="font-orbitron font-bold text-xl text-white leading-tight">Strait Shipping & Logistics</h3>
                            <p class="text-sm text-strait-mist tracking-[0.25em] mt-1">FZE</p>
                        </div>
                    </a>
                    <p class="text-strait-silver text-sm leading-relaxed">
                        Your trusted partner in global logistics. Connecting businesses worldwide through innovative shipping solutions.
                    </p>
                </div>

                <div>
                    <h4 class="font-orbitron font-semibold text-white mb-4">QUICK LINKS</h4>
                    <ul class="space-y-2 text-sm text-strait-silver">
                        <li><a href="#home" class="hover:text-strait-blue transition">Home</a></li>
                        <li><a href="#services" class="hover:text-strait-blue transition">Services</a></li>
                        <li><a href="#about" class="hover:text-strait-blue transition">About Us</a></li>
                        <li><a href="#tracking" class="hover:text-strait-blue transition">Track Shipment</a></li>
                        <li><a href="#contact" class="hover:text-strait-blue transition">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-orbitron font-semibold text-white mb-4">SERVICES</h4>
                    <ul class="space-y-2 text-sm text-strait-silver">
                        <li><a href="#" class="hover:text-strait-blue transition">Ocean Freight</a></li>
                        <li><a href="#" class="hover:text-strait-blue transition">Air Freight</a></li>
                        <li><a href="#" class="hover:text-strait-blue transition">Land Transport</a></li>
                        <li><a href="#" class="hover:text-strait-blue transition">Warehousing</a></li>
                        <li><a href="#" class="hover:text-strait-blue transition">Project Cargo</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-orbitron font-semibold text-white mb-4">NEWSLETTER</h4>
                    <p class="text-strait-silver text-sm mb-4">Subscribe for logistics insights and updates</p>
                    <form class="flex gap-2" onsubmit="event.preventDefault();">
                        <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 bg-strait-navy/50 border border-strait-blue/30 rounded-lg text-sm text-white placeholder-strait-silver focus:outline-none focus:border-strait-blue">
                        <button class="px-4 py-2 bg-strait-blue rounded-lg text-white hover:bg-strait-blue/80 transition">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-strait-blue/20 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-strait-silver text-sm">
                    © 2024 Strait Shipping & Logistics - FZE. All rights reserved.
                </p>
                <div class="flex gap-6 text-sm text-strait-silver">
                    <a href="#" class="hover:text-strait-blue transition">Privacy Policy</a>
                    <a href="#" class="hover:text-strait-blue transition">Terms of Service</a>
                    <a href="#" class="hover:text-strait-blue transition">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Notification Toast -->
    <div id="notification" class="fixed bottom-4 right-4 bg-strait-blue text-white px-6 py-4 rounded-xl shadow-2xl transform translate-y-20 opacity-0 transition-all duration-300 z-50 flex items-center gap-3">
        <i class="fas fa-check-circle text-2xl"></i>
        <div>
            <div class="font-semibold">Message Sent!</div>
            <div class="text-sm text-strait-cyan">We'll get back to you within 24 hours.</div>
        </div>
    </div>

    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
                navbar.style.background = 'rgba(9, 39, 80, 0.95)';
            } else {
                navbar.classList.remove('shadow-lg');
                navbar.style.background = 'rgba(9, 39, 80, 0.7)';
            }
        });

        // Reveal Animation on Scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

        // Smooth Scroll for Navigation Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('mobile-menu').classList.add('hidden');
                }
            });
        });

        // Notification Function
        function showNotification() {
            const notification = document.getElementById('notification');
            notification.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                notification.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }

        // Parallax Effect for Hero
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.parallax-back');
            parallaxElements.forEach(el => {
                const speed = 0.5;
                el.style.transform = `translateY(${scrolled * speed}px)`;
            });
        });

        // Add typing effect to hero subtitle (optional enhancement)
        const subtitle = document.querySelector('#home p');
        if (subtitle) {
            subtitle.style.opacity = '0';
            setTimeout(() => {
                subtitle.style.transition = 'opacity 1s ease';
                subtitle.style.opacity = '1';
            }, 500);
        }

        // hero slider js
        document.addEventListener('DOMContentLoaded', function() {
            const bgSlides = document.querySelectorAll('.hero-bg-slide');

            bgSlides.forEach(slide => {
                const bg = slide.getAttribute('data-bg');
                if (bg) {
                    slide.style.backgroundImage = `url("${bg}")`;
                }
            });

            const dots = document.querySelectorAll('.hero-dot');
            const prevBtn = document.getElementById('heroPrev');
            const nextBtn = document.getElementById('heroNext');

            const badge = document.getElementById('heroBadge');
            const title = document.getElementById('heroTitle');
            const desc = document.getElementById('heroDesc');
            const btn1 = document.getElementById('heroBtn1');
            const btn2 = document.getElementById('heroBtn2');
            const contentWrap = document.getElementById('heroSliderContent');

            const slides = [{
                    badge: 'GLOBAL LOGISTICS SOLUTIONS',
                    titleTop: 'NAVIGATING',
                    titleBottom: 'THE FUTURE',
                    desc: 'Premium shipping and logistics services across the Strait. Connecting continents with precision, speed, and reliability.',
                    btn1Text: 'TRACK SHIPMENT',
                    btn1Link: '#tracking',
                    btn2Text: 'EXPLORE SERVICES',
                    btn2Link: '#services'
                },
                {
                    badge: 'OCEAN • AIR • LAND FREIGHT',
                    titleTop: 'DELIVERING',
                    titleBottom: 'WORLDWIDE',
                    desc: 'From sea freight to air cargo and land transport, we move your business forward with trusted global logistics support.',
                    btn1Text: 'OUR SERVICES',
                    btn1Link: '#services',
                    btn2Text: 'CONTACT US',
                    btn2Link: '#contact'
                },
                {
                    badge: 'FAST • SECURE • RELIABLE',
                    titleTop: 'SMART',
                    titleBottom: 'LOGISTICS',
                    desc: 'Efficient freight handling, project cargo, customs support, and end-to-end shipping solutions designed for modern trade.',
                    btn1Text: 'GET IN TOUCH',
                    btn1Link: '#contact',
                    btn2Text: 'LEARN MORE',
                    btn2Link: '#about'
                }
            ];

            let current = 0;
            let autoSlide;

            function updateSlide(index) {
                contentWrap.classList.add('is-changing');

                setTimeout(() => {
                    bgSlides.forEach((slide, i) => {
                        slide.classList.toggle('active', i === index);
                    });

                    dots.forEach((dot, i) => {
                        dot.classList.toggle('active', i === index);
                    });

                    badge.textContent = slides[index].badge;

                    title.innerHTML = `
                <span class="block text-white">${slides[index].titleTop}</span>
                <span class="block text-gradient">${slides[index].titleBottom}</span>
            `;

                    desc.textContent = slides[index].desc;

                    btn1.innerHTML = `
                <span class="relative z-10 flex items-center gap-2">
                    ${slides[index].btn1Text}
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-white to-strait-soft opacity-0 group-hover:opacity-100 transition-opacity"></div>
            `;
                    btn1.setAttribute('href', slides[index].btn1Link);

                    btn2.textContent = slides[index].btn2Text;
                    btn2.setAttribute('href', slides[index].btn2Link);

                    contentWrap.classList.remove('is-changing');
                }, 220);

                current = index;
            }

            function nextSlide() {
                let next = current + 1;
                if (next >= slides.length) next = 0;
                updateSlide(next);
            }

            function prevSlide() {
                let prev = current - 1;
                if (prev < 0) prev = slides.length - 1;
                updateSlide(prev);
            }

            function startAutoSlide() {
                autoSlide = setInterval(nextSlide, 5000);
            }

            function resetAutoSlide() {
                clearInterval(autoSlide);
                startAutoSlide();
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    resetAutoSlide();
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    resetAutoSlide();
                });
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    updateSlide(index);
                    resetAutoSlide();
                });
            });

            updateSlide(0);
            startAutoSlide();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.getElementById('navbar');

            function handleNavbarScroll() {
                if (!navbar) return;

                if (window.scrollY <= 0) {
                    navbar.classList.remove('nav-scrolled');
                } else {
                    navbar.classList.add('nav-scrolled');
                }
            }

            handleNavbarScroll();
            window.addEventListener('scroll', handleNavbarScroll);
        });
    </script>
</body>

</html>