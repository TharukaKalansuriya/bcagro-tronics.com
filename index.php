<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title>BC Agro-Tronics - Leading Agricultural Engineering Company in Sri Lanka | Tea & Coconut Machinery</title>
    <meta name="description" content="BC Agro-Tronics is Sri Lanka's premier agricultural engineering firm specializing in tea and coconut plantation machinery. Authorized dealers of MaAYER and KILBURN equipment with expert installation and maintenance services.">
    <meta name="keywords" content="agricultural engineering sri lanka, tea plantation machinery, coconut processing equipment, MaAYER dealer, KILBURN dealer, color sorters, dryers boilers, irrigation systems">
    <meta name="robots" content="index, follow">
    <meta name="author" content="BC Agro-Tronics">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="BC Agro-Tronics - Leading Agricultural Engineering Company in Sri Lanka">
    <meta property="og:description" content="Premier agricultural engineering solutions for tea and coconut plantations. Expert machinery supply, installation, and maintenance services.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://bcagrotronics.com">
    <meta property="og:image" content="https://bcagrotronics.com/images/og-image.jpg">
    
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "BC Agro-Tronics",
      "description": "Leading agricultural engineering firm in Sri Lanka specializing in tea and coconut plantation machinery",
      "url": "https://bcagrotronics.com",
      "logo": "https://bcagrotronics.com/images/logo.png",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+94-77-123-4567",
        "contactType": "customer service",
        "areaServed": "LK"
      },
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Colombo",
        "addressCountry": "LK"
      },
      "sameAs": [
        "https://facebook.com/bcagrotronics",
        "https://linkedin.com/company/bcagrotronics"
      ]
    }
    </script>
        <?php $current_page = 'index.php'; ?>
    <!-- Canonical URL -->
    <link rel="canonical" href="https://bcagrotronics.com">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#DC2626',
                        'primary-dark': '#B91C1C',
                        'secondary': '#1B4332',
                        'accent': '#F59E0B'
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        .hero-overlay {
            background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(220,38,38,0.3) 50%, rgba(0,0,0,0.8) 100%);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-delay-200 { animation-delay: 0.2s; }
        .animate-delay-400 { animation-delay: 0.4s; }
        .animate-delay-600 { animation-delay: 0.6s; }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 font-sans">
    <?php include 'loader.php'; ?>
    <!-- Header (minimal for demo) -->
  <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Video -->
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0">
            <source src="images/site/bg.mp4" type="video/mp4">
        </video>
        
        <!-- Overlay -->
        <div class="absolute inset-0 hero-overlay z-10"></div>
        
        <!-- Content -->
        <div class="relative z-20 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
            <!-- Main Heading -->
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 opacity-0 animate-fadeInUp">
                <span class="block text-xl md:text-2xl font-medium mb-2 text-gray-200">Welcome to</span>
                BC Agro-Tronics
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-gray-200 mb-8 opacity-0 animate-fadeInUp animate-delay-200">
                Sri Lanka's Leading Agricultural Engineering Solutions
            </p>
            
            <!-- Key Services -->
            <div class="grid md:grid-cols-3 gap-6 mb-12 opacity-0 animate-fadeInUp animate-delay-400">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="text-3xl font-bold text-primary mb-2">25+</div>
                    <div class="text-white text-sm uppercase tracking-wide">Years Experience</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="text-3xl font-bold text-primary mb-2">500+</div>
                    <div class="text-white text-sm uppercase tracking-wide">Projects Completed</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="text-3xl font-bold text-primary mb-2">100%</div>
                    <div class="text-white text-sm uppercase tracking-wide">Client Satisfaction</div>
                </div>
            </div>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12 opacity-0 animate-fadeInUp animate-delay-600">
                <a href="#products" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-lg font-semibold transition-colors">
                    Explore Products
                </a>
                <a href="#contact" class="border-2 border-white text-white hover:bg-white hover:text-gray-900 px-8 py-4 rounded-lg font-semibold transition-colors">
                    Get Quote
                </a>
            </div>
            
            <!-- Authorized Dealers -->
            <div class="text-center opacity-0 animate-fadeInUp animate-delay-600">
                <p class="text-gray-300 text-sm uppercase tracking-wide mb-4">Authorized Dealers Of</p>
                <div class="flex justify-center items-center space-x-8">
                    <span class="text-white font-bold text-xl">MAYER</span>
                    <div class="w-px h-6 bg-white/50"></div>
                    <span class="text-white font-bold text-xl">KILBURN</span>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20">
            <i class="fas fa-chevron-down text-white text-2xl animate-bounce"></i>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Services</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Comprehensive agricultural engineering solutions for modern plantation management</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-8 bg-gray-50 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-cogs text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Machinery Supply</h3>
                    <p class="text-gray-600">Premium equipment from authorized dealers MaAYER and KILBURN for efficient plantation operations.</p>
                </div>
                
                <div class="text-center p-8 bg-gray-50 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-tools text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Installation & Maintenance</h3>
                    <p class="text-gray-600">Professional installation services and comprehensive maintenance programs for optimal performance.</p>
                </div>
                
                <div class="text-center p-8 bg-gray-50 rounded-xl hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-headset text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Technical Support</h3>
                    <p class="text-gray-600">Round-the-clock technical assistance and expert consultation for all your agricultural needs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Product Categories</h2>
                <p class="text-xl text-gray-600">Specialized equipment for tea and coconut plantation operations</p>
            </div>
            
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Color Sorters -->
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center">
                        <i class="fas fa-sort text-white text-6xl"></i>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Color Sorters</h3>
                        <p class="text-gray-600 mb-6">Advanced optical sorting technology for premium tea and spice processing with high accuracy and efficiency.</p>
                        <a href="#contact" class="inline-flex items-center text-primary font-semibold hover:text-primary-dark transition-colors">
                            Learn More <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </article>
                
                <!-- Dryers & Boilers -->
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-secondary to-green-800 flex items-center justify-center">
                        <i class="fas fa-fire text-white text-6xl"></i>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Dryers & Boilers</h3>
                        <p class="text-gray-600 mb-6">Industrial-grade drying solutions and efficient boiler systems for optimal tea processing and energy management.</p>
                        <a href="#contact" class="inline-flex items-center text-secondary font-semibold hover:text-green-800 transition-colors">
                            Learn More <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </article>
                
                <!-- Irrigation Systems -->
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-accent to-orange-600 flex items-center justify-center">
                        <i class="fas fa-tint text-white text-6xl"></i>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Irrigation Systems</h3>
                        <p class="text-gray-600 mb-6">Comprehensive machinery solutions for coconut processing, irrigation systems, and plantation management.</p>
                        <a href="#contact" class="inline-flex items-center text-accent font-semibold hover:text-orange-600 transition-colors">
                            Learn More <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gradient-to-br from-gray-900 to-gray-800 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-8">Ready to Transform Your Plantation?</h2>
            <p class="text-xl text-gray-300 mb-12 max-w-3xl mx-auto">Get expert consultation and discover how our solutions can boost your agricultural productivity</p>
            
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-white text-xl"></i>
                    </div>
                    <h3 class="font-semibold mb-2">Call Us</h3>
                    <a href="tel:+94771234567" class="text-lg hover:text-primary transition-colors">+94 77 123 4567</a>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-white text-xl"></i>
                    </div>
                    <h3 class="font-semibold mb-2">Email Us</h3>
                    <a href="mailto:info@bcagrotronics.com" class="text-lg hover:text-primary transition-colors">info@bcagrotronics.com</a>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-white text-xl"></i>
                    </div>
                    <h3 class="font-semibold mb-2">Visit Us</h3>
                    <p class="text-lg">Colombo, Sri Lanka</p>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+94771234567" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-lg font-semibold transition-colors">
                    Contact Us Today
                </a>
                <a href="mailto:info@bcagrotronics.com" class="border-2 border-white text-white hover:bg-white hover:text-gray-900 px-8 py-4 rounded-lg font-semibold transition-colors">
                    Request Quote
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Animation on scroll
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('[class*="animate-fadeInUp"]').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.8s ease';
        });

        // Start animations after page load
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.querySelectorAll('[class*="animate-fadeInUp"]').forEach(el => {
                    observer.observe(el);
                });
            }, 100);
        });
    </script>
</body>
</html>