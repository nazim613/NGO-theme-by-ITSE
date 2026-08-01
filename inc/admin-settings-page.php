<?php
/**
 * Custom ITSE Management Settings Page
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap itse-settings-wrap">
    <h1 class="itse-title"><i class="dashicons dashicons-admin-generic"></i> <?php esc_html_e( 'ITSE Management System', 'arpan-animal-ngo' ); ?></h1>
    <p class="itse-subtitle"><?php esc_html_e( 'Configure and manage every section of your homepage dynamically.', 'arpan-animal-ngo' ); ?></p>

    <?php settings_errors(); ?>

    <form method="post" action="options.php" class="itse-settings-form">
        <?php
        settings_fields( 'arpan_homepage_settings' );
        ?>

        <div class="itse-layout-container">
            <!-- Sidebar Navigation -->
            <div class="itse-sidebar">

                <div class="itse-sidebar-header">
                    <button type="button" id="itse-create-section-btn" class="itse-create-btn">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        <?php esc_html_e( 'Create Section', 'arpan-animal-ngo' ); ?>
                    </button>
                </div>

                <ul class="itse-tabs-nav" id="itse-sections-list">
                    <?php
                    $fixed_sections_def = array(
                        'hero'      => array( 'title' => __( 'Hero Section', 'arpan-animal-ngo' ), 'icon' => 'dashicons-format-image' ),
                        'focus'     => array( 'title' => __( 'Strategic Focus', 'arpan-animal-ngo' ), 'icon' => 'dashicons-grid-view' ),
                        'video'     => array( 'title' => __( 'Video Section', 'arpan-animal-ngo' ), 'icon' => 'dashicons-format-video' ),
                        'stats'     => array( 'title' => __( 'Impact Stats', 'arpan-animal-ngo' ), 'icon' => 'dashicons-chart-bar' ),
                        'help'      => array( 'title' => __( 'How to Help', 'arpan-animal-ngo' ), 'icon' => 'dashicons-heart' ),
                        'instagram' => array( 'title' => __( 'Instagram Feed', 'arpan-animal-ngo' ), 'icon' => 'dashicons-images-alt' ),
                        'cta'       => array( 'title' => __( 'CTA Strip', 'arpan-animal-ngo' ), 'icon' => 'dashicons-megaphone' ),
                    );

                    $custom_sections_raw = get_option( 'arpan_custom_sections', array() );
                    $custom_sections_by_id = array();
                    foreach ( $custom_sections_raw as $cs ) {
                        $custom_sections_by_id[ $cs['id'] ] = $cs;
                    }

                    $section_order = get_option( 'arpan_homepage_section_order', array() );
                    if ( empty( $section_order ) || ! is_array( $section_order ) ) {
                        $section_order = array_merge( array_keys( $fixed_sections_def ), array_map( fn( $cs ) => 'custom_' . $cs['id'], $custom_sections_raw ) );
                    }

                    foreach ( array_keys( $fixed_sections_def ) as $fk ) {
                        if ( ! in_array( $fk, $section_order, true ) ) {
                            $section_order[] = $fk;
                        }
                    }
                    foreach ( $custom_sections_raw as $cs ) {
                        if ( ! in_array( 'custom_' . $cs['id'], $section_order, true ) ) {
                            $section_order[] = 'custom_' . $cs['id'];
                        }
                    }

                    $is_first = true;
                    foreach ( $section_order as $sec_id ) :
                        $active_cls = $is_first ? ' active' : '';
                        $is_first   = false;

                        if ( isset( $fixed_sections_def[ $sec_id ] ) ) :
                            $sec = $fixed_sections_def[ $sec_id ];
                    ?>
                            <li class="itse-fixed-section<?php echo $active_cls; ?>" data-tab="<?php echo esc_attr( $sec_id ); ?>">
                                <span class="itse-drag-handle" title="Drag to reorder">&#8942;&#8942;</span>
                                <span class="itse-section-label"><i class="dashicons <?php echo esc_attr( $sec['icon'] ); ?>"></i> <?php echo esc_html( $sec['title'] ); ?></span>
                            </li>
                    <?php
                        elseif ( strpos( $sec_id, 'custom_' ) === 0 ) :
                            $cid = substr( $sec_id, 7 );
                            if ( isset( $custom_sections_by_id[ $cid ] ) ) :
                                $cs = $custom_sections_by_id[ $cid ];
                    ?>
                            <li class="itse-custom-section<?php echo $active_cls; ?>" data-tab="custom" data-section-id="<?php echo esc_attr( $cs['id'] ); ?>">
                                <span class="itse-drag-handle" title="Drag to reorder">&#8942;&#8942;</span>
                                <span class="itse-section-label"><i class="dashicons dashicons-admin-page"></i> <?php echo esc_html( $cs['name'] ); ?></span>
                                <button type="button" class="itse-delete-section" data-section-id="<?php echo esc_attr( $cs['id'] ); ?>" title="Delete section">&#215;</button>
                            </li>
                    <?php
                            endif;
                        endif;
                    endforeach;
                    ?>
                </ul>

                <div class="itse-sidebar-footer">
                    <?php submit_button( __( 'Save All Changes', 'arpan-animal-ngo' ), 'primary itse-submit-btn' ); ?>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="itse-content">
                
                <!-- 1. Hero Tab -->
                <div class="itse-tab-content active" id="tab-hero">
                    <h2><?php esc_html_e( 'Hero Section Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_hero_badge"><?php esc_html_e( 'Badge Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_hero_badge" name="arpan_hero_badge" value="<?php echo esc_attr( get_option( 'arpan_hero_badge', 'Caring For Stray Animals' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_hero_title_top"><?php esc_html_e( 'Title Top Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_hero_title_top" name="arpan_hero_title_top" value="<?php echo esc_attr( get_option( 'arpan_hero_title_top', 'THE ARPAN' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_hero_title_highlight"><?php esc_html_e( 'Title Highlighted Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_hero_title_highlight" name="arpan_hero_title_highlight" value="<?php echo esc_attr( get_option( 'arpan_hero_title_highlight', 'FOUNDATION' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_hero_desc"><?php esc_html_e( 'Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea id="arpan_hero_desc" name="arpan_hero_desc" rows="4" class="large-text"><?php echo esc_textarea( get_option( 'arpan_hero_desc', 'Arpan Animal NGO is dedicated to rescuing, treating, and rehabilitating community animals across India. We sterilise, protect, and give strays a second chance at life.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_hero_btn_text"><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_hero_btn_text" name="arpan_hero_btn_text" value="<?php echo esc_attr( get_option( 'arpan_hero_btn_text', 'About Us' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_hero_btn_link"><?php esc_html_e( 'Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_hero_btn_link" name="arpan_hero_btn_link" value="<?php echo esc_attr( get_option( 'arpan_hero_btn_link', '#about' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_hero_img"><?php esc_html_e( 'Hero Animal Image', 'arpan-animal-ngo' ); ?></label>
                        <div class="itse-media-uploader">
                            <input type="text" id="arpan_hero_img" name="arpan_hero_img" value="<?php echo esc_url( get_option( 'arpan_hero_img', get_template_directory_uri() . '/assets/images/hero-animal.png' ) ); ?>" class="regular-text itse-img-url-field">
                            <button type="button" class="button itse-upload-btn"><?php esc_html_e( 'Select Image', 'arpan-animal-ngo' ); ?></button>
                        </div>
                    </div>
                </div>

                <!-- 2. Focus Section Tab -->
                <div class="itse-tab-content" id="tab-focus">
                    <h2><?php esc_html_e( 'Strategic Focus Section Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_focus_title_normal"><?php esc_html_e( 'Section Title Prefix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_focus_title_normal" name="arpan_focus_title_normal" value="<?php echo esc_attr( get_option( 'arpan_focus_title_normal', 'Our' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_focus_title_highlight"><?php esc_html_e( 'Section Title Highlighted', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_focus_title_highlight" name="arpan_focus_title_highlight" value="<?php echo esc_attr( get_option( 'arpan_focus_title_highlight', 'Strategic' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_focus_title_suffix"><?php esc_html_e( 'Section Title Suffix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_focus_title_suffix" name="arpan_focus_title_suffix" value="<?php echo esc_attr( get_option( 'arpan_focus_title_suffix', 'Focus Areas' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_focus_desc"><?php esc_html_e( 'Section Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea id="arpan_focus_desc" name="arpan_focus_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_focus_desc', 'Every life matters. With your help, we rescue, protect, and give animals the love they deserve.' ) ); ?></textarea>
                    </div>

                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Card 1: Population Control', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label for="arpan_card1_title"><?php esc_html_e( 'Card Title', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_card1_title" name="arpan_card1_title" value="<?php echo esc_attr( get_option( 'arpan_card1_title', 'Population Control' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card1_desc"><?php esc_html_e( 'Card Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea id="arpan_card1_desc" name="arpan_card1_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_card1_desc', 'Humane sterilisation and vaccination of community dogs and cats to control the stray population and reduce conflicts.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card1_img"><?php esc_html_e( 'Card Image', 'arpan-animal-ngo' ); ?></label>
                        <div class="itse-media-uploader">
                            <input type="text" id="arpan_card1_img" name="arpan_card1_img" value="<?php echo esc_url( get_option( 'arpan_card1_img', get_template_directory_uri() . '/assets/images/focus-sterilisation.png' ) ); ?>" class="regular-text itse-img-url-field">
                            <button type="button" class="button itse-upload-btn"><?php esc_html_e( 'Select Image', 'arpan-animal-ngo' ); ?></button>
                        </div>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card1_link"><?php esc_html_e( 'Learn More URL', 'arpan-animal-ngo' ); ?></label>
                        <input type="url" id="arpan_card1_link" name="arpan_card1_link" value="<?php echo esc_url( get_option( 'arpan_card1_link', home_url( '/sterilisation/' ) ) ); ?>" class="large-text" placeholder="https://yoursite.com/page/">
                        <p class="description"><?php esc_html_e( 'URL for the Learn More button on Card 1.', 'arpan-animal-ngo' ); ?></p>
                    </div>

                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Card 2: Healthcare & Rehab', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label for="arpan_card2_title"><?php esc_html_e( 'Card Title', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_card2_title" name="arpan_card2_title" value="<?php echo esc_attr( get_option( 'arpan_card2_title', 'Healthcare & Rehab' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card2_desc"><?php esc_html_e( 'Card Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea id="arpan_card2_desc" name="arpan_card2_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_card2_desc', 'Inpatient treatment, post-operative care, and shelter support for severely injured, sick, or abused animals.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card2_img"><?php esc_html_e( 'Card Image', 'arpan-animal-ngo' ); ?></label>
                        <div class="itse-media-uploader">
                            <input type="text" id="arpan_card2_img" name="arpan_card2_img" value="<?php echo esc_url( get_option( 'arpan_card2_img', get_template_directory_uri() . '/assets/images/focus-healthcare.png' ) ); ?>" class="regular-text itse-img-url-field">
                            <button type="button" class="button itse-upload-btn"><?php esc_html_e( 'Select Image', 'arpan-animal-ngo' ); ?></button>
                        </div>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card2_link"><?php esc_html_e( 'Learn More URL', 'arpan-animal-ngo' ); ?></label>
                        <input type="url" id="arpan_card2_link" name="arpan_card2_link" value="<?php echo esc_url( get_option( 'arpan_card2_link', home_url( '/rehabilitation/' ) ) ); ?>" class="large-text" placeholder="https://yoursite.com/page/">
                        <p class="description"><?php esc_html_e( 'URL for the Learn More button on Card 2.', 'arpan-animal-ngo' ); ?></p>
                    </div>

                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Card 3: Community Outreach', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label for="arpan_card3_title"><?php esc_html_e( 'Card Title', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_card3_title" name="arpan_card3_title" value="<?php echo esc_attr( get_option( 'arpan_card3_title', 'Community Outreach' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card3_desc"><?php esc_html_e( 'Card Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea id="arpan_card3_desc" name="arpan_card3_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_card3_desc', 'Creating awareness drives, school workshops, and counseling to promote a harmonious human-animal relationship.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card3_img"><?php esc_html_e( 'Card Image', 'arpan-animal-ngo' ); ?></label>
                        <div class="itse-media-uploader">
                            <input type="text" id="arpan_card3_img" name="arpan_card3_img" value="<?php echo esc_url( get_option( 'arpan_card3_img', get_template_directory_uri() . '/assets/images/focus-outreach.png' ) ); ?>" class="regular-text itse-img-url-field">
                            <button type="button" class="button itse-upload-btn"><?php esc_html_e( 'Select Image', 'arpan-animal-ngo' ); ?></button>
                        </div>
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_card3_link"><?php esc_html_e( 'Learn More URL', 'arpan-animal-ngo' ); ?></label>
                        <input type="url" id="arpan_card3_link" name="arpan_card3_link" value="<?php echo esc_url( get_option( 'arpan_card3_link', home_url( '/volunteer/' ) ) ); ?>" class="large-text" placeholder="https://yoursite.com/page/">
                        <p class="description"><?php esc_html_e( 'URL for the Learn More button on Card 3.', 'arpan-animal-ngo' ); ?></p>
                    </div>
                </div>

                <!-- 3. Video Tab -->
                <div class="itse-tab-content" id="tab-video">
                    <h2><?php esc_html_e( 'Documentary Video Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_video_title_normal1"><?php esc_html_e( 'Title Prefix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_video_title_normal1" name="arpan_video_title_normal1" value="<?php echo esc_attr( get_option( 'arpan_video_title_normal1', 'Why are there' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_video_title_highlight"><?php esc_html_e( 'Title Highlighted', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_video_title_highlight" name="arpan_video_title_highlight" value="<?php echo esc_attr( get_option( 'arpan_video_title_highlight', 'stray animals' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_video_title_normal2"><?php esc_html_e( 'Title Suffix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_video_title_normal2" name="arpan_video_title_normal2" value="<?php echo esc_attr( get_option( 'arpan_video_title_normal2', 'everywhere in India?' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_video_embed_url"><?php esc_html_e( 'YouTube Video ID or Embed Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_video_embed_url" name="arpan_video_embed_url" value="<?php echo esc_attr( get_option( 'arpan_video_embed_url', 'dVb4TiSTH4U' ) ); ?>" class="large-text">
                        <p class="description"><?php esc_html_e( 'Enter the YouTube Video ID (e.g. dVb4TiSTH4U) or the complete embed URL.', 'arpan-animal-ngo' ); ?></p>
                    </div>
                </div>

                <!-- 4. Stats Tab -->
                <div class="itse-tab-content" id="tab-stats">
                    <h2><?php esc_html_e( 'Impact Stats Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_stats_title"><?php esc_html_e( 'Title Prefix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_stats_title" name="arpan_stats_title" value="<?php echo esc_attr( get_option( 'arpan_stats_title', 'Our' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_stats_title_highlight"><?php esc_html_e( 'Title Highlighted', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_stats_title_highlight" name="arpan_stats_title_highlight" value="<?php echo esc_attr( get_option( 'arpan_stats_title_highlight', 'Work' ) ); ?>" class="regular-text">
                    </div>

                    <hr class="itse-divider">
                    <div class="itse-grid-fields">
                        <div>
                            <h4><?php esc_html_e( 'Stat 1: Animals Sterilised', 'arpan-animal-ngo' ); ?></h4>
                            <input type="number" name="arpan_stat1_num" value="<?php echo esc_attr( get_option( 'arpan_stat1_num', '14000' ) ); ?>" class="small-text">
                            <input type="text" name="arpan_stat1_label" value="<?php echo esc_attr( get_option( 'arpan_stat1_label', 'Animals Sterilised' ) ); ?>" class="regular-text">
                        </div>
                        <div>
                            <h4><?php esc_html_e( 'Stat 2: Animals Rehabilitated', 'arpan-animal-ngo' ); ?></h4>
                            <input type="number" name="arpan_stat2_num" value="<?php echo esc_attr( get_option( 'arpan_stat2_num', '2400' ) ); ?>" class="small-text">
                            <input type="text" name="arpan_stat2_label" value="<?php echo esc_attr( get_option( 'arpan_stat2_label', 'Animals Rehabilitated' ) ); ?>" class="regular-text">
                        </div>
                        <div>
                            <h4><?php esc_html_e( 'Stat 3: Emergency Surgeries', 'arpan-animal-ngo' ); ?></h4>
                            <input type="number" name="arpan_stat3_num" value="<?php echo esc_attr( get_option( 'arpan_stat3_num', '500' ) ); ?>" class="small-text">
                            <input type="text" name="arpan_stat3_label" value="<?php echo esc_attr( get_option( 'arpan_stat3_label', 'Emergency Surgeries' ) ); ?>" class="regular-text">
                        </div>
                        <div>
                            <h4><?php esc_html_e( 'Stat 4: Cases Treated', 'arpan-animal-ngo' ); ?></h4>
                            <input type="number" name="arpan_stat4_num" value="<?php echo esc_attr( get_option( 'arpan_stat4_num', '42000' ) ); ?>" class="small-text">
                            <input type="text" name="arpan_stat4_label" value="<?php echo esc_attr( get_option( 'arpan_stat4_label', 'Cases Treated in Clinic' ) ); ?>" class="regular-text">
                        </div>
                    </div>
                </div>

                <!-- 5. Help Tab -->
                <div class="itse-tab-content" id="tab-help">
                    <h2><?php esc_html_e( 'How to Help Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_help_title"><?php esc_html_e( 'Title Prefix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_help_title" name="arpan_help_title" value="<?php echo esc_attr( get_option( 'arpan_help_title', 'How You Can' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_help_title_highlight"><?php esc_html_e( 'Title Highlighted', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_help_title_highlight" name="arpan_help_title_highlight" value="<?php echo esc_attr( get_option( 'arpan_help_title_highlight', 'Help' ) ); ?>" class="regular-text">
                    </div>

                    <!-- Help Card Options -->
                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Card 1: Donate Cash', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea name="arpan_help_card1_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_help_card1_desc', 'Your donation funds life-saving treatment, food, and sterilisation for stray cats and dogs who have no one else to turn to.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card1_btn" value="<?php echo esc_attr( get_option( 'arpan_help_card1_btn', 'Donate Now' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card1_link" value="<?php echo esc_attr( get_option( 'arpan_help_card1_link', '#donate' ) ); ?>" class="regular-text">
                    </div>

                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Card 2: Points for Good', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea name="arpan_help_card2_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_help_card2_desc', 'Turn your unused credit card or other loyalty program points into a donation for animals — every point counts.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card2_btn" value="<?php echo esc_attr( get_option( 'arpan_help_card2_btn', 'Points For Good' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card2_link" value="<?php echo esc_attr( get_option( 'arpan_help_card2_link', '#' ) ); ?>" class="regular-text">
                    </div>

                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Card 3: Wishlist Drop', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea name="arpan_help_card3_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_help_card3_desc', 'Send food packets, blankets, cleaning supplies, and medical items straight to our doorstep by donating from our wishlist.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card3_btn" value="<?php echo esc_attr( get_option( 'arpan_help_card3_btn', 'Amazon Wishlist' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card3_link" value="<?php echo esc_attr( get_option( 'arpan_help_card3_link', '#' ) ); ?>" class="regular-text">
                    </div>

                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Card 4: Volunteer Program', 'arpan-animal-ngo' ); ?></h3>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Description', 'arpan-animal-ngo' ); ?></label>
                        <textarea name="arpan_help_card4_desc" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'arpan_help_card4_desc', 'Volunteer with us to support our community animals through hands-on care, foster care, and awareness drives.' ) ); ?></textarea>
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card4_btn" value="<?php echo esc_attr( get_option( 'arpan_help_card4_btn', 'Volunteer' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label><?php esc_html_e( 'Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" name="arpan_help_card4_link" value="<?php echo esc_attr( get_option( 'arpan_help_card4_link', '#' ) ); ?>" class="regular-text">
                    </div>
                </div>

                <!-- 6. Instagram Tab -->
                <div class="itse-tab-content" id="tab-instagram">
                    <h2><?php esc_html_e( 'Instagram Grid Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_insta_title"><?php esc_html_e( 'Title Prefix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_insta_title" name="arpan_insta_title" value="<?php echo esc_attr( get_option( 'arpan_insta_title', 'Check Us Out On' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_insta_title_highlight"><?php esc_html_e( 'Title Highlighted', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_insta_title_highlight" name="arpan_insta_title_highlight" value="<?php echo esc_attr( get_option( 'arpan_insta_title_highlight', 'Instagram' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_insta_link"><?php esc_html_e( 'Instagram Account Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_insta_link" name="arpan_insta_link" value="<?php echo esc_url( get_option( 'arpan_insta_link', 'https://instagram.com' ) ); ?>" class="regular-text">
                    </div>

                    <!-- 8 image slots -->
                    <hr class="itse-divider">
                    <h3><?php esc_html_e( 'Grid Images', 'arpan-animal-ngo' ); ?></h3>
                    <p class="description"><?php esc_html_e( 'Upload or select 8 images to display in the simulated Instagram gallery.', 'arpan-animal-ngo' ); ?></p>
                    <div class="itse-grid-fields">
                        <?php for ( $i = 1; $i <= 8; $i++ ) : ?>
                            <div class="itse-form-group">
                                <label><?php printf( esc_html__( 'Post Image %d', 'arpan-animal-ngo' ), $i ); ?></label>
                                <div class="itse-media-uploader">
                                    <input type="text" name="arpan_insta_post_<?php echo $i; ?>" value="<?php echo esc_url( get_option( 'arpan_insta_post_' . $i ) ); ?>" class="regular-text itse-img-url-field">
                                    <button type="button" class="button itse-upload-btn"><?php esc_html_e( 'Upload', 'arpan-animal-ngo' ); ?></button>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- 7. CTA Strip Tab -->
                <div class="itse-tab-content" id="tab-cta">
                    <h2><?php esc_html_e( 'CTA Peeking Cat Strip Settings', 'arpan-animal-ngo' ); ?></h2>
                    <div class="itse-form-group">
                        <label for="arpan_cta_title_normal"><?php esc_html_e( 'CTA Text Prefix', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_cta_title_normal" name="arpan_cta_title_normal" value="<?php echo esc_attr( get_option( 'arpan_cta_title_normal', 'Save A Stray Animal In Need By' ) ); ?>" class="large-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_cta_title_highlight"><?php esc_html_e( 'CTA Text Highlighted', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_cta_title_highlight" name="arpan_cta_title_highlight" value="<?php echo esc_attr( get_option( 'arpan_cta_title_highlight', 'Sterilising' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_cta_btn_text"><?php esc_html_e( 'Button Text', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_cta_btn_text" name="arpan_cta_btn_text" value="<?php echo esc_attr( get_option( 'arpan_cta_btn_text', 'Donate Now' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_cta_btn_link"><?php esc_html_e( 'Button Link', 'arpan-animal-ngo' ); ?></label>
                        <input type="text" id="arpan_cta_btn_link" name="arpan_cta_btn_link" value="<?php echo esc_attr( get_option( 'arpan_cta_btn_link', '#donate' ) ); ?>" class="regular-text">
                    </div>
                    <div class="itse-form-group">
                        <label for="arpan_cta_cat_img"><?php esc_html_e( 'Peeking Cat Image', 'arpan-animal-ngo' ); ?></label>
                        <div class="itse-media-uploader">
                            <input type="text" id="arpan_cta_cat_img" name="arpan_cta_cat_img" value="<?php echo esc_url( get_option( 'arpan_cta_cat_img', get_template_directory_uri() . '/assets/images/peeking-cat.png' ) ); ?>" class="regular-text itse-img-url-field">
                            <button type="button" class="button itse-upload-btn"><?php esc_html_e( 'Select Image', 'arpan-animal-ngo' ); ?></button>
                        </div>
                    </div>
                </div><!-- #tab-cta -->

                <!-- Custom Section Code Editor -->
                <div class="itse-tab-content" id="tab-custom">
                    <div id="itse-custom-section-editor">
                        <div class="itse-custom-header">
                            <h2 id="itse-custom-section-title">Custom Section</h2>
                            <span class="itse-custom-section-badge">Custom</span>
                        </div>
                        <p class="itse-custom-hint">Paste your HTML, CSS, and JS code below. This will be injected into the homepage for this section.</p>

                        <div class="itse-code-editors">
                            <!-- HTML Editor -->
                            <div class="itse-code-block itse-html-block">
                                <div class="itse-code-block-header">
                                    <span class="itse-code-lang html-lang">HTML</span>
                                    <span class="itse-code-desc">Structure & Markup</span>
                                </div>
                                <textarea id="itse-custom-html" class="itse-code-textarea" rows="12" placeholder="<!-- Your HTML here -->&#10;<section class=&quot;my-section&quot;>&#10;  <h2>Section Title</h2>&#10;</section>"></textarea>
                            </div>

                            <!-- CSS Editor -->
                            <div class="itse-code-block itse-css-block">
                                <div class="itse-code-block-header">
                                    <span class="itse-code-lang css-lang">CSS</span>
                                    <span class="itse-code-desc">Styles & Layout</span>
                                </div>
                                <textarea id="itse-custom-css" class="itse-code-textarea" rows="12" placeholder="/* Your CSS here */&#10;.my-section {&#10;  padding: 80px 0;&#10;}"></textarea>
                            </div>

                            <!-- JS Editor -->
                            <div class="itse-code-block itse-js-block">
                                <div class="itse-code-block-header">
                                    <span class="itse-code-lang js-lang">JS</span>
                                    <span class="itse-code-desc">Interactions & Logic</span>
                                </div>
                                <textarea id="itse-custom-js" class="itse-code-textarea" rows="12" placeholder="// Your JS here&#10;document.addEventListener('DOMContentLoaded', function() {&#10;  // code&#10;});"></textarea>
                            </div>
                        </div>

                        <div class="itse-code-actions">
                            <button type="button" id="itse-save-custom-code" class="button button-primary itse-save-code-btn">
                                <span class="dashicons dashicons-saved"></span> Save Section Code
                            </button>
                            <span id="itse-save-status" class="itse-save-status"></span>
                        </div>

                        <input type="hidden" id="itse-current-custom-id" value="">
                    </div>
                </div>

            </div><!-- .itse-content -->
        </div><!-- .itse-layout-container -->
    </form>
