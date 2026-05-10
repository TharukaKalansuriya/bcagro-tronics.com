<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BC Agro-Tronics Header</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'crimson': '#DC2626',
                        'crimson-dark': '#B91C1C',
                        'forest': '#1B4332',
                        'charcoal': '#1F2937'
                    },
                    fontFamily: {
                        'primary': ['Inter', 'sans-serif'],
                        'display': ['Space Grotesk', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .header-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .mobile-menu.open {
            transform: translateX(0);
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 50%;
            background: linear-gradient(90deg, #DC2626, #B91C1C);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link:hover {
            color: #DC2626;
            transform: translateY(-1px);
        }
        
        .nav-link.active {
            color: #DC2626;
        }
        
        .nav-link.active::after {
            width: 100%;
            background: linear-gradient(90deg, #DC2626, #B91C1C);
        }
        
        .logo-container {
            transition: transform 0.3s ease;
        }
        
        .logo-container:hover {
            transform: scale(1.05);
        }
        
        .hamburger {
            width: 24px;
            height: 24px;
            position: relative;
            transform: rotate(0deg);
            transition: 0.3s ease-in-out;
            cursor: pointer;
        }
        
        .hamburger span {
            display: block;
            position: absolute;
            height: 3px;
            width: 100%;
            background: #1F2937;
            border-radius: 2px;
            opacity: 1;
            left: 0;
            transform: rotate(0deg);
            transition: 0.25s ease-in-out;
        }
        
        .hamburger span:nth-child(1) {
            top: 0px;
        }
        
        .hamburger span:nth-child(2) {
            top: 8px;
        }
        
        .hamburger span:nth-child(3) {
            top: 16px;
        }
        
        .hamburger.open span:nth-child(1) {
            top: 8px;
            transform: rotate(135deg);
        }
        
        .hamburger.open span:nth-child(2) {
            opacity: 0;
            left: -60px;
        }
        
        .hamburger.open span:nth-child(3) {
            top: 8px;
            transform: rotate(-135deg);
        }
        
        .mobile-nav-link {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .mobile-nav-link:hover {
            background: linear-gradient(90deg, rgba(220, 38, 38, 0.1), transparent);
            border-left-color: #DC2626;
            transform: translateX(8px);
        }
        
        .overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .overlay.open {
            opacity: 1;
            visibility: visible;
        }
        
        /* Logo styling to match brand colors */
        .logo-text {
            background: linear-gradient(135deg, #1F2937 0%, #DC2626 50%, #1F2937 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        @media (max-width: 768px) {
            .nav-link::after {
                display: none;
            }
            
            .nav-link.active {
                color: #DC2626;
                background: rgba(220, 38, 38, 0.1);
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="bg-white/95 backdrop-blur-sm header-shadow fixed top-0 left-0 right-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center logo-container">
                    <img src="images/site/logo.png" alt="BC Agro-Tronics Logo" class="h-12 w-auto">
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="nav-link text-charcoal font-medium text-sm tracking-wide uppercase <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                        Home
                    </a>
                    <a href="machines.php" class="nav-link text-charcoal font-medium text-sm tracking-wide uppercase <?php echo ($current_page == 'machines.php') ? 'active' : ''; ?>">
                        Machines
                    </a>
                    <a href="about.php" class="nav-link text-charcoal font-medium text-sm tracking-wide uppercase <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">
                        About Us
                    </a>
                    <a href="contact.php" class="nav-link text-charcoal font-medium text-sm tracking-wide uppercase <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">
                        Contact
                    </a>
                </div>
                
                
                <!-- Mobile Menu Button -->
                <button class="lg:hidden hamburger" id="mobileMenuBtn">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>
    </header>
    
    <!-- Mobile Menu Overlay -->
    <div class="overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-40" id="overlay"></div>
    
    <!-- Mobile Navigation -->
    <div class="mobile-menu fixed top-0 left-0 h-full w-80 bg-white z-50 shadow-2xl" id="mobileMenu">
        <div class="p-6">
            <!-- Mobile Logo -->
            <div class="flex items-center mb-12 pt-4">
                <img src="images/site/logo.png" alt="BC Agro-Tronics Logo" class="h-10 w-auto">
            </div>
            
            <!-- Mobile Navigation Links -->
            <nav class="space-y-2">
                <a href="index.php" class="mobile-nav-link flex items-center px-4 py-4 text-charcoal font-medium text-lg rounded-lg <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home w-6 text-crimson mr-4"></i>
                    Home
                </a>
                <a href="machines.php" class="mobile-nav-link flex items-center px-4 py-4 text-charcoal font-medium text-lg rounded-lg <?php echo ($current_page == 'machines.php') ? 'active' : ''; ?>">
                    <i class="fas fa-cogs w-6 text-crimson mr-4"></i>
                    Machines
                </a>
                <a href="about.php" class="mobile-nav-link flex items-center px-4 py-4 text-charcoal font-medium text-lg rounded-lg <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">
                    <i class="fas fa-info-circle w-6 text-crimson mr-4"></i>
                    About Us
                </a> 
                <a href="contact.php" class="mobile-nav-link flex items-center px-4 py-4 text-charcoal font-medium text-lg rounded-lg <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">
                    <i class="fas fa-envelope w-6 text-crimson mr-4"></i>
                    Contact
                </a>
            </nav>
            
            
            <!-- Contact Info -->
            <div class="mt-12 pt-8 border-t border-gray-100">
                <div class="space-y-4 text-sm">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-phone text-crimson w-5 mr-3"></i>
                        <span>+94 77 123 4567</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-envelope text-crimson w-5 mr-3"></i>
                        <span>info@bcagrotronics.com</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-map-marker-alt text-crimson w-5 mr-3"></i>
                        <span>Colombo, Sri Lanka</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const overlay = document.getElementById('overlay');
        
        function toggleMobileMenu() {
            mobileMenuBtn.classList.toggle('open');
            mobileMenu.classList.toggle('open');
            overlay.classList.toggle('open');
            document.body.style.overflow = mobileMenu.classList.contains('open') ? 'hidden' : 'auto';
        }
        
        function closeMobileMenu() {
            mobileMenuBtn.classList.remove('open');
            mobileMenu.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = 'auto';
        }
        
        // Event listeners
        mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        overlay.addEventListener('click', closeMobileMenu);
        
        // Close mobile menu when clicking on navigation links
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });
        
        // Close mobile menu on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('open')) {
                closeMobileMenu();
            }
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerOffset = 80;
                    const elementPosition = target.offsetTop;
                    const offsetPosition = elementPosition - headerOffset;
                    
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Header scroll effect
        let lastScrollY = window.scrollY;
        
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > 100) {
                header.classList.add('bg-white/98');
                header.classList.remove('bg-white/95');
            } else {
                header.classList.add('bg-white/95');
                header.classList.remove('bg-white/98');
            }
            
            // Hide/show header on scroll
            if (currentScrollY > lastScrollY && currentScrollY > 200) {
                header.style.transform = 'translateY(-100%)';
            } else {
                header.style.transform = 'translateY(0)';
            }
            
            lastScrollY = currentScrollY;
        });
        
        // Add transition to header
        document.querySelector('header').style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
    </script>
</body>
</html>