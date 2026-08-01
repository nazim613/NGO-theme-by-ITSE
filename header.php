<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'arpan-animal-ngo' ); ?></a>

    <!-- Dynamic Island Header -->
    <header id="masthead" class="site-header">
        <div class="navbar-wrapper">
            <div class="dynamic-island-nav">
                <!-- 1. Brand Logo -->
                <div class="nav-brand">
                    <?php 
                    if ( has_custom_logo() ) {
                        the_custom_logo();
                    } else {
                        ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link-fallback" rel="home">
                            <span class="logo-icon-wrapper">
                                <!-- Modern bird SVG (aligned with the logo) -->
                                <svg class="logo-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 2c-2.28 2.28-5.32 3.6-8.58 3.6h-1c-1.34 0-2.61.42-3.66 1.14L3.6 11.9a1 1 0 0 0-.25 1.25l1.5 2.5a1 1 0 0 0 1.25.43l3.35-1.5c1.02-.45 2.1-.68 3.18-.68h.81c2.16 0 4.19-.88 5.66-2.45L22 2Z"/>
                                    <path d="M6 13a2.5 2.5 0 0 0-4.9-1c-.13.63.1 1.29.6 1.7l3 2.5A2.5 2.5 0 0 0 6 13Z"/>
                                    <path d="M12 6a3.5 3.5 0 0 0-4.66 1.15"/>
                                </svg>
                            </span>
                            <span class="logo-text">
                                <span class="logo-highlight">Arpan</span> NGO
                            </span>
                        </a>
                        <?php
                    }
                    ?>
                </div>

                <!-- 2. Desktop Navigation Menu -->
                <nav id="site-navigation" class="main-navigation">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'fallback_cb'     => 'arpan_fallback_menu',
                    ) );
                    
                    // Fallback menu function if no menu is set
                    function arpan_fallback_menu() {
                        echo '<ul id="primary-menu" class="menu">';
                        echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'arpan-animal-ngo' ) . '</a></li>';
                        echo '<li><a href="#about">' . esc_html__( 'About Us', 'arpan-animal-ngo' ) . '</a></li>';
                        echo '<li><a href="#rescue">' . esc_html__( 'Our Rescues', 'arpan-animal-ngo' ) . '</a></li>';
                        echo '<li><a href="#contact">' . esc_html__( 'Contact', 'arpan-animal-ngo' ) . '</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </nav>

                <!-- 3. Actions (CTA & Mobile Menu Button) -->
                <div class="nav-actions">
                    <!-- Premium Animated Gradient CTA Button -->
                    <?php 
                    $cta_text = get_option( 'arpan_header_cta_text', get_theme_mod( 'arpan_header_cta_text', 'Donate Now' ) );
                    $cta_link = get_option( 'arpan_header_cta_link', get_theme_mod( 'arpan_header_cta_link', '#donate' ) );
                    ?>
                    <a href="<?php echo esc_url( $cta_link ); ?>" class="btn-premium-gradient">
                        <span class="btn-glow-container"></span>
                        <span class="btn-text">
                            <i data-lucide="heart" class="btn-icon"></i>
                            <?php echo esc_html( $cta_text ); ?>
                        </span>
                    </a>
                    
                    <!-- Mobile Hamburger Toggle -->
                    <button class="mobile-nav-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="hamburger-box">
                            <span class="hamburger-inner"></span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Slide-out Drawer (60% width, sliding from left) -->
        <div id="mobile-menu-drawer" class="mobile-menu-drawer">
            <!-- Close button inside drawer -->
            <button class="mobile-menu-close" aria-label="Close menu">
                <i data-lucide="x"></i>
            </button>
            <div class="mobile-menu-container">
                <div class="mobile-drawer-brand">
                    <span class="logo-highlight">Arpan</span> NGO
                </div>
                <nav class="mobile-navigation">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'mobile-primary-menu',
                        'container'      => false,
                        'fallback_cb'     => 'arpan_fallback_menu',
                    ) );
                    ?>
                </nav>
                <div class="mobile-cta-wrapper">
                    <?php 
                    $cta_text = get_theme_mod( 'arpan_header_cta_text', 'Donate Now' );
                    $cta_link = get_theme_mod( 'arpan_header_cta_link', '#donate' );
                    ?>
                    <a href="<?php echo esc_url( $cta_link ); ?>" class="btn-premium-gradient">
                        <span class="btn-text">
                            <i data-lucide="heart" class="btn-icon"></i>
                            <?php echo esc_html( $cta_text ); ?>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Dark backdrop overlay that covers the page -->
        <div id="mobile-menu-backdrop" class="mobile-menu-backdrop"></div>
    </header>
