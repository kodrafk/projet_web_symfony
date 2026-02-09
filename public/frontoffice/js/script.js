// script.js - Smooth Scroll Animations (Improved)
(function() {
    'use strict';
    const CONFIG = {
        threshold: 0.15,
        rootMargin: '0px 0px -80px 0px',
        easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
        durations: { fast: 400, normal: 600, slow: 800, verySlow: 1000 },
        delays: { stagger: 120, section: 150 }
    };
    function setInitialState(element, state) { if (!element) return; Object.assign(element.style, state); }
    function animateElement(element, finalState, duration = CONFIG.durations.normal, delay = 0) {
        if (!element) return;
        setTimeout(() => {
            element.style.transition = `transform ${duration}ms ${CONFIG.easing}, opacity ${duration}ms ease`;
            Object.assign(element.style, finalState);
        }, delay);
    }
    function initAboutSection() {
        const aboutSection = document.querySelector('.about-section');
        if (!aboutSection) return;
        const elements = {
            background: aboutSection.querySelector('.about-background'),
            imageBlock: aboutSection.querySelector('.about-image-block'),
            contentBlock: aboutSection.querySelector('.about-content-block'),
            badge: aboutSection.querySelector('.about-content-block .badge'),
            heading: aboutSection.querySelector('.about-content-block .h2'),
            paragraphs: aboutSection.querySelectorAll('.about-content-block .text-lg'),
            button: aboutSection.querySelector('.about-content-block .primary-fill-button-wrap')
        };
        setInitialState(elements.background, { transform: 'translateX(100%)', opacity: '0' });
        setInitialState(elements.imageBlock, { transform: 'translateX(-100px) scale(0.9)', opacity: '0' });
        setInitialState(elements.contentBlock, { transform: 'translateX(80px)', opacity: '0' });
        const staggerElements = [elements.badge, elements.heading, ...Array.from(elements.paragraphs), elements.button].filter(Boolean);
        staggerElements.forEach(el => setInitialState(el, { transform: 'translateY(40px)', opacity: '0' }));
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { runAboutAnimations(elements, staggerElements); observer.unobserve(entry.target); } });
        }, { threshold: CONFIG.threshold, rootMargin: CONFIG.rootMargin });
        observer.observe(aboutSection);
    }
    function runAboutAnimations(elements, staggerElements) {
        animateElement(elements.background, { transform: 'translateX(0%)', opacity: '1' }, CONFIG.durations.verySlow, 0);
        animateElement(elements.imageBlock, { transform: 'translateX(0) scale(1)', opacity: '1' }, CONFIG.durations.slow, 200);
        animateElement(elements.contentBlock, { transform: 'translateX(0)', opacity: '1' }, CONFIG.durations.slow, 400);
        staggerElements.forEach((el, index) => animateElement(el, { transform: 'translateY(0)', opacity: '1' }, CONFIG.durations.normal, 600 + (index * CONFIG.delays.stagger)));
    }
    function initServiceSection() {
        const serviceSection = document.querySelector('.service-section');
        if (!serviceSection) return;
        const titleBlock = serviceSection.querySelector('.section-title-block');
        const serviceCards = serviceSection.querySelectorAll('.service-widget');
        setInitialState(titleBlock, { transform: 'translateY(60px)', opacity: '0' });
        serviceCards.forEach((card, index) => {
            const direction = index % 2 === 0 ? -30 : 30;
            setInitialState(card, { transform: `translateY(80px) translateX(${direction}px) scale(0.9)`, opacity: '0' });
        });
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { runServiceAnimations(titleBlock, serviceCards); observer.unobserve(entry.target); } });
        }, { threshold: CONFIG.threshold, rootMargin: CONFIG.rootMargin });
        observer.observe(serviceSection);
    }
    function runServiceAnimations(titleBlock, serviceCards) {
        animateElement(titleBlock, { transform: 'translateY(0)', opacity: '1' }, CONFIG.durations.slow, 0);
        serviceCards.forEach((card, index) => animateElement(card, { transform: 'translateY(0) translateX(0) scale(1)', opacity: '1' }, CONFIG.durations.slow, 250 + (index * 180)));
    }
    function initParallax() {
        const aboutImage = document.querySelector('.about-image');
        const aboutSection = document.querySelector('.about-section');
        if (!aboutImage || !aboutSection) return;
        let ticking = false;
        function updateParallax() {
            const scrollY = window.scrollY;
            const sectionRect = aboutSection.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            if (sectionRect.top < windowHeight && sectionRect.bottom > 0) {
                const scrollProgress = (windowHeight - sectionRect.top) / (windowHeight + sectionRect.height);
                aboutImage.style.transform = `translateY(${(scrollProgress - 0.5) * 40}px)`;
            }
            ticking = false;
        }
        window.addEventListener('scroll', () => { if (!ticking) { requestAnimationFrame(updateParallax); ticking = true; } }, { passive: true });
    }
    function initButtonEffects() {
        document.querySelectorAll('.primary-fill-button').forEach(button => {
            const bg = button.querySelector('.primary-button-bg');
            if (!bg) return;
            button.addEventListener('mouseenter', () => { bg.style.transform = 'translateY(0)'; });
            button.addEventListener('mouseleave', () => { bg.style.transform = 'translateY(100%)'; });
        });
    }
    function initServiceCardEffects() {
        document.querySelectorAll('.service-widget').forEach(widget => {
            const buttonText = widget.querySelector('.service-button-text');
            if (!buttonText) return;
            widget.addEventListener('mouseenter', () => { buttonText.style.maxWidth = '120px'; buttonText.style.opacity = '1'; });
            widget.addEventListener('mouseleave', () => { buttonText.style.maxWidth = '0'; buttonText.style.opacity = '0'; });
        });
    }
    function initImageEffects() {
        const aboutImage = document.querySelector('.about-image');
        if (!aboutImage) return;
        aboutImage.addEventListener('mouseleave', () => { aboutImage.style.transform = ''; });
    }
    function initBenefitSection() {
        const benefitSection = document.querySelector('.benefit-section');
        if (!benefitSection) return;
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
        setInitialState(elements.background, { transform: 'translateX(-100%)', opacity: '0' });
        setInitialState(elements.contentBlock, { transform: 'translateX(-80px)', opacity: '0' });
        setInitialState(elements.imageBlock, { transform: 'translateX(100px) scale(0.95)', opacity: '0' });
        setInitialState(elements.image1, { transform: 'translateX(60px) scale(0.9)', opacity: '0' });
        setInitialState(elements.image2, { transform: 'translateX(80px) scale(0.9)', opacity: '0' });
        const staggerElements = [elements.badge, elements.heading, elements.description, ...Array.from(elements.listItems), elements.button].filter(Boolean);
        staggerElements.forEach(el => setInitialState(el, { transform: 'translateY(30px)', opacity: '0' }));
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { runBenefitAnimations(elements, staggerElements); observer.unobserve(entry.target); } });
        }, { threshold: CONFIG.threshold, rootMargin: CONFIG.rootMargin });
        observer.observe(benefitSection);
    }
    function runBenefitAnimations(elements, staggerElements) {
        animateElement(elements.background, { transform: 'translateX(0%)', opacity: '1' }, CONFIG.durations.verySlow, 0);
        animateElement(elements.contentBlock, { transform: 'translateX(0)', opacity: '1' }, CONFIG.durations.slow, 200);
        animateElement(elements.imageBlock, { transform: 'translateX(0) scale(1)', opacity: '1' }, CONFIG.durations.slow, 250);
        animateElement(elements.image1, { transform: 'translateX(0) scale(1)', opacity: '1' }, CONFIG.durations.slow, 400);
        animateElement(elements.image2, { transform: 'translateX(0) scale(1)', opacity: '1' }, CONFIG.durations.slow, 550);
        staggerElements.forEach((el, index) => animateElement(el, { transform: 'translateY(0)', opacity: '1' }, CONFIG.durations.normal, 500 + (index * 100)));
    }
    function initFeaturesSection() {
        const featuresSection = document.querySelector('.features-section');
        if (!featuresSection) return;
        const elements = {
            imageBlock: featuresSection.querySelector('.features-image-block'),
            contentBlock: featuresSection.querySelector('.features-content-block')
        };
        setInitialState(elements.imageBlock, { transform: 'translateX(-150px)', opacity: '0' });
        setInitialState(elements.contentBlock, { transform: 'translateX(150px)', opacity: '0' });
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { animateElement(elements.imageBlock, { transform: 'translateX(0)', opacity: '1' }, CONFIG.durations.verySlow, 0); animateElement(elements.contentBlock, { transform: 'translateX(0)', opacity: '1' }, CONFIG.durations.verySlow, 0); observer.unobserve(entry.target); } });
        }, { threshold: CONFIG.threshold, rootMargin: CONFIG.rootMargin });
        observer.observe(featuresSection);
    }
    function initTestimonialSection() {
        const testimonialSection = document.querySelector('.testimonial-section');
        if (!testimonialSection) return;
        const elements = {
            titleBlock: testimonialSection.querySelector('.section-title-block'),
            cards: testimonialSection.querySelectorAll('.testimonial-card'),
            button: testimonialSection.querySelector('.primary-fill-button-wrap')
        };
        setInitialState(elements.titleBlock, { transform: 'translateY(-50px)', opacity: '0' });
        elements.cards.forEach((card, index) => { const d = index === 0 ? -30 : index === 2 ? 30 : 0; setInitialState(card, { transform: `translateY(80px) translateX(${d}px) scale(0.95)`, opacity: '0' }); });
        setInitialState(elements.button, { transform: 'translateY(40px)', opacity: '0' });
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { animateElement(elements.titleBlock, { transform: 'translateY(0)', opacity: '1' }, CONFIG.durations.slow, 0); elements.cards.forEach((c, i) => animateElement(c, { transform: 'translateY(0) translateX(0) scale(1)', opacity: '1' }, CONFIG.durations.slow, 300 + (i * 150))); animateElement(elements.button, { transform: 'translateY(0)', opacity: '1' }, CONFIG.durations.normal, 800); observer.unobserve(entry.target); } });
        }, { threshold: CONFIG.threshold, rootMargin: CONFIG.rootMargin });
        observer.observe(testimonialSection);
    }
    function initBlogSection() {
        const blogSection = document.querySelector('.blog-section');
        if (!blogSection) return;
        const elements = {
            titleBlock: blogSection.querySelector('.section-title-block'),
            description: blogSection.querySelector('.section-head > .text-lg'),
            cards: blogSection.querySelectorAll('.blog-card')
        };
        setInitialState(elements.titleBlock, { transform: 'translateY(-40px)', opacity: '0' });
        if (elements.description) setInitialState(elements.description, { transform: 'translateY(30px)', opacity: '0' });
        elements.cards.forEach(card => setInitialState(card, { transform: 'translateY(60px) scale(0.95)', opacity: '0' }));
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { animateElement(elements.titleBlock, { transform: 'translateY(0)', opacity: '1' }, CONFIG.durations.slow, 0); if (elements.description) animateElement(elements.description, { transform: 'translateY(0)', opacity: '1' }, CONFIG.durations.normal, 200); elements.cards.forEach((c, i) => animateElement(c, { transform: 'translateY(0) scale(1)', opacity: '1' }, CONFIG.durations.slow, 400 + (i * 150))); observer.unobserve(entry.target); } });
        }, { threshold: CONFIG.threshold, rootMargin: CONFIG.rootMargin });
        observer.observe(blogSection);
    }
    function initCTASection() {
        const ctaSection = document.querySelector('.cta-section');
        if (!ctaSection) return;
        const observer = new IntersectionObserver((entries) => { entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); } }); }, { threshold: 0.2, rootMargin: '0px 0px -50px 0px' });
        observer.observe(ctaSection);
    }
    function initAll() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        initAboutSection(); initServiceSection(); initParallax(); initBenefitSection(); initButtonEffects(); initServiceCardEffects(); initImageEffects(); initFeaturesSection(); initTestimonialSection(); initBlogSection(); initCTASection();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
    else initAll();
})();
