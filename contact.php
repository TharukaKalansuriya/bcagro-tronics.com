<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact BC Agrotronics - Get in Touch | Agricultural Engineering Solutions Sri Lanka</title>
    <meta name="description" content="Contact BC Agrotronics for premium agricultural engineering solutions. Get expert consultation, quotes, and technical support for your plantation machinery needs in Sri Lanka.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     <?php $current_page = 'contact.php'; ?>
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
                        'fade-in-up': 'fadeInUp 0.8s ease-out',
                        'slide-in-left': 'slideInLeft 1s ease-out',
                        'slide-in-right': 'slideInRight 1s ease-out',
                        'scale-in': 'scaleIn 0.6s ease-out',
                        'bounce-slow': 'bounce 3s infinite',
                        'gradient': 'gradient 8s ease infinite'
                    }
                }
            }
        }
    </script>
    <style>
        .contact-hero-bg {
            background: 
                linear-gradient(135deg, rgba(27, 67, 50, 0.9) 0%, rgba(220, 38, 38, 0.6) 100%),
                radial-gradient(circle at 30% 40%, rgba(245, 158, 11, 0.2) 0%, transparent 50%),
                url('images/site/contact/contact-hero.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 80vh;
            position: relative;
            overflow: hidden;
        }

        .glass-morphism {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .contact-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .floating-shape {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-shape:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-shape:nth-child(3) {
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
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

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .gradient-bg {
            background: linear-gradient(-45deg, #DC2626, #1B4332, #F59E0B, #84A98C);
            background-size: 400% 400%;
            animation: gradient 8s ease infinite;
        }

        .animate-delay-100 { animation-delay: 0.1s; }
        .animate-delay-200 { animation-delay: 0.2s; }
        .animate-delay-300 { animation-delay: 0.3s; }
        .animate-delay-400 { animation-delay: 0.4s; }
        .animate-delay-500 { animation-delay: 0.5s; }
        .animate-delay-600 { animation-delay: 0.6s; }
        .animate-delay-700 { animation-delay: 0.7s; }

        .hover-lift {
            transition: all 0.3s ease;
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

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #DC2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .form-group {
            position: relative;
        }

        .form-label {
            position: absolute;
            top: 12px;
            left: 16px;
            background: white;
            padding: 0 8px;
            font-size: 14px;
            color: #6B7280;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-input:focus + .form-label,
        .form-input:not(:placeholder-shown) + .form-label {
            top: -8px;
            font-size: 12px;
            color: #DC2626;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .contact-hero-bg {
                min-height: 50vh;
                background-attachment: scroll;
            }
            
            .text-6xl {
                font-size: 2.5rem;
            }
            
            .text-5xl {
                font-size: 2rem;
            }
            
            .grid-cols-3 {
                grid-template-columns: 1fr;
            }
            
            .lg\:grid-cols-2 {
                grid-template-columns: 1fr;
            }

            .contact-card {
                margin: 1rem;
            }
        }

        .ripple-effect {
            position: relative;
            overflow: hidden;
        }

        .ripple-effect::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .ripple-effect:hover::before {
            width: 300px;
            height: 300px;
        }
    </style>
</head>
<body class="bg-cream text-charcoal  overflow-x-hidden">
    <?php include 'header.php'; ?>
    <!-- Hero Section -->
    <section class="contact-hero-bg flex items-center  justify-center relative">
        <div class="absolute inset-0 bg-gradient-to-br from-forest/70 to-crimson/30"></div>
        
        <!-- Floating Shapes -->
        <div class="floating-shapes">
            <div class="floating-shape w-20 h-20 bg-gold rounded-full"></div>
            <div class="floating-shape w-16 h-16 bg-mint rounded-lg transform rotate-45"></div>
            <div class="floating-shape w-12 h-12 bg-crimson rounded-full"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="max-w-4xl mx-auto">
                <!-- Icon Badge -->
                <div class="mb-8 mt-10 animate-fade-in-up">
                    <div class="inline-flex items-center justify-center w-20 h-20 glass-morphism rounded-full text-white mb-6">
                        <i class="fas fa-phone-alt text-3xl"></i>
                    </div>
                </div>
                
                <!-- Main Title -->
                <h1 class="text-6xl md:text-7xl font-display font-black text-white mb-8 animate-fade-in-up animate-delay-200">
                    Get In <span class="bg-gradient-to-r from-gold to-crimson bg-clip-text text-transparent">Touch</span>
                </h1>
                
                <!-- Subtitle -->
                <p class="text-xl md:text-2xl text-white/90 mb-12 font-light leading-relaxed animate-fade-in-up animate-delay-400">
                    Ready to transform your plantation? Let's discuss your agricultural engineering needs
                </p>
                
                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-8 animate-fade-in-up animate-delay-600">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gold mb-2">24/7</div>
                        <div class="text-white/80 text-sm">Support Available</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-mint mb-2">&lt;24h</div>
                        <div class="text-white/80 text-sm">Response Time</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-crimson mb-2">Free</div>
                        <div class="text-white/80 text-sm">Consultations</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Info Section -->
    <section class="py-24 bg-white section-reveal">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-16">
                <!-- Contact Information -->
                <div class="lg:col-span-1 animate-slide-in-left">
                    <h2 class="text-4xl font-display font-bold text-charcoal mb-8">Contact Information</h2>
                    <div class="w-16 h-1 bg-gradient-to-r from-crimson to-gold mb-8"></div>
                    
                    <div class="space-y-8">
                        <!-- Head Office -->
                        <div class="contact-card rounded-2xl p-8 hover-lift">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-crimson to-crimson-dark rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-display font-bold text-charcoal mb-2">Head Office</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Bartleet House, 65, Braybrooke Place<br>
                                        Colombo 02, Sri Lanka
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="contact-card rounded-2xl p-8 hover-lift">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-forest to-sage rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-display font-bold text-charcoal mb-2">Phone</h3>
                                    <p class="text-gray-600 text-lg font-medium">+94 11 2422331</p>
                                    <p class="text-sm text-gray-500">Available Mon-Fri 9AM-5PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="contact-card rounded-2xl p-8 hover-lift">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-gold to-earth rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-display font-bold text-charcoal mb-2">Email</h3>
                                    <p class="text-gray-600">info@bartleet.com</p>
                                    <p class="text-gray-600">support@bartleet.com</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Business Hours -->
                        <div class="contact-card rounded-2xl p-8 hover-lift">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-mint to-sage rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-clock text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-display font-bold text-charcoal mb-2">Business Hours</h3>
                                    <div class="space-y-1 text-gray-600">
                                        <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
                                        <p>Saturday - Sunday: Closed</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-2 animate-slide-in-right">
                    <div class="contact-card rounded-3xl p-8 lg:p-12">
                        <h2 class="text-4xl font-display font-bold text-charcoal mb-8">Send Us a Message</h2>
                        <div class="w-16 h-1 bg-gradient-to-r from-crimson to-gold mb-8"></div>
                        
                        <form id="contactForm" class="space-y-8">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="form-group">
                                    <input 
                                        type="text" 
                                        id="firstName" 
                                        name="firstName" 
                                        placeholder=" "
                                        class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson transition-all duration-300"
                                        required
                                    >
                                    <label for="firstName" class="form-label">First Name *</label>
                                </div>
                                
                                <div class="form-group">
                                    <input 
                                        type="text" 
                                        id="lastName" 
                                        name="lastName" 
                                        placeholder=" "
                                        class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson transition-all duration-300"
                                        required
                                    >
                                    <label for="lastName" class="form-label">Last Name *</label>
                                </div>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="form-group">
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        placeholder=" "
                                        class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson transition-all duration-300"
                                        required
                                    >
                                    <label for="email" class="form-label">Email Address *</label>
                                </div>
                                
                                <div class="form-group">
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone" 
                                        placeholder=" "
                                        class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson transition-all duration-300"
                                    >
                                    <label for="phone" class="form-label">Phone Number</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <input 
                                    type="text" 
                                    id="company" 
                                    name="company" 
                                    placeholder=" "
                                    class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson transition-all duration-300"
                                >
                                <label for="company" class="form-label">Company/Plantation Name</label>
                            </div>
                            
                            <div class="form-group">
                                <select 
                                    id="inquiry" 
                                    name="inquiry" 
                                    class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson transition-all duration-300 bg-white"
                                    required
                                >
                                    <option value="">Select Inquiry Type *</option>
                                    <option value="product-info">Product Information</option>
                                    <option value="quotation">Request Quotation</option>
                                    <option value="technical-support">Technical Support</option>
                                    <option value="maintenance">Maintenance Service</option>
                                    <option value="partnership">Partnership Inquiry</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    rows="6" 
                                    placeholder=" "
                                    class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson transition-all duration-300 resize-none"
                                    required
                                ></textarea>
                                <label for="message" class="form-label">Your Message *</label>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <input 
                                    type="checkbox" 
                                    id="consent" 
                                    name="consent" 
                                    class="w-5 h-5 text-crimson border-gray-300 rounded focus:ring-crimson"
                                    required
                                >
                                <label for="consent" class="text-sm text-gray-600">
                                    I agree to be contacted by BC Agrotronics regarding my inquiry *
                                </label>
                            </div>
                            
                            <button 
                                type="submit" 
                                class="w-full bg-gradient-to-r from-crimson to-crimson-dark text-white px-8 py-4 rounded-xl text-lg font-semibold hover:from-crimson-dark hover:to-crimson transition-all duration-300 transform hover:scale-105 ripple-effect"
                            >
                                <i class="fas fa-paper-plane mr-2"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Contact Cards -->
    <section class="py-20 bg-gradient-to-br from-cream to-white section-reveal">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-display font-bold text-charcoal mb-6">Need Immediate Assistance?</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-crimson to-gold mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Emergency Support -->
                <div class="text-center group">
                    <div class="contact-card rounded-2xl p-8 hover-lift group-hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-crimson to-crimson-dark rounded-full flex items-center justify-center mx-auto mb-6 group-hover:animate-pulse">
                            <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Emergency Support</h3>
                        <p class="text-gray-600 mb-6">Urgent technical issues? Our emergency support team is ready to help.</p>
                        <a href="tel:+94112422331" class="inline-flex items-center text-crimson font-semibold hover:text-crimson-dark transition-colors">
                            <i class="fas fa-phone mr-2"></i>
                            Call Now
                        </a>
                    </div>
                </div>
                
                <!-- WhatsApp Contact -->
                <div class="text-center group">
                    <div class="contact-card rounded-2xl p-8 hover-lift group-hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:animate-bounce">
                            <i class="fab fa-whatsapp text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-display font-bold text-charcoal mb-4">WhatsApp Chat</h3>
                        <p class="text-gray-600 mb-6">Quick questions? Chat with us instantly on WhatsApp.</p>
                        <a href="https://wa.me/94112422331" class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors">
                            <i class="fab fa-whatsapp mr-2"></i>
                            Chat Now
                        </a>
                    </div>
                </div>
                
                <!-- Schedule Visit -->
                <div class="text-center group">
                    <div class="contact-card rounded-2xl p-8 hover-lift group-hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-gold to-earth rounded-full flex items-center justify-center mx-auto mb-6 group-hover:animate-pulse">
                            <i class="fas fa-calendar-check text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-display font-bold text-charcoal mb-4">Schedule Visit</h3>
                        <p class="text-gray-600 mb-6">Need an on-site consultation? Schedule a visit from our experts.</p>
                        <button class="inline-flex items-center text-gold font-semibold hover:text-earth transition-colors">
                            <i class="fas fa-calendar mr-2"></i>
                            Book Visit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Map Placeholder -->
    <section class="py-20 bg-white section-reveal">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-display font-bold text-charcoal mb-6">Visit Our Office</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-crimson to-gold mx-auto mb-6"></div>
                <p class="text-xl text-gray-600">Located in the heart of Colombo for easy access</p>
            </div>
            
            <div class="bg-gray-200 rounded-3xl h-96 relative overflow-hidden">
                <!-- Map container with responsive sizing -->
                <div class="w-full h-full">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d247.54365580707807!2d79.88325429842398!3d6.926597719176357!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2slk!4v1758228327486!5m2!1sen!2slk"
                        width="100%" 
                        height="100%" 
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full h-full object-cover">
                    </iframe>
                </div>
                
                <!-- Floating location pins -->
                <div class="absolute top-10 left-10 w-4 h-4 bg-crimson rounded-full animate-ping"></div>
                <div class="absolute bottom-20 right-20 w-3 h-3 bg-gold rounded-full animate-pulse"></div>
                <div class="absolute top-1/3 right-1/4 w-2 h-2 bg-mint rounded-full animate-bounce"></div>
            </div>
        </div>
    </section>

    <!-- JavaScript -->
    <script>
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

        // Form handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const formObject = Object.fromEntries(formData);
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual submission logic)
            setTimeout(() => {
                // Show success message
                showNotification('Message sent successfully! We\'ll get back to you within 24 hours.', 'success');
                
                // Reset form
                this.reset();
                
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 px-6 py-4 rounded-lg text-white z-50 transform translate-x-full transition-transform duration-300`;
            
            // Set background color based on type
            if (type === 'success') {
                notification.style.background = 'linear-gradient(135deg, #10B981, #059669)';
            } else if (type === 'error') {
                notification.style.background = 'linear-gradient(135deg, #DC2626, #B91C1C)';
            } else {
                notification.style.background = 'linear-gradient(135deg, #1B4332, #2D5A46)';
            }
            
            notification.innerHTML = `
                <div class="flex items-center space-x-3">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 hover:opacity-70">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Slide in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }

        // Enhanced form validation
        function validateForm(form) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            // Email validation
            const emailField = form.querySelector('input[type="email"]');
            if (emailField && emailField.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value)) {
                    emailField.classList.add('border-red-500');
                    showNotification('Please enter a valid email address.', 'error');
                    isValid = false;
                } else {
                    emailField.classList.remove('border-red-500');
                }
            }
            
            return isValid;
        }

        // Floating label animations
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.classList.remove('focused');
                }
            });
        });

        // Parallax effect for hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.contact-hero-bg');
            
            if (parallax && window.innerWidth > 768) {
                const speed = scrolled * 0.4;
                parallax.style.transform = `translateY(${speed}px)`;
            }
        });

        // Animate contact cards on scroll
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0) scale(1)';
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.contact-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px) scale(0.95)';
            card.style.transition = 'all 0.6s ease';
            cardObserver.observe(card);
        });

        // Enhanced hover effects
        document.querySelectorAll('.hover-lift').forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-12px) scale(1.02)';
                this.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.15)';
            });
            
            element.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
                this.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.1)';
            });
        });

        // Ripple effect for buttons
        document.querySelectorAll('.ripple-effect').forEach(button => {
            button.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const ripple = document.createElement('span');
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.background = 'rgba(255, 255, 255, 0.3)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s linear';
                ripple.style.left = x - 25 + 'px';
                ripple.style.top = y - 25 + 'px';
                ripple.style.width = '50px';
                ripple.style.height = '50px';
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Auto-resize textarea
        document.getElementById('message').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });

        // Initialize animations on page load
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
            
            // Trigger initial animations with stagger
            setTimeout(() => {
                const elements = document.querySelectorAll('.animate-fade-in-up, .animate-slide-in-left, .animate-slide-in-right');
                elements.forEach((el, index) => {
                    setTimeout(() => {
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0) translateX(0) scale(1)';
                    }, index * 100);
                });
            }, 200);
        });

        // Handle quick contact buttons
        document.addEventListener('DOMContentLoaded', function() {
            // WhatsApp button
            const whatsappBtn = document.querySelector('a[href*="wa.me"]');
            if (whatsappBtn) {
                whatsappBtn.addEventListener('click', function() {
                    showNotification('Opening WhatsApp...', 'info');
                });
            }
            
            // Phone button
            const phoneBtn = document.querySelector('a[href^="tel:"]');
            if (phoneBtn) {
                phoneBtn.addEventListener('click', function() {
                    showNotification('Initiating call...', 'info');
                });
            }
            
            // Schedule visit button
            const scheduleBtn = document.querySelector('button:contains("Book Visit")');
            const scheduleButtons = Array.from(document.querySelectorAll('button')).find(btn => 
                btn.textContent.includes('Book Visit')
            );
            if (scheduleButtons) {
                scheduleButtons.addEventListener('click', function() {
                    showNotification('Visit scheduling feature coming soon! Please call us directly.', 'info');
                });
            }
        });

        // Form field focus animations
        document.querySelectorAll('input, textarea, select').forEach(field => {
            field.addEventListener('focus', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 8px 25px rgba(220, 38, 38, 0.1)';
            });
            
            field.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start'
                    });
                }
            });
        });

        // Dynamic particle generation
        function createFloatingParticle() {
            const particle = document.createElement('div');
            particle.className = 'absolute w-2 h-2 rounded-full opacity-20';
            particle.style.background = ['#DC2626', '#F59E0B', '#1B4332', '#84A98C'][Math.floor(Math.random() * 4)];
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animation = `float ${3 + Math.random() * 3}s ease-in-out infinite`;
            particle.style.animationDelay = Math.random() * 2 + 's';
            
            const heroSection = document.querySelector('.contact-hero-bg');
            if (heroSection) {
                heroSection.appendChild(particle);
                setTimeout(() => particle.remove(), 8000);
            }
        }

        // Generate particles periodically
        setInterval(createFloatingParticle, 4000);
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>