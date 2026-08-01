<?php
/**
 * The main template file
 *
 * @package Arpan_Animal_NGO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="primary" class="site-main default-page-layout">
    <div class="content-container">
        <?php if ( have_posts() ) : ?>
            <header class="page-header-default">
                <h1 class="page-title-default"><?php single_post_title(); ?></h1>
            </header>

            <div class="posts-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'premium-card post-card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'large' ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="post-card-content">
                            <span class="post-date"><?php echo get_the_date(); ?></span>
                            <h2 class="post-card-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <div class="post-card-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn-text-link">
                                Read Full Story <i data-lucide="arrow-up-right"></i>
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;

                // Pagination
                the_posts_navigation( array(
                    'prev_text' => esc_html__( '&larr; Older Posts', 'arpan-animal-ngo' ),
                    'next_text' => esc_html__( 'Newer Posts &rarr;', 'arpan-animal-ngo' ),
                ) );
                ?>
            </div>

        <?php else : ?>
            <section class="no-results not-found">
                <header class="page-header-default">
                    <h1 class="page-title-default">Nothing Found</h1>
                </header>
                <div class="page-content-default">
                    <p>It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.</p>
                    <?php get_search_form(); ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
