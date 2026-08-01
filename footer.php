<?php
/**
 * The template for displaying the footer
 *
 * @package Arpan_Animal_NGO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

    <footer id="colophon" class="site-footer">
        <div class="footer-glow-line"></div>
        <div class="footer-container">
            <div class="footer-grid">
                <!-- Column 1: About / Branding -->
                <div class="footer-col brand-col">
                    <div class="footer-logo">
                        <?php 
                        if ( has_custom_logo() ) {
                            the_custom_logo();
                        } else {
                            ?>
                            <div class="footer-logo-fallback">
                                <span class="logo-icon-wrapper">
                                    <svg class="logo-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 2c-2.28 2.28-5.32 3.6-8.58 3.6h-1c-1.34 0-2.61.42-3.66 1.14L3.6 11.9a1 1 0 0 0-.25 1.25l1.5 2.5a1 1 0 0 0 1.25.43l3.35-1.5c1.02-.45 2.1-.68 3.18-.68h.81c2.16 0 4.19-.88 5.66-2.45L22 2Z"/>
                                        <path d="M6 13a2.5 2.5 0 0 0-4.9-1c-.13.63.1 1.29.6 1.7l3 2.5A2.5 2.5 0 0 0 6 13Z"/>
                                        <path d="M12 6a3.5 3.5 0 0 0-4.66 1.15"/>
                                    </svg>
                                </span>
                                <span class="logo-text">
                                    <span class="logo-highlight">Arpan</span> NGO
                                </span>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <p class="footer-desc">
                        <?php echo esc_html( get_option( 'arpan_footer_desc', get_theme_mod( 'arpan_footer_desc', 'Providing rescue, medical care, and safe shelters for injured and homeless animals. Together, we can give them a second chance at life.' ) ) ); ?>
                    </p>
                    <div class="footer-socials">
                        <?php 
                        $facebook = get_option( 'arpan_social_facebook', get_theme_mod( 'arpan_social_facebook', '#' ) );
                        $twitter = get_option( 'arpan_social_twitter', get_theme_mod( 'arpan_social_twitter', '#' ) );
                        $instagram = get_option( 'arpan_social_instagram', get_theme_mod( 'arpan_social_instagram', '#' ) );
                        $youtube = get_option( 'arpan_social_youtube', get_theme_mod( 'arpan_social_youtube', '#' ) );

                        if ( ! empty( $facebook ) && '#' !== $facebook ) {
                            echo '<a href="' . esc_url( $facebook ) . '" aria-label="Facebook" class="social-icon" target="_blank"><i data-lucide="facebook"></i></a>';
                        }
                        if ( ! empty( $twitter ) && '#' !== $twitter ) {
                            echo '<a href="' . esc_url( $twitter ) . '" aria-label="Twitter" class="social-icon" target="_blank"><i data-lucide="twitter"></i></a>';
                        }
                        if ( ! empty( $instagram ) && '#' !== $instagram ) {
                            echo '<a href="' . esc_url( $instagram ) . '" aria-label="Instagram" class="social-icon" target="_blank"><i data-lucide="instagram"></i></a>';
                        }
                        if ( ! empty( $youtube ) && '#' !== $youtube ) {
                            echo '<a href="' . esc_url( $youtube ) . '" aria-label="Youtube" class="social-icon" target="_blank"><i data-lucide="youtube"></i></a>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Column 2: Navigation (Main Menu ONLY) -->
                <div class="footer-col">
                    <h3 class="footer-heading">Navigation</h3>
                    <nav class="footer-navigation">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'footer-primary-menu',
                            'container'      => false,
                            'fallback_cb'     => 'arpan_fallback_menu',
                        ) );
                        ?>
                    </nav>
                </div>

                <!-- Column 3: Contact Details -->
                <div class="footer-col contact-col">
                    <h3 class="footer-heading">Contact Details</h3>
                    <div class="footer-contact-details">
                        <?php 
                        $email = get_option( 'arpan_footer_email', get_theme_mod( 'arpan_footer_email', 'info@arpannationalngo.org' ) );
                        $phone = get_option( 'arpan_footer_phone', get_theme_mod( 'arpan_footer_phone', '+91 98765 43210' ) );

                        if ( ! empty( $email ) ) {
                            echo '<p><i data-lucide="mail"></i> ' . esc_html( $email ) . '</p>';
                        }
                        if ( ! empty( $phone ) ) {
                            echo '<p><i data-lucide="phone"></i> ' . esc_html( $phone ) . '</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p class="copyright"><?php echo esc_html( get_option( 'arpan_footer_copyright', '© ' . wp_date( 'Y' ) . ' Arpan Animal NGO. All rights reserved.' ) ); ?></p>
                <div class="footer-credit">
                    Developed by <a href="https://itsolutionsexperts.in/" target="_blank" class="developer-credit-link">IT Solutions Experts</a>
                </div>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
