<?php
/**
 * Plugin Name:       Worknoon Core Plugin
 * Plugin URI:        https://www.worknoon.com
 * Description:       Core functionality for Worknoon: AJAX localization, schema helpers, and performance filters. Keep active regardless of theme.
 * Version:           1.0.0
 * Author:            Worknoon
 * Author URI:        https://www.worknoon.com
 * License:           GPL-2.0+
 * Text Domain:       worknoon-plugin
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─────────────────────────────────────────────
// 1. LOCALIZE AJAX URL FOR FRONTEND JS
// ─────────────────────────────────────────────
function worknoon_plugin_localize_ajax() {
    wp_localize_script( 'worknoon-main', 'worknoon_ajax', [
        'url'   => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'worknoon_contact_nonce' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'worknoon_plugin_localize_ajax', 20 );

// ─────────────────────────────────────────────
// 2. REMOVE QUERY STRINGS FROM STATIC ASSETS
//    (improves cache hit rate and PageSpeed score)
// ─────────────────────────────────────────────
function worknoon_remove_query_strings( $src ) {
    if ( strpos( $src, '?ver=' ) !== false ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}
add_filter( 'style_loader_src',  'worknoon_remove_query_strings', 10, 2 );
add_filter( 'script_loader_src', 'worknoon_remove_query_strings', 10, 2 );

// ─────────────────────────────────────────────
// 3. ADD PRELOAD HINTS FOR CRITICAL ASSETS
// ─────────────────────────────────────────────
function worknoon_add_preload_hints() {
    echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/js/main.js' ) . '" as="script">' . "\n";
    echo '<link rel="dns-prefetch" href="//www.googletagmanager.com">' . "\n";
    echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
    echo '<link rel="dns-prefetch" href="//fonts.gstatic.com">' . "\n";
}
add_action( 'wp_head', 'worknoon_add_preload_hints', 2 );

// ─────────────────────────────────────────────
// 4. SECURITY HEADERS VIA WP
// ─────────────────────────────────────────────
function worknoon_security_headers() {
    if ( ! headers_sent() ) {
        header( 'X-Content-Type-Options: nosniff' );
        header( 'X-Frame-Options: SAMEORIGIN' );
        header( 'Referrer-Policy: strict-origin-when-cross-origin' );
        header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
    }
}
add_action( 'send_headers', 'worknoon_security_headers' );

// ─────────────────────────────────────────────
// 5. LIMIT POST REVISIONS & AUTOSAVE INTERVAL
//    (reduces database bloat)
// ─────────────────────────────────────────────
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
    define( 'WP_POST_REVISIONS', 5 );
}
add_filter( 'autosave_interval', function() { return 120; } ); // Every 2 minutes

// ─────────────────────────────────────────────
// 6. CUSTOM IMAGE SIZES
// ─────────────────────────────────────────────
function worknoon_custom_image_sizes() {
    add_image_size( 'worknoon-hero',      1920, 1080, true );
    add_image_size( 'worknoon-card',       600,  400, true );
    add_image_size( 'worknoon-thumbnail',  400,  300, true );
}
add_action( 'after_setup_theme', 'worknoon_custom_image_sizes' );

// ─────────────────────────────────────────────
// 7. CLEAN UP <HEAD> EXTRAS
// ─────────────────────────────────────────────
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
add_filter( 'wp_resource_hints', function( $hints, $relation_type ) {
    if ( 'dns-prefetch' === $relation_type ) {
        // Remove default WordPress emoji CDN prefetch
        return array_filter( $hints, function( $hint ) {
            return ! isset( $hint['href'] ) || strpos( $hint['href'], 's.w.org' ) === false;
        });
    }
    return $hints;
}, 10, 2 );