</div><!-- .wrap -->

<!-- ===================== Create Section Modal ===================== -->
<div id="itse-modal-overlay" class="itse-modal-overlay" style="display:none;">
    <div class="itse-modal">
        <div class="itse-modal-header">
            <h3><span class="dashicons dashicons-plus-alt2"></span> Create New Section</h3>
            <button type="button" id="itse-modal-close" class="itse-modal-close">&times;</button>
        </div>
        <div class="itse-modal-body">
            <label for="itse-new-section-name">Section Name</label>
            <input type="text" id="itse-new-section-name" placeholder="e.g. Gallery, Testimonials, Team..." class="regular-text" autocomplete="off">
            <p class="description">Give your custom section a name. You can add HTML, CSS, and JS after creating it.</p>
        </div>
        <div class="itse-modal-footer">
            <button type="button" id="itse-modal-cancel" class="button">Cancel</button>
            <button type="button" id="itse-modal-submit" class="button button-primary">
                <span class="dashicons dashicons-plus-alt2"></span> Create Section
            </button>
        </div>
    </div>
</div>

<style>
/* Dashboard Styles */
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
    min-height: 600px;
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
.itse-tabs-nav li i {
    color: #94a3b8;
}
.itse-tabs-nav li:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.itse-tabs-nav li.active {
    background: #ffffff;
    color: #0d9488;
    border-left: 4px solid #0d9488;
    box-shadow: -2px 0 0 rgba(13, 148, 136, 0.1) inset;
}
.itse-tabs-nav li.active i {
    color: #0d9488;
}
.itse-sidebar-footer {
    padding: 20px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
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
    font-size: 1.6rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 30px 0;
    border-bottom: 2px solid #f1f5f9;
    padding-bottom: 15px;
}
.itse-form-group {
    margin-bottom: 25px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.itse-form-group label {
    font-weight: 600;
    font-size: 0.95rem;
    color: #334155;
}
.itse-form-group input[type="text"],
.itse-form-group textarea {
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.95rem;
    color: #0f172a;
    background: #f8fafc;
    transition: all 0.2s ease;
}
.itse-form-group input[type="text"]:focus,
.itse-form-group textarea:focus {
    border-color: #0d9488;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    outline: none;
}
.itse-media-uploader {
    display: flex;
    gap: 10px;
}
.itse-media-uploader input {
    flex-grow: 1;
}
.itse-divider {
    border: 0;
    border-top: 1px solid #e2e8f0;
    margin: 40px 0 25px 0;
}
.itse-grid-fields {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}
.itse-grid-fields div {
    background: #f8fafc;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}
.itse-grid-fields h4 {
    margin: 0 0 15px 0;
    font-weight: 600;
    color: #1e293b;
}

/* ===== Create Section Button ===== */
.itse-create-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 10px 14px;
    margin: 0;
    background: linear-gradient(135deg, #0d9488, #0891b2);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(13,148,136,0.3);
}
.itse-create-btn:hover {
    background: linear-gradient(135deg, #0f766e, #0e7490);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(13,148,136,0.4);
}
.itse-create-btn .dashicons {
    font-size: 1.1rem;
    width: auto;
    height: auto;
}

/* ===== Sidebar Section Items with Reorder ===== */
.itse-tabs-nav li {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
}
.itse-section-label {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    font-size: 0.88rem;
    font-weight: 600;
}
/* ===== Drag Handle ===== */
.itse-drag-handle {
    color: #94a3b8;
    font-size: 14px;
    letter-spacing: -2px;
    cursor: grab;
    user-select: none;
    padding: 0 4px;
    transition: color 0.2s ease;
    flex-shrink: 0;
}
.itse-drag-handle:active {
    cursor: grabbing;
}
.itse-tabs-nav li:hover .itse-drag-handle {
    color: #0d9488;
}
.itse-tabs-nav li.active .itse-drag-handle {
    color: #0d9488;
}
/* Sortable placeholder style */
.itse-sort-placeholder {
    background: rgba(13,148,136,0.06);
    border: 2px dashed rgba(13,148,136,0.3);
    border-radius: 8px;
    height: 44px;
    list-style: none;
    margin: 2px 0;
}
/* Being dragged */
#itse-sections-list .ui-sortable-helper {
    background: #1e3a5f;
    box-shadow: 0 8px 24px rgba(0,0,0,0.25);
    opacity: 0.95;
    border-radius: 8px;
    border-left: 3px solid #0d9488;
}
.itse-delete-section {
    background: rgba(244,63,94,0.08);
    border: 1px solid rgba(244,63,94,0.2);
    color: #f43f5e;
    width: 22px;
    height: 22px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    line-height: 1;
    transition: all 0.2s ease;
}
.itse-delete-section:hover {
    background: #f43f5e;
    color: #fff;
}
.itse-custom-section {
    background: rgba(13,148,136,0.04) !important;
    border-left: 3px solid #0d9488;
}
.itse-custom-section.active {
    background: rgba(13,148,136,0.12) !important;
}

/* ===== Modal ===== */
.itse-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15,23,42,0.7);
    z-index: 100000;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
    animation: itse-fade-in 0.2s ease;
}
@keyframes itse-fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}
.itse-modal {
    background: #ffffff;
    border-radius: 16px;
    width: 460px;
    max-width: 95vw;
    box-shadow: 0 25px 60px rgba(0,0,0,0.3);
    animation: itse-slide-up 0.25s ease;
}
@keyframes itse-slide-up {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.itse-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 28px 20px;
    border-bottom: 1px solid #f1f5f9;
}
.itse-modal-header h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.itse-modal-close {
    background: none;
    border: none;
    font-size: 22px;
    color: #94a3b8;
    cursor: pointer;
    line-height: 1;
    padding: 0 4px;
    transition: color 0.2s;
}
.itse-modal-close:hover { color: #f43f5e; }
.itse-modal-body {
    padding: 24px 28px;
}
.itse-modal-body label {
    display: block;
    font-weight: 600;
    font-size: 0.95rem;
    color: #334155;
    margin-bottom: 8px;
}
.itse-modal-body input {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    color: #0f172a;
    transition: all 0.2s ease;
}
.itse-modal-body input:focus {
    outline: none;
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13,148,136,0.12);
}
.itse-modal-body .description {
    color: #64748b;
    font-size: 0.85rem;
    margin-top: 8px;
}
.itse-modal-footer {
    padding: 16px 28px 24px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

/* ===== Code Editors ===== */
.itse-custom-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
}
.itse-custom-header h2 {
    border: none;
    padding: 0;
    margin: 0;
}
.itse-custom-section-badge {
    background: linear-gradient(135deg, #0d9488, #0891b2);
    color: white;
    padding: 3px 10px;
    border-radius: 100px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
}
.itse-custom-hint {
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 24px;
}
.itse-code-editors {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}
.itse-code-block {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
}
.itse-code-block-header {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    background: #1e293b;
}
.itse-code-lang {
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 1px;
    padding: 2px 8px;
    border-radius: 4px;
}
.html-lang { background: #e34c26; color: white; }
.css-lang  { background: #264de4; color: white; }
.js-lang   { background: #f7df1e; color: #000; }
.itse-code-desc {
    color: #94a3b8;
    font-size: 0.78rem;
    font-weight: 500;
}
.itse-code-textarea {
    width: 100%;
    padding: 12px 14px;
    background: #0f172a;
    color: #e2e8f0;
    border: none;
    font-family: 'Courier New', Courier, monospace;
    font-size: 0.82rem;
    line-height: 1.6;
    resize: vertical;
    flex-grow: 1;
    outline: none;
    box-sizing: border-box;
}
.itse-code-textarea:focus {
    background: #1e293b;
}
.itse-code-textarea::placeholder {
    color: #475569;
}
.itse-code-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-top: 8px;
}
.itse-save-code-btn {
    display: flex !important;
    align-items: center;
    gap: 6px;
    padding: 10px 22px !important;
    font-size: 0.95rem !important;
    background: linear-gradient(135deg, #0d9488, #0891b2) !important;
    border-color: transparent !important;
    color: white !important;
    border-radius: 8px !important;
    box-shadow: 0 4px 12px rgba(13,148,136,0.25) !important;
    transition: all 0.25s ease !important;
}
.itse-save-code-btn:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 18px rgba(13,148,136,0.4) !important;
}
.itse-save-status {
    font-size: 0.88rem;
    font-weight: 600;
    color: #0d9488;
}
.itse-save-status.error { color: #f43f5e; }
</style>


<script>
var arpanAjax = {
    url: '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',
    nonce: '<?php echo wp_create_nonce( 'arpan_custom_section_nonce' ); ?>'
};

jQuery(document).ready(function($) {

    // ================================================================
    // 1. Tab Switcher — handles both fixed and custom sections
    // ================================================================
    $(document).on('click', '.itse-tabs-nav li', function(e) {
        // Don't trigger if clicking reorder/delete buttons
        if ($(e.target).closest('.itse-reorder-btns').length) return;

        var $li = $(this);
        var tabId = $li.data('tab');

        $('.itse-tabs-nav li').removeClass('active');
        $('.itse-tab-content').removeClass('active');
        $li.addClass('active');

        if (tabId === 'custom') {
            // Load the custom section code editor
            var sectionId   = $li.data('section-id');
            var sectionName = $li.find('.itse-section-label').text().trim();
            loadCustomSectionCode(sectionId, sectionName);
            $('#tab-custom').addClass('active');
        } else {
            $('#tab-' + tabId).addClass('active');
        }
    });

    // ================================================================
    // 2. Load custom section saved code via AJAX
    // ================================================================
    function loadCustomSectionCode(sectionId, sectionName) {
        $('#itse-current-custom-id').val(sectionId);
        $('#itse-custom-section-title').text(sectionName);
        $('#itse-custom-html, #itse-custom-css, #itse-custom-js').val('Loading...');
        $('#itse-save-status').text('');

        $.post(arpanAjax.url, {
            action: 'arpan_load_custom_section_code',
            nonce: arpanAjax.nonce,
            section_id: sectionId
        }, function(res) {
            if (res.success) {
                $('#itse-custom-html').val(res.data.html || '');
                $('#itse-custom-css').val(res.data.css || '');
                $('#itse-custom-js').val(res.data.js || '');
            } else {
                $('#itse-custom-html, #itse-custom-css, #itse-custom-js').val('');
            }
        }).fail(function() {
            // If AJAX fails, still clear placeholders
            $('#itse-custom-html, #itse-custom-css, #itse-custom-js').val('');
        });
    }

    // ================================================================
    // 3. Save custom section code
    // ================================================================
    $('#itse-save-custom-code').on('click', function() {
        var sectionId = $('#itse-current-custom-id').val();
        if (!sectionId) return;

        var $btn = $(this);
        var $status = $('#itse-save-status');
        $btn.prop('disabled', true).text('Saving...');
        $status.text('').removeClass('error');

        $.post(arpanAjax.url, {
            action: 'arpan_save_custom_section_code',
            nonce: arpanAjax.nonce,
            section_id: sectionId,
            html: $('#itse-custom-html').val(),
            css: $('#itse-custom-css').val(),
            js: $('#itse-custom-js').val()
        }, function(res) {
            $btn.prop('disabled', false).html('<span class="dashicons dashicons-saved"></span> Save Section Code');
            if (res.success) {
                $status.text('✓ Saved successfully!');
                setTimeout(function() { $status.text(''); }, 3000);
            } else {
                $status.addClass('error').text('✗ Save failed. Try again.');
            }
        }).fail(function() {
            $btn.prop('disabled', false).html('<span class="dashicons dashicons-saved"></span> Save Section Code');
            $status.addClass('error').text('✗ Network error.');
        });
    });

    // ================================================================
    // 4. Modal — Open / Close
    // ================================================================
    function openModal() {
        $('#itse-new-section-name').val('');
        $('#itse-modal-overlay').fadeIn(150);
        setTimeout(function() { $('#itse-new-section-name').focus(); }, 200);
    }
    function closeModal() {
        $('#itse-modal-overlay').fadeOut(150);
    }

    $('#itse-create-section-btn').on('click', openModal);
    $('#itse-modal-close, #itse-modal-cancel').on('click', closeModal);
    $('#itse-modal-overlay').on('click', function(e) {
        if ($(e.target).is('#itse-modal-overlay')) closeModal();
    });
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
        if (e.key === 'Enter' && $('#itse-modal-overlay').is(':visible')) {
            $('#itse-modal-submit').trigger('click');
        }
    });

    // ================================================================
    // 5. Modal Submit — Create new custom section via AJAX
    // ================================================================
    $('#itse-modal-submit').on('click', function() {
        var name = $.trim($('#itse-new-section-name').val());
        if (!name) {
            $('#itse-new-section-name').focus().css('border-color', '#f43f5e');
            return;
        }
        $('#itse-new-section-name').css('border-color', '');

        var $btn = $(this).prop('disabled', true).text('Creating...');

        $.post(arpanAjax.url, {
            action: 'arpan_create_custom_section',
            nonce: arpanAjax.nonce,
            section_name: name
        }, function(res) {
            $btn.prop('disabled', false).html('<span class="dashicons dashicons-plus-alt2"></span> Create Section');
            if (res.success) {
                closeModal();
                // Add new section to sidebar list
                var d = res.data;
                var $li = $('<li class="itse-custom-section" data-tab="custom"></li>')
                    .attr('data-section-id', d.id)
                    .html(
                        '<span class="itse-drag-handle" title="Drag to reorder">&#8942;&#8942;</span>' +
                        '<span class="itse-section-label"><i class="dashicons dashicons-admin-page"></i> ' + $('<span>').text(d.name).html() + '</span>' +
                        '<button type="button" class="itse-delete-section" data-section-id="' + d.id + '" title="Delete">&#215;</button>'
                    );
                $('#itse-sections-list').append($li);
                // Auto-click to open the new section
                $li.trigger('click');
            } else {
                alert('Error creating section. Please try again.');
            }
        });
    });

    // ================================================================
    // 6. Delete custom section
    // ================================================================
    $(document).on('click', '.itse-delete-section', function(e) {
        e.stopPropagation();
        var sectionId = $(this).data('section-id');
        var $li = $(this).closest('li');
        var name = $li.find('.itse-section-label').text().trim();

        if (!confirm('Delete "' + name + '"? This will permanently remove the section and all its code.')) return;

        $.post(arpanAjax.url, {
            action: 'arpan_delete_custom_section',
            nonce: arpanAjax.nonce,
            section_id: sectionId
        }, function(res) {
            if (res.success) {
                $li.remove();
                // If the deleted section was active, switch to hero
                if ($('.itse-tab-content.active').is('#tab-custom')) {
                    $('.itse-tabs-nav li[data-tab="hero"]').trigger('click');
                }
            }
        });
    });

    // ================================================================
    // 7. Drag-and-Drop Reorder via jQuery UI Sortable
    // ================================================================
    if ($.fn.sortable) {
        $('#itse-sections-list').sortable({
            handle: '.itse-drag-handle',
            axis: 'y',
            tolerance: 'pointer',
            placeholder: 'itse-sort-placeholder',
            forcePlaceholderSize: true,
            animate: true,
            cursor: 'grabbing',
            opacity: 0.95,
            revert: 150,
            stop: function() {
                saveOrder();
            }
        });
    }

    function saveOrder() {
        var order = [];
        $('#itse-sections-list li').each(function() {
            var tab = $(this).data('tab');
            if (tab === 'custom') {
                order.push('custom_' + $(this).data('section-id'));
            } else if (tab) {
                order.push(tab);
            }
        });
        if (!order.length) return;

        var customOrder = [];
        $('#itse-sections-list li.itse-custom-section').each(function() {
            customOrder.push($(this).data('section-id'));
        });

        $.post(arpanAjax.url, {
            action: 'arpan_reorder_sections',
            nonce: arpanAjax.nonce,
            order: order
        });

        if (customOrder.length) {
            $.post(arpanAjax.url, {
                action: 'arpan_reorder_custom_sections',
                nonce: arpanAjax.nonce,
                order: customOrder
            });
        }
    }

    // ================================================================
    // 8. WP Media Library Uploader
    // ================================================================
    $(document).on('click', '.itse-upload-btn', function(e) {
        e.preventDefault();
        var button = $(this);
        var inputField = button.prev('.itse-img-url-field');
        var frame = wp.media({
            title: 'Select or Upload Image',
            button: { text: 'Use this image' },
            multiple: false
        });
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            inputField.val(attachment.url);
        });
        frame.open();
    });

});
</script>

