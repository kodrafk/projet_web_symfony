// script.js - Smooth Scroll Animations (Improved)

(function() {
    'use strict';

    // ===== Configuration =====
    const CONFIG = {
        threshold: 0.15,
        rootMargin: '0px 0px -80px 0px',
        easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
        durations: {
            fast: 400,
            normal: 600,
            slow: 800,
            verySlow: 1000
        },
        delays: {
            stagger: 120,
            section: 150
        }
    };

    // ===== Utility Functions =====
    function setInitialState(element, state) {
        if (!element) return;
        Object.assign(element.style, state);
    }

    function animateElement(element, finalState, duration = CONFIG.durations.normal, delay = 0) {
        if (!element) return;
        
        setTimeout(() => {
            element.style.transition = `
                transform ${duration}ms ${CONFIG.easing},
                opacity ${duration}ms ease
            `;
            Object.assign(element.style, finalState);
        }, delay);
    }

    // ===== About Section Animations =====
    function initAboutSection() {
        const aboutSection = document.querySelector('.about-section');
        if (!aboutSection) return;

        // Get elements
        const elements = {
            background: aboutSection.querySelector('.about-background'),
            imageBlock: aboutSection.querySelector('.about-image-block'),
            contentBlock: aboutSection.querySelector('.about-content-block'),
            badge: aboutSection.querySelector('.about-content-block .badge'),
            heading: aboutSection.querySelector('.about-content-block .h2'),
            paragraphs: aboutSection.querySelectorAll('.about-content-block .text-lg'),
            button: aboutSection.querySelector('.about-content-block .primary-fill-button-wrap')
        };

        // Set initial states (hidden)
        setInitialState(elements.background, {
            transform: 'translateX(100%)',
            opacity: '0'
        });

        setInitialState(elements.imageBlock, {
            transform: 'translateX(-100px) scale(0.9)',
            opacity: '0'
        });

        setInitialState(elements.contentBlock, {
            transform: 'translateX(80px)',
            opacity: '0'
        });

        // Stagger elements
        const staggerElements = [
            elements.badge,
            elements.heading,
            ...Array.from(elements.paragraphs),
            elements.button
        ].filter(Boolean);

        staggerElements.forEach(el => {
            setInitialState(el, {
                transform: 'translateY(40px)',
                opacity: '0'
            });
        });

        // Create observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runAboutAnimations(elements, staggerElements);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: CONFIG.threshold,
            rootMargin: CONFIG.rootMargin
        });

        observer.observe(aboutSection);
    }

    // ===== Features Section Animations (Image LEFT, Content RIGHT - Meet in Middle) =====
// ===== Features Section Animations (Image LEFT, Content RIGHT - Meet in Middle) =====
function initFeaturesSection() {
    const featuresSection = document.querySelector('.features-section');
    if (!featuresSection) return;

    console.log('Initializing Features Section animations');

    const elements = {
        imageBlock: featuresSection.querySelector('.features-image-block'),
        contentBlock: featuresSection.querySelector('.features-content-block'),
        badge: featuresSection.querySelector('.features-content-block .badge'),
        heading: featuresSection.querySelector('.features-content-block .h2'),
        description: featuresSection.querySelector('.content-head.is-features > .text-lg'),
        widgets: featuresSection.querySelectorAll('.features-widget')
    };

    // Image block comes from LEFT
    setInitialState(elements.imageBlock, {
        transform: 'translateX(-150px)',
        opacity: '0'
    });

    // Content block comes from RIGHT (including ALL its content)
    setInitialState(elements.contentBlock, {
        transform: 'translateX(150px)',
        opacity: '0'
    });

    // DON'T hide inner elements separately - let them move with the content block

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                runFeaturesAnimations(elements);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: CONFIG.threshold,
        rootMargin: CONFIG.rootMargin
    });

    observer.observe(featuresSection);
}

