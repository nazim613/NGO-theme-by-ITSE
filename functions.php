<?php
/**
 * Arpan Animal NGO functions and definitions
 *
 * @package Arpan_Animal_NGO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Setup Theme features
 */
function arpan_animal_ngo_setup() {
    // Add theme support for basic elements
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
    
    // Register Navigation Menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'arpan-animal-ngo' ),
    ) );

    // Enable HTML5 markup support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Enable Customizer Selective Refresh for edit shortcuts (blue pencils)
    add_theme_support( 'customize-selective-refresh-widgets' );
}
add_action( 'after_setup_theme', 'arpan_animal_ngo_setup' );

/**
 * Enqueue scripts and styles
 */
function arpan_animal_ngo_scripts() {
    // 1. Google Fonts: Outfit & Inter
    wp_enqueue_style( 'arpan-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap', array(), null );

    // 2. Lucide Icons (Web-friendly SVG icons, extremely light)
    wp_enqueue_script( 'lucide-icons', 'https://unpkg.com/lucide@latest', array(), null, false );

    // 3. Main theme base style (contains variables and resets)
    wp_enqueue_style( 'arpan-base-style', get_stylesheet_uri(), array(), '1.0.0' );

    // 4. Premium Theme Style (Navbar, glassmorphism, buttons, animations)
    wp_enqueue_style( 'arpan-premium-style', get_template_directory_uri() . '/assets/css/theme-style.css', array('arpan-base-style'), '1.0.0' );

    // 5. GSAP (GreenSock Animation Platform) from CDN for ultra-fast, smooth animations
    wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true );
    wp_enqueue_script( 'gsap-scroll-trigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array('gsap'), null, true );

    // 6. Custom theme interactions (Scroll effects, dynamic island, GSAP initialization)
    wp_enqueue_script( 'arpan-theme-script', get_template_directory_uri() . '/assets/js/theme-script.js', array('gsap'), '1.0.0', true );

    // Threaded comments support
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'arpan_animal_ngo_scripts' );

/**
 * Filter the body class to integrate smoothly with Elementor
 */
function arpan_animal_ngo_body_classes( $classes ) {
    // Add custom helper classes
    $classes[] = 'arpan-premium-theme';
    return $classes;
}
add_filter( 'body_class', 'arpan_animal_ngo_body_classes' );

/**
 * Register Customizer Settings for Footer details
 */
