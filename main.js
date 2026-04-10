<?php
/**
 * Gaby Roofing WordPress Theme - Functions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =============================================
   THEME SETUP
   ============================================= */
function gabyroofing_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );

    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'gaby-roofing' ),
        'footer'  => __( 'Footer Navigation', 'gaby-roofing' ),
    ) );
}
add_action( 'after_setup_theme', 'gabyroofing_setup' );

/* =============================================
   ENQUEUE STYLES & SCRIPTS
   ============================================= */
function gabyroofing_scripts() {
    // Google Fonts - Oswald + Source Sans 3
    wp_enqueue_style(
        'gaby-fonts',
        'https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Source+Sans+3:wght@400;600;700&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'gaby-style',
        get_stylesheet_uri(),
        array( 'gaby-fonts' ),
        wp_get_theme()->get( 'Version' )
    );

    // Theme JS
    wp_enqueue_script(
        'gaby-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'gabyroofing_scripts' );

/* =============================================
   CUSTOM PAGE TEMPLATE SELECTOR
   (page-{slug}.php auto-loads in WP, but this
    makes it explicit for page builder awareness)
   ============================================= */
function gabyroofing_page_template( $template ) {
    if ( is_page() ) {
        $slug = get_post_field( 'post_name', get_queried_object_id() );
        $custom = get_template_directory() . "/page-{$slug}.php";
        if ( file_exists( $custom ) ) {
            return $custom;
        }
    }
    return $template;
}
add_filter( 'template_include', 'gabyroofing_page_template' );

/* =============================================
   SEO HELPERS
   ============================================= */
function gabyroofing_meta_description() {
    global $post;
    $description = get_post_meta( get_the_ID(), '_gaby_meta_description', true );
    if ( empty( $description ) && is_singular() ) {
        $description = wp_trim_words( get_the_content(), 25 );
    }
    if ( $description ) {
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'gabyroofing_meta_description' );

/* =============================================
   CONTACT FORM HANDLER (simple built-in)
   Use Contact Form 7 or WPForms for production.
   ============================================= */
function gabyroofing_handle_contact_form() {
    if ( ! isset( $_POST['gaby_contact_nonce'] ) || ! wp_verify_nonce( $_POST['gaby_contact_nonce'], 'gaby_contact_form' ) ) {
        return;
    }
    if ( ! isset( $_POST['gaby_contact'] ) ) return;

    $name    = sanitize_text_field( $_POST['contact_name'] ?? '' );
    $email   = sanitize_email( $_POST['contact_email'] ?? '' );
    $phone   = sanitize_text_field( $_POST['contact_phone'] ?? '' );
    $service = sanitize_text_field( $_POST['contact_service'] ?? '' );
    $message = sanitize_textarea_field( $_POST['contact_message'] ?? '' );

    $to      = 'Damian@gabyroofing.com';
    $subject = "New Estimate Request from {$name} - Gaby Roofing Website";
    $body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nService: {$service}\n\nMessage:\n{$message}";
    $headers = array( 'Content-Type: text/plain; charset=UTF-8', "Reply-To: {$email}" );

    wp_mail( $to, $subject, $body, $headers );

    wp_safe_redirect( add_query_arg( 'sent', '1', get_permalink() ) );
    exit;
}
add_action( 'init', 'gabyroofing_handle_contact_form' );

/* =============================================
   SCHEMA MARKUP - LOCAL BUSINESS
   ============================================= */
function gabyroofing_schema_markup() {
    $schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'RoofingContractor',
        'name'            => 'Gaby Roofing',
        'url'             => 'https://www.gabyroofing.com',
        'telephone'       => '+1-201-638-8556',
        'email'           => 'Damian@gabyroofing.com',
        'description'     => 'Premier flat roof specialist and roofing contractor in North Jersey. Serving Union City, Jersey City, Hoboken & surrounding areas for 25+ years.',
        'priceRange'      => '$$',
        'image'           => get_template_directory_uri() . '/assets/images/gaby-roofing-logo.jpg',
        'address'         => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => '4404 Kennedy Blvd',
            'addressLocality' => 'Union City',
            'addressRegion'   => 'NJ',
            'postalCode'      => '07087',
            'addressCountry'  => 'US',
        ),
        'geo'             => array(
            '@type'     => 'GeoCoordinates',
            'latitude'  => '40.7618',
            'longitude' => '-74.0281',
        ),
        'areaServed'      => array( 'Union City', 'Jersey City', 'Hoboken', 'North Bergen', 'West New York', 'Weehawken', 'Secaucus', 'Hudson County', 'Bergen County' ),
        'hasCredential'   => 'NJHIC License #13VH11705800',
        'aggregateRating' => array(
            '@type'       => 'AggregateRating',
            'ratingValue' => '5',
            'bestRating'  => '5',
            'ratingCount' => '50',
        ),
        'openingHours'    => 'Mo-Sa 07:00-19:00',
        'sameAs'          => array(
            'https://www.facebook.com/Damianborges1961/',
            'https://www.instagram.com/gabyroofingandsiding',
            'https://www.twitter.com/gabyroofing',
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'gabyroofing_schema_markup' );

/* =============================================
   EXCERPT LENGTH
   ============================================= */
function gabyroofing_excerpt_length( $length ) { return 28; }
add_filter( 'excerpt_length', 'gabyroofing_excerpt_length' );
