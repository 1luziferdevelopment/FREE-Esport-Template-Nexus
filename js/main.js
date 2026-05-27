/**
 * NEXUS Esports - Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initStickyNavbar();
    initScrollAnimations();
    initCursorGlow();
    initCounters();
    initCountdown();
    initBackToTop();
});

/* ==========================================================================
   Navigation Menu (Mobile Toggle)
   ========================================================================== */
function initNavigation() {
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const navMenu = document.getElementById('nav-menu');

    if (hamburgerBtn && navMenu) {
        hamburgerBtn.addEventListener('click', () => {
            const isExpanded = hamburgerBtn.getAttribute('aria-expanded') === 'true';
            hamburgerBtn.setAttribute('aria-expanded', !isExpanded);
            hamburgerBtn.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Close menu when clicking a link
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburgerBtn.setAttribute('aria-expanded', 'false');
                hamburgerBtn.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }
}

/* ==========================================================================
   Sticky Navbar
   ========================================================================== */
function initStickyNavbar() {
    const navbar = document.getElementById('navbar');
    
    if (navbar) {
        const handleScroll = () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };

        window.addEventListener('scroll', handleScroll);
        handleScroll(); // Trigger once on load
    }
}

/* ==========================================================================
   Scroll-Animationen (Intersection Observer)
   ========================================================================== */
function initScrollAnimations() {
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    
    if ('IntersectionObserver' in window && animateElements.length > 0) {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.15
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    observer.unobserve(entry.target); // Animates once
                }
            });
        }, observerOptions);

        animateElements.forEach(element => {
            observer.observe(element);
        });
    } else {
        // Fallback for browsers that don't support IntersectionObserver
        animateElements.forEach(element => {
            element.classList.add('animated');
        });
    }
}

/* ==========================================================================
   Cursor-Glow-Effekt
   ========================================================================== */
function initCursorGlow() {
    // Only enable on non-touch devices
    if (window.matchMedia('(hover: hover)').matches) {
        const glow = document.createElement('div');
        glow.className = 'cursor-glow';
        // Add styling dynamically to avoid polluting stylesheets if not supported
        Object.assign(glow.style, {
            position: 'fixed',
            width: '300px',
            height: '300px',
            background: 'radial-gradient(circle, rgba(0, 240, 255, 0.07) 0%, transparent 70%)',
            borderRadius: '50%',
            pointerEvents: 'none',
            zIndex: '9999',
            transform: 'translate(-50%, -50%)',
            top: '-500px',
            left: '-500px',
            transition: 'opacity 0.3s ease'
        });
        document.body.appendChild(glow);

        document.addEventListener('mousemove', (e) => {
            glow.style.left = `${e.clientX}px`;
            glow.style.top = `${e.clientY}px`;
            glow.style.opacity = '1';
        });

        document.addEventListener('mouseleave', () => {
            glow.style.opacity = '0';
        });
    }
}

/* ==========================================================================
   Counter-Animation
   ========================================================================== */
function initCounters() {
    const counters = document.querySelectorAll('.stat-number');
    
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'), 10);
                    const duration = 2000; // 2 seconds
                    const stepTime = 20;
                    const steps = duration / stepTime;
                    const increment = target / steps;
                    let current = 0;
                    
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            counter.textContent = target + (counter.getAttribute('data-suffix') || '');
                            clearInterval(timer);
                        } else {
                            counter.textContent = Math.floor(current) + (counter.getAttribute('data-suffix') || '');
                        }
                    }, stepTime);
                    
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => observer.observe(counter));
    } else {
        // Fallback
        counters.forEach(counter => {
            counter.textContent = counter.getAttribute('data-target') + (counter.getAttribute('data-suffix') || '');
        });
    }
}

/* ==========================================================================
   Countdown-Timer für nächstes Match
   ========================================================================== */
function initCountdown() {
    const countdownContainer = document.getElementById('match-countdown');
    if (!countdownContainer) return;

    const targetDateStr = countdownContainer.getAttribute('data-datetime');
    if (!targetDateStr) return;

    const targetDate = new Date(targetDateStr).getTime();

    const daysVal = document.getElementById('cd-days');
    const hoursVal = document.getElementById('cd-hours');
    const minsVal = document.getElementById('cd-mins');
    const secsVal = document.getElementById('cd-secs');

    const updateTimer = () => {
        const now = new Date().getTime();
        const difference = targetDate - now;

        if (difference <= 0) {
            countdownContainer.innerHTML = '<div class="match-live-badge neon-pulse" style="padding: 0.5rem 1.5rem; background: rgba(0, 255, 136, 0.1); border: 1px solid var(--success); color: var(--success); font-family: var(--font-heading); text-transform: uppercase; letter-spacing: 2px; border-radius: 4px;">Match läuft live!</div>';
            clearInterval(timerInterval);
            return;
        }

        const days = Math.floor(difference / (1000 * 60 * 60 * 24));
        const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((difference % (1000 * 60)) / 1000);

        if (daysVal) daysVal.textContent = String(days).padStart(2, '0');
        if (hoursVal) hoursVal.textContent = String(hours).padStart(2, '0');
        if (minsVal) minsVal.textContent = String(minutes).padStart(2, '0');
        if (secsVal) secsVal.textContent = String(seconds).padStart(2, '0');
    };

    updateTimer(); // Initial call
    const timerInterval = setInterval(updateTimer, 1000);
}

/* ==========================================================================
   Back To Top Button
   ========================================================================== */
function initBackToTop() {
    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                backToTopBtn.style.opacity = '1';
                backToTopBtn.style.pointerEvents = 'auto';
                backToTopBtn.style.transform = 'translateY(0)';
            } else {
                backToTopBtn.style.opacity = '0';
                backToTopBtn.style.pointerEvents = 'none';
                backToTopBtn.style.transform = 'translateY(10px)';
            }
        });
        
        // Initial state
        backToTopBtn.style.opacity = '0';
        backToTopBtn.style.pointerEvents = 'none';
        backToTopBtn.style.transform = 'translateY(10px)';

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}
