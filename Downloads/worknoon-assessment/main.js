/**
 * Worknoon Theme – Main JavaScript
 * Handles: mobile nav, contact form AJAX, scroll effects
 */

(function () {
    'use strict';

    /* ─────────────────────────────────────────────
       MOBILE NAVIGATION
    ───────────────────────────────────────────── */
    const hamburger = document.getElementById('hamburger-btn');
    const navMenu   = document.getElementById('primary-nav');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function () {
            const isOpen = navMenu.classList.toggle('open');
            hamburger.setAttribute('aria-expanded', String(isOpen));

            // Animate hamburger to X
            const spans = hamburger.querySelectorAll('span');
            if (isOpen) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity   = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity   = '';
                spans[2].style.transform = '';
            }
        });

        // Close menu on nav link click
        navMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navMenu.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
                const spans = hamburger.querySelectorAll('span');
                spans[0].style.transform = '';
                spans[1].style.opacity   = '';
                spans[2].style.transform = '';
            });
        });

        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ─────────────────────────────────────────────
       SMOOTH SCROLL FOR ANCHOR LINKS
    ───────────────────────────────────────────── */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').slice(1);
            const target   = document.getElementById(targetId);
            if (!target) return;

            e.preventDefault();
            const headerHeight = document.querySelector('.site-header')
                ? document.querySelector('.site-header').offsetHeight
                : 72;

            window.scrollTo({
                top:      target.getBoundingClientRect().top + window.scrollY - headerHeight,
                behavior: 'smooth',
            });
        });
    });

    /* ─────────────────────────────────────────────
       STICKY HEADER SHADOW ON SCROLL
    ───────────────────────────────────────────── */
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                header.style.boxShadow = '0 4px 24px rgba(0,0,0,0.25)';
            } else {
                header.style.boxShadow = '';
            }
        }, { passive: true });
    }

    /* ─────────────────────────────────────────────
       CONTACT FORM – AJAX SUBMISSION
    ───────────────────────────────────────────── */
    const contactForm = document.getElementById('worknoon-contact-form');

    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const submitBtn = document.getElementById('contact-submit');
            const msgEl     = document.getElementById('form-message');

            // Basic client-side validation
            const name    = contactForm.querySelector('#contact-name').value.trim();
            const email   = contactForm.querySelector('#contact-email').value.trim();
            const message = contactForm.querySelector('#contact-message').value.trim();
            const emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            msgEl.className = 'form-message';
            msgEl.textContent = '';

            if (!name || !email || !message) {
                showMessage(msgEl, 'error', 'Please fill in all required fields.');
                return;
            }
            if (!emailRx.test(email)) {
                showMessage(msgEl, 'error', 'Please enter a valid email address.');
                return;
            }

            // Disable button + show loading state
            submitBtn.disabled    = true;
            submitBtn.textContent = 'Sending…';

            const formData = new FormData(contactForm);
            formData.append('action', 'worknoon_contact');

            // WordPress AJAX endpoint
            const ajaxUrl = (typeof worknoon_ajax !== 'undefined')
                ? worknoon_ajax.url
                : '/wp-admin/admin-ajax.php';

            fetch(ajaxUrl, {
                method: 'POST',
                body:   formData,
            })
            .then(function (res) {
                if (!res.ok) throw new Error('Network error');
                return res.json();
            })
            .then(function (data) {
                if (data.success) {
                    showMessage(msgEl, 'success', data.data.message || 'Message sent successfully!');
                    contactForm.reset();
                } else {
                    showMessage(msgEl, 'error', data.data.message || 'Something went wrong. Please try again.');
                }
            })
            .catch(function () {
                showMessage(msgEl, 'error', 'Network error. Please check your connection and try again.');
            })
            .finally(function () {
                submitBtn.disabled    = false;
                submitBtn.textContent = 'Send Message →';
            });
        });
    }

    function showMessage(el, type, text) {
        el.className  = 'form-message ' + type;
        el.textContent = text;
        el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    /* ─────────────────────────────────────────────
       INTERSECTION OBSERVER – FADE-IN ANIMATION
    ───────────────────────────────────────────── */
    if ('IntersectionObserver' in window) {
        const style = document.createElement('style');
        style.textContent = `
            .fade-in { opacity: 0; transform: translateY(24px); transition: opacity 0.55s ease, transform 0.55s ease; }
            .fade-in.visible { opacity: 1; transform: translateY(0); }
        `;
        document.head.appendChild(style);

        const targets = document.querySelectorAll(
            '.service-card, .testimonial-card, .contact-detail'
        );

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        targets.forEach(function (el) {
            el.classList.add('fade-in');
            observer.observe(el);
        });
    }

})();
