<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About BC Agrotronics - Century of Excellence in Plantation Technology | Sri Lanka's Premier Agricultural Engineering</title>
    <meta name="description" content="Discover BC Agrotronics' century-long legacy of excellence in Sri Lanka's plantation sector. From tea industry pioneers to modern agricultural innovators, we've been transforming plantations since 1981.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php $current_page = 'about.php'; ?>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'crimson': '#DC2626',
                        'crimson-dark': '#B91C1C',
                        'forest': '#1B4332',
                        'forest-light': '#2D5A46',
                        'sage': '#52796F',
                        'mint': '#84A98C',
                        'cream': '#F7F3E9',
                        'gold': '#F59E0B',
                        'earth': '#8B5A2B',
                        'charcoal': '#1F2937'
                    },
                    fontFamily: {
                        'primary': ['Inter', 'sans-serif'],
                        'display': ['Space Grotesk', 'sans-serif']
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s ease-in-out infinite',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'slide-in-left': 'slideInLeft 1s ease-out',
                        'slide-in-right': 'slideInRight 1s ease-out',
                        'fade-in-up': 'fadeInUp 0.8s ease-out',
                        'scale-in': 'scaleIn 0.6s ease-out',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'parallax': 'parallax 20s linear infinite',
                        'typewriter': 'typewriter 4s steps(40) 1s forwards'
                    }
                }
            }
        }
    </script>
    <style>
        .hero-about-bg {
            background: 
                linear-gradient(135deg, rgba(27, 67, 50, 0.92) 0%, rgba(220, 38, 38, 0.3) 100%),
                radial-gradient(circle at 30% 40%, rgba(245, 158, 11, 0.15) 0%, transparent 50%),
                url('images/site/about/about1.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 70vh;
            position: relative;
            overflow: hidden;
        }

        .timeline-line {
            background: linear-gradient(180deg, #DC2626 0%, #F59E0B 50%, #1B4332 100%);
        }

        .milestone-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .heritage-pattern {
            background-image: 
                radial-gradient(circle at 25px 25px, rgba(220, 38, 38, 0.1) 2px, transparent 2px),
                radial-gradient(circle at 75px 75px, rgba(27, 67, 50, 0.1) 2px, transparent 2px);
            background-size: 100px 100px;
        }

        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        @keyframes typewriter {
            from { width: 0; }
            to { width: 100%; }
        }

        @keyframes parallax {
            0% { transform: translateX(-100px); }
            100% { transform: translateX(100px); }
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

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-delay-100 { animation-delay: 0.1s; }
        .animate-delay-200 { animation-delay: 0.2s; }
        .animate-delay-300 { animation-delay: 0.3s; }
        .animate-delay-400 { animation-delay: 0.4s; }
        .animate-delay-500 { animation-delay: 0.5s; }
        .animate-delay-600 { animation-delay: 0.6s; }
        .animate-delay-700 { animation-delay: 0.7s; }

        .glass-morphism {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hover-lift:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .section-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .section-reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .heritage-number {
            background: linear-gradient(135deg, #DC2626, #F59E0B);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 4rem;
            font-weight: 900;
        }

        @media (max-width: 768px) {
            .hero-about-bg {
                min-height: 50vh;
                background-attachment: scroll;
            }
            
            .text-6xl {
                font-size: 2.5rem;
            }
            
            .text-5xl {
                font-size: 2rem;
            }
            
            .heritage-number {
                font-size: 2.5rem;
            }
            
            .grid-cols-3 {
                grid-template-columns: 1fr;
            }
            
            .lg\:grid-cols-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="bg-cream text-charcoal overflow-x-hidden pt-20">
        <!-- Hero Section -->
    <section class="hero-about-bg flex items-center justify-center relative">
        <div class="absolute inset-0 bg-gradient-to-r from-forest/80 to-transparent"></div>
        
        <!-- Floating elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-2 h-2 bg-gold rounded-full animate-float opacity-60"></div>
            <div class="absolute top-40 right-20 w-3 h-3 bg-crimson rounded-full animate-float opacity-40" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-32 left-1/4 w-2 h-2 bg-mint rounded-full animate-float opacity-50" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-20 right-1/3 w-4 h-4 bg-sage rounded-full animate-float opacity-30" style="animation-delay: 0.5s;"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="max-w-4xl mx-auto">
                <!-- Badge -->
                <div class="mb-8 animate-fade-in-up">
                    <span class="inline-flex items-center px-6 py-3 glass-morphism rounded-full text-white text-sm font-semibold">
                        <i class="fas fa-crown mr-2 text-gold"></i>
                        A Century of Excellence
                    </span>
                </div>
                
                <!-- Main Title -->
                <h1 class="text-6xl md:text-8xl font-display font-black text-white mb-8 animate-fade-in-up animate-delay-200">
                    Our <span class="bg-gradient-to-r from-gold to-crimson bg-clip-text text-transparent">Legacy</span>
                </h1>
                
                <!-- Subtitle -->
                <p class="text-xl md:text-2xl text-white/90 mb-12 font-light leading-relaxed animate-fade-in-up animate-delay-400">
                    Pioneering Sri Lanka's plantation revolution since 1981 with unmatched expertise and innovation
                </p>
                
                <!-- Scroll Indicator -->
                <div class="animate-fade-in-up animate-delay-600">
                    <div class="inline-flex flex-col items-center text-white/80">
                        <span class="text-sm font-medium mb-2">Discover Our Journey</span>
                        <div class="w-6 h-10 border-2 border-white/40 rounded-full flex justify-center">
                            <div class="w-1 h-3 bg-white/60 rounded-full mt-2 animate-bounce"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Heritage Stats -->
    <section class="py-16 bg-white relative">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center animate-scale-in">
                    <div class="heritage-number mb-4">100+</div>
                    <h3 class="text-lg font-display font-bold text-charcoal mb-2">Years of Combined Experience</h3>
                    <p class="text-gray-600 text-sm">Unmatched industry expertise</p>
                </div>
                
                <div class="text-center animate-scale-in animate-delay-200">
                    <div class="heritage-number mb-4">200+</div>
                    <h3 class="text-lg font-display font-bold text-charcoal mb-2">Plantations Transformed</h3>
                    <p class="text-gray-600 text-sm">Revolution across Sri Lanka</p>
                </div>
                
                <div class="text-center animate-scale-in animate-delay-400">
                    <div class="heritage-number mb-4">42</div>
                    <h3 class="text-lg font-display font-bold text-charcoal mb-2">Years Since Incorporation</h3>
                    <p class="text-gray-600 text-sm">Four decades of excellence</p>
                </div>
                
                <div class="text-center animate-scale-in animate-delay-600">
                    <div class="heritage-number mb-4">1st</div>
                    <h3 class="text-lg font-display font-bold text-charcoal mb-2">Pioneer in Technology</h3>
                    <p class="text-gray-600 text-sm">First to introduce innovations</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="py-24 bg-gradient-to-br from-cream to-white section-reveal">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="animate-slide-in-left">
                    <h2 class="text-5xl font-display font-bold text-charcoal mb-8">
                        The BC Agrotronics Story
                    </h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-crimson to-gold mb-8"></div>
                    
                    <div class="space-y-6 text-gray-700 leading-relaxed">
                        <p class="text-lg font-light">
                            As a distinguished veteran of the plantation sector, BC Agrotronics possesses over a century of combined experience and expertise within the sector. Widely regarded as a pioneer of the tea industry, the Company was incorporated in 1981 with the primary goal of fulfilling the interests of the thriving tea industry.
                        </p>
                        
                        <p class="text-lg font-light">
                            Thereafter having diversified into the rubber industry, the Company now specializes in providing a variety of products and services to uplift the tea industry of Sri Lanka. With a vision of giving a new lease of life to the Plantation Sector by 2025, the Company aims to explore new technology that boosts the productivity and profitability of these thriving sectors.
                        </p>
                        
                        <div class="bg-gradient-to-r from-forest/5 to-crimson/5 p-6 rounded-2xl border-l-4 border-gradient-to-b from-crimson to-gold">
                            <p class="text-lg font-medium text-charcoal italic">
                                "Regarded as one of Sri Lanka's premier export verticals, the tea industry is still a major foreign income earner of the country."
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="animate-slide-in-right">
                    <div class="relative">
                        <div class="absolute -top-4 -left-4 w-full h-full bg-gradient-to-br from-crimson/20 to-gold/20 rounded-3xl"></div>
                        <img src="images/site/about/about2.jpg" alt="BC Agrotronics Heritage" class="relative w-full rounded-3xl shadow-2xl">
                        
                        <!-- Floating badge -->
                        <div class="absolute -bottom-6 -right-6 glass-morphism text-white p-6 rounded-2xl">
                            <div class="text-3xl font-display font-bold">1981</div>
                            <div class="text-sm">Est.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="py-24 bg-white heritage-pattern section-reveal">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-display font-bold text-charcoal mb-6">Our Journey Through Time</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-crimson to-gold mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto font-light">
                    Milestones that shaped Sri Lanka's plantation industry
                </p>
            </div>
            
            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-1/2 transform -translate-x-1/2 w-1 h-full timeline-line rounded-full"></div>
                
                <div class="space-y-16">
                    <!-- 1981 Milestone -->
                    <div class="relative flex items-center animate-fade-in-up">
                        <div class="w-1/2 pr-8 text-right">
                            <div class="milestone-card p-8 rounded-3xl shadow-xl hover-lift transition-all duration-500">
                                <div class="text-4xl font-display font-bold text-crimson mb-4">1981</div>
                                <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Company Incorporation</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    BC Agrotronics was incorporated with the primary goal of fulfilling the interests of Sri Lanka's thriving tea industry, marking the beginning of our revolutionary journey.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Timeline dot -->
                        <div class="absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-crimson border-4 border-white rounded-full shadow-lg"></div>
                        
                        <div class="w-1/2 pl-8">
                            <img src="images/site/about/about3.jpg" alt="1981 Milestone" class="rounded-2xl shadow-xl w-full max-w-md">
                        </div>
                    </div>
                    
                    <!-- Innovation Milestone -->
                    <div class="relative flex items-center animate-fade-in-up animate-delay-200">
                        <div class="w-1/2 pr-8">
                            <img src="images/site/about/about4.jpg" alt="Innovation Milestone" class="rounded-2xl shadow-xl w-full max-w-md ml-auto">
                        </div>
                        
                        <!-- Timeline dot -->
                        <div class="absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-gold border-4 border-white rounded-full shadow-lg"></div>
                        
                        <div class="w-1/2 pl-8">
                            <div class="milestone-card p-8 rounded-3xl shadow-xl hover-lift transition-all duration-500">
                                <div class="text-4xl font-display font-bold text-gold mb-4">Innovation</div>
                                <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Revolutionary Technology</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Introduction of the Super Shizuoka Electronic Colour Separator revolutionized the end-to-end Tea Production Process, transforming over 200 plantations across the country.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Expansion Milestone -->
                    <div class="relative flex items-center animate-fade-in-up animate-delay-400">
                        <div class="w-1/2 pr-8 text-right">
                            <div class="milestone-card p-8 rounded-3xl shadow-xl hover-lift transition-all duration-500">
                                <div class="text-4xl font-display font-bold text-forest mb-4">Expansion</div>
                                <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Diversification</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Strategic expansion into the rubber industry, providing technologically advanced services and comprehensive support to enhance productivity and profitability.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Timeline dot -->
                        <div class="absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-forest border-4 border-white rounded-full shadow-lg"></div>
                        
                        <div class="w-1/2 pl-8">
                            <img src="images/site/about/about5.jpg" alt="Expansion Milestone" class="rounded-2xl shadow-xl w-full max-w-md">
                        </div>
                    </div>
                    
                    <!-- Future Vision -->
                    <div class="relative flex items-center animate-fade-in-up animate-delay-600">
                        <div class="w-1/2 pr-8">
                            <img src="images/site/about/about6.jpg" alt="Future Vision" class="rounded-2xl shadow-xl w-full max-w-md ml-auto">
                        </div>
                        
                        <!-- Timeline dot -->
                        <div class="absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-gradient-to-r from-crimson to-gold border-4 border-white rounded-full shadow-lg"></div>
                        
                        <div class="w-1/2 pl-8">
                            <div class="milestone-card p-8 rounded-3xl shadow-xl hover-lift transition-all duration-500">
                                <div class="text-4xl font-display font-bold bg-gradient-to-r from-crimson to-gold bg-clip-text text-transparent mb-4">2024</div>
                                <h3 class="text-2xl font-display font-bold text-charcoal mb-4">MEYER Arrival</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Giving a new lease of life to the Plantation Sector by 2025, exploring cutting-edge technology that boosts productivity and profitability of Sri Lanka's thriving agricultural sectors.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- 2025 Goals -->
                    <div class="relative flex items-center animate-fade-in-up animate-delay-400">
                        <div class="w-1/2 pr-8 text-right">
                            <div class="milestone-card p-8 rounded-3xl shadow-xl hover-lift transition-all duration-500">
                                <div class="text-4xl font-display font-bold text-forest mb-4">PRESENT</div>
                                <h3 class="text-2xl font-display font-bold text-charcoal mb-4">2025</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Introducing the most advanced AI-integrated color sorting machines with amazing sorting capabilities, brought to the Sri Lankan market for the first time.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Timeline dot -->
                        <div class="absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-forest border-4 border-white rounded-full shadow-lg"></div>
                        
                        <div class="w-1/2 pl-8">
                            <img src="images/site/about/about7.jpg" alt="Expansion Milestone" class="rounded-2xl shadow-xl w-full max-w-md">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Partnership -->
    <section class="py-24 bg-gradient-to-br from-charcoal to-forest text-white parallax-bg section-reveal" style="background-image: linear-gradient(rgba(31, 41, 55, 0.9), rgba(27, 67, 50, 0.9)), url('images/site/about/about7.jpg');">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="animate-slide-in-left">
                    <h2 class="text-5xl font-display font-bold mb-8">
                        Global <span class="text-gold">Partnerships</span>
                    </h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-crimson to-gold mb-8"></div>
                    
                    <div class="space-y-6">
                        <p class="text-xl font-light text-white/90 leading-relaxed">
                            BC Agrotronics is proud to collaborate with Meyer Opto Electronics China, bringing world-class technology solutions to Sri Lanka's plantation sector. This strategic partnership enables us to offer cutting-edge equipment that meets international standards.
                        </p>
                        
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                            <h4 class="text-2xl font-display font-bold text-gold mb-4">Partnership Benefits</h4>
                            <ul class="space-y-3 text-white/90">
                                <li class="flex items-center">
                                    <div class="w-2 h-2 bg-crimson rounded-full mr-3"></div>
                                    Access to latest agricultural technology
                                </li>
                                <li class="flex items-center">
                                    <div class="w-2 h-2 bg-gold rounded-full mr-3"></div>
                                    International quality standards
                                </li>
                                <li class="flex items-center">
                                    <div class="w-2 h-2 bg-mint rounded-full mr-3"></div>
                                    Competitive pricing for premium equipment
                                </li>
                                <li class="flex items-center">
                                    <div class="w-2 h-2 bg-sage rounded-full mr-3"></div>
                                    Comprehensive technical support
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="animate-slide-in-right">
                    <div class="relative">
                        <!-- Technology showcase -->
                        <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 border border-white/20">
                            <div class="text-center mb-8">
                                <div class="w-20 h-20 bg-gradient-to-br from-gold to-crimson rounded-2xl flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-microchip text-white text-3xl"></i>
                                </div>
                                <h3 class="text-3xl font-display font-bold mb-4">MEYER Tea Color Sorters</h3>
                                <p class="text-white/80 text-lg">AI Driven Tea Colour Sorter</p>
                            </div>
                            
                            <div class="space-y-4 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-white/70">Cleaning Efficiency</span>
                                    <span class="text-gold font-bold">99.9%</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Plantations Served</span>
                                    <span class="text-gold font-bold">200+</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Damage Reduction</span>
                                    <span class="text-gold font-bold">95%</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Value Enhancement</span>
                                    <span class="text-gold font-bold">Maximized</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Excellence -->
    <section class="py-24 bg-white section-reveal">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-display font-bold text-charcoal mb-6">Our Expert Team</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-crimson to-gold mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto font-light">
                    Highly skilled engineers and technicians working around the clock
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-12">
                <div class="text-center animate-fade-in-up">
                    <div class="w-32 h-32 bg-gradient-to-br from-crimson to-crimson-dark rounded-full flex items-center justify-center mx-auto mb-8 shadow-2xl">
                        <i class="fas fa-user-tie text-white text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Professional Engineers</h3>
                    <p class="text-gray-600 leading-relaxed">Experienced engineers with deep expertise in plantation machinery and agricultural systems</p>
                </div>
                
                <div class="text-center animate-fade-in-up animate-delay-200">
                    <div class="w-32 h-32 bg-gradient-to-br from-forest to-sage rounded-full flex items-center justify-center mx-auto mb-8 shadow-2xl">
                        <i class="fas fa-tools text-white text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Skilled Technicians</h3>
                    <p class="text-gray-600 leading-relaxed">Expert technicians providing installation, maintenance, and repair services nationwide</p>
                </div>
                
                <div class="text-center animate-fade-in-up animate-delay-400">
                    <div class="w-32 h-32 bg-gradient-to-br from-gold to-earth rounded-full flex items-center justify-center mx-auto mb-8 shadow-2xl">
                        <i class="fas fa-headset text-white text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Support Specialists</h3>
                    <p class="text-gray-600 leading-relaxed">Dedicated support team ensuring optimal performance and customer satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision 2025 -->
    <section class="py-24 bg-gradient-to-br from-cream to-mint/20 section-reveal">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-5xl font-display font-bold text-charcoal mb-8 animate-fade-in-up">
                    Vision <span class="text-gold">2025</span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-crimson to-gold mx-auto mb-12"></div>
                
                <div class="bg-white rounded-3xl shadow-2xl p-12 animate-scale-in">
                    <div class="text-6xl mb-8">🌱</div>
                    <h3 class="text-3xl font-display font-bold text-charcoal mb-8">
                        Giving New Life to Sri Lanka's Plantation Sector
                    </h3>
                    
                    <p class="text-xl text-gray-600 mb-12 font-light leading-relaxed">
                        Our vision extends beyond traditional boundaries, embracing innovation and sustainability to transform Sri Lanka's agricultural landscape. By 2025, we aim to revolutionize plantation productivity through cutting-edge technology and sustainable practices.
                    </p>
                    
                    <div class="grid md:grid-cols-3 gap-8 mb-12">
                        <div class="bg-gradient-to-br from-crimson/10 to-crimson/5 rounded-2xl p-6">
                            <div class="w-16 h-16 bg-crimson rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-chart-line text-white text-2xl"></i>
                            </div>
                            <h4 class="text-xl font-display font-bold text-charcoal mb-3">Productivity</h4>
                            <p class="text-gray-600 text-sm">Enhancing output through advanced machinery and optimized processes</p>
                        </div>
                        
                        <div class="bg-gradient-to-br from-forest/10 to-forest/5 rounded-2xl p-6">
                            <div class="w-16 h-16 bg-forest rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-dollar-sign text-white text-2xl"></i>
                            </div>
                            <h4 class="text-xl font-display font-bold text-charcoal mb-3">Profitability</h4>
                            <p class="text-gray-600 text-sm">Maximizing returns through efficient operations and quality enhancement</p>
                        </div>
                        
                        <div class="bg-gradient-to-br from-gold/10 to-gold/5 rounded-2xl p-6">
                            <div class="w-16 h-16 bg-gold rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-leaf text-white text-2xl"></i>
                            </div>
                            <h4 class="text-xl font-display font-bold text-charcoal mb-3">Sustainability</h4>
                            <p class="text-gray-600 text-sm">Implementing eco-friendly solutions for long-term viability</p>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-forest to-crimson text-white rounded-2xl p-8">
                        <h4 class="text-2xl font-display font-bold mb-4">Our Commitment</h4>
                        <p class="text-lg font-light">
                            "To remain at the forefront of agricultural innovation, continuously exploring new technologies that will shape the future of Sri Lanka's plantation industry."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="py-24 bg-gradient-to-br from-charcoal via-forest to-black text-white relative overflow-hidden">
        <!-- Floating particles -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-2 h-2 bg-gold rounded-full animate-float opacity-60"></div>
            <div class="absolute top-40 right-20 w-3 h-3 bg-crimson rounded-full animate-float opacity-40" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-32 left-1/4 w-2 h-2 bg-mint rounded-full animate-float opacity-50" style="animation-delay: 2s;"></div>
        </div>
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-5xl md:text-6xl font-display font-bold mb-8 animate-fade-in-up">
                    Partner With <span class="text-gold">Excellence</span>
                </h2>
                <p class="text-xl mb-12 font-light text-white/90 animate-fade-in-up animate-delay-200">
                    Join the hundreds of plantations that have transformed their operations with BC Agrotronics
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center animate-fade-in-up animate-delay-400">
                    <button class="bg-crimson hover:bg-crimson-dark text-white px-10 py-5 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-phone mr-2"></i>
                        Contact Us Today
                    </button>
                    <button class="border-2 border-white/30 hover:bg-white hover:text-forest text-white px-10 py-5 rounded-xl text-lg font-semibold transition-all duration-300">
                        <i class="fas fa-download mr-2"></i>
                        Download Brochure
                    </button>
                </div>
                
                <!-- Contact Info -->
                <div class="grid md:grid-cols-3 gap-8 mt-16">
                    <div class="glass-morphism rounded-2xl p-6 animate-fade-in-up animate-delay-500">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-map-marker-alt text-white text-xl"></i>
                        </div>
                        <h4 class="text-lg font-display font-bold mb-2">Head Office</h4>
                        <p class="text-white/80">Bartleet House, 65, Braybrooke Place<br>Colombo 02, Sri Lanka</p>
                    </div>
                    
                    <div class="glass-morphism rounded-2xl p-6 animate-fade-in-up animate-delay-600">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-phone text-white text-xl"></i>
                        </div>
                        <h4 class="text-lg font-display font-bold mb-2">Phone</h4>
                        <p class="text-white/80">+94 11 2422331</p>
                    </div>
                    
                    <div class="glass-morphism rounded-2xl p-6 animate-fade-in-up animate-delay-700">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-envelope text-white text-xl"></i>
                        </div>
                        <h4 class="text-lg font-display font-bold mb-2">Email</h4>
                        <p class="text-white/80">info@bartleet.com<br>support@bartleet.com</p>
                    </div>
                </div>
                
                <!-- Business Hours -->
                <div class="mt-12 glass-morphism rounded-2xl p-6 max-w-md mx-auto animate-fade-in-up animate-delay-800">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-white text-xl"></i>
                    </div>
                    <h4 class="text-lg font-display font-bold mb-2">Business Hours</h4>
                    <p class="text-white/80">
                        Mon–Fri: 9:00 AM–5:00 PM<br>
                        Saturday, Sunday: Closed
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript -->
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start',
                        inline: 'nearest'
                    });
                }
            });
        });

        // Intersection Observer for reveal animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                }
            });
        }, observerOptions);

        // Observe all sections with reveal class
        document.querySelectorAll('.section-reveal').forEach(el => {
            observer.observe(el);
        });

        // Counter animation for heritage stats
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 80;
            const timer = setInterval(() => {
                current += increment;
                if (target === 100) {
                    element.textContent = Math.floor(current) + '+';
                } else if (target === 200) {
                    element.textContent = Math.floor(current) + '+';
                } else if (target === 42) {
                    element.textContent = Math.floor(current);
                } else {
                    element.textContent = '1st';
                }
                
                if (current >= target) {
                    if (target === 100) {
                        element.textContent = '100+';
                    } else if (target === 200) {
                        element.textContent = '200+';
                    } else if (target === 42) {
                        element.textContent = '42';
                    } else {
                        element.textContent = '1st';
                    }
                    clearInterval(timer);
                }
            }, 20);
        }

        // Trigger counter animation when stats section is visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const heritageNumbers = entry.target.querySelectorAll('.heritage-number');
                    heritageNumbers.forEach((stat, index) => {
                        setTimeout(() => {
                            if (index === 0) animateCounter(stat, 100);
                            else if (index === 1) animateCounter(stat, 200);
                            else if (index === 2) animateCounter(stat, 42);
                            else stat.textContent = '1st';
                        }, index * 200);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        // Observe heritage stats section
        const heritageSection = document.querySelector('section:nth-of-type(2)');
        if (heritageSection) {
            statsObserver.observe(heritageSection);
        }

        // Parallax effect for hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.hero-about-bg');
            const parallaxBgs = document.querySelectorAll('.parallax-bg');
            
            if (parallax && window.innerWidth > 768) {
                const speed = scrolled * 0.3;
                parallax.style.transform = `translateY(${speed}px)`;
            }
            
            parallaxBgs.forEach(bg => {
                if (window.innerWidth > 768) {
                    const rect = bg.getBoundingClientRect();
                    const speed = (window.innerHeight - rect.top) * 0.1;
                    bg.style.backgroundPosition = `center ${speed}px`;
                }
            });
        });

        // Timeline animation on scroll
        const timelineObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.2 });

        document.querySelectorAll('.milestone-card').forEach(card => {
            card.parentElement.style.opacity = '0';
            card.parentElement.style.transform = 'translateY(30px)';
            card.parentElement.style.transition = 'all 0.8s ease';
            timelineObserver.observe(card.parentElement);
        });

        // Enhanced hover effects
        document.querySelectorAll('.hover-lift').forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-12px) scale(1.02)';
                this.style.transition = 'all 0.4s ease';
            });
            
            element.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Typewriter effect for main title (if needed)
        function typeWriter(element, text, speed = 100) {
            let i = 0;
            element.innerHTML = '';
            function type() {
                if (i < text.length) {
                    element.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }
            type();
        }

        // Add floating animation to particles
        function createFloatingParticle() {
            const particle = document.createElement('div');
            particle.className = 'absolute w-2 h-2 rounded-full opacity-30';
            particle.style.background = ['#DC2626', '#F59E0B', '#1B4332', '#84A98C'][Math.floor(Math.random() * 4)];
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animation = `float ${3 + Math.random() * 3}s ease-in-out infinite`;
            particle.style.animationDelay = Math.random() * 2 + 's';
            
            const container = document.querySelector('section:first-of-type');
            if (container) {
                container.appendChild(particle);
                setTimeout(() => particle.remove(), 8000);
            }
        }

        // Generate particles periodically
        setInterval(createFloatingParticle, 3000);

        // Smooth loading animations
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
            
            // Trigger initial animations
            setTimeout(() => {
                const elements = document.querySelectorAll('.animate-fade-in-up, .animate-scale-in, .animate-slide-in-left, .animate-slide-in-right');
                elements.forEach((el, index) => {
                    setTimeout(() => {
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0) scale(1)';
                    }, index * 100);
                });
            }, 300);
        });

        // Add smooth transitions to all interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            const interactiveElements = document.querySelectorAll('button, .milestone-card, .glass-morphism');
            interactiveElements.forEach(el => {
                el.style.transition = 'all 0.3s ease';
            });
        });
    </script>
    <?php include 'footer.php'; ?>
    </div>
</body>
</html>