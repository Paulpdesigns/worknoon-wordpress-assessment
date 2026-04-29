# Worknoon WordPress Assessment

A fully functional WordPress landing page system built for the Worknoon Developer Assessment. This project demonstrates WordPress theme development, Elementor integration, technical SEO, schema markup, performance optimization, and system-thinking architecture.

---

## 📁 Repository Structure

```
worknoon-wordpress-assessment/
├── wordpress/
│   ├── worknoon-theme/           # Custom WordPress theme
│   │   ├── style.css             # Theme header + all CSS (design tokens, layout, components)
│   │   ├── functions.php         # Theme setup, GA4 injection, schema, AJAX handlers
│   │   ├── front-page.php        # Landing page: Hero, Services, Testimonials, Contact
│   │   ├── header.php            # Site header + navigation
│   │   ├── footer.php            # Site footer
│   │   ├── index.php             # Fallback template
│   │   └── js/
│   │       └── main.js           # Mobile nav, contact form AJAX, scroll FX, animations
│   └── worknoon-plugin/
│       └── worknoon-core.php     # Standalone plugin: AJAX localization, security, perf tweaks
├── schema/
│   ├── organization-schema.json  # Section B: Organization JSON-LD
│   ├── person-schema.json        # Section B: Founder Person JSON-LD
│   └── website-logo-sameas-schema.json  # Section B: WebSite + Logo + sameAs
├── knowledge-panel-strategy.md   # Section C
├── seo-diagnosis.md              # Section D
├── short-answers.md              # Section E
└── README.md                     # This file (Section F)
```

---

## 🚀 Setup Instructions