function runFeaturesAnimations(elements) {
    // Both slide in at the SAME TIME and meet in the middle
    
    // Image slides in from LEFT
    animateElement(elements.imageBlock, {
        transform: 'translateX(0)',
        opacity: '1'
    }, CONFIG.durations.verySlow, 0);

    // Content slides in from RIGHT with ALL content visible
    animateElement(elements.contentBlock, {
        transform: 'translateX(0)',
        opacity: '1'
    }, CONFIG.durations.verySlow, 0);
}
    function runAboutAnimations(elements, staggerElements) {
        // Step 1: Background slides in from right
        animateElement(elements.background, {
            transform: 'translateX(0%)',
            opacity: '1'
        }, CONFIG.durations.verySlow, 0);

        // Step 2: Image slides in from left with scale
        animateElement(elements.imageBlock, {
            transform: 'translateX(0) scale(1)',
            opacity: '1'
        }, CONFIG.durations.slow, 200);

        // Step 3: Content block slides in from right
        animateElement(elements.contentBlock, {
            transform: 'translateX(0)',
            opacity: '1'
        }, CONFIG.durations.slow, 400);

        // Step 4: Stagger animate inner elements
        staggerElements.forEach((el, index) => {
            animateElement(el, {
                transform: 'translateY(0)',
                opacity: '1'
            }, CONFIG.durations.normal, 600 + (index * CONFIG.delays.stagger));
        });
    }

    // ===== Service Section Animations =====
    function initServiceSection() {
        const serviceSection = document.querySelector('.service-section');
        if (!serviceSection) return;

        const titleBlock = serviceSection.querySelector('.section-title-block');
        const serviceCards = serviceSection.querySelectorAll('.service-widget');

        // Set initial states
        setInitialState(titleBlock, {
            transform: 'translateY(60px)',
            opacity: '0'
        });

        serviceCards.forEach((card, index) => {
            // Alternate direction for visual interest
            const direction = index % 2 === 0 ? -30 : 30;
            setInitialState(card, {
                transform: `translateY(80px) translateX(${direction}px) scale(0.9)`,
                opacity: '0'
            });
        });

        // Create observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runServiceAnimations(titleBlock, serviceCards);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: CONFIG.threshold,
            rootMargin: CONFIG.rootMargin
        });

        observer.observe(serviceSection);
    }

    function runServiceAnimations(titleBlock, serviceCards) {
        // Animate title
        animateElement(titleBlock, {
            transform: 'translateY(0)',
            opacity: '1'
        }, CONFIG.durations.slow, 0);

        // Stagger animate cards
        serviceCards.forEach((card, index) => {
            animateElement(card, {
                transform: 'translateY(0) translateX(0) scale(1)',
                opacity: '1'
            }, CONFIG.durations.slow, 250 + (index * 180));
        });
    }

    // ===== Smooth Parallax Effect =====
    function initParallax() {
        const aboutImage = document.querySelector('.about-image');
        const aboutSection = document.querySelector('.about-section');
        
        if (!aboutImage || !aboutSection) return;

        let ticking = false;
        let lastScrollY = window.scrollY;

        function updateParallax() {
            const scrollY = window.scrollY;
            const sectionRect = aboutSection.getBoundingClientRect();
            const windowHeight = window.innerHeight;

            // Only apply parallax when section is in view
            if (sectionRect.top < windowHeight && sectionRect.bottom > 0) {
                const scrollProgress = (windowHeight - sectionRect.top) / (windowHeight + sectionRect.height);
                const parallaxValue = (scrollProgress - 0.5) * 40; // -20px to +20px range
                
                aboutImage.style.transform = `translateY(${parallaxValue}px)`;
            }

            ticking = false;
        }

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });
    }

    // ===== Button Hover Effects =====
    function initButtonEffects() {
        const primaryButtons = document.querySelectorAll('.primary-fill-button');

        primaryButtons.forEach(button => {
            const bg = button.querySelector('.primary-button-bg');
            if (!bg) return;

            button.addEventListener('mouseenter', () => {
                bg.style.transition = `transform 0.4s ${CONFIG.easing}`;
                bg.style.transform = 'translateY(0)';
            });

            button.addEventListener('mouseleave', () => {
                bg.style.transition = `transform 0.4s ${CONFIG.easing}`;
                bg.style.transform = 'translateY(100%)';
            });

            // Focus states for accessibility
            button.addEventListener('focus', () => {
                bg.style.transition = `transform 0.4s ${CONFIG.easing}`;
                bg.style.transform = 'translateY(0)';
            });

            button.addEventListener('blur', () => {
                bg.style.transition = `transform 0.4s ${CONFIG.easing}`;
                bg.style.transform = 'translateY(100%)';
            });
        });
    }

    // ===== Service Card Hover Effects =====
    function initServiceCardEffects() {
        const serviceWidgets = document.querySelectorAll('.service-widget');

        serviceWidgets.forEach(widget => {
            const buttonText = widget.querySelector('.service-button-text');
            const icon = widget.querySelector('.service-button-icon');

            if (buttonText) {
                // Set initial state
                buttonText.style.maxWidth = '0';
                buttonText.style.opacity = '0';
                buttonText.style.marginRight = '0';

                widget.addEventListener('mouseenter', () => {
                    buttonText.style.transition = `
                        max-width 0.4s ${CONFIG.easing},
                        opacity 0.3s ease 0.1s,
                        margin-right 0.3s ease
                    `;
                    buttonText.style.maxWidth = '120px';
                    buttonText.style.opacity = '1';
                    buttonText.style.marginRight = '8px';
                });

                widget.addEventListener('mouseleave', () => {
                    buttonText.style.transition = `
                        max-width 0.3s ${CONFIG.easing},
                        opacity 0.2s ease,
                        margin-right 0.2s ease
                    `;
                    buttonText.style.maxWidth = '0';
                    buttonText.style.opacity = '0';
                    buttonText.style.marginRight = '0';
                });
            }
        });
    }
    

    // ===== Image Hover Effect Enhancement =====
    function initImageEffects() {
        const aboutImage = document.querySelector('.about-image');
        if (!aboutImage) return;

        let isHovering = false;

        aboutImage.addEventListener('mouseenter', () => {
            isHovering = true;
        });

        aboutImage.addEventListener('mouseleave', () => {
            isHovering = false;
            aboutImage.style.transform = '';
        });

        // Subtle mouse follow effect
        aboutImage.addEventListener('mousemove', (e) => {
            if (!isHovering) return;

            const rect = aboutImage.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;

            aboutImage.style.transform = `
                scale(1.03) 
                translateY(-5px)
                rotateY(${x * 5}deg) 
                rotateX(${-y * 5}deg)
            `;
        });
    }

    function initBenefitSection() {

            const benefitImage1 = document.querySelector('.benefit-image-1');
    const benefitImage2 = document.querySelector('.benefit-image-2');
    
    const images = [benefitImage1, benefitImage2].filter(Boolean);
    
    images.forEach(image => {
        if (!image) return;

        let isHovering = false;

        image.addEventListener('mouseenter', () => {
            isHovering = true;
        });

        image.addEventListener('mouseleave', () => {
            isHovering = false;
            image.style.transform = '';
        });

        // 3D tilt effect on mouse move
        image.addEventListener('mousemove', (e) => {
            if (!isHovering) return;

            const rect = image.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;

            image.style.transform = `
                scale(1.03) 
                translateY(-5px)
                rotateY(${x * 5}deg) 
                rotateX(${-y * 5}deg)
            `;
        });
    });
        const benefitSection = document.querySelector('.benefit-section');
        if (!benefitSection) {
            console.log('Benefit section not found');
            return;
        }

        console.log('Initializing Benefit Section animations');

        const elements = {
            background: benefitSection.querySelector('.benefit-background'),
            contentBlock: benefitSection.querySelector('.benefit-content-block'),
            badge: benefitSection.querySelector('.benefit-content-block .badge'),
            heading: benefitSection.querySelector('.benefit-content-block .h2'),
            description: benefitSection.querySelector('.content-head.is-benefit > .text-lg'),
            listItems: benefitSection.querySelectorAll('.benefit-list-item'),
            button: benefitSection.querySelector('.benefit-content-block .primary-fill-button-wrap'),
            imageBlock: benefitSection.querySelector('.benefit-image-block'),
            image1: benefitSection.querySelector('.benefit-image-1'),
            image2: benefitSection.querySelector('.benefit-image-2')
        };

        // Background from LEFT
        setInitialState(elements.background, {
            transform: 'translateX(-100%)',
            opacity: '0'
        });

        // Content from LEFT
        setInitialState(elements.contentBlock, {
            transform: 'translateX(-80px)',
            opacity: '0'
        });

        // Images from RIGHT
        setInitialState(elements.imageBlock, {
            transform: 'translateX(100px) scale(0.95)',
            opacity: '0'
        });

        setInitialState(elements.image1, {
            transform: 'translateX(60px) scale(0.9)',
            opacity: '0'
        });

        setInitialState(elements.image2, {
            transform: 'translateX(80px) scale(0.9)',
            opacity: '0'
        });

        // Stagger elements
        const staggerElements = [
            elements.badge,
            elements.heading,
            elements.description,
            ...Array.from(elements.listItems),
            elements.button
        ].filter(Boolean);

        staggerElements.forEach(el => {
            setInitialState(el, {
                transform: 'translateY(30px)',
                opacity: '0'
            });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    console.log('Benefit section is visible - running animations');
                    runBenefitAnimations(elements, staggerElements);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: CONFIG.threshold,
            rootMargin: CONFIG.rootMargin
        });

        observer.observe(benefitSection);

    }

    function runBenefitAnimations(elements, staggerElements) {
        // Step 1: Background slides in from LEFT
        animateElement(elements.background, {
            transform: 'translateX(0%)',
            opacity: '1'
        }, CONFIG.durations.verySlow, 0);

        // Step 2: Content block slides in from LEFT
        animateElement(elements.contentBlock, {
            transform: 'translateX(0)',
            opacity: '1'
        }, CONFIG.durations.slow, 200);

        // Step 3: Image block slides in from RIGHT
        animateElement(elements.imageBlock, {
            transform: 'translateX(0) scale(1)',
            opacity: '1'
        }, CONFIG.durations.slow, 250);

        // Step 4: Image 1 from RIGHT
        animateElement(elements.image1, {
            transform: 'translateX(0) scale(1)',
            opacity: '1'
        }, CONFIG.durations.slow, 400);

        // Step 5: Image 2 from RIGHT (delayed)
        animateElement(elements.image2, {
            transform: 'translateX(0) scale(1)',
            opacity: '1'
        }, CONFIG.durations.slow, 550);

        // Step 6: Stagger animate inner elements
        staggerElements.forEach((el, index) => {
            animateElement(el, {
                transform: 'translateY(0)',
                opacity: '1'
            }, CONFIG.durations.normal, 500 + (index * 100));
        });


    }


    // ===== Check for Reduced Motion Preference =====
    function prefersReducedMotion() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    // ===== Initialize Everything =====
    function init() {
        // Skip animations if user prefers reduced motion
        if (prefersReducedMotion()) {
            console.log('Reduced motion preferred - animations disabled');
            return;
        }

        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAll);
        } else {
            initAll();
        }
    }

    // ===== Testimonial Section Animations =====
