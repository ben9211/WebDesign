<?php
/**
 * The template for displaying single posts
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
            while ( have_posts() ) :
                the_post();
                ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail( 'full' ); ?>
                        </div>
                    <?php endif; ?>

                    <header class="entry-header">
                        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

                        <div class="entry-meta">
                            <span class="posted-on">
                                <?php esc_html_e( 'Posted on', 'silvermaris-logistics' ); ?>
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

                            <?php
                            $categories_list = get_the_category_list( esc_html__( ', ', 'silvermaris-logistics' ) );
                            if ( $categories_list ) {
                                printf(
                                    /* translators: %s: category list */
                                    '<span class="cat-links">' . esc_html__( 'in %s', 'silvermaris-logistics' ) . '</span>',
                                    $categories_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                );
                            }
                            ?>
                        </div>
                    </header>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages(
                            array(
                                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'silvermaris-logistics' ),
                                'after'  => '</div>',
                            )
                        );
                        ?>
                    </div>

                    <footer class="entry-footer">
                        <?php
                        $tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'silvermaris-logistics' ) );
                        if ( $tags_list ) {
                            printf(
                                /* translators: %s: tags list */
                                '<span class="tags-links">' . esc_html__( 'Tagged: %s', 'silvermaris-logistics' ) . '</span>',
                                $tags_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            );
                        }

                        edit_post_link(
                            sprintf(
                                wp_kses(
                                    /* translators: %s: Name of current post. Only visible to screen readers */
                                    __( 'Edit <span class="screen-reader-text">%s</span>', 'silvermaris-logistics' ),
                                    array(
                                        'span' => array(
                                            'class' => array(),
                                        ),
                                    )
                                ),
                                wp_kses_post( get_the_title() )
                            ),
                            '<span class="edit-link">',
                            '</span>'
                        );
                        ?>
                    </footer>

                </article>

                <?php
                // Post navigation
                the_post_navigation(
                    array(
                        'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'silvermaris-logistics' ) . '</span> <span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'silvermaris-logistics' ) . '</span> <span class="nav-title">%title</span>',
                    )
                );

                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;

            endwhile;
            ?>

        </div><!-- #main -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
