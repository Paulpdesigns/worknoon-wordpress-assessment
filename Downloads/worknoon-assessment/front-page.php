<?php
/**
 * Front Page Template – Worknoon Landing Page
 * All four sections: Hero, Services, Testimonials, Contact
 *
 * @package Worknoon
 */

get_header();
?>

<!-- ═══════════════════════════════════════════
     SECTION 1: HERO
═══════════════════════════════════════════ -->
<section class="hero" id="hero" aria-labelledby="hero-heading">
    <div class="container">
        <div class="hero-content">

            <span class="hero-badge">
                ✦ WordPress &amp; SEO Specialists
            </span>

            <h1 id="hero-heading">
                Build Websites That<br>
                <span class="highlight">Rank, Convert &amp; Scale</span>
            </h1>

            <p>
                Worknoon crafts high-performance WordPress systems with bulletproof SEO foundations
                — so your business gets found, trusted, and chosen.
            </p>

            <div class="hero-cta-group">
                <a href="#contact" class="btn btn-primary">
                    Start Your Project →
                </a>
                <a href="#services" class="btn btn-outline">
                    Explore Services
                </a>
            </div>

            <div class="hero-stats" role="list" aria-label="Key statistics">
                <div role="listitem">
                    <div class="hero-stat-value">150+</div>
                    <div class="hero-stat-label">Projects Delivered</div>
                </div>
                <div role="listitem">
                    <div class="hero-stat-value">98%</div>
                    <div class="hero-stat-label">Client Satisfaction</div>
                </div>
                <div role="listitem">
                    <div class="hero-stat-value">5×</div>
                    <div class="hero-stat-label">Average Traffic Growth</div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════
     SECTION 2: SERVICES
═══════════════════════════════════════════ -->
<section class="services section-padding" id="services" aria-labelledby="services-heading">
    <div class="container">

        <div class="text-center">
            <span class="section-label">What We Do</span>
            <h2 class="section-title" id="services-heading">Services Built for Growth</h2>
            <p class="section-subtitle">
                End-to-end WordPress and SEO solutions, engineered for performance and built to scale.
            </p>
        </div>

        <div class="grid-3">

            <article class="service-card" aria-labelledby="service-1-title">
                <div class="service-icon" aria-hidden="true">🚀</div>
                <h3 id="service-1-title">WordPress Development</h3>
                <p>
                    Custom theme and plugin development using Elementor, ACF, and clean,
                    maintainable code. From landing pages to enterprise multi-site setups.
                </p>
            </article>

            <article class="service-card" aria-labelledby="service-2-title">
                <div class="service-icon" aria-hidden="true">🔍</div>
                <h3 id="service-2-title">Technical SEO</h3>
                <p>
                    Schema markup, Core Web Vitals audits, crawlability fixes, and Knowledge Panel
                    optimization — the deep SEO work that most agencies skip.
                </p>
            </article>

            <article class="service-card" aria-labelledby="service-3-title">
                <div class="service-icon" aria-hidden="true">⚡</div>
                <h3 id="service-3-title">Performance Optimization</h3>
                <p>
                    Sub-2-second load times using WP Rocket, Cloudflare, WebP images,
                    and server-level caching. We make slow sites fast.
                </p>
            </article>

            <article class="service-card" aria-labelledby="service-4-title">
                <div class="service-icon" aria-hidden="true">🧩</div>
                <h3 id="service-4-title">Systems Architecture</h3>
                <p>
                    Affiliate tracking with FirstPromoter, CRM integrations, automated
                    onboarding flows, and scalable WordPress infrastructure planning.
                </p>
            </article>

            <article class="service-card" aria-labelledby="service-5-title">
                <div class="service-icon" aria-hidden="true">📊</div>
                <h3 id="service-5-title">Analytics &amp; Tracking</h3>
                <p>
                    GA4 setup, conversion tracking, Search Console integration, and
                    custom dashboards that connect traffic data to real business outcomes.
                </p>
            </article>

            <article class="service-card" aria-labelledby="service-6-title">
                <div class="service-icon" aria-hidden="true">🛡️</div>
                <h3 id="service-6-title">Maintenance &amp; Support</h3>
                <p>
                    Monthly retainers covering updates, security scanning, uptime monitoring,
                    and priority bug fixes — so you can focus on growing, not maintaining.
                </p>
            </article>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════
     SECTION 3: TESTIMONIALS
