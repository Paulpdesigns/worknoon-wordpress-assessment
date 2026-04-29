<?php
/**
 * Worknoon Theme Functions
 * 
 * @package Worknoon
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─────────────────────────────────────────────
// 1. THEME SETUP
// ─────────────────────────────────────────────
function worknoon_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'elementor' );

    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'worknoon' ),
        'footer'  => __( 'Footer Menu', 'worknoon' ),
    ] );
}
add_action( 'after_setup_theme', 'worknoon_setup' );

// ─────────────────────────────────────────────
// 2. ENQUEUE STYLES & SCRIPTS
// ─────────────────────────────────────────────
function worknoon_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style(
        'worknoon-style',
        get_stylesheet_uri(),
        [],
        '1.0.0'
    );

    // Google Fonts
    wp_enqueue_style(
        'worknoon-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    // Theme JS
    wp_enqueue_script(
        'worknoon-main',
        get_template_directory_uri() . '/js/main.js',
        [ 'jquery' ],
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'worknoon_enqueue_assets' );

// ─────────────────────────────────────────────
// 3. GOOGLE ANALYTICS 4 (GA4)
// ─────────────────────────────────────────────
function worknoon_inject_ga4() {
    $ga4_id = get_option( 'worknoon_ga4_id', 'G-XXXXXXXXXX' );
    if ( empty( $ga4_id ) ) return;
    ?>
    <!-- Google Analytics GA4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4_id ); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){ dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', '<?php echo esc_js( $ga4_id ); ?>', {
            'anonymize_ip': true,
            'cookie_flags': 'SameSite=None;Secure'
        });
    </script>
    <?php
}
add_action( 'wp_head', 'worknoon_inject_ga4', 1 );

// ─────────────────────────────────────────────
// 4. JSON-LD SCHEMA INJECTION
// ─────────────────────────────────────────────
function worknoon_inject_schema() {
    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'       => 'Organization',
                '@id'         => home_url( '/#organization' ),
                'name'        => get_bloginfo( 'name' ),
                'url'         => home_url( '/' ),
                'logo'        => [
                    '@type'      => 'ImageObject',
                    'url'        => get_theme_mod( 'custom_logo' )
                                     ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' )
                                     : get_template_directory_uri() . '/assets/images/worknoon-logo.png',
                ],
                'description' => get_bloginfo( 'description' ),
                'sameAs'      => [
                    'https://www.linkedin.com/company/worknoon',
                    'https://twitter.com/worknoon',
                    'https://www.facebook.com/worknoon',
                ],
            ],
            [
                '@type'           => 'WebSite',
                '@id'             => home_url( '/#website' ),
                'url'             => home_url( '/' ),
                'name'            => get_bloginfo( 'name' ),
                'publisher'       => [ '@id' => home_url( '/#organization' ) ],
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => [
                        '@type'       => 'EntryPoint',
                        'urlTemplate' => home_url( '/?s={search_term_string}' ),
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
                'inLanguage'      => 'en-US',
            ],
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'worknoon_inject_schema' );

// ─────────────────────────────────────────────
// 5. SETTINGS PAGE (GA4 ID INPUT)
// ─────────────────────────────────────────────
function worknoon_add_settings_page() {
    add_options_page(
        'Worknoon Settings',
        'Worknoon',
        'manage_options',
        'worknoon-settings',
        'worknoon_render_settings_page'
    );
}
add_action( 'admin_menu', 'worknoon_add_settings_page' );

function worknoon_render_settings_page() {
    if ( isset( $_POST['worknoon_ga4_id'] ) && check_admin_referer( 'worknoon_settings_save' ) ) {
        update_option( 'worknoon_ga4_id', sanitize_text_field( $_POST['worknoon_ga4_id'] ) );
        echo '<div class="updated"><p>Settings saved.</p></div>';
    }
    $ga4_id = get_option( 'worknoon_ga4_id', '' );
    ?>
    <div class="wrap">
        <h1>Worknoon Theme Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'worknoon_settings_save' ); ?>
            <table class="form-table">
                <tr>
                    <th><label for="worknoon_ga4_id">Google Analytics 4 Measurement ID</label></th>
                    <td>
                        <input type="text" id="worknoon_ga4_id" name="worknoon_ga4_id"
                               value="<?php echo esc_attr( $ga4_id ); ?>"
                               placeholder="G-XXXXXXXXXX" class="regular-text" />
                        <p class="description">Enter your GA4 Measurement ID (e.g., G-XXXXXXXXXX)</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// ─────────────────────────────────────────────
// 6. CONTACT FORM 7 – AJAX HANDLER (FALLBACK)
// ─────────────────────────────────────────────
// Contact Form 7 handles its own AJAX — this is a fallback custom endpoint
// for lightweight contact if CF7 is not installed.
function worknoon_handle_contact_form() {
    check_ajax_referer( 'worknoon_contact_nonce', 'nonce' );

    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
        wp_send_json_error( [ 'message' => 'Please fill in all required fields.' ] );
    }

    $to      = get_option( 'admin_email' );
    $subject = "New Contact Form Submission from {$name}";
    $body    = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
    $headers = [ "Reply-To: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ];

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => 'Thank you! Your message has been sent.' ] );
    } else {
        wp_send_json_error( [ 'message' => 'Something went wrong. Please try again.' ] );
    }
}
add_action( 'wp_ajax_worknoon_contact',        'worknoon_handle_contact_form' );
add_action( 'wp_ajax_nopriv_worknoon_contact', 'worknoon_handle_contact_form' );

// ─────────────────────────────────────────────
// 7. PERFORMANCE TWEAKS
// ─────────────────────────────────────────────
// Remove unnecessary WordPress head bloat
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );

// Disable XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// Add defer to non-critical scripts
function worknoon_defer_scripts( $tag, $handle, $src ) {
    $defer_handles = [ 'worknoon-main' ];
    if ( in_array( $handle, $defer_handles, true ) ) {
        return str_replace( '<script ', '<script defer ', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'worknoon_defer_scripts', 10, 3 );
