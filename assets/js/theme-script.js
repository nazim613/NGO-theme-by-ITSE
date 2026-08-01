/**
 * Premium Theme Script - Arpan Animal NGO
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. Initialize Lucide Icons ---
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // --- 2. Dynamic Island Scroll Effect ---
    const navbarWrapper = document.querySelector('.navbar-wrapper');
    
    const handleNavbarScroll = () => {
        if (window.scrollY > 50) {
            navbarWrapper.classList.add('scrolled');
        } else {
            navbarWrapper.classList.remove('scrolled');
        }
    };

    // Run on scroll
    window.addEventListener('scroll', handleNavbarScroll);
    // Run on initial load in case user refreshed partway down page
    handleNavbarScroll();

    // --- 3. Mobile Menu Slide Drawer ---
    const mobileToggle = document.querySelector('.mobile-nav-toggle');
    const mobileClose = document.querySelector('.mobile-menu-close');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');
    const mobileBackdrop = document.getElementById('mobile-menu-backdrop');
    const body = document.body;

    const openMobileMenu = () => {
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
        if (mobileDrawer) mobileDrawer.classList.add('active');
        if (mobileBackdrop) mobileBackdrop.classList.add('active');
        body.classList.add('mobile-menu-active');
        body.style.overflow = 'hidden';
    };

    const closeMobileMenu = () => {
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
        if (mobileDrawer) mobileDrawer.classList.remove('active');
        if (mobileBackdrop) mobileBackdrop.classList.remove('active');
        body.classList.remove('mobile-menu-active');
        body.style.overflow = '';
    };

    if (mobileToggle) {
        mobileToggle.addEventListener('click', openMobileMenu);
    }

    if (mobileClose) {
        mobileClose.addEventListener('click', closeMobileMenu);
    }

    if (mobileBackdrop) {
        mobileBackdrop.addEventListener('click', closeMobileMenu);
    }

    // Close mobile menu when links are clicked
    if (mobileDrawer) {
        const mobileLinks = mobileDrawer.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    // --- 4. GSAP & ScrollTrigger Viewport Animations ---
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        // Register ScrollTrigger plugin
        gsap.registerPlugin(ScrollTrigger);

        // 1. Hero Load Stagger Timeline
        const heroTimeline = gsap.timeline();
        if (document.querySelector('.hero-section')) {
            heroTimeline.from('.hero-badge', { opacity: 0, y: 20, duration: 0.6, ease: 'power2.out' })
                        .from('.hero-title', { opacity: 0, y: 35, duration: 0.8, ease: 'power3.out' }, '-=0.4')
                        .from('.hero-desc', { opacity: 0, y: 20, duration: 0.8, ease: 'power2.out' }, '-=0.6')
                        .from('.hero-actions', { opacity: 0, y: 15, duration: 0.6, ease: 'power2.out' }, '-=0.6')
                        .from('.hero-visual', { opacity: 0, scale: 0.95, duration: 1, ease: 'power2.out' }, '-=0.8');
        }

        // 2a. Focus Section — Premium staggered card reveal (desktop only)
        if (document.querySelector('.focus-grid')) {
            const focusCards = gsap.utils.toArray('.focus-card');

            // Safety timeout: if cards are still hidden after 2s, force-show them
            const cardSafetyTimer = setTimeout(() => {
                focusCards.forEach(card => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0px)';
                });
            }, 2000);

            // On mobile (<=768px), skip animation entirely — show cards immediately
            if (window.innerWidth <= 768) {
                clearTimeout(cardSafetyTimer);
                focusCards.forEach(card => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0px)';
                });
            } else {
                // Desktop: staggered fan-in from below
                gsap.to(focusCards, {
                    opacity: 1,
                    y: 0,
                    duration: 0.85,
                    ease: 'power3.out',
                    stagger: {
                        each: 0.18,
                        from: 'start'
                    },
                    scrollTrigger: {
                        trigger: '.focus-grid',
                        start: 'top 85%',
                        toggleActions: 'play none none none',
                        onEnter: () => clearTimeout(cardSafetyTimer)
                    }
                });
            }
        }

        // 2b. Generic Scroll Reveal for card blocks
        gsap.utils.toArray('.scroll-reveal').forEach(card => {
            gsap.from(card, {
                opacity: 0,
                y: 50,
                duration: 0.8,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: card,
                    start: 'top 88%',
                    toggleActions: 'play none none none'
                }
            });
        });

        // 3. Staggered reveal for grids
        const staggerContainers = document.querySelectorAll('[data-stagger-container]');
        staggerContainers.forEach(container => {
            const children = container.querySelectorAll('[data-stagger-item]');
            if (children.length > 0) {
                gsap.from(children, {
                    opacity: 0,
                    y: 30,
                    stagger: 0.15,
                    duration: 0.8,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: container,
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    }
                });
            }
        });

        // 4. Dynamic Count-Up Animations for impact stats
        gsap.utils.toArray('.counter-val').forEach(counter => {
            const endVal = parseInt(counter.getAttribute('data-to')) || 0;
            
            gsap.fromTo(counter, 
                { innerText: 0 }, 
                {
                    innerText: endVal,
                    duration: 2.2,
                    ease: 'power1.out',
                    snap: { innerText: 1 },
                    scrollTrigger: {
                        trigger: counter,
                        start: 'top 88%',
                        toggleActions: 'play none none none'
                    },
                    onUpdate: function() {
                        // Format numbers nicely with commas (e.g. 14,000)
                        counter.innerText = Math.ceil(parseFloat(counter.innerText)).toLocaleString();
                    }
                }
            );
        });

        // 5. Classic Viewport Data-Animate reveals
        const animateElements = document.querySelectorAll('[data-animate]');
        animateElements.forEach(el => {
            const animType = el.getAttribute('data-animate') || 'fade-up';
            const animDelay = parseFloat(el.getAttribute('data-delay')) || 0;
            const animDuration = parseFloat(el.getAttribute('data-duration')) || 0.8;
            
            let fromVars = {
                opacity: 0,
                duration: animDuration,
                delay: animDelay,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                }
            };

            if (animType === 'fade-up') {
                fromVars.y = 40;
            } else if (animType === 'fade-down') {
                fromVars.y = -40;
            } else if (animType === 'fade-left') {
                fromVars.x = 40;
            } else if (animType === 'fade-right') {
                fromVars.x = -40;
            } else if (animType === 'scale-up') {
                fromVars.scale = 0.92;
                fromVars.y = 15;
            }
            
            gsap.from(el, fromVars);
        });
    }
});