function arpan_customize_register( $wp_customize ) {
    // Add "Header Settings" Section
    $wp_customize->add_section( 'arpan_header_section', array(
        'title'      => esc_html__( 'Header Settings', 'arpan-animal-ngo' ),
        'priority'   => 100,
    ) );

    // 1. Header CTA Text
    $wp_customize->add_setting( 'arpan_header_cta_text', array(
        'default'           => esc_html__( 'Donate Now', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_header_cta_text', array(
        'label'    => esc_html__( 'CTA Button Text', 'arpan-animal-ngo' ),
        'section'  => 'arpan_header_section',
        'type'     => 'text',
    ) );

    // 2. Header CTA Link
    $wp_customize->add_setting( 'arpan_header_cta_link', array(
        'default'           => '#donate',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_header_cta_link', array(
        'label'    => esc_html__( 'CTA Button Link', 'arpan-animal-ngo' ),
        'section'  => 'arpan_header_section',
        'type'     => 'text',
    ) );


    // Add "Homepage Settings" Section
    $wp_customize->add_section( 'arpan_home_section', array(
        'title'      => esc_html__( 'Homepage Settings', 'arpan-animal-ngo' ),
        'priority'   => 110,
    ) );

    // Hero Title
    $wp_customize->add_setting( 'arpan_hero_title', array(
        'default'           => esc_html__( 'Saving Lives, Creating Hope', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_hero_title', array(
        'label'    => esc_html__( 'Hero Title', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Hero Description
    $wp_customize->add_setting( 'arpan_hero_desc', array(
        'default'           => esc_html__( 'Arpan Animal NGO is dedicated to rescuing, treating, and rehabilitating community animals across India. We sterilise, protect, and give strays a second chance at life.', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_hero_desc', array(
        'label'    => esc_html__( 'Hero Description', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'textarea',
    ) );

    // Hero Button Text
    $wp_customize->add_setting( 'arpan_hero_btn_text', array(
        'default'           => esc_html__( 'Support Our Cause', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_hero_btn_text', array(
        'label'    => esc_html__( 'Hero Button Text', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Hero Button Link
    $wp_customize->add_setting( 'arpan_hero_btn_link', array(
        'default'           => '#about',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_hero_btn_link', array(
        'label'    => esc_html__( 'Hero Button Link', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 1 Number
    $wp_customize->add_setting( 'arpan_stat1_num', array(
        'default'           => '14000',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat1_num', array(
        'label'    => esc_html__( 'Stat 1: Number', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 1 Label
    $wp_customize->add_setting( 'arpan_stat1_label', array(
        'default'           => esc_html__( 'Animals Sterilised', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat1_label', array(
        'label'    => esc_html__( 'Stat 1: Label', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 2 Number
    $wp_customize->add_setting( 'arpan_stat2_num', array(
        'default'           => '2400',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat2_num', array(
        'label'    => esc_html__( 'Stat 2: Number', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 2 Label
    $wp_customize->add_setting( 'arpan_stat2_label', array(
        'default'           => esc_html__( 'Animals Rehabilitated', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat2_label', array(
        'label'    => esc_html__( 'Stat 2: Label', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 3 Number
    $wp_customize->add_setting( 'arpan_stat3_num', array(
        'default'           => '500',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat3_num', array(
        'label'    => esc_html__( 'Stat 3: Number', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 3 Label
    $wp_customize->add_setting( 'arpan_stat3_label', array(
        'default'           => esc_html__( 'Emergency Surgeries', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat3_label', array(
        'label'    => esc_html__( 'Stat 3: Label', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 4 Number
    $wp_customize->add_setting( 'arpan_stat4_num', array(
        'default'           => '42000',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat4_num', array(
        'label'    => esc_html__( 'Stat 4: Number', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );

    // Stat 4 Label
    $wp_customize->add_setting( 'arpan_stat4_label', array(
        'default'           => esc_html__( 'Cases Treated in Clinic', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_stat4_label', array(
        'label'    => esc_html__( 'Stat 4: Label', 'arpan-animal-ngo' ),
        'section'  => 'arpan_home_section',
        'type'     => 'text',
    ) );


    // Add "Footer Settings" Section
    $wp_customize->add_section( 'arpan_footer_section', array(
        'title'      => esc_html__( 'Footer Settings', 'arpan-animal-ngo' ),
        'priority'   => 120,
    ) );

    // 1. Footer Description
    $wp_customize->add_setting( 'arpan_footer_desc', array(
        'default'           => esc_html__( 'Providing rescue, medical care, and safe shelters for injured and homeless animals. Together, we can give them a second chance at life.', 'arpan-animal-ngo' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_footer_desc', array(
        'label'    => esc_html__( 'Footer Description', 'arpan-animal-ngo' ),
        'section'  => 'arpan_footer_section',
        'type'     => 'textarea',
    ) );

    // 2. Footer Email
    $wp_customize->add_setting( 'arpan_footer_email', array(
        'default'           => 'info@arpannationalngo.org',
        'sanitize_callback' => 'sanitize_email',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_footer_email', array(
        'label'    => esc_html__( 'Footer Email Address', 'arpan-animal-ngo' ),
        'section'  => 'arpan_footer_section',
        'type'     => 'text',
    ) );

    // 3. Footer Phone
    $wp_customize->add_setting( 'arpan_footer_phone', array(
        'default'           => '+91 98765 43210',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_footer_phone', array(
        'label'    => esc_html__( 'Footer Phone Number', 'arpan-animal-ngo' ),
        'section'  => 'arpan_footer_section',
        'type'     => 'text',
    ) );

    // 4. Facebook URL
    $wp_customize->add_setting( 'arpan_social_facebook', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_social_facebook', array(
        'label'    => esc_html__( 'Facebook URL', 'arpan-animal-ngo' ),
        'section'  => 'arpan_footer_section',
        'type'     => 'url',
    ) );

    // 5. Twitter URL
    $wp_customize->add_setting( 'arpan_social_twitter', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_social_twitter', array(
        'label'    => esc_html__( 'Twitter URL', 'arpan-animal-ngo' ),
        'section'  => 'arpan_footer_section',
        'type'     => 'url',
    ) );

    // 6. Instagram URL
    $wp_customize->add_setting( 'arpan_social_instagram', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_social_instagram', array(
        'label'    => esc_html__( 'Instagram URL', 'arpan-animal-ngo' ),
        'section'  => 'arpan_footer_section',
        'type'     => 'url',
    ) );

    // 7. YouTube URL
    $wp_customize->add_setting( 'arpan_social_youtube', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'arpan_social_youtube', array(
        'label'    => esc_html__( 'YouTube URL', 'arpan-animal-ngo' ),
        'section'  => 'arpan_footer_section',
        'type'     => 'url',
    ) );

    // Add selective refresh partials for edit shortcut blue pencils
    if ( isset( $wp_customize->selective_refresh ) ) {
        // Header CTA Button Partial
        $wp_customize->selective_refresh->add_partial( 'arpan_header_cta', array(
            'settings'            => array( 'arpan_header_cta_text', 'arpan_header_cta_link' ),
            'selector'            => '.btn-premium-gradient',
            'render_callback'     => 'arpan_customize_partial_header_cta',
            'container_inclusive' => true,
        ) );

        // Homepage Hero Title Partial
        $wp_customize->selective_refresh->add_partial( 'arpan_hero_title', array(
            'selector'            => '.hero-title',
            'render_callback'     => 'arpan_customize_partial_hero_title',
            'container_inclusive' => false,
        ) );

        // Homepage Hero Description Partial
        $wp_customize->selective_refresh->add_partial( 'arpan_hero_desc', array(
            'selector'            => '.hero-desc',
            'render_callback'     => 'arpan_customize_partial_hero_desc',
            'container_inclusive' => false,
        ) );

        // Footer Description Partial
        $wp_customize->selective_refresh->add_partial( 'arpan_footer_desc', array(
            'selector'            => '.footer-desc',
            'render_callback'     => 'arpan_customize_partial_footer_desc',
            'container_inclusive' => false,
        ) );

        // Footer Contact Details Partial
        $wp_customize->selective_refresh->add_partial( 'arpan_footer_contact', array(
            'settings'            => array( 'arpan_footer_email', 'arpan_footer_phone' ),
            'selector'            => '.footer-contact-details',
            'render_callback'     => 'arpan_customize_partial_footer_contact',
            'container_inclusive' => false,
        ) );

        // Footer Social Links Partial
        $wp_customize->selective_refresh->add_partial( 'arpan_social_links', array(
            'settings'            => array( 'arpan_social_facebook', 'arpan_social_twitter', 'arpan_social_instagram', 'arpan_social_youtube' ),
            'selector'            => '.footer-socials',
            'render_callback'     => 'arpan_customize_partial_social_links',
            'container_inclusive' => false,
        ) );
    }
}
add_action( 'customize_register', 'arpan_customize_register' );

/**
 * Customizer Render Callbacks for Selective Refresh Partials
 */
function arpan_customize_partial_hero_title() {
    return esc_html( get_theme_mod( 'arpan_hero_title', 'Saving Lives, Creating Hope' ) );
}

function arpan_customize_partial_hero_desc() {
    return esc_html( get_theme_mod( 'arpan_hero_desc', 'Arpan Animal NGO is dedicated to rescuing, treating, and rehabilitating community animals across India. We sterilise, protect, and give strays a second chance at life.' ) );
}

function arpan_customize_partial_footer_desc() {
    return esc_html( get_theme_mod( 'arpan_footer_desc', 'Providing rescue, medical care, and safe shelters for injured and homeless animals. Together, we can give them a second chance at life.' ) );
}

function arpan_customize_partial_footer_contact() {
    $email = get_theme_mod( 'arpan_footer_email', 'info@arpannationalngo.org' );
    $phone = get_theme_mod( 'arpan_footer_phone', '+91 98765 43210' );
    
    $output = '';
    if ( ! empty( $email ) ) {
        $output .= '<p><i data-lucide="mail"></i> ' . esc_html( $email ) . '</p>';
    }
    if ( ! empty( $phone ) ) {
        $output .= '<p><i data-lucide="phone"></i> ' . esc_html( $phone ) . '</p>';
    }
    return $output;
}

function arpan_customize_partial_social_links() {
    $facebook = get_theme_mod( 'arpan_social_facebook', '#' );
    $twitter = get_theme_mod( 'arpan_social_twitter', '#' );
    $instagram = get_theme_mod( 'arpan_social_instagram', '#' );
    $youtube = get_theme_mod( 'arpan_social_youtube', '#' );

    $output = '';
    if ( ! empty( $facebook ) ) {
        $output .= '<a href="' . esc_url( $facebook ) . '" aria-label="Facebook" class="social-icon" target="_blank"><i data-lucide="facebook"></i></a>';
    }
    if ( ! empty( $twitter ) ) {
        $output .= '<a href="' . esc_url( $twitter ) . '" aria-label="Twitter" class="social-icon" target="_blank"><i data-lucide="twitter"></i></a>';
    }
    if ( ! empty( $instagram ) ) {
        $output .= '<a href="' . esc_url( $instagram ) . '" aria-label="Instagram" class="social-icon" target="_blank"><i data-lucide="instagram"></i></a>';
    }
    if ( ! empty( $youtube ) ) {
        $output .= '<a href="' . esc_url( $youtube ) . '" aria-label="Youtube" class="social-icon" target="_blank"><i data-lucide="youtube"></i></a>';
    }
    return $output;
}

function arpan_customize_partial_header_cta() {
    $text = get_theme_mod( 'arpan_header_cta_text', 'Donate Now' );
    $link = get_theme_mod( 'arpan_header_cta_link', '#donate' );
    
    $output = '<a href="' . esc_url( $link ) . '" class="btn-premium-gradient">';
    $output .= '<span class="btn-glow-container"></span>';
    $output .= '<span class="btn-text">';
    $output .= '<i data-lucide="heart" class="btn-icon"></i>';
    $output .= esc_html( $text );
    $output .= '</span>';
    $output .= '</a>';
    return $output;
}

/**
 * Set default WooCommerce currency to INR (Indian Rupee)
 */
add_filter( 'woocommerce_currency', 'arpan_default_woocommerce_currency' );
function arpan_default_woocommerce_currency( $currency ) {
     return 'INR';
}

/**
 * Set Indian standard timezone (Asia/Kolkata) on theme activation/initialization
 */
add_action( 'after_setup_theme', 'arpan_set_indian_settings' );
function arpan_set_indian_settings() {
    if ( get_option( 'timezone_string' ) !== 'Asia/Kolkata' ) {
        update_option( 'timezone_string', 'Asia/Kolkata' );
    }
}

/**
 * Register ITSE Management Admin Menu and Options Settings
 */
add_action( 'admin_menu', 'arpan_itse_admin_menu' );
function arpan_itse_admin_menu() {
    // 1. Add Main parent menu tab "ITSE Management"
    add_menu_page(
        __( 'ITSE Management', 'arpan-animal-ngo' ), // Page title
        __( 'ITSE Management', 'arpan-animal-ngo' ), // Menu title
        'manage_options',                             // Capability
        'itse-management',                            // Menu slug
        'arpan_itse_homepage_settings_page',          // Callback function
        'dashicons-admin-generic',                     // Icon
        59                                            // Position (below Appearance)
    );

    // 2. Add Submenu tab "Home Page Management"
    add_submenu_page(
        'itse-management',
        __( 'Home Page Management', 'arpan-animal-ngo' ),
        __( 'Home Page Management', 'arpan-animal-ngo' ),
        'manage_options',
        'itse-management', // maps to main slug
        'arpan_itse_homepage_settings_page'
    );

    // 3. Add Submenu tab "Header & Footer Management"
    add_submenu_page(
        'itse-management',
        __( 'Header & Footer Management', 'arpan-animal-ngo' ),
        __( 'Header & Footer Management', 'arpan-animal-ngo' ),
        'manage_options',
        'itse-header-footer',
        'arpan_itse_header_footer_settings_page'
    );
}

// Render the homepage settings page template
function arpan_itse_homepage_settings_page() {
    include get_template_directory() . '/inc/admin-settings-page.php';
}

// Render the header & footer settings page template
function arpan_itse_header_footer_settings_page() {
    include get_template_directory() . '/inc/header-footer-settings-page.php';
}

// Register settings options
add_action( 'admin_init', 'arpan_register_homepage_settings' );
function arpan_register_homepage_settings() {
    // Register settings group
    $settings = array(
        // Hero Section Options
        'arpan_hero_badge',
        'arpan_hero_title_top',
        'arpan_hero_title_highlight',
        'arpan_hero_desc',
        'arpan_hero_btn_text',
        'arpan_hero_btn_link',
        'arpan_hero_img',

        // Focus Areas Section Options
        'arpan_focus_title_normal',
        'arpan_focus_title_highlight',
        'arpan_focus_title_suffix',
        'arpan_focus_desc',
        'arpan_card1_title',
        'arpan_card1_desc',
        'arpan_card1_img',
        'arpan_card1_link',
        'arpan_card2_title',
        'arpan_card2_desc',
        'arpan_card2_img',
        'arpan_card2_link',
        'arpan_card3_title',
        'arpan_card3_desc',
        'arpan_card3_img',
        'arpan_card3_link',

        // Video Section Options
        'arpan_video_title_normal1',
        'arpan_video_title_highlight',
        'arpan_video_title_normal2',
        'arpan_video_embed_url',

        // Impact Stats Section Options
        'arpan_stats_title',
        'arpan_stats_title_highlight',
        'arpan_stat1_num',
        'arpan_stat1_label',
        'arpan_stat2_num',
        'arpan_stat2_label',
        'arpan_stat3_num',
        'arpan_stat3_label',
        'arpan_stat4_num',
        'arpan_stat4_label',

        // How to Help Section Options
        'arpan_help_title',
        'arpan_help_title_highlight',
        'arpan_help_card1_desc',
        'arpan_help_card1_btn',
        'arpan_help_card1_link',
        'arpan_help_card2_desc',
        'arpan_help_card2_btn',
        'arpan_help_card2_link',
        'arpan_help_card3_desc',
        'arpan_help_card3_btn',
        'arpan_help_card3_link',
        'arpan_help_card4_desc',
        'arpan_help_card4_btn',
        'arpan_help_card4_link',

        // Instagram Section Options
        'arpan_insta_title',
        'arpan_insta_title_highlight',
        'arpan_insta_link',
        'arpan_insta_post_1',
        'arpan_insta_post_2',
        'arpan_insta_post_3',
        'arpan_insta_post_4',
        'arpan_insta_post_5',
        'arpan_insta_post_6',
        'arpan_insta_post_7',
        'arpan_insta_post_8',

        // CTA Section Options
        'arpan_cta_title_normal',
        'arpan_cta_title_highlight',
        'arpan_cta_btn_text',
        'arpan_cta_btn_link',
        'arpan_cta_cat_img',

        // Global Section Ordering Option
        'arpan_homepage_section_order',
    );

    foreach ( $settings as $setting ) {
        register_setting( 'arpan_homepage_settings', $setting );
    }

    // Register Header & Footer Settings Group
    $hf_settings = array(
        'arpan_header_cta_text',
        'arpan_header_cta_link',
        'arpan_footer_desc',
        'arpan_footer_email',
        'arpan_footer_phone',
        'arpan_social_facebook',
        'arpan_social_twitter',
        'arpan_social_instagram',
        'arpan_social_youtube',
        'arpan_footer_copyright',

        // Bottom Floating Bar Options
        'arpan_bottom_bar_enable',
        'arpan_bottom_bar_wa_text',
        'arpan_bottom_bar_wa_link',
        'arpan_bottom_bar_donate_text',
        'arpan_bottom_bar_donate_link',
    );

    foreach ( $hf_settings as $hf_setting ) {
        register_setting( 'arpan_header_footer_settings', $hf_setting );
    }
}

// Enqueue media library files and jQuery UI Sortable in custom admin screen
add_action( 'admin_enqueue_scripts', 'arpan_enqueue_admin_media_uploader' );
function arpan_enqueue_admin_media_uploader( $hook ) {
    if ( 'toplevel_page_itse-management' !== $hook ) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script( 'jquery-ui-sortable' );

    wp_register_script( 'arpan-admin-inline', false );
    wp_enqueue_script( 'arpan-admin-inline' );
    wp_localize_script( 'arpan-admin-inline', 'arpanAjax', array(
        'url'   => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'arpan_custom_section_nonce' ),
    ) );
}

// =============================================================================
// CUSTOM SECTION BUILDER — AJAX HANDLERS
// =============================================================================

// AJAX: Create a new custom section
add_action( 'wp_ajax_arpan_create_custom_section', 'arpan_create_custom_section_cb' );
function arpan_create_custom_section_cb() {
    check_ajax_referer( 'arpan_custom_section_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $name = sanitize_text_field( $_POST['section_name'] ?? '' );
    if ( empty( $name ) ) wp_send_json_error( 'Name is required' );

    $sections = get_option( 'arpan_custom_sections', array() );
    $id       = 'custom_' . uniqid();
    $order    = count( $sections );

    $sections[] = array(
        'id'    => $id,
        'name'  => $name,
        'order' => $order,
    );
    update_option( 'arpan_custom_sections', $sections );

    wp_send_json_success( array( 'id' => $id, 'name' => $name, 'order' => $order ) );
}

// AJAX: Delete a custom section
add_action( 'wp_ajax_arpan_delete_custom_section', 'arpan_delete_custom_section_cb' );
function arpan_delete_custom_section_cb() {
    check_ajax_referer( 'arpan_custom_section_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $id = sanitize_text_field( $_POST['section_id'] ?? '' );
    if ( empty( $id ) ) wp_send_json_error( 'ID required' );

    $sections = get_option( 'arpan_custom_sections', array() );
    $sections = array_filter( $sections, fn( $s ) => $s['id'] !== $id );
    $sections = array_values( $sections );
    update_option( 'arpan_custom_sections', $sections );

    // Clean up stored code
    delete_option( 'arpan_custom_section_html_' . $id );
    delete_option( 'arpan_custom_section_css_' . $id );
    delete_option( 'arpan_custom_section_js_' . $id );

    wp_send_json_success();
}

// AJAX: Reorder all homepage sections (fixed and custom)
add_action( 'wp_ajax_arpan_reorder_sections', 'arpan_reorder_sections_cb' );
function arpan_reorder_sections_cb() {
    check_ajax_referer( 'arpan_custom_section_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $order = $_POST['order'] ?? array();
    $order = array_map( 'sanitize_text_field', (array) $order );
    update_option( 'arpan_homepage_section_order', $order );
    wp_send_json_success();
}

// AJAX: Reorder custom sections
add_action( 'wp_ajax_arpan_reorder_custom_sections', 'arpan_reorder_custom_sections_cb' );
function arpan_reorder_custom_sections_cb() {
    check_ajax_referer( 'arpan_custom_section_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $order = $_POST['order'] ?? array(); // array of IDs in new order
    $order = array_map( 'sanitize_text_field', (array) $order );

    $sections = get_option( 'arpan_custom_sections', array() );
    $indexed  = array();
    foreach ( $sections as $s ) {
        $indexed[ $s['id'] ] = $s;
    }

    $reordered = array();
    foreach ( $order as $i => $id ) {
        if ( isset( $indexed[ $id ] ) ) {
            $indexed[ $id ]['order'] = $i;
            $reordered[]             = $indexed[ $id ];
        }
    }
    update_option( 'arpan_custom_sections', $reordered );
    wp_send_json_success();
}

// AJAX: Save HTML/CSS/JS for a custom section
add_action( 'wp_ajax_arpan_save_custom_section_code', 'arpan_save_custom_section_code_cb' );
function arpan_save_custom_section_code_cb() {
    check_ajax_referer( 'arpan_custom_section_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $id   = sanitize_text_field( $_POST['section_id'] ?? '' );
    $html = wp_unslash( $_POST['html'] ?? '' );
    $css  = wp_unslash( $_POST['css'] ?? '' );
    $js   = wp_unslash( $_POST['js'] ?? '' );

    if ( empty( $id ) ) wp_send_json_error( 'ID required' );

    update_option( 'arpan_custom_section_html_' . $id, $html );
    update_option( 'arpan_custom_section_css_' . $id, $css );
    update_option( 'arpan_custom_section_js_' . $id, $js );

    wp_send_json_success();
}

// AJAX: Load HTML/CSS/JS for a custom section
add_action( 'wp_ajax_arpan_load_custom_section_code', 'arpan_load_custom_section_code_cb' );
function arpan_load_custom_section_code_cb() {
    check_ajax_referer( 'arpan_custom_section_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized' );

    $id = sanitize_text_field( $_POST['section_id'] ?? '' );
    if ( empty( $id ) ) wp_send_json_error( 'ID required' );

    $html = get_option( 'arpan_custom_section_html_' . $id, '' );
    $css  = get_option( 'arpan_custom_section_css_' . $id, '' );
    $js   = get_option( 'arpan_custom_section_js_' . $id, '' );

    wp_send_json_success( array(
        'html' => $html,
        'css'  => $css,
        'js'   => $js,
    ) );
}

// =============================================================================
// GITHUB AUTOMATIC THEME UPDATER (nazim613/NGO-theme-by-ITSE)
// =============================================================================
if ( ! class_exists( 'ITSE_GitHub_Theme_Updater' ) ) {
    class ITSE_GitHub_Theme_Updater {
        private $theme_slug;
        private $github_user;
        private $github_repo;
        private $github_response;

        public function __construct( $theme_slug, $github_user, $github_repo ) {
            $this->theme_slug  = $theme_slug;
            $this->github_user = $github_user;
            $this->github_repo = $github_repo;

            add_filter( 'site_transient_update_themes', array( $this, 'check_update' ) );
            add_filter( 'upgrader_source_selection', array( $this, 'upgrader_source_selection' ), 10, 3 );
        }

        private function get_repository_info() {
            if ( null !== $this->github_response ) {
                return;
            }

            $url = "https://api.github.com/repos/{$this->github_user}/{$this->github_repo}/releases/latest";
            $response = wp_remote_get( $url, array(
                'headers' => array(
                    'User-Agent' => 'WordPress-Theme-Updater',
                ),
                'timeout' => 10,
            ) );

            if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
                return;
            }

            $this->github_response = json_decode( wp_remote_retrieve_body( $response ) );
        }

        public function check_update( $transient ) {
            if ( empty( $transient->checked ) || empty( $transient->checked[ $this->theme_slug ] ) ) {
                return $transient;
            }

            $this->get_repository_info();

            if ( ! empty( $this->github_response ) && ! empty( $this->github_response->tag_name ) ) {
                $latest_version  = ltrim( $this->github_response->tag_name, 'v' );
                $current_version = $transient->checked[ $this->theme_slug ];

                if ( version_compare( $latest_version, $current_version, '>' ) ) {
                    $package = ! empty( $this->github_response->zipball_url ) ? $this->github_response->zipball_url : "https://github.com/{$this->github_user}/{$this->github_repo}/archive/refs/tags/{$this->github_response->tag_name}.zip";

                    $transient->response[ $this->theme_slug ] = array(
                        'theme'       => $this->theme_slug,
                        'new_version' => $latest_version,
                        'url'         => "https://github.com/{$this->github_user}/{$this->github_repo}",
                        'package'     => $package,
                    );
                }
            }

            return $transient;
        }

        public function upgrader_source_selection( $source, $remote_source, $upgrader ) {
            if ( isset( $upgrader->skin->theme ) && $upgrader->skin->theme === $this->theme_slug ) {
                $corrected_source = trailingslashit( $remote_source ) . $this->theme_slug;
                if ( $source !== $corrected_source ) {
                    if ( file_exists( $corrected_source ) ) {
                        @rename( $corrected_source, $corrected_source . '_old_' . time() );
                    }
                    @rename( $source, $corrected_source );
                    return $corrected_source;
                }
            }
            return $source;
        }
    }
}

if ( is_admin() ) {
    new ITSE_GitHub_Theme_Updater( 'arpan-animal-ngo', 'nazim613', 'NGO-theme-by-ITSE' );
}

