<?php
/**
 * The front page template file
 *
 * @package Arpan_Animal_NGO
 */

// If the front page is explicitly set to the Elementor Full Width page template, render its page contents
$page_template = get_page_template_slug( get_the_ID() );
if ( 'template-elementor-fullwidth.php' === $page_template ) {
    get_header();
    while ( have_posts() ) : the_post();
        the_content();
    endwhile;
    get_footer();
    return;
}

get_header();
?>

<div id="primary" class="content-area homepage-container">
    <main id="main" class="site-main">

        <?php
        $section_order = get_option( 'arpan_homepage_section_order', array() );
        if ( empty( $section_order ) || ! is_array( $section_order ) ) {
            $section_order = array( 'hero', 'focus', 'video', 'stats', 'help', 'instagram', 'cta' );
        }

        $custom_sections_raw   = get_option( 'arpan_custom_sections', array() );
        $custom_sections_by_id = array();
        if ( ! empty( $custom_sections_raw ) && is_array( $custom_sections_raw ) ) {
            foreach ( $custom_sections_raw as $cs ) {
                $custom_sections_by_id[ $cs['id'] ] = $cs;
                if ( ! in_array( 'custom_' . $cs['id'], $section_order, true ) ) {
                    $section_order[] = 'custom_' . $cs['id'];
                }
            }
        }

        $default_fixed = array( 'hero', 'focus', 'video', 'stats', 'help', 'instagram', 'cta' );
        foreach ( $default_fixed as $df ) {
            if ( ! in_array( $df, $section_order, true ) ) {
                $section_order[] = $df;
            }
        }

        foreach ( $section_order as $sec_key ) :
            if ( 'hero' === $sec_key ) :
        ?>
                <!-- 1. Hero Section -->
                <section class="hero-section">
                    <!-- Background Blobs -->
                    <div class="blob-shape blob-red"></div>
                    <div class="blob-shape blob-teal"></div>
                    <div class="blob-shape blob-yellow"></div>
                    
                    <!-- Hand-drawn Decorative Elements -->
                    <div class="decor-paw decor-red hero-paw-1"><i data-lucide="paw-print"></i></div>
                    <div class="decor-paw decor-teal hero-paw-2"><i data-lucide="paw-print"></i></div>
                    <div class="decor-svg hero-loop-1">
                        <svg viewBox="0 0 100 100" fill="none" stroke="#f59e0b" stroke-width="4" stroke-linecap="round"><path d="M10,80 C30,90 50,70 40,50 C30,30 60,20 80,40 C100,60 70,80 50,70" /></svg>
                    </div>
                    <div class="decor-svg hero-loop-2">
                        <svg viewBox="0 0 100 100" fill="none" stroke="#10b981" stroke-width="4" stroke-linecap="round"><path d="M20,20 Q40,80 60,30 T90,70" /></svg>
                    </div>

                    <div class="hero-container">
                        <div class="hero-content">
                            <div class="hero-badge fade-in-up">
                                <span class="badge-dot"></span> <?php echo esc_html( get_option( 'arpan_hero_badge', 'Caring For Stray Animals' ) ); ?>
                            </div>
                            <h1 class="hero-title fade-in-up">
                                <span class="hero-title-top"><?php echo esc_html( get_option( 'arpan_hero_title_top', 'THE ARPAN' ) ); ?></span>
                                <span class="hero-title-highlight"><?php echo esc_html( get_option( 'arpan_hero_title_highlight', 'FOUNDATION' ) ); ?></span>
                            </h1>
                            <p class="hero-desc fade-in-up">
                                <?php echo esc_html( get_option( 'arpan_hero_desc', 'Arpan Animal NGO is dedicated to rescuing, treating, and rehabilitating community animals across India. We sterilise, protect, and give strays a second chance at life.' ) ); ?>
                            </p>
                            <div class="hero-actions fade-in-up">
                                <a href="<?php echo esc_url( get_option( 'arpan_hero_btn_link', '#about' ) ); ?>" class="btn-premium-gradient btn-large">
                                    <span class="btn-glow-container"></span>
                                    <span class="btn-text">
                                        <i data-lucide="heart" class="btn-icon"></i>
                                        <?php echo esc_html( get_option( 'arpan_hero_btn_text', 'About Us' ) ); ?>
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="hero-visual fade-in-right">
                            <div class="hero-image-wrapper">
                                <div class="hero-img-border-blob"></div>
                                <img src="<?php echo esc_url( get_option( 'arpan_hero_img', get_template_directory_uri() . '/assets/images/hero-animal.png' ) ); ?>" alt="<?php esc_attr_e( 'Rescued dog and kitten - Arpan NGO', 'arpan-animal-ngo' ); ?>" class="hero-main-img">
                            </div>
                        </div>
                    </div>
                    <div class="hero-wave">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                            <path fill="#F8FAFC" fill-opacity="1" d="M0,160L48,176C96,192,192,224,288,218.7C384,213,480,171,576,170.7C672,171,768,213,864,224C960,235,1056,213,1152,192C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                        </svg>
                    </div>
                </section>

            <?php elseif ( 'focus' === $sec_key ) : ?>
                <!-- 2. Strategic Focus Areas -->
                <section id="about" class="focus-section">
                    <!-- Decorative Doodles -->
                    <div class="decor-paw decor-red focus-paw-1"><i data-lucide="paw-print"></i></div>
                    <div class="decor-paw decor-teal focus-paw-2"><i data-lucide="paw-print"></i></div>
                    <div class="decor-svg focus-heart-1">
                        <svg viewBox="0 0 100 100" fill="none" stroke="#f43f5e" stroke-width="3" stroke-linecap="round"><path d="M50,30 C50,30 45,15 30,15 C15,15 10,25 20,40 C30,55 50,80 50,80 C50,80 70,55 80,40 C90,25 85,15 70,15 C55,15 50,30 50,30 Z" /></svg>
                    </div>
                    <div class="decor-svg focus-heart-2">
                        <svg viewBox="0 0 100 100" fill="none" stroke="#eab308" stroke-width="3" stroke-linecap="round"><path d="M50,30 C50,30 45,15 30,15 C15,15 10,25 20,40 C30,55 50,80 50,80 C50,80 70,55 80,40 C90,25 85,15 70,15 C55,15 50,30 50,30 Z" /></svg>
                    </div>
                    <div class="decor-svg focus-loop">
                        <svg viewBox="0 0 100 100" fill="none" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"><path d="M10,20 Q50,90 90,20" /></svg>
                    </div>
                    <div class="decor-svg focus-loop-2">
                        <svg viewBox="0 0 100 100" fill="none" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"><path d="M10,80 C30,90 50,70 40,50 C30,30 60,20 80,40 C100,60 70,80 50,70" /></svg>
                    </div>

                    <div class="section-container">
                        <div class="section-header text-center">
                            <h2 class="section-title">
                                <?php echo esc_html( get_option( 'arpan_focus_title_normal', 'Our' ) ); ?> 
                                <span class="title-highlight"><?php echo esc_html( get_option( 'arpan_focus_title_highlight', 'Strategic' ) ); ?></span> 
                                <?php echo esc_html( get_option( 'arpan_focus_title_suffix', 'Focus Areas' ) ); ?>
                            </h2>
                            <p class="section-desc"><?php echo esc_html( get_option( 'arpan_focus_desc', 'Every life matters. With your help, we rescue, protect, and give animals the love they deserve.' ) ); ?></p>
                        </div>

                        <div class="focus-grid">
                            <!-- Area 1 -->
                            <div class="focus-card scroll-reveal">
                                <div class="focus-card-img-container">
                                    <img src="<?php echo esc_url( get_option( 'arpan_card1_img', get_template_directory_uri() . '/assets/images/focus-sterilisation.png' ) ); ?>" alt="<?php echo esc_attr( get_option( 'arpan_card1_title', 'Population Control' ) ); ?>">
                                </div>
                                <div class="focus-card-content" data-category="Animal Welfare">
                                    <h3><?php echo esc_html( get_option( 'arpan_card1_title', 'Population Control' ) ); ?></h3>
                                    <p><?php echo esc_html( get_option( 'arpan_card1_desc', 'Humane sterilisation and vaccination of community dogs and cats to control the stray population and reduce conflicts.' ) ); ?></p>
                                    <a href="<?php echo esc_url( get_option( 'arpan_card1_link', home_url( '/sterilisation/' ) ) ); ?>" class="card-link">
                                        <span><?php esc_html_e( 'Learn More', 'arpan-animal-ngo' ); ?></span> <i data-lucide="arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <!-- Area 2 -->
                            <div class="focus-card scroll-reveal">
                                <div class="focus-card-img-container">
                                    <img src="<?php echo esc_url( get_option( 'arpan_card2_img', get_template_directory_uri() . '/assets/images/focus-healthcare.png' ) ); ?>" alt="<?php echo esc_attr( get_option( 'arpan_card2_title', 'Healthcare & Rehab' ) ); ?>">
                                </div>
                                <div class="focus-card-content" data-category="Healthcare">
                                    <h3><?php echo esc_html( get_option( 'arpan_card2_title', 'Healthcare & Rehab' ) ); ?></h3>
                                    <p><?php echo esc_html( get_option( 'arpan_card2_desc', 'Inpatient treatment, post-operative care, and shelter support for severely injured, sick, or abused animals.' ) ); ?></p>
                                    <a href="<?php echo esc_url( get_option( 'arpan_card2_link', home_url( '/rehabilitation/' ) ) ); ?>" class="card-link">
                                        <span><?php esc_html_e( 'Learn More', 'arpan-animal-ngo' ); ?></span> <i data-lucide="arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <!-- Area 3 -->
                            <div class="focus-card scroll-reveal">
                                <div class="focus-card-img-container">
                                    <img src="<?php echo esc_url( get_option( 'arpan_card3_img', get_template_directory_uri() . '/assets/images/focus-outreach.png' ) ); ?>" alt="<?php echo esc_attr( get_option( 'arpan_card3_title', 'Community Outreach' ) ); ?>">
                                </div>
                                <div class="focus-card-content" data-category="Community">
                                    <h3><?php echo esc_html( get_option( 'arpan_card3_title', 'Community Outreach' ) ); ?></h3>
                                    <p><?php echo esc_html( get_option( 'arpan_card3_desc', 'Creating awareness drives, school workshops, and counseling to promote a harmonious human-animal relationship.' ) ); ?></p>
                                    <a href="<?php echo esc_url( get_option( 'arpan_card3_link', home_url( '/volunteer/' ) ) ); ?>" class="card-link">
                                        <span><?php esc_html_e( 'Learn More', 'arpan-animal-ngo' ); ?></span> <i data-lucide="arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            <?php elseif ( 'video' === $sec_key ) : ?>
                <!-- 3. YouTube Video / Documentary Section -->
                <section class="video-section">
                    <!-- Decorative paw print -->
                    <div class="decor-paw decor-yellow video-paw"><i data-lucide="paw-print"></i></div>

                    <div class="section-container">
                        <div class="video-card scroll-reveal">
                            <h2 class="video-title">
                                <?php echo esc_html( get_option( 'arpan_video_title_normal1', 'Why are there' ) ); ?> 
                                <span class="video-title-highlight"><?php echo esc_html( get_option( 'arpan_video_title_highlight', 'stray animals' ) ); ?></span> 
                                <?php echo esc_html( get_option( 'arpan_video_title_normal2', 'everywhere in India?' ) ); ?>
                            </h2>
                            <div class="video-iframe-wrapper">
                                <?php
                                $video_src = get_option( 'arpan_video_embed_url', 'dVb4TiSTH4U' );
                                $video_id = 'dVb4TiSTH4U';
                                if ( strpos( $video_src, 'youtube.com' ) !== false || strpos( $video_src, 'youtu.be' ) !== false ) {
                                    preg_match( '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $video_src, $matches );
                                    if ( isset( $matches[1] ) ) {
                                        $video_id = $matches[1];
                                    }
                                } else {
                                    $video_id = $video_src;
                                }
                                ?>
                                <iframe width="100%" height="100%" src="https://www.youtube.com/embed/<?php echo esc_attr( $video_id ); ?>" title="Arpan NGO Stray Animal Welfare Documentary" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </section>

            <?php elseif ( 'stats' === $sec_key ) : ?>
                <!-- 4. Our Impact (Teal Stats Block with Wave Dividers) -->
                <section class="stats-section">
                    <div class="wave-divider wave-top">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" preserveAspectRatio="none">
                            <path fill="#F8FAFC" d="M0,32L80,37.3C160,43,320,53,480,48C640,43,800,21,960,16C1120,11,1280,21,1360,26.7L1440,32L1440,0L1360,0C1280,0,1120,0,960,0C800,0,640,0,480,0C320,0,160,0,80,0L0,0Z"></path>
                        </svg>
                    </div>
                    
                    <div class="section-container">
                        <div class="section-header text-center">
                            <h2 class="section-title">
                                <?php echo esc_html( get_option( 'arpan_stats_title', 'Our' ) ); ?> 
                                <span class="title-highlight-yellow"><?php echo esc_html( get_option( 'arpan_stats_title_highlight', 'Work' ) ); ?></span>
                            </h2>
                        </div>

                        <div class="stats-grid">
                            <!-- Stat 1 -->
                            <div class="stat-item scroll-reveal-stagger">
                                <div class="stat-number-wrapper">
                                    <span class="counter-val" data-to="<?php echo esc_attr( get_option( 'arpan_stat1_num', '14000' ) ); ?>">0</span>
                                    <span class="counter-plus">+</span>
                                </div>
                                <p class="stat-label"><?php echo esc_html( get_option( 'arpan_stat1_label', 'Animals Sterilised' ) ); ?></p>
                            </div>
                            <!-- Stat 2 -->
                            <div class="stat-item scroll-reveal-stagger">
                                <div class="stat-number-wrapper">
                                    <span class="counter-val" data-to="<?php echo esc_attr( get_option( 'arpan_stat2_num', '2400' ) ); ?>">0</span>
                                    <span class="counter-plus">+</span>
                                </div>
                                <p class="stat-label"><?php echo esc_html( get_option( 'arpan_stat2_label', 'Animals Rehabilitated' ) ); ?></p>
                            </div>
                            <!-- Stat 3 -->
                            <div class="stat-item scroll-reveal-stagger">
                                <div class="stat-number-wrapper">
                                    <span class="counter-val" data-to="<?php echo esc_attr( get_option( 'arpan_stat3_num', '500' ) ); ?>">0</span>
                                    <span class="counter-plus">+</span>
                                </div>
                                <p class="stat-label"><?php echo esc_html( get_option( 'arpan_stat3_label', 'Emergency Surgeries' ) ); ?></p>
                            </div>
                            <!-- Stat 4 -->
                            <div class="stat-item scroll-reveal-stagger">
                                <div class="stat-number-wrapper">
                                    <span class="counter-val" data-to="<?php echo esc_attr( get_option( 'arpan_stat4_num', '42000' ) ); ?>">0</span>
                                    <span class="counter-plus">+</span>
                                </div>
                                <p class="stat-label"><?php echo esc_html( get_option( 'arpan_stat4_label', 'Cases Treated in Clinic' ) ); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="wave-divider wave-bottom">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" preserveAspectRatio="none">
                            <path fill="#F8FAFC" d="M0,64L80,58.7C160,53,320,43,480,48C640,53,800,75,960,80C1120,85,1280,75,1360,69.3L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
                        </svg>
                    </div>
                </section>

            <?php elseif ( 'help' === $sec_key ) : ?>
                <!-- 5. How You Can Help -->
                <section class="help-section">
                    <!-- Decorative Loops & Paw -->
                    <div class="decor-paw decor-red help-paw-1"><i data-lucide="paw-print"></i></div>
                    <div class="decor-svg help-loop-1">
                        <svg viewBox="0 0 100 100" fill="none" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"><path d="M10,80 C30,90 50,70 40,50 C30,30 60,20 80,40 C100,60 70,80 50,70" /></svg>
                    </div>
                    
                    <div class="section-container">
                        <div class="section-header text-center">
                            <h2 class="section-title">
                                <?php echo esc_html( get_option( 'arpan_help_title', 'How You Can' ) ); ?> 
                                <span class="title-highlight"><?php echo esc_html( get_option( 'arpan_help_title_highlight', 'Help' ) ); ?></span>
                            </h2>
                        </div>

                        <div class="help-grid">
                            <!-- Option 1 -->
                            <div class="help-card scroll-reveal">
                                <div class="help-card-img-bg" style="background-image: url('<?php echo esc_url( get_option( 'arpan_hero_img', get_template_directory_uri() . '/assets/images/hero-animal.png' ) ); ?>');"></div>
                                <div class="help-card-overlay"></div>
                                <div class="help-content">
                                    <p class="help-desc-text"><?php echo esc_html( get_option( 'arpan_help_card1_desc', 'Your donation funds life-saving treatment, food, and sterilisation for stray cats and dogs who have no one else to turn to.' ) ); ?></p>
                                    <a href="<?php echo esc_url( get_option( 'arpan_help_card1_link', '#donate' ) ); ?>" class="btn-premium-gradient">
                                        <span class="btn-text"><?php echo esc_html( get_option( 'arpan_help_card1_btn', 'Donate Now' ) ); ?></span>
                                    </a>
                                </div>
                            </div>
                            <!-- Option 2 -->
                            <div class="help-card scroll-reveal" style="animation-delay: 0.15s;">
                                <div class="help-card-img-bg" style="background-image: url('<?php echo esc_url( get_option( 'arpan_card2_img', get_template_directory_uri() . '/assets/images/focus-healthcare.png' ) ); ?>');"></div>
                                <div class="help-card-overlay"></div>
                                <div class="help-content">
                                    <p class="help-desc-text"><?php echo esc_html( get_option( 'arpan_help_card2_desc', 'Turn your unused credit card or other loyalty program points into a donation for animals — every point counts.' ) ); ?></p>
                                    <a href="<?php echo esc_url( get_option( 'arpan_help_card2_link', '#' ) ); ?>" class="btn-premium-gradient">
                                        <span class="btn-text"><?php echo esc_html( get_option( 'arpan_help_card2_btn', 'Points For Good' ) ); ?></span>
                                    </a>
                                </div>
                            </div>
                            <!-- Option 3 -->
                            <div class="help-card scroll-reveal" style="animation-delay: 0.3s;">
                                <div class="help-card-img-bg" style="background-image: url('<?php echo esc_url( get_option( 'arpan_card1_img', get_template_directory_uri() . '/assets/images/focus-sterilisation.png' ) ); ?>');"></div>
                                <div class="help-card-overlay"></div>
                                <div class="help-content">
                                    <p class="help-desc-text"><?php echo esc_html( get_option( 'arpan_help_card3_desc', 'Send food packets, blankets, cleaning supplies, and medical items straight to our doorstep by donating from our wishlist.' ) ); ?></p>
                                    <a href="<?php echo esc_url( get_option( 'arpan_help_card3_link', '#' ) ); ?>" class="btn-premium-gradient">
                                        <span class="btn-text"><?php echo esc_html( get_option( 'arpan_help_card3_btn', 'Amazon Wishlist' ) ); ?></span>
                                    </a>
                                </div>
                            </div>
                            <!-- Option 4 -->
                            <div class="help-card scroll-reveal" style="animation-delay: 0.45s;">
                                <div class="help-card-img-bg" style="background-image: url('<?php echo esc_url( get_option( 'arpan_card3_img', get_template_directory_uri() . '/assets/images/focus-outreach.png' ) ); ?>');"></div>
                                <div class="help-card-overlay"></div>
                                <div class="help-content">
                                    <p class="help-desc-text"><?php echo esc_html( get_option( 'arpan_help_card4_desc', 'Volunteer with us to support our community animals through hands-on care, foster care, and awareness drives.' ) ); ?></p>
                                    <a href="<?php echo esc_url( get_option( 'arpan_help_card4_link', '#' ) ); ?>" class="btn-premium-gradient">
                                        <span class="btn-text"><?php echo esc_html( get_option( 'arpan_help_card4_btn', 'Volunteer' ) ); ?></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            <?php elseif ( 'instagram' === $sec_key ) : ?>
                <!-- 6. Instagram Feed -->
                <section class="instagram-section">
                    <!-- Decorative paw print -->
                    <div class="decor-paw decor-teal insta-paw-1"><i data-lucide="paw-print"></i></div>

                    <div class="section-container">
                        <div class="insta-header">
                            <h2 class="section-title">
                                <?php echo esc_html( get_option( 'arpan_insta_title', 'Check Us Out On' ) ); ?> 
                                <span class="title-highlight"><?php echo esc_html( get_option( 'arpan_insta_title_highlight', 'Instagram' ) ); ?></span>
                            </h2>
                            <a href="<?php echo esc_url( get_option( 'arpan_insta_link', 'https://instagram.com' ) ); ?>" class="btn-outline-glow btn-insta" target="_blank">
                                <span>Follow Us <i data-lucide="instagram"></i></span>
                            </a>
                        </div>
                        <div class="insta-grid scroll-reveal">
                            <?php
                            $default_posts = array(
                                1 => '/assets/images/focus-sterilisation.png',
                                2 => '/assets/images/focus-healthcare.png',
                                3 => '/assets/images/focus-outreach.png',
                                4 => '/assets/images/hero-animal.png',
                                5 => '/assets/images/focus-healthcare.png',
                                6 => '/assets/images/focus-sterilisation.png',
                                7 => '/assets/images/hero-animal.png',
                                8 => '/assets/images/focus-outreach.png',
                            );

                            for ( $i = 1; $i <= 8; $i++ ) :
                                $img_src = get_option( 'arpan_insta_post_' . $i );
                                if ( empty( $img_src ) ) {
                                    $img_src = get_template_directory_uri() . $default_posts[$i];
                                }
                                $icon_type = ( $i % 2 === 0 ) ? 'heart' : 'play';
                            ?>
                                <!-- Insta Post <?php echo $i; ?> -->
                                <div class="insta-post">
                                    <img src="<?php echo esc_url( $img_src ); ?>" alt="Instagram Post <?php echo $i; ?>">
                                    <div class="insta-hover-overlay">
                                        <i data-lucide="<?php echo $icon_type; ?>" class="insta-icon"></i>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </section>

            <?php elseif ( 'cta' === $sec_key ) : ?>
                <!-- 7. Save A Stray Animal Call to Action Strip -->
                <section class="cta-strip-section">
                    <div class="cta-strip-container">
                        <div class="cta-strip-content">
                            <h2>
                                <?php echo esc_html( get_option( 'arpan_cta_title_normal', 'Save A Stray Animal In Need By' ) ); ?> <br>
                                <span class="cta-strip-highlight"><?php echo esc_html( get_option( 'arpan_cta_title_highlight', 'Sterilising' ) ); ?></span>
                            </h2>
                            <a href="<?php echo esc_url( get_option( 'arpan_cta_btn_link', '#donate' ) ); ?>" class="btn-premium-gradient btn-cta-strip">
                                <span class="btn-text"><?php echo esc_html( get_option( 'arpan_cta_btn_text', 'Donate Now' ) ); ?></span>
                            </a>
                        </div>
                        <!-- Cute peeking cat image -->
                        <div class="cta-peeking-cat">
                            <img src="<?php echo esc_url( get_option( 'arpan_cta_cat_img', get_template_directory_uri() . '/assets/images/peeking-cat.png' ) ); ?>" alt="Peeking Cat Arpan NGO">
                        </div>
                    </div>
                </section>

            <?php elseif ( strpos( $sec_key, 'custom_' ) === 0 ) :
                $cs_id = substr( $sec_key, 7 );
                if ( isset( $custom_sections_by_id[ $cs_id ] ) ) :
                    $cs_html = get_option( 'arpan_custom_section_html_' . $cs_id, '' );
                    $cs_css  = get_option( 'arpan_custom_section_css_' . $cs_id, '' );
                    $cs_js   = get_option( 'arpan_custom_section_js_' . $cs_id, '' );

                    if ( ! empty( $cs_css ) ) {
                        echo '<style>' . wp_strip_all_tags( $cs_css ) . '</style>';
                    }
                    if ( ! empty( $cs_html ) ) {
                        echo '<div class="arpan-custom-section-wrapper" id="custom-section-' . esc_attr( $cs_id ) . '">';
                        echo $cs_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        echo '</div>';
                    }
                    if ( ! empty( $cs_js ) ) {
                        echo '<script>' . $cs_js . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                endif;
            endif;
        endforeach;
        ?>

    </main>
</div>

<?php
get_footer();
