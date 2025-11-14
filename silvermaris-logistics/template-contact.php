<?php
/**
 * Template Name: Contact Page
 * Template Post Type: page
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
    <div class="content-area">

        <div id="main" class="site-main" role="main">

            <?php
            while ( have_posts() ) :
                the_post();
                ?>

                <header class="page-header">
                    <?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
                    <?php if ( has_excerpt() ) : ?>
                        <div class="page-description">
                            <?php the_excerpt(); ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

            <?php endwhile; ?>

            <div class="contact-container">
                <div class="contact-form-wrapper">
                    <h2><?php esc_html_e( 'Send Us a Message', 'silvermaris-logistics' ); ?></h2>

                    <form id="contact-form" class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <?php wp_nonce_field( 'silvermaris_contact_form', 'contact_nonce' ); ?>
                        <input type="hidden" name="action" value="silvermaris_contact_form">

                        <div class="form-group">
                            <label for="contact-name">
                                <?php esc_html_e( 'Your Name', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <input type="text"
                                   id="contact-name"
                                   name="contact_name"
                                   required
                                   aria-required="true">
                        </div>

                        <div class="form-group">
                            <label for="contact-email">
                                <?php esc_html_e( 'Email Address', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <input type="email"
                                   id="contact-email"
                                   name="contact_email"
                                   required
                                   aria-required="true">
                        </div>

                        <div class="form-group">
                            <label for="contact-phone">
                                <?php esc_html_e( 'Phone Number', 'silvermaris-logistics' ); ?>
                            </label>
                            <input type="tel"
                                   id="contact-phone"
                                   name="contact_phone">
                        </div>

                        <div class="form-group">
                            <label for="contact-service">
                                <?php esc_html_e( 'Service Interested In', 'silvermaris-logistics' ); ?>
                            </label>
                            <select id="contact-service" name="contact_service">
                                <option value=""><?php esc_html_e( 'Select a service', 'silvermaris-logistics' ); ?></option>
                                <?php
                                $services = get_posts(
                                    array(
                                        'post_type'      => 'logistics_service',
                                        'posts_per_page' => -1,
                                        'orderby'        => 'title',
                                        'order'          => 'ASC',
                                    )
                                );

                                foreach ( $services as $service ) {
                                    echo '<option value="' . esc_attr( $service->post_title ) . '">' . esc_html( $service->post_title ) . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="contact-subject">
                                <?php esc_html_e( 'Subject', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <input type="text"
                                   id="contact-subject"
                                   name="contact_subject"
                                   required
                                   aria-required="true">
                        </div>

                        <div class="form-group">
                            <label for="contact-message">
                                <?php esc_html_e( 'Message', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <textarea id="contact-message"
                                      name="contact_message"
                                      rows="6"
                                      required
                                      aria-required="true"></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn">
                                <?php esc_html_e( 'Send Message', 'silvermaris-logistics' ); ?>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="contact-info-wrapper">
                    <h2><?php esc_html_e( 'Contact Information', 'silvermaris-logistics' ); ?></h2>

                    <div class="contact-info-item">
                        <h3><?php esc_html_e( 'Address', 'silvermaris-logistics' ); ?></h3>
                        <p>
                            <?php echo esc_html( get_option( 'silvermaris_address', '123 Logistics Way, City, State 12345' ) ); ?>
                        </p>
                    </div>

                    <div class="contact-info-item">
                        <h3><?php esc_html_e( 'Phone', 'silvermaris-logistics' ); ?></h3>
                        <p>
                            <a href="tel:<?php echo esc_attr( str_replace( array( ' ', '-', '(', ')' ), '', get_option( 'silvermaris_phone', '(555) 123-4567' ) ) ); ?>">
                                <?php echo esc_html( get_option( 'silvermaris_phone', '(555) 123-4567' ) ); ?>
                            </a>
                        </p>
                    </div>

                    <div class="contact-info-item">
                        <h3><?php esc_html_e( 'Email', 'silvermaris-logistics' ); ?></h3>
                        <p>
                            <a href="mailto:<?php echo esc_attr( get_option( 'silvermaris_email', 'info@silvermaris.com' ) ); ?>">
                                <?php echo esc_html( get_option( 'silvermaris_email', 'info@silvermaris.com' ) ); ?>
                            </a>
                        </p>
                    </div>

                    <div class="contact-info-item">
                        <h3><?php esc_html_e( 'Business Hours', 'silvermaris-logistics' ); ?></h3>
                        <p>
                            <?php echo wp_kses_post( get_option( 'silvermaris_hours', 'Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed' ) ); ?>
                        </p>
                    </div>
                </div>
            </div>

        </div><!-- #main -->

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
