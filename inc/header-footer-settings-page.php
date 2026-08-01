<?php
/**
 * Header & Footer Management Settings Page
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap itse-settings-wrap">
    <h1 class="itse-title"><i class="dashicons dashicons-heading"></i> <?php esc_html_e( 'Header & Footer Management', 'arpan-animal-ngo' ); ?></h1>
    <p class="itse-subtitle"><?php esc_html_e( 'Manage global header navigation CTA, footer contact details, social media links, and copyright text.', 'arpan-animal-ngo' ); ?></p>

    <?php settings_errors(); ?>

    <form method="post" action="options.php" class="itse-settings-form">
        <?php
        settings_fields( 'arpan_header_footer_settings' );
        ?>

        <div class="itse-layout-container">
            <!-- Sidebar Navigation -->
            <div class="itse-sidebar">
                <div class="itse-sidebar-header">
                    <h3 style="margin:0; font-size:14px; color:#475569; font-weight:700;"><i class="dashicons dashicons-admin-settings"></i> Global Settings</h3>
                </div>

                <ul class="itse-tabs-nav" id="itse-hf-tabs-list">
                    <li class="active" data-tab="header-settings">
                        <span class="itse-section-label"><i class="dashicons dashicons-menu"></i> <?php esc_html_e( 'Header Navigation', 'arpan-animal-ngo' ); ?></span>
                    </li>
                    <li data-tab="footer-settings">
                        <span class="itse-section-label"><i class="dashicons dashicons-layout"></i> <?php esc_html_e( 'Footer Details', 'arpan-animal-ngo' ); ?></span>
                    </li>
                    <li data-tab="social-settings">
                        <span class="itse-section-label"><i class="dashicons dashicons-share"></i> <?php esc_html_e( 'Social Media Links', 'arpan-animal-ngo' ); ?></span>
                    </li>
                    <li data-tab="bottom-bar-settings">
                        <span class="itse-section-label"><i class="dashicons dashicons-phone"></i> <?php esc_html_e( 'Floating Bottom Bar', 'arpan-animal-ngo' ); ?></span>
                    </li>
                </ul>

                <div class="itse-sidebar-footer">
                    <?php submit_button( __( 'Save Changes', 'arpan-animal-ngo' ), 'primary itse-submit-btn' ); ?>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="itse-content">

                <!-- 1. Header Navigation Settings -->
                <div class="itse-tab-content active" id="tab-header-settings">
                    <h2><?php esc_html_e( 'Header Navigation Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_header_cta_text"><?php esc_html_e( 'Header CTA Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_header_cta_text" name="arpan_header_cta_text" value="<?php echo esc_attr( get_option( 'arpan_header_cta_text', get_theme_mod( 'arpan_header_cta_text', 'Donate Now' ) ) ); ?>" class="regular-text">
                        <p class="description"><?php esc_html_e( 'Text for the main button in the top navbar.', 'arpan-animal-ngo' ); ?></p>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_header_cta_link"><?php esc_html_e( 'Header CTA Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_header_cta_link" name="arpan_header_cta_link" value="<?php echo esc_attr( get_option( 'arpan_header_cta_link', get_theme_mod( 'arpan_header_cta_link', '#donate' ) ) ); ?>" class="regular-text">
                        <p class="description"><?php esc_html_e( 'Destination URL or anchor link (e.g. #donate or https://yoursite.com/donate/).', 'arpan-animal-ngo' ); ?></p>
                    </div>
                </div>

                <!-- 2. Footer Details Settings -->
                <div class="itse-tab-content" id="tab-footer-settings">
                    <h2><?php esc_html_e( 'Footer Details & Contact Info', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_footer_desc"><?php esc_html_e( 'Footer Brand Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea id="arpan_footer_desc" name="arpan_footer_desc" rows="3" class="large-text"><?php echo esc_textarea( get_option( 'arpan_footer_desc', get_theme_mod( 'arpan_footer_desc', 'Providing rescue, medical care, and safe shelters for injured and homeless animals. Together, we can give them a second chance at life.' ) ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_footer_email"><?php esc_html_e( 'Contact Email Address', 'arpan-animal-ngo' ); ?></label>
                        <input type="email" id="arpan_footer_email" name="arpan_footer_email" value="<?php echo esc_attr( get_option( 'arpan_footer_email', get_theme_mod( 'arpan_footer_email', 'info@arpannationalngo.org' ) ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_footer_phone"><?php esc_html_e( 'Contact Phone Number', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_footer_phone" name="arpan_footer_phone" value="<?php echo esc_attr( get_option( 'arpan_footer_phone', get_theme_mod( 'arpan_footer_phone', '+91 98765 43210' ) ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_footer_copyright"><?php esc_html_e( 'Footer Copyright Line', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_footer_copyright" name="arpan_footer_copyright" value="<?php echo esc_attr( get_option( 'arpan_footer_copyright', '© ' . date('Y') . ' Arpan Animal NGO. All Rights Reserved.' ) ); ?>" class="large-text">
                    </div>
                </div>

                <!-- 3. Social Media Links -->
                <div class="itse-tab-content" id="tab-social-settings">
                    <h2><?php esc_html_e( 'Social Media Profiles', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_social_facebook"><?php esc_html_e( 'Facebook Page URL', 'arpan-animal-ngo' ); ?></label>
                        <input type="url" id="arpan_social_facebook" name="arpan_social_facebook" value="<?php echo esc_url( get_option( 'arpan_social_facebook', get_theme_mod( 'arpan_social_facebook', '#' ) ) ); ?>" class="large-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_social_twitter"><?php esc_html_e( 'X / Twitter Profile URL', 'arpan-animal-ngo' ); ?></label>
                        <input type="url" id="arpan_social_twitter" name="arpan_social_twitter" value="<?php echo esc_url( get_option( 'arpan_social_twitter', get_theme_mod( 'arpan_social_twitter', '#' ) ) ); ?>" class="large-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_social_instagram"><?php esc_html_e( 'Instagram Profile URL', 'arpan-animal-ngo' ); ?></label>
                        <input type="url" id="arpan_social_instagram" name="arpan_social_instagram" value="<?php echo esc_url( get_option( 'arpan_social_instagram', get_theme_mod( 'arpan_social_instagram', '#' ) ) ); ?>" class="large-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_social_youtube"><?php esc_html_e( 'YouTube Channel URL', 'arpan-animal-ngo' ); ?></label>
                        <input type="url" id="arpan_social_youtube" name="arpan_social_youtube" value="<?php echo esc_url( get_option( 'arpan_social_youtube', get_theme_mod( 'arpan_social_youtube', '#' ) ) ); ?>" class="large-text">
                    </div>
                </div>

                <!-- 4. Floating Bottom Bar Settings -->
                <div class="itse-tab-content" id="tab-bottom-bar-settings">
                    <h2><?php esc_html_e( 'Floating Sticky Bottom Bar', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_bottom_bar_enable"><?php esc_html_e( 'Enable Floating Bottom Bar', 'arpan-animal-ngo' ); ?></label>
                        <select id="arpan_bottom_bar_enable" name="arpan_bottom_bar_enable" class="regular-text">
                            <option value="yes" <?php selected( get_option( 'arpan_bottom_bar_enable', 'yes' ), 'yes' ); ?>>Yes (Show Floating Bar)</option>
                            <option value="no" <?php selected( get_option( 'arpan_bottom_bar_enable', 'yes' ), 'no' ); ?>>No (Hide Bar)</option>
                        </select>
                    </div>

                    <hr class="itse-divider">
                    <h3 style="margin-top:15px; color:#1e293b;"><?php esc_html_e( 'Left Button (WhatsApp)', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label for="arpan_bottom_bar_wa_text"><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_bottom_bar_wa_text" name="arpan_bottom_bar_wa_text" value="<?php echo esc_attr( get_option( 'arpan_bottom_bar_wa_text', 'WhatsApp' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_bottom_bar_wa_link"><?php esc_html_e( 'WhatsApp Link / Number', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_bottom_bar_wa_link" name="arpan_bottom_bar_wa_link" value="<?php echo esc_attr( get_option( 'arpan_bottom_bar_wa_link', 'https://wa.me/919876543210' ) ); ?>" class="large-text" placeholder="https://wa.me/919876543210">
                        <p class="description"><?php esc_html_e( 'Format: https://wa.me/919876543210 where 919876543210 is your WhatsApp number with country code.', 'arpan-animal-ngo' ); ?></p>
                    </div>

                    <hr class="itse-divider">
                    <h3 style="margin-top:15px; color:#1e293b;"><?php esc_html_e( 'Right Button (Donate Now)', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label for="arpan_bottom_bar_donate_text"><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_bottom_bar_donate_text" name="arpan_bottom_bar_donate_text" value="<?php echo esc_attr( get_option( 'arpan_bottom_bar_donate_text', 'Donate Now' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_bottom_bar_donate_link"><?php esc_html_e( 'Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_bottom_bar_donate_link" name="arpan_bottom_bar_donate_link" value="<?php echo esc_attr( get_option( 'arpan_bottom_bar_donate_link', '#donate' ) ); ?>" class="large-text" placeholder="#donate or https://yoursite.com/donate/">
                    </div>
                </div>

            </div><!-- .itse-content -->
        </div><!-- .itse-layout-container -->
    </form>
</div><!-- .wrap -->

<style>
.itse-settings-wrap {
    margin: 20px 20px 0 0;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
}
.itse-title {
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 5px 0 !important;
}
.itse-title i {
    font-size: 24px;
    height: 24px;
    width: 24px;
    color: #0d9488;
    margin-right: 5px;
}
.itse-subtitle {
    color: #64748b;
    margin: 0 0 25px 0;
}
.itse-layout-container {
    display: flex;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    min-height: 500px;
}
.itse-sidebar {
    width: 250px;
    flex-shrink: 0;
    background: #f8fafc;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 40px;
    align-self: flex-start;
    max-height: calc(100vh - 80px);
}
.itse-sidebar-header {
    padding: 16px;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
}
.itse-tabs-nav {
    margin: 0;
    padding: 0;
    list-style: none;
    flex: 1;
    overflow-y: auto;
}
.itse-tabs-nav li {
    padding: 16px 20px;
    font-weight: 600;
    font-size: 0.95rem;
    color: #475569;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}
.itse-tabs-nav li:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.itse-tabs-nav li.active {
    background: #ffffff;
    color: #0d9488;
    border-left: 4px solid #0d9488;
}
.itse-sidebar-footer {
    padding: 16px;
    border-top: 1px solid #e2e8f0;
    background: #ffffff;
}
.itse-submit-btn {
    width: 100% !important;
    padding: 8px 0 !important;
    text-align: center !important;
    font-weight: 600 !important;
    background: #0d9488 !important;
    border-color: #0d9488 !important;
    box-shadow: 0 4px 10px rgba(13, 148, 136, 0.15) !important;
}
.itse-submit-btn:hover {
    background: #0f766e !important;
    border-color: #0f766e !important;
}
.itse-content {
    flex-grow: 1;
    padding: 40px;
    background: #ffffff;
}
.itse-tab-content {
    display: none;
}
.itse-tab-content.active {
    display: block;
}
.itse-tab-content h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 25px 0;
    border-bottom: 2px solid #f1f5f9;
    padding-bottom: 12px;
}
.itse-form-group {
    margin-bottom: 22px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.itse-form-group label {
    font-weight: 600;
    font-size: 0.95rem;
    color: #334155;
}
.itse-form-group input[type="text"],
.itse-form-group input[type="email"],
.itse-form-group input[type="url"],
.itse-form-group textarea {
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.95rem;
    color: #0f172a;
    background: #f8fafc;
}
.itse-form-group input:focus,
.itse-form-group textarea:focus {
    border-color: #0d9488;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    outline: none;
}
</style>

<script>
jQuery(document).ready(function($) {
    $('#itse-hf-tabs-list li').on('click', function() {
        var tabId = $(this).data('tab');
        $('#itse-hf-tabs-list li').removeClass('active');
        $('.itse-tab-content').removeClass('active');
        $(this).addClass('active');
        $('#tab-' + tabId).addClass('active');
    });
});
</script>
