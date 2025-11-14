<?php
/**
 * The template for displaying search results
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<div class="container">
    <div class="content-area <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : ''; ?>">

        <div id="main" class="site-main" role="main">

            <?php if ( have_posts() ) : ?>

                <header class="page-header">
                    <h1 class="page-title">
                        <?php
                        printf(
                            /* translators: %s: search query. */
                            esc_html__( 'Search Results for: %s', 'silvermaris-logistics' ),
                            '<span>' . get_search_query() . '</span>'
                        );
                        ?>
                    </h1>
                    <p class="search-results-count">
                        <?php
                        printf(
                            /* translators: %s: number of search results. */
                            esc_html( _n( 'We found %s result for your search.', 'We found %s results for your search.', $wp_query->found_posts, 'silvermaris-logistics' ) ),
                            '<strong>' . number_format_i18n( $wp_query->found_posts ) . '</strong>'
                        );
                        ?>
                    </p>
                </header>

                <div class="posts-list">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="post-card-image">
                                    <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                        <?php
                                        the_post_thumbnail(
                                            'silvermaris-thumbnail',
                                            array(
                                                'alt' => the_title_attribute(
                                                    array(
                                                        'echo' => false,
                                                    )
                                                ),
                                            )
                                        );
                                        ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="post-card-content">

                                <header class="entry-header">
                                    <?php
                                    the_title(
                                        '<h2 class="post-card-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">',
                                        '</a></h2>'
                                    );
                                    ?>

                                    <div class="entry-meta">
                                        <span class="post-type">
                                            <?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?>
                                        </span>
                                        <span class="posted-on">
                                            <time class="entry-date published" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                                <?php echo esc_html( get_the_date() ); ?>
                                            </time>
                                        </span>
                                    </div>
                                </header>

                                <div class="post-card-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php esc_html_e( 'Read More', 'silvermaris-logistics' ); ?>
                                    <span class="screen-reader-text"><?php esc_html_e( 'about', 'silvermaris-logistics' ); ?> <?php the_title(); ?></span>
                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>
                </div>

                <?php
                the_posts_pagination(
                    array(
                        'mid_size'           => 2,
                        'prev_text'          => esc_html__( '&laquo; Previous', 'silvermaris-logistics' ),
                        'next_text'          => esc_html__( 'Next &raquo;', 'silvermaris-logistics' ),
                        'screen_reader_text' => esc_html__( 'Search results navigation', 'silvermaris-logistics' ),
                    )
                );

            else :
                ?>

                <section class="no-results not-found">
                    <header class="page-header">
                        <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'silvermaris-logistics' ); ?></h1>
                    </header>

                    <div class="page-content">
                        <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'silvermaris-logistics' ); ?></p>
                        <?php get_search_form(); ?>

                        <div class="search-tips">
                            <h3><?php esc_html_e( 'Search Tips:', 'silvermaris-logistics' ); ?></h3>
                            <ul>
                                <li><?php esc_html_e( 'Check your spelling', 'silvermaris-logistics' ); ?></li>
                                <li><?php esc_html_e( 'Try different keywords', 'silvermaris-logistics' ); ?></li>
                                <li><?php esc_html_e( 'Try more general keywords', 'silvermaris-logistics' ); ?></li>
                                <li><?php esc_html_e( 'Try fewer keywords', 'silvermaris-logistics' ); ?></li>
                            </ul>
                        </div>
                    </div>
                </section>

            <?php endif; ?>

        </div><!-- #main -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