function initTestimonialSection() {
    const testimonialSection = document.querySelector('.testimonial-section');
    if (!testimonialSection) return;

    console.log('Initializing Testimonial Section animations');

    const elements = {
        titleBlock: testimonialSection.querySelector('.section-title-block'),
        badge: testimonialSection.querySelector('.badge'),
        heading: testimonialSection.querySelector('.h2'),
        cards: testimonialSection.querySelectorAll('.testimonial-card'),
        button: testimonialSection.querySelector('.primary-fill-button-wrap')
    };

    // Title block from top
    setInitialState(elements.titleBlock, {
        transform: 'translateY(-50px)',
        opacity: '0'
    });

    // Cards - stagger from bottom with alternating directions
    elements.cards.forEach((card, index) => {
        const direction = index === 0 ? -30 : index === 2 ? 30 : 0;
        setInitialState(card, {
            transform: `translateY(80px) translateX(${direction}px) scale(0.95)`,
            opacity: '0'
        });
    });

    // Button from bottom
    setInitialState(elements.button, {
        transform: 'translateY(40px)',
        opacity: '0'
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                runTestimonialAnimations(elements);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: CONFIG.threshold,
        rootMargin: CONFIG.rootMargin
    });

    observer.observe(testimonialSection);
}

function runTestimonialAnimations(elements) {
    // Title block slides down
    animateElement(elements.titleBlock, {
        transform: 'translateY(0)',
        opacity: '1'
    }, CONFIG.durations.slow, 0);

    // Cards stagger in
    elements.cards.forEach((card, index) => {
        animateElement(card, {
            transform: 'translateY(0) translateX(0) scale(1)',
            opacity: '1'
        }, CONFIG.durations.slow, 300 + (index * 150));
    });

    // Button fades up
    animateElement(elements.button, {
        transform: 'translateY(0)',
        opacity: '1'
    }, CONFIG.durations.normal, 800);
}