═══════════════════════════════════════════ -->
<section class="testimonials section-padding" id="testimonials" aria-labelledby="testimonials-heading">
    <div class="container">

        <div class="text-center">
            <span class="section-label">Client Stories</span>
            <h2 class="section-title" id="testimonials-heading">Trusted by Founders &amp; Teams</h2>
            <p class="section-subtitle">
                Real results from real clients who trusted Worknoon to build their digital foundation.
            </p>
        </div>

        <div class="grid-3" role="list" aria-label="Client testimonials">

            <blockquote class="testimonial-card" role="listitem">
                <div class="testimonial-stars" aria-label="5 stars">★★★★★</div>
                <p class="testimonial-text">
                    "Worknoon rebuilt our WordPress site from the ground up. Page speed went from
                    a 38 to a 94 on PageSpeed Insights. Organic traffic doubled in 3 months."
                </p>
                <footer class="testimonial-author">
                    <div class="author-avatar" aria-hidden="true">SR</div>
                    <div>
                        <cite class="author-name">Sarah Reynolds</cite>
                        <div class="author-title">CEO, NorthStack Agency</div>
                    </div>
                </footer>
            </blockquote>

            <blockquote class="testimonial-card" role="listitem">
                <div class="testimonial-stars" aria-label="5 stars">★★★★★</div>
                <p class="testimonial-text">
                    "The schema markup and Knowledge Panel strategy they implemented got us a
                    Google Knowledge Panel within 6 weeks. Incredible work and very systematic."
                </p>
                <footer class="testimonial-author">
                    <div class="author-avatar" aria-hidden="true">MK</div>
                    <div>
                        <cite class="author-name">Marcus Kim</cite>
                        <div class="author-title">Founder, Prism Digital</div>
                    </div>
                </footer>
            </blockquote>

            <blockquote class="testimonial-card" role="listitem">
                <div class="testimonial-stars" aria-label="5 stars">★★★★★</div>
                <p class="testimonial-text">
                    "They set up our entire affiliate system with FirstPromoter and connected it
                    to our WordPress onboarding flow. It just works. Zero issues in 8 months."
                </p>
                <footer class="testimonial-author">
                    <div class="author-avatar" aria-hidden="true">JL</div>
                    <div>
                        <cite class="author-name">Julia Lawson</cite>
                        <div class="author-title">Head of Growth, Launchpad SaaS</div>
                    </div>
                </footer>
            </blockquote>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════
     SECTION 4: CONTACT
═══════════════════════════════════════════ -->
<section class="contact section-padding" id="contact" aria-labelledby="contact-heading">
    <div class="container">
        <div class="contact-wrapper">

            <!-- Left: Contact Info -->
            <div class="contact-info">
                <span class="section-label">Get In Touch</span>
                <h2 id="contact-heading">Let's Build Something Great</h2>
                <p>
                    Have a project in mind? Whether it's a full WordPress build, an SEO audit,
                    or a systems integration — we'd love to hear about it. Fill in the form and
                    we'll respond within 24 hours.
                </p>

                <div class="contact-detail">
                    <div class="contact-detail-icon" aria-hidden="true">📧</div>
                    <div class="contact-detail-text">
                        <strong>Email</strong>
                        <span>hello@worknoon.com</span>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-detail-icon" aria-hidden="true">📍</div>
                    <div class="contact-detail-text">
                        <strong>Location</strong>
                        <span>San Francisco, CA (Remote-first)</span>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-detail-icon" aria-hidden="true">🕐</div>
                    <div class="contact-detail-text">
                        <strong>Response Time</strong>
                        <span>Within 24 business hours</span>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="contact-form" role="form" aria-labelledby="contact-heading">
                <form id="worknoon-contact-form" novalidate>
                    <?php wp_nonce_field( 'worknoon_contact_nonce', 'nonce' ); ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact-name">Full Name <span aria-hidden="true">*</span></label>
                            <input type="text" id="contact-name" name="name"
                                   placeholder="Jane Smith"
                                   required autocomplete="name"
                                   aria-required="true" />
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Email Address <span aria-hidden="true">*</span></label>
                            <input type="email" id="contact-email" name="email"
                                   placeholder="jane@company.com"
                                   required autocomplete="email"
                                   aria-required="true" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact-service">Service Interested In</label>
                        <select id="contact-service" name="service">
                            <option value="" disabled selected>Select a service...</option>
                            <option value="wordpress-dev">WordPress Development</option>
                            <option value="technical-seo">Technical SEO</option>
                            <option value="performance">Performance Optimization</option>
                            <option value="systems">Systems Architecture</option>
                            <option value="analytics">Analytics &amp; Tracking</option>
                            <option value="maintenance">Maintenance &amp; Support</option>
                            <option value="other">Other / Not Sure</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="contact-message">Message <span aria-hidden="true">*</span></label>
                        <textarea id="contact-message" name="message"
                                  placeholder="Tell us about your project, timeline, or any questions..."
                                  required
                                  aria-required="true"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" id="contact-submit" style="width:100%;justify-content:center;">
                        Send Message →
                    </button>

                    <div class="form-message" id="form-message" role="alert" aria-live="polite"></div>
                </form>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
