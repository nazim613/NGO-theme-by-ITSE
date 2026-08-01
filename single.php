<?php
/**
 * The template for displaying all single posts
 *
 * @package Arpan_Animal_NGO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="primary" class="site-main default-page-layout">
    <div class="content-container single-post-container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-article' ); ?>>
                
                <header class="entry-header">
                    <div class="post-meta-top">
                        <span class="meta-item"><i data-lucide="calendar"></i> <?php echo get_the_date(); ?></span>
                        <span class="meta-item"><i data-lucide="user"></i> <?php the_author(); ?></span>
                        <?php if ( has_category() ) : ?>
                            <span class="meta-item"><i data-lucide="folder"></i> <?php the_category( ', ' ); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-featured-image-wrapper">
                        <?php the_post_thumbnail( 'full', array( 'class' => 'post-featured-image' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content-body">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'arpan-animal-ngo' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>

                <footer class="entry-footer">
                    <?php
                    // Display tags if they exist
                    if ( has_tag() ) {
                        echo '<div class="post-tags"><i data-lucide="tag"></i> ';
                        the_tags( '', ', ', '' );
                        echo '</div>';
                    }
                    ?>
                </footer>
            </article>

            <!-- Post Navigation -->
            <?php
            the_post_navigation( array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous Story', 'arpan-animal-ngo' ) . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next Story', 'arpan-animal-ngo' ) . '</span> <span class="nav-title">%title</span>',
            ) );
            ?>

            <!-- Comments Area -->
            <?php
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;

        endwhile; // End of the loop.
        ?>
    </div>
</main>

<?php
get_footer();
