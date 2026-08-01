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

<!-- Floating Sticky Bottom Bar (WhatsApp & Donate Now) -->
<?php
$bottom_bar_show = get_option( 'arpan_bottom_bar_enable', 'yes' );
if ( 'yes' === $bottom_bar_show ) :
    $wa_text     = get_option( 'arpan_bottom_bar_wa_text', 'WhatsApp' );
    $wa_link     = get_option( 'arpan_bottom_bar_wa_link', 'https://wa.me/919876543210' );
    $donate_text = get_option( 'arpan_bottom_bar_donate_text', 'Donate Now' );
    $donate_link = get_option( 'arpan_bottom_bar_donate_link', '#donate' );
?>
    <div class="arpan-floating-bottom-bar">
        <a href="<?php echo esc_url( $wa_link ); ?>" class="bottom-bar-btn btn-whatsapp" target="_blank" rel="noopener">
            <svg class="btn-svg-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
            <span class="btn-text"><?php echo esc_html( $wa_text ); ?></span>
        </a>
        <a href="<?php echo esc_url( $donate_link ); ?>" class="bottom-bar-btn btn-donate">
            <svg class="btn-svg-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            <span class="btn-text"><?php echo esc_html( $donate_text ); ?></span>
        </a>
    </div>
<?php endif; ?>

<?php wp_footer(); ?>

</body>
</html>
