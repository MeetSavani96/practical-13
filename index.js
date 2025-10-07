/**
 * Index Page JavaScript - SecureAuth Pro
 * Enhanced interactivity for the main landing page
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all interactive features
    initHeroAnimations();
    initFeatureInteractions();
    initScrollEffects();
    initPerformanceOptimizations();
    
    /**
     * Hero section animations and interactions
     */
    function initHeroAnimations() {
        const heroSection = document.querySelector('.hero-section');
        const securityShield = document.querySelector('.security-shield');
        const statsElements = document.querySelectorAll('.stat-number');
        
        if (!heroSection) return;
        
        // Animated shield rotation
        let rotationAngle = 0;
        const shieldRings = document.querySelectorAll('.shield-ring');
        
        function animateShield() {
            rotationAngle += 0.5;
            shieldRings.forEach((ring, index) => {
                const speed = (index + 1) * 0.5;
                const direction = index % 2 === 0 ? 1 : -1;
                ring.style.transform = `rotate(${rotationAngle * speed * direction}deg)`;
            });
            requestAnimationFrame(animateShield);
        }
        
        if (shieldRings.length > 0) {
            animateShield();
        }
        
        // Animate statistics when they come into view
        const statsObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStatistic(entry.target);
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        statsElements.forEach(stat => {
            statsObserver.observe(stat);
        });
        
        // Floating animation for CTA buttons
        const ctaButtons = document.querySelectorAll('.cta-btn');
        ctaButtons.forEach((btn, index) => {
            btn.style.animationDelay = `${index * 0.2}s`;
            btn.classList.add('fade-in-up');
        });
    }
    
    /**
     * Animate statistical numbers
     */
    function animateStatistic(element) {
        const finalValue = element.textContent;
        const numericValue = parseInt(finalValue.replace(/[^\d]/g, ''));
        const hasPlus = finalValue.includes('+');
        const hasPercent = finalValue.includes('%');
        const isSpecial = finalValue.includes('/'); // For "24/7"
        
        if (isSpecial) return; // Don't animate special formats
        
        let currentValue = 0;
        const increment = numericValue / 60; // 60 frames for smooth animation
        const duration = 1500; // 1.5 seconds
        
        const timer = setInterval(() => {
            currentValue += increment;
            
            if (currentValue >= numericValue) {
                currentValue = numericValue;
                clearInterval(timer);
            }
            
            let displayValue = Math.floor(currentValue);
            
            if (hasPercent) {
                element.textContent = displayValue + '%';
            } else if (hasPlus) {
                element.textContent = displayValue.toLocaleString() + '+';
            } else {
                element.textContent = displayValue.toLocaleString();
            }
        }, duration / 60);
    }
    
    /**
     * Feature card interactions
     */
    function initFeatureInteractions() {
        const featureCards = document.querySelectorAll('.feature-card');
        
        featureCards.forEach(card => {
            // Add ripple effect on click
            card.addEventListener('click', createRippleEffect);
            
            // Enhanced hover effects
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
                this.style.boxShadow = '0 25px 50px rgba(124, 60, 33, 0.2)';
                
                // Animate the icon
                const icon = this.querySelector('.feature-icon');
                if (icon) {
                    icon.style.transform = 'scale(1.2) rotate(5deg)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
                this.style.boxShadow = '0 10px 30px rgba(124, 60, 33, 0.1)';
                
                const icon = this.querySelector('.feature-icon');
                if (icon) {
                    icon.style.transform = 'scale(1) rotate(0deg)';
                }
            });
            
            // Intersection observer for entrance animations
            const cardObserver = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                        cardObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });
            
            cardObserver.observe(card);
        });
    }
    
    /**
     * Create ripple effect on element click
     */
    function createRippleEffect(event) {
        const button = event.currentTarget;
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        const ripple = document.createElement('span');
        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(236, 130, 58, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;
        
        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        button.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }
    
    /**
     * Scroll-based effects and animations
     */
    function initScrollEffects() {
        let ticking = false;
        
        function updateScrollEffects() {
            const scrollY = window.pageYOffset;
            const windowHeight = window.innerHeight;
            
            // Parallax effect for hero background
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                const parallaxSpeed = 0.5;
                const yPos = -(scrollY * parallaxSpeed);
                heroSection.style.backgroundPosition = `center ${yPos}px`;
            }
            
            // Update shield animation based on scroll
            const securityShield = document.querySelector('.security-shield');
            if (securityShield) {
                const scrollProgress = Math.min(scrollY / windowHeight, 1);
                const rotationSpeed = scrollProgress * 360;
                securityShield.style.transform = `rotate(${rotationSpeed}deg)`;
            }
            
            ticking = false;
        }
        
        function requestScrollUpdate() {
            if (!ticking) {
                requestAnimationFrame(updateScrollEffects);
                ticking = true;
            }
        }
        
        window.addEventListener('scroll', requestScrollUpdate, { passive: true });
        
        // Smooth scroll for anchor links
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        anchorLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    
    /**
     * Performance optimizations
     */
    function initPerformanceOptimizations() {
        // Lazy load images when they're about to enter viewport
        const images = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px 0px'
        });
        
        images.forEach(img => {
            imageObserver.observe(img);
        });
        
        // Preload critical resources
        const criticalLinks = [
            '/css/style.css',
            '/js/script.js'
        ];
        
        criticalLinks.forEach(href => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = href.endsWith('.css') ? 'style' : 'script';
            link.href = href;
            document.head.appendChild(link);
        });
        
        // Monitor performance metrics
        if ('performance' in window && 'measure' in performance) {
            window.addEventListener('load', function() {
                performance.mark('page-load-complete');
                
                // Measure key metrics
                const navigation = performance.getEntriesByType('navigation')[0];
                const paintEntries = performance.getEntriesByType('paint');
                
                console.log('Performance Metrics:', {
                    domContentLoaded: navigation.domContentLoadedEventEnd - navigation.domContentLoadedEventStart,
                    loadComplete: navigation.loadEventEnd - navigation.loadEventStart,
                    firstPaint: paintEntries.find(entry => entry.name === 'first-paint')?.startTime,
                    firstContentfulPaint: paintEntries.find(entry => entry.name === 'first-contentful-paint')?.startTime
                });
            });
        }
    }
    
    // Add global error handling
    window.addEventListener('error', function(e) {
        console.error('JavaScript Error:', e.error);
        // In production, you might want to send this to an error tracking service
    });
    
    // Add unhandled promise rejection handling
    window.addEventListener('unhandledrejection', function(e) {
        console.error('Unhandled Promise Rejection:', e.reason);
        e.preventDefault();
    });
});

// Add CSS for animations
const animationStyles = `
    <style>
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fade-in-up 0.8s ease-out forwards;
        }
        
        .animate-in {
            animation: fade-in-up 0.6s ease-out forwards;
        }
        
        .lazy {
            filter: blur(5px);
            transition: filter 0.3s;
        }
        
        img {
            transition: filter 0.3s;
        }
        
        .feature-icon {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .security-shield {
            transition: transform 0.1s ease-out;
        }
        
        .hero-section {
            transition: background-position 0.1s ease-out;
        }
    </style>
`;

document.head.insertAdjacentHTML('beforeend', animationStyles);