// ===== Blog Section Animations =====
function initBlogSection() {
    const blogSection = document.querySelector('.blog-section');
    if (!blogSection) return;

    console.log('Initializing Blog Section animations');

    const elements = {
        titleBlock: blogSection.querySelector('.section-title-block'),
        badge: blogSection.querySelector('.badge'),
        heading: blogSection.querySelector('.h2'),
        description: blogSection.querySelector('.section-head > .text-lg'),
        cards: blogSection.querySelectorAll('.blog-card')
    };

    // Title block from top
    setInitialState(elements.titleBlock, {
        transform: 'translateY(-40px)',
        opacity: '0'
    });

    // Description
    setInitialState(elements.description, {
        transform: 'translateY(30px)',
        opacity: '0'
    });

    // Cards - stagger from bottom
    elements.cards.forEach((card, index) => {
        setInitialState(card, {
            transform: 'translateY(60px) scale(0.95)',
            opacity: '0'
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                runBlogAnimations(elements);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: CONFIG.threshold,
        rootMargin: CONFIG.rootMargin
    });

    observer.observe(blogSection);
}

function runBlogAnimations(elements) {
    // Title block slides down
    animateElement(elements.titleBlock, {
        transform: 'translateY(0)',
        opacity: '1'
    }, CONFIG.durations.slow, 0);

    // Description fades up
    animateElement(elements.description, {
        transform: 'translateY(0)',
        opacity: '1'
    }, CONFIG.durations.normal, 200);

    // Cards stagger in
    elements.cards.forEach((card, index) => {
        animateElement(card, {
            transform: 'translateY(0) scale(1)',
            opacity: '1'
        }, CONFIG.durations.slow, 400 + (index * 150));
    });
}

// ===== CTA Section Animations =====
function initCTASection() {
    const ctaSection = document.querySelector('.cta-section');
    if (!ctaSection) return;

    console.log('Initializing CTA Section animations');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                console.log('CTA section is visible - animations triggered');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.2,
        rootMargin: '0px 0px -50px 0px'
    });

    observer.observe(ctaSection);
}


    function initAll() {
        initAboutSection();
        initServiceSection();
        initParallax();
        initBenefitSection();
        initButtonEffects();
        initServiceCardEffects();
        initImageEffects();
        initFeaturesSection();
        initTestimonialSection();
        initBlogSection();
        initCTASection();
        console.log('✨ Animations initialized');
    }

    // Run initialization
    init();

    

})();




