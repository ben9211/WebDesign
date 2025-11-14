<?php
/**
 * The main template file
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

            <?php
            if ( have_posts() ) :

                // Display page title for archive pages
                if ( is_home() && ! is_front_page() ) :
                    ?>
                    <header class="page-header">
                        <h1 class="page-title"><?php single_post_title(); ?></h1>
                    </header>
                    <?php
                endif;

                // Start the posts loop
                ?>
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
                                            'silvermaris-featured',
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

                                    <?php if ( 'post' === get_post_type() ) : ?>
                                        <div class="entry-meta">
                                            <span class="posted-on">
                                                <time class="entry-date published" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                                    <?php echo esc_html( get_the_date() ); ?>
                                                </time>
                                            </span>
                                            <span class="byline">
                                                <?php
                                                printf(
                                                    /* translators: %s: post author */
                                                    esc_html__( 'by %s', 'silvermaris-logistics' ),
                                                    '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
                                                );
                                                ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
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
                // Pagination
                the_posts_pagination(
                    array(
                        'mid_size'           => 2,
                        'prev_text'          => esc_html__( '&laquo; Previous', 'silvermaris-logistics' ),
                        'next_text'          => esc_html__( 'Next &raquo;', 'silvermaris-logistics' ),
                        'screen_reader_text' => esc_html__( 'Posts navigation', 'silvermaris-logistics' ),
                    )
                );

            else :
                ?>

                <section class="no-results not-found">
                    <header class="page-header">
                        <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'silvermaris-logistics' ); ?></h1>
                    </header>

                    <div class="page-content">
                        <?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>

                            <p>
                                <?php
                                printf(
                                    wp_kses(
                                        /* translators: 1: link to WP admin new post page. */
                                        __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'silvermaris-logistics' ),
                                        array(
                                            'a' => array(
                                                'href' => array(),
                                            ),
                                        )
                                    ),
                                    esc_url( admin_url( 'post-new.php' ) )
                                );
                                ?>
                            </p>

                        <?php else : ?>

                            <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'silvermaris-logistics' ); ?></p>
                            <?php get_search_form(); ?>

                        <?php endif; ?>
                    </div>
                </section>

            <?php endif; ?>

        </div><!-- #main -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
