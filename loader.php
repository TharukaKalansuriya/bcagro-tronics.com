<!-- loader.php -->
<style>
    #pageLoader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.6s ease, visibility 0.6s ease;
    }

    #pageLoader.hidden {
        opacity: 0;
        visibility: hidden;
    }

    .loader-container {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3rem;
    }

    /* Machine Gear Wheel */
    .gear-wheel {
        position: relative;
        width: 180px;
        height: 180px;
        animation: rotateGear 3s linear infinite;
    }

    .gear-outer {
        position: absolute;
        width: 100%;
        height: 100%;
    }

    /* Gear Teeth */
    .gear-tooth {
        position: absolute;
        width: 20px;
        height: 32px;
        background: #e5e7eb;
        left: 50%;
        top: 0;
        transform-origin: 50% 90px;
        transition: background 0.3s ease;
    }

    .gear-tooth.filled {
        background: #DC2626;
    }

    .gear-tooth:nth-child(1) { transform: translateX(-50%) rotate(0deg); }
    .gear-tooth:nth-child(2) { transform: translateX(-50%) rotate(30deg); }
    .gear-tooth:nth-child(3) { transform: translateX(-50%) rotate(60deg); }
    .gear-tooth:nth-child(4) { transform: translateX(-50%) rotate(90deg); }
    .gear-tooth:nth-child(5) { transform: translateX(-50%) rotate(120deg); }
    .gear-tooth:nth-child(6) { transform: translateX(-50%) rotate(150deg); }
    .gear-tooth:nth-child(7) { transform: translateX(-50%) rotate(180deg); }
    .gear-tooth:nth-child(8) { transform: translateX(-50%) rotate(210deg); }
    .gear-tooth:nth-child(9) { transform: translateX(-50%) rotate(240deg); }
    .gear-tooth:nth-child(10) { transform: translateX(-50%) rotate(270deg); }
    .gear-tooth:nth-child(11) { transform: translateX(-50%) rotate(300deg); }
    .gear-tooth:nth-child(12) { transform: translateX(-50%) rotate(330deg); }

    /* Gear Center Circle */
    .gear-center {
        position: absolute;
        width: 130px;
        height: 130px;
        background: #f3f4f6;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 8px solid #e5e7eb;
        transition: border-color 0.3s ease;
        box-shadow: inset 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .gear-center.filling {
        border-color: #DC2626;
    }

    /* Inner circle details */
    .gear-inner-circle {
        position: absolute;
        width: 80px;
        height: 80px;
        background: #ffffff;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border: 6px solid #e5e7eb;
        transition: border-color 0.3s ease, background 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .gear-inner-circle.filling {
        border-color: #DC2626;
        background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
    }

    /* Center bolt */
    .gear-bolt {
        position: absolute;
        width: 24px;
        height: 24px;
        background: #9ca3af;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        transition: background 0.3s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    .gear-bolt::before,
    .gear-bolt::after {
        content: '';
        position: absolute;
        background: #6b7280;
        top: 50%;
        left: 50%;
    }

    .gear-bolt::before {
        width: 2px;
        height: 16px;
        transform: translate(-50%, -50%);
    }

    .gear-bolt::after {
        width: 16px;
        height: 2px;
        transform: translate(-50%, -50%);
    }

    .gear-bolt.filled {
        background: #ffffff;
    }

    .gear-bolt.filled::before,
    .gear-bolt.filled::after {
        background: #DC2626;
    }

    /* Small bolts around the gear */
    .small-bolt {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #d1d5db;
        border-radius: 50%;
        transition: background 0.3s ease;
    }

    .small-bolt.filled {
        background: #DC2626;
    }

    .small-bolt:nth-child(1) { top: 35px; left: 50%; transform: translateX(-50%); }
    .small-bolt:nth-child(2) { top: 50%; right: 35px; transform: translateY(-50%); }
    .small-bolt:nth-child(3) { bottom: 35px; left: 50%; transform: translateX(-50%); }
    .small-bolt:nth-child(4) { top: 50%; left: 35px; transform: translateY(-50%); }

    @keyframes rotateGear {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Company Name */
    .loader-text {
        font-family: 'Inter', sans-serif;
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        letter-spacing: 1px;
        text-align: center;
    }

    .company-name {
        display: block;
        color: #DC2626;
        margin-bottom: 0.5rem;
    }

    .loader-subtitle {
        font-size: 0.95rem;
        font-weight: 500;
        color: #6b7280;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    /* Loading percentage */
    .loading-percentage {
        font-family: 'Inter', sans-serif;
        font-size: 1.1rem;
        font-weight: 600;
        color: #4b5563;
        margin-top: -1rem;
        min-width: 60px;
        text-align: center;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .gear-wheel {
            width: 140px;
            height: 140px;
        }

        .gear-tooth {
            width: 16px;
            height: 26px;
            transform-origin: 50% 70px;
        }

        .gear-center {
            width: 100px;
            height: 100px;
        }

        .gear-inner-circle {
            width: 60px;
            height: 60px;
        }

        .gear-bolt {
            width: 20px;
            height: 20px;
        }

        .loader-text {
            font-size: 1.5rem;
        }

        .loader-subtitle {
            font-size: 0.8rem;
        }
    }
</style>

<div id="pageLoader">
    <!-- Main Loader Container -->
    <div class="loader-container">
        <!-- Machine Gear Wheel -->
        <div class="gear-wheel">
            <!-- Gear Teeth -->
            <div class="gear-outer">
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
                <div class="gear-tooth"></div>
            </div>
            
            <!-- Gear Center -->
            <div class="gear-center">
                <div class="gear-inner-circle">
                    <div class="gear-bolt"></div>
                </div>
                <!-- Small Bolts -->
                <div class="small-bolt"></div>
                <div class="small-bolt"></div>
                <div class="small-bolt"></div>
                <div class="small-bolt"></div>
            </div>
        </div>

        <!-- Loading Percentage -->
        <div class="loading-percentage">0%</div>

        <!-- Company Name -->
        <div class="loader-text">
            <span class="company-name">BC AGRO-TRONICS</span>
            <div class="loader-subtitle">Agricultural Engineering</div>
        </div>
    </div>
</div>

<script>
    (function() {
        const loader = document.getElementById('pageLoader');
        const percentage = document.querySelector('.loading-percentage');
        const gearTeeth = document.querySelectorAll('.gear-tooth');
        const gearCenter = document.querySelector('.gear-center');
        const gearInner = document.querySelector('.gear-inner-circle');
        const gearBolt = document.querySelector('.gear-bolt');
        const smallBolts = document.querySelectorAll('.small-bolt');
        
        let progress = 0;
        const totalTeeth = gearTeeth.length;
        
        // Simulate loading progress
        const loadingInterval = setInterval(() => {
            if (progress < 100) {
                progress += Math.random() * 15;
                if (progress > 100) progress = 100;
                
                // Update percentage display
                percentage.textContent = Math.floor(progress) + '%';
                
                // Calculate how many teeth should be filled
                const teethToFill = Math.floor((progress / 100) * totalTeeth);
                
                // Fill gear teeth progressively
                gearTeeth.forEach((tooth, index) => {
                    if (index < teethToFill) {
                        tooth.classList.add('filled');
                    }
                });
                
                // Fill small bolts progressively
                const boltsToFill = Math.floor((progress / 100) * smallBolts.length);
                smallBolts.forEach((bolt, index) => {
                    if (index < boltsToFill) {
                        bolt.classList.add('filled');
                    }
                });
                
                // Start filling center elements at 50%
                if (progress >= 50) {
                    gearCenter.classList.add('filling');
                }
                
                // Fill inner circle at 70%
                if (progress >= 70) {
                    gearInner.classList.add('filling');
                }
                
                // Fill center bolt at 90%
                if (progress >= 90) {
                    gearBolt.classList.add('filled');
                }
                
                if (progress >= 100) {
                    clearInterval(loadingInterval);
                    setTimeout(() => {
                        hideLoader();
                    }, 500);
                }
            }
        }, 100);
        
        // Hide loader when page is fully loaded
        window.addEventListener('load', function() {
            // If natural load finishes before animation, complete the animation faster
            if (progress < 100) {
                const fastInterval = setInterval(() => {
                    progress += 10;
                    if (progress >= 100) {
                        progress = 100;
                        clearInterval(fastInterval);
                        clearInterval(loadingInterval);
                        
                        percentage.textContent = '100%';
                        gearTeeth.forEach(tooth => tooth.classList.add('filled'));
                        smallBolts.forEach(bolt => bolt.classList.add('filled'));
                        gearCenter.classList.add('filling');
                        gearInner.classList.add('filling');
                        gearBolt.classList.add('filled');
                        
                        setTimeout(hideLoader, 500);
                    }
                }, 50);
            }
        });
        
        // Fallback: Force hide after 5 seconds
        setTimeout(() => {
            if (loader && !loader.classList.contains('hidden')) {
                clearInterval(loadingInterval);
                hideLoader();
            }
        }, 5000);
        
        function hideLoader() {
            loader.classList.add('hidden');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 600);
        }
    })();
</script>