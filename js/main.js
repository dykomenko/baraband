/* ============================================
   BARABAND — Main JavaScript
   ============================================ */

document.addEventListener('DOMContentLoaded', () => {

    // ---- Preloader ----
    const preloader = document.getElementById('preloader');
    window.addEventListener('load', () => {
        setTimeout(() => {
            preloader.classList.add('hidden');
            setTimeout(() => preloader.remove(), 500);
        }, 400);
    });

    // ---- AOS Init ----
    AOS.init({
        duration: 700,
        once: true,
        offset: 80,
        easing: 'ease-out-cubic',
    });

    // ---- GLightbox Init ----
    GLightbox({ selector: '.glightbox' });

    // ---- Header scroll effect ----
    const header = document.getElementById('header');
    const onScroll = () => {
        header.classList.toggle('scrolled', window.scrollY > 60);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // ---- Active nav link on scroll ----
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.header__nav a, .mobile-nav__link');

    const updateActiveNav = () => {
        const scrollY = window.scrollY + 120;
        sections.forEach(section => {
            const top = section.offsetTop;
            const height = section.offsetHeight;
            const id = section.getAttribute('id');
            if (scrollY >= top && scrollY < top + height) {
                navLinks.forEach(link => {
                    link.classList.toggle('active', link.getAttribute('href') === '#' + id);
                });
            }
        });
    };
    window.addEventListener('scroll', updateActiveNav, { passive: true });

    // ---- Mobile Navigation ----
    const burger = document.getElementById('burger');
    const mobileNav = document.getElementById('mobileNav');

    burger.addEventListener('click', () => {
        burger.classList.toggle('active');
        mobileNav.classList.toggle('active');
        document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
    });

    // Close mobile nav on link click
    document.querySelectorAll('.mobile-nav__link').forEach(link => {
        link.addEventListener('click', () => {
            burger.classList.remove('active');
            mobileNav.classList.remove('active');
            document.body.style.overflow = '';
        });
    });

    // ---- Counter Animation ----
    const counters = document.querySelectorAll('[data-count]');
    const animateCounter = (el) => {
        const target = parseInt(el.dataset.count);
        const suffix = el.dataset.suffix || '';
        const duration = 2000;
        const start = performance.now();

        const step = (now) => {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // easeOutExpo
            const eased = 1 - Math.pow(2, -10 * progress);
            const current = Math.round(target * eased);

            el.textContent = current.toLocaleString('ru-RU') + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    };

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(c => counterObserver.observe(c));

    // ---- Floating Contact Widget ----
    const floatWidget = document.getElementById('floatWidget');
    const floatToggle = document.getElementById('floatToggle');

    floatToggle.addEventListener('click', () => {
        floatWidget.classList.toggle('active');
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
        if (!floatWidget.contains(e.target)) {
            floatWidget.classList.remove('active');
        }
    });

    // ---- Video Modal ----
    const videoModal = document.getElementById('videoModal');
    const videoIframe = document.getElementById('videoIframe');
    const videoModalClose = document.getElementById('videoModalClose');

    // Hero video button
    const heroVideoBtn = document.getElementById('heroVideoBtn');
    if (heroVideoBtn) {
        heroVideoBtn.addEventListener('click', () => {
            // Replace with actual YouTube/Vimeo embed URL
            const videoUrl = 'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1';
            openVideoModal(videoUrl);
        });
    }

    // Program promo video buttons
    document.querySelectorAll('.program-video-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const videoUrl = btn.dataset.video;
            if (videoUrl) {
                openVideoModal(videoUrl);
            }
        });
    });

    function openVideoModal(url) {
        videoIframe.src = url;
        videoModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeVideoModal() {
        videoModal.classList.remove('active');
        videoIframe.src = '';
        document.body.style.overflow = '';
    }

    videoModalClose.addEventListener('click', closeVideoModal);
    videoModal.addEventListener('click', (e) => {
        if (e.target === videoModal) closeVideoModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeVideoModal();
    });

    // ---- Contact Form AJAX Submit ----
    const contactForm = document.getElementById('contactForm');
    const formSuccess = document.getElementById('formSuccess');
    const formError = document.getElementById('formError');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Отправка...';
            submitBtn.disabled = true;

            // Hide previous messages
            formSuccess.style.display = 'none';
            formError.style.display = 'none';

            try {
                const formData = new FormData(contactForm);

                const response = await fetch('send.php', {
                    method: 'POST',
                    body: formData,
                });

                const result = await response.json();

                if (result.success) {
                    formSuccess.style.display = 'block';
                    contactForm.reset();
                    // Scroll to success message
                    formSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    formError.style.display = 'block';
                }
            } catch (err) {
                formError.style.display = 'block';
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    // ---- Phone Mask (simple) ----
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', (e) => {
            let val = e.target.value.replace(/\D/g, '');
            if (val.length === 0) {
                e.target.value = '';
                return;
            }
            // Format: +375 (XX) XXX-XX-XX
            if (val.startsWith('375')) {
                val = val.substring(0, 12);
                let formatted = '+375';
                if (val.length > 3) formatted += ' (' + val.substring(3, 5);
                if (val.length > 5) formatted += ') ' + val.substring(5, 8);
                if (val.length > 8) formatted += '-' + val.substring(8, 10);
                if (val.length > 10) formatted += '-' + val.substring(10, 12);
                e.target.value = formatted;
            } else if (val.startsWith('7') || val.startsWith('8')) {
                // Russian format
                const prefix = val.startsWith('8') ? '8' : '+7';
                const digits = val.startsWith('8') ? val.substring(1) : val.substring(1);
                let formatted = prefix;
                if (digits.length > 0) formatted += ' (' + digits.substring(0, 3);
                if (digits.length > 3) formatted += ') ' + digits.substring(3, 6);
                if (digits.length > 6) formatted += '-' + digits.substring(6, 8);
                if (digits.length > 8) formatted += '-' + digits.substring(8, 10);
                e.target.value = formatted;
            }
        });

        // Auto-add prefix
        phoneInput.addEventListener('focus', () => {
            if (!phoneInput.value) {
                phoneInput.value = '+375 (';
            }
        });
    }

    // ---- Smooth scroll for anchor links ----
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const headerHeight = header.offsetHeight;
                const top = target.getBoundingClientRect().top + window.scrollY - headerHeight;
                window.scrollTo({ top, behavior: 'smooth' });
            }
        });
    });

    // ---- Parallax-like effect for hero ----
    const heroContent = document.querySelector('.hero__content');
    if (heroContent && window.innerWidth > 768) {
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            if (scrolled < window.innerHeight) {
                heroContent.style.transform = `translateY(${scrolled * 0.15}px)`;
                heroContent.style.opacity = 1 - (scrolled / window.innerHeight) * 0.5;
            }
        }, { passive: true });
    }

});
