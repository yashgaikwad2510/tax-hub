document.addEventListener('DOMContentLoaded', function() {
    // Initialize Particles.js if container exists
    if (document.getElementById('particles-js')) {
        particlesJS('particles-js', {
            "particles": {
                "number": {
                    "value": 80,
                    "density": {
                        "enable": true,
                        "value_area": 800
                    }
                },
                "color": {
                    "value": "#ffffff"
                },
                "shape": {
                    "type": "circle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    },
                    "polygon": {
                        "nb_sides": 5
                    }
                },
                "opacity": {
                    "value": 0.5,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 2,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.4,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 1,
                    "direction": "none",
                    "random": true,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": false,
                    "attract": {
                        "enable": true,
                        "rotateX": 600,
                        "rotateY": 1200
                    }
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    },
                    "resize": true
                },
                "modes": {
                    "grab": {
                        "distance": 140,
                        "line_linked": {
                            "opacity": 1
                        }
                    },
                    "push": {
                        "particles_nb": 4
                    }
                }
            },
            "retina_detect": true
        });
    }

    // GSAP Animations
    gsap.registerPlugin(ScrollTrigger);

    // Hero section animations
    const heroTimeline = gsap.timeline();
    heroTimeline.from("#title", {
        duration: 1.5,
        y: -50,
        opacity: 0,
        ease: "elastic.out(1, 0.5)"
    })
    .from("#subtitle", {
        duration: 1,
        x: -100,
        opacity: 0,
        ease: "power3.out"
    }, "-=0.5")
    .from(".hero-image", {
        duration: 1.5,
        x: 100,
        opacity: 0,
        ease: "power3.out"
    }, "-=1")
    .from(".button-container", {
        duration: 1,
        scale: 0,
        opacity: 0,
        ease: "back.out(1.7)"
    }, "-=0.5");

    // Features animation
    gsap.utils.toArray(".feature-box").forEach((box, i) => {
        gsap.from(box, {
            scrollTrigger: {
                trigger: ".features",
                start: "top 80%",
                toggleActions: "play none none none"
            },
            duration: 0.8,
            y: 50,
            opacity: 0,
            delay: i * 0.1,
            ease: "back.out(1.7)"
        });
    });

    // About section animation
    gsap.from(".about-content", {
        scrollTrigger: {
            trigger: ".about",
            start: "top 80%",
            toggleActions: "play none none none"
        },
        duration: 1,
        x: -100,
        opacity: 0,
        ease: "power3.out"
    });

    gsap.from(".about-image", {
        scrollTrigger: {
            trigger: ".about",
            start: "top 80%",
            toggleActions: "play none none none"
        },
        duration: 1,
        x: 100,
        opacity: 0,
        ease: "power3.out"
    });

    // Testimonials animation
    gsap.utils.toArray(".testimonial-card").forEach((card, i) => {
        gsap.from(card, {
            scrollTrigger: {
                trigger: ".testimonials",
                start: "top 80%",
                toggleActions: "play none none none"
            },
            duration: 0.8,
            y: 100,
            opacity: 0,
            delay: i * 0.2,
            ease: "back.out(1.7)"
        });
    });

    // Contact section animation
    gsap.from(".contact-info", {
        scrollTrigger: {
            trigger: ".contact",
            start: "top 80%",
            toggleActions: "play none none none"
        },
        duration: 1,
        x: -100,
        opacity: 0,
        ease: "power3.out"
    });

    gsap.from(".contact-form", {
        scrollTrigger: {
            trigger: ".contact",
            start: "top 80%",
            toggleActions: "play none none none"
        },
        duration: 1,
        x: 100,
        opacity: 0,
        ease: "power3.out"
    });

    // CTA section animation
    gsap.from(".cta-content", {
        scrollTrigger: {
            trigger: ".cta",
            start: "top 80%",
            toggleActions: "play none none none"
        },
        duration: 1,
        y: 50,
        opacity: 0,
        ease: "power3.out"
    });

    // Floating animation for elements
    function floatAnimation() {
        gsap.to(".hero-image, .about-image", {
            y: 20,
            duration: 3,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });
    }
    floatAnimation();

    // Counter animation for stats
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number');
        const speed = 200;
        
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText;
            const increment = target / speed;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(animateCounters, 1);
            } else {
                counter.innerText = target;
            }
        });
    }

    // Initialize counters when about section is in view
    ScrollTrigger.create({
        trigger: ".about",
        start: "top 80%",
        onEnter: animateCounters,
        once: true
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (!targetElement) return;
            
            // Calculate scroll position accounting for fixed header
            const headerHeight = document.querySelector('.sticky-nav').offsetHeight;
            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;
            
            gsap.to(window, {
                duration: 1,
                scrollTo: {
                    y: targetPosition,
                    autoKill: false
                },
                ease: "power3.inOut"
            });
            
            // Update URL without jumping
            if (history.pushState) {
                history.pushState(null, null, targetId);
            } else {
                location.hash = targetId;
            }
        });
    });

    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('nav ul');
    const bars = document.querySelectorAll('.bar');

    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navLinks.classList.toggle('active');
        
        // Animate hamburger to X
        if (hamburger.classList.contains('active')) {
            gsap.to(bars[0], { y: 8, rotate: 45, backgroundColor: "#6c5ce7" });
            gsap.to(bars[1], { opacity: 0 });
            gsap.to(bars[2], { y: -8, rotate: -45, backgroundColor: "#6c5ce7" });
        } else {
            gsap.to(bars, { y: 0, rotate: 0, opacity: 1, backgroundColor: "#6c5ce7" });
        }
    });

    // Close mobile menu when clicking a link
    document.querySelectorAll('.nav-link, .nav-btn').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
                gsap.to(bars, { y: 0, rotate: 0, opacity: 1, backgroundColor: "#6c5ce7" });
            }
        });
    });

    // Add floating particles to hero section
    function createFloatingParticles() {
        const heroSection = document.querySelector('.hero');
        const colors = ['#6c5ce7', '#00cec9', '#fd79a8', '#a29bfe'];
        
        for (let i = 0; i < 15; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            
            // Random properties
            const size = Math.random() * 10 + 5;
            const posX = Math.random() * 100;
            const posY = Math.random() * 100;
            const color = colors[Math.floor(Math.random() * colors.length)];
            const duration = Math.random() * 15 + 10;
            const delay = Math.random() * 5;
            
            // Apply styles
            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${posX}%`;
            particle.style.top = `${posY}%`;
            particle.style.backgroundColor = color;
            particle.style.animationDuration = `${duration}s`;
            particle.style.animationDelay = `${delay}s`;
            
            heroSection.appendChild(particle);
        }
    }
    createFloatingParticles();

    // Add scroll indicator
    function addScrollIndicator() {
        const heroSection = document.querySelector('.hero');
        const scrollIndicator = document.createElement('div');
        scrollIndicator.classList.add('scroll-indicator');
        heroSection.appendChild(scrollIndicator);
    }
    addScrollIndicator();

    // Add hover effect to feature boxes
    document.querySelectorAll('.feature-box').forEach(box => {
        box.addEventListener('mousemove', (e) => {
            const x = e.clientX - box.getBoundingClientRect().left;
            const y = e.clientY - box.getBoundingClientRect().top;
            
            const centerX = box.offsetWidth / 2;
            const centerY = box.offsetHeight / 2;
            
            const angleX = (y - centerY) / 20;
            const angleY = (centerX - x) / 20;
            
            gsap.to(box, {
                duration: 0.5,
                rotateX: angleX,
                rotateY: angleY,
                ease: "power2.out"
            });
        });
        
        box.addEventListener('mouseleave', () => {
            gsap.to(box, {
                duration: 0.5,
                rotateX: 0,
                rotateY: 0,
                ease: "elastic.out(1, 0.5)"
            });
        });
    });

    // Add ripple effect to buttons
    document.querySelectorAll('.btn-shine, .btn-pulse, .btn-glow, .form-btn, .nav-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const x = e.clientX - e.target.getBoundingClientRect().left;
            const y = e.clientY - e.target.getBoundingClientRect().top;
            
            const ripple = document.createElement('span');
            ripple.classList.add('ripple-effect');
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 1000);
        });
    });

    // Add style for ripple effect
    const style = document.createElement('style');
    style.textContent = `
        .ripple-effect {
            position: absolute;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            animation: ripple 1s linear;
            pointer-events: none;
        }
        
        @keyframes ripple {
            0% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            100% { transform: translate(-50%, -50%) scale(20); opacity: 0; }
        }
    `;
    document.head.appendChild(style);

    // Parallax effect for hero section
    window.addEventListener('scroll', function() {
        const scrollPosition = window.pageYOffset;
        const heroContent = document.querySelector('.hero-content');
        const heroImage = document.querySelector('.hero-image');
        
        if (heroContent && heroImage) {
            heroContent.style.transform = `translateY(${scrollPosition * 0.3}px)`;
            heroImage.style.transform = `translateY(${scrollPosition * 0.1}px) rotateY(${scrollPosition * 0.1}deg)`;
        }
    });

    // Dynamic background for navigation on scroll
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.sticky-nav');
        if (window.scrollY > 100) {
            nav.style.background = 'rgba(255, 255, 255, 0.95)';
            nav.style.boxShadow = '0 5px 30px rgba(0, 0, 0, 0.1)';
        } else {
            nav.style.background = 'rgba(255, 255, 255, 0.85)';
            nav.style.boxShadow = '0 2px 30px rgba(0, 0, 0, 0.1)';
        }
    });

    // Interactive form labels
    document.querySelectorAll('.form-group input, .form-group textarea').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentNode.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentNode.classList.remove('focused');
            }
        });
        
        // Check if there's pre-filled content
        if (input.value) {
            input.parentNode.classList.add('focused');
        }
    });
});