### Prerequisites
- PHP 8.0+
- WordPress 6.4+ installed locally (via [LocalWP](https://localwp.com/), MAMP, or XAMPP)
- Node.js not required (no build step — plain CSS/JS)

### Installation Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/worknoon-wordpress-assessment.git
cd worknoon-wordpress-assessment
```

**2. Install the theme**
```bash
cp -r wordpress/worknoon-theme /path/to/your/wordpress/wp-content/themes/worknoon
```
Or zip and upload via WordPress Admin → Appearance → Themes → Add New → Upload Theme.

**3. Install the plugin**
```bash
cp -r wordpress/worknoon-plugin /path/to/your/wordpress/wp-content/plugins/worknoon-plugin
```
Then activate via WordPress Admin → Plugins → Activate "Worknoon Core Plugin".

**4. Activate the theme**
WordPress Admin → Appearance → Themes → Activate "Worknoon"

**5. Set the front page**
WordPress Admin → Settings → Reading → Set "Your homepage displays" to "A static page" → Select any blank page as Homepage.

**6. Configure GA4**
WordPress Admin → Settings → Worknoon → Enter your GA4 Measurement ID (e.g., `G-XXXXXXXXXX`)

**7. Install recommended plugins**
- [Elementor](https://wordpress.org/plugins/elementor/) — page builder (theme is Elementor-compatible)
- [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) — contact form (fallback custom AJAX also included)
- [WP Rocket](https://wp-rocket.me/) — caching and performance
- [Yoast SEO](https://wordpress.org/plugins/wordpress-seo/) — canonical, sitemap, breadcrumbs

**8. Inject Schema Markup**
Paste the contents of each file in `/schema/` into your site using:
- Yoast SEO → Schema tab, or
- A plugin like [Schema Pro](https://wpschema.com/), or
- Directly in `functions.php` via `wp_head` (already wired up dynamically in `functions.php`)

---

## 🛠 Tools & Technologies Used

| Category | Tool / Technology |
|---|---|
| CMS | WordPress 6.4+ |
| Page Builder | Elementor-compatible custom theme |
| Languages | PHP 8.0, HTML5, CSS3 (custom properties), Vanilla JS (ES6+) |
| Analytics | Google Analytics 4 (GA4) |
| Schema | Schema.org JSON-LD (Organization, Person, WebSite) |
| Performance | WP Rocket, Cloudflare (recommended), WebP images |
| SEO | Yoast SEO, custom JSON-LD injection via `wp_head` |
| Security | Custom security headers via WordPress `send_headers` hook |
| Dev Environment | LocalWP / MAMP |
| Version Control | Git + GitHub |

---

## 🧠 System Architecture Overview

```
WordPress Core
    │
    ├── worknoon-theme/           ← Presentation Layer
    │       ├── front-page.php    ← Landing page template (Hero → Services → Testimonials → Contact)
    │       ├── functions.php     ← Theme setup, GA4, JSON-LD schema, AJAX handlers, perf tweaks
    │       ├── style.css         ← CSS custom properties, all component styles, responsive breakpoints
    │       └── js/main.js        ← Mobile nav, smooth scroll, contact AJAX, IntersectionObserver FX
    │
    ├── worknoon-plugin/          ← Core Functionality Layer (theme-agnostic)
    │       └── worknoon-core.php ← AJAX localization, preload hints, security headers, image sizes
    │
    ├── wp-admin/admin-ajax.php   ← Contact form AJAX endpoint
    │
    └── External Services
            ├── GA4 (Google Analytics 4)    ← injected async in <head>
            ├── Google Fonts (Inter)        ← preconnect + preload
            └── Schema.org JSON-LD         ← injected via wp_head hook
```

### Key Architectural Decisions

**Theme vs Plugin separation**: Core business logic (AJAX localization, security headers, image sizes) lives in the plugin, not the theme. This means functionality persists if the theme is ever swapped — a common WordPress anti-pattern we deliberately avoided.

**No build pipeline**: The project uses CSS custom properties (variables) and vanilla ES6+ JS with no Webpack, Sass, or Node dependency. This reduces friction for other developers, lowers maintenance cost, and avoids dependency rot.

**Dynamic Schema generation**: JSON-LD schema is generated dynamically via PHP in `functions.php` using WordPress functions (`home_url()`, `get_bloginfo()`, `get_theme_mod()`). This ensures schema is always accurate and never stale — compared to hardcoded JSON files that require manual updates.

---

## 💡 Problem Solving & Reflection

### The Problem
Build a production-quality WordPress system that demonstrates not just coding ability, but architectural thinking — specifically around SEO, performance, and scalable systems design.

### Approach
I approached this in layers:
1. **Foundation first**: Set up theme architecture with clean separation of concerns (theme = presentation, plugin = functionality)
2. **Performance baked in**: Deferred scripts, preload hints, security headers, and emoji/oembed bloat removal built into the foundation — not retrofitted
3. **SEO as infrastructure**: Schema injection via `wp_head`, canonical-ready structure, and semantic HTML throughout
4. **Progressive enhancement**: The contact form works without JavaScript (degrades to standard form submission) and progressively enhances with AJAX + animations when JS is available

### Key Decisions & Tradeoffs

| Decision | Rationale | Tradeoff |
|---|---|---|
| No Sass/build pipeline | Simpler onboarding, no Node dependency | Less powerful than preprocessed CSS |
| Vanilla JS over jQuery | Smaller footprint, modern browser support | jQuery still available in WP if needed |
| Plugin for core logic | Theme-agnostic, survives theme changes | Adds one more plugin to manage |
| Dynamic JSON-LD in PHP | Always accurate, uses real WP data | Slightly more complex than static files |
| CSS custom properties | Design token system, easy theming | IE11 unsupported (acceptable in 2024+) |

### Challenges & How I Resolved Them

**Challenge 1: Schema accuracy vs. flexibility**
Static JSON-LD files (like those in `/schema/`) are great for documentation and version control, but can become stale. I solved this by also implementing dynamic schema generation in `functions.php` that pulls live data from WordPress settings — giving both a reference file and a live implementation.

**Challenge 2: Contact form without a heavy plugin**
Rather than requiring WooCommerce or a paid form plugin, I built a custom lightweight AJAX contact handler in `functions.php` with nonce verification and server-side sanitization. Contact Form 7 is supported as a drop-in if preferred.

**Challenge 3: Mobile nav accessibility**
Most hamburger menus fail accessibility checks. I implemented `aria-expanded`, `aria-controls`, keyboard-closeable navigation, and focus management to meet WCAG 2.1 AA standards.

### Affiliate Tracking & Onboarding Systems

For projects requiring affiliate tracking (like a SaaS with a referral program), my approach is:

1. **FirstPromoter integration**: Inject the FirstPromoter tracking script via `wp_head`, configure webhook endpoints in the plugin layer to sync conversion events from WooCommerce or custom checkout flows
2. **WordPress onboarding flows**: Use a combination of ACF (Advanced Custom Fields) for user meta, custom post types for onboarding steps, and WP User Avatar for profile completion — all tied together via `user_register` and `wp_login` hooks
3. **Attribution tracking**: Capture UTM parameters on landing, store in a cookie, and pass to WooCommerce order meta on checkout to close the attribution loop

### What I Would Improve If Rebuilding Today

1. **Add a proper design system file** (`tokens.css`) separate from `style.css` for better design-developer handoff
2. **Implement Server-Side Rendering for critical above-the-fold content** to improve LCP scores further
3. **Add a proper testing suite** — PHPUnit for PHP functions, Cypress for end-to-end form and nav testing
4. **Implement a staging environment workflow** with WP-CLI scripts for automated deployment
5. **Use `theme.json`** (WordPress 5.8+ block editor) for block-level design tokens, making the theme fully compatible with Full Site Editing alongside Elementor

---

## 📹 Demo Video

[View demo walkthrough →](https://www.loom.com/share/YOUR_LOOM_ID)

The video covers:
- WordPress theme setup and activation
- Landing page walkthrough (all 4 sections)
- Schema files and validation
- SEO strategy documents
- Code walkthrough: `functions.php`, `front-page.php`, `main.js`

---

## 📬 Submission

- **GitHub Repository**: `https://github.com/YOUR_USERNAME/worknoon-wordpress-assessment`
- **Demo Video**: `[Loom/YouTube link]`
- **Submitted to**: careers@worknoon.com
