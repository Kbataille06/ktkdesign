/**
 * KTK Designed - Animations Core
 * Powered by GSAP & ScrollTrigger
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialiser ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    initNavbar();
    initHeroAnimations();
    initScrollRevelations();
    initGlitchEffect();
});

function initNavbar() {
    const navbar = document.querySelector('.navbar');

    // Assombrir la navbar au scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(7, 12, 20, 0.9)';
            navbar.style.backdropFilter = 'blur(10px)';
            navbar.style.borderBottom = '1px solid var(--color-border-glass)';
        } else {
            navbar.style.background = 'transparent';
            navbar.style.backdropFilter = 'none';
            navbar.style.borderBottom = 'none';
        }
    });

    // Animation d'entrée nav
    gsap.from('.brand-logo', { y: -50, opacity: 0, duration: 1, ease: 'power3.out' });
    gsap.from('.nav-link', { y: -50, opacity: 0, duration: 0.8, stagger: 0.1, ease: 'power3.out', delay: 0.2 });
    gsap.from('.btn-whatsapp', { scale: 0, opacity: 0, duration: 0.8, ease: 'back.out(1.7)', delay: 0.6 });
}

function initHeroAnimations() {
    if (!document.querySelector('.title-hero')) return;

    const tl = gsap.timeline();

    tl.from('.title-hero', {
        y: 100,
        opacity: 0,
        duration: 1.5,
        ease: 'power4.out',
        delay: 0.5
    })
        .from('.title-hero-outline', {
            y: 50,
            opacity: 0,
            duration: 1.2,
            ease: 'power4.out'
        }, "-=1")
        .from('.hero-meta', {
            x: -50,
            opacity: 0,
            duration: 1
        }, "-=0.5")
        .from('.scroll-indicator', {
            opacity: 0,
            duration: 1
        }, "-=0.5");

    // Parallaxe très subtil sur le hero text
    gsap.to('.hero-content', {
        yPercent: 30,
        ease: "none",
        scrollTrigger: {
            trigger: ".hero-section",
            start: "top top",
            end: "bottom top",
            scrub: true
        }
    });
}

function initScrollRevelations() {
    // Révéler les titres de section
    gsap.utils.toArray('.title-section').forEach(title => {
        gsap.from(title, {
            scrollTrigger: {
                trigger: title,
                start: "top 85%",
                toggleActions: "play none none reverse"
            },
            y: 50,
            opacity: 0,
            duration: 1,
            ease: "power3.out"
        });
    });

    // Révéler les cartes avec effet cascade (stagger)
    gsap.utils.toArray('.grid').forEach(grid => {
        const cards = grid.querySelectorAll('.glass-card');
        if (cards.length > 0) {
            gsap.from(cards, {
                scrollTrigger: {
                    trigger: grid,
                    start: "top 85%"
                },
                y: 50,
                opacity: 0,
                duration: 0.8,
                stagger: 0.15,
                ease: "power3.out"
            });
        }
    });
}

function initGlitchEffect() {
    const glitchTitle = document.querySelector('.glitch-text');
    if (!glitchTitle) return;

    // Ajouter un glitch aléatoire occasionnel pour renforcer l'ambiance
    setInterval(() => {
        glitchTitle.style.animation = 'none';
        void glitchTitle.offsetWidth; // trigger reflow
        glitchTitle.style.animation = null;
    }, Math.random() * 5000 + 3000);
}
