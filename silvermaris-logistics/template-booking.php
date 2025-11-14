<?php
/**
 * Template Name: Booking Page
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

            <div class="booking-form-wrapper">
                <form id="booking-form" class="booking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php wp_nonce_field( 'silvermaris_booking_form', 'booking_nonce' ); ?>
                    <input type="hidden" name="action" value="silvermaris_booking_form">

                    <h2><?php esc_html_e( 'Book Your Shipment', 'silvermaris-logistics' ); ?></h2>

                    <!-- Customer Information -->
                    <div class="form-section">
                        <h3><?php esc_html_e( 'Customer Information', 'silvermaris-logistics' ); ?></h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking-name">
                                    <?php esc_html_e( 'Full Name', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="text" id="booking-name" name="booking_name" required aria-required="true">
                            </div>

                            <div class="form-group">
                                <label for="booking-company">
                                    <?php esc_html_e( 'Company Name', 'silvermaris-logistics' ); ?>
                                </label>
                                <input type="text" id="booking-company" name="booking_company">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking-email">
                                    <?php esc_html_e( 'Email Address', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="email" id="booking-email" name="booking_email" required aria-required="true">
                            </div>

                            <div class="form-group">
                                <label for="booking-phone">
                                    <?php esc_html_e( 'Phone Number', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="tel" id="booking-phone" name="booking_phone" required aria-required="true">
                            </div>
                        </div>
                    </div>

                    <!-- Shipment Details -->
                    <div class="form-section">
                        <h3><?php esc_html_e( 'Shipment Details', 'silvermaris-logistics' ); ?></h3>

                        <div class="form-group">
                            <label for="booking-service">
                                <?php esc_html_e( 'Service Type', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <select id="booking-service" name="booking_service" required aria-required="true">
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

                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking-pickup-date">
                                    <?php esc_html_e( 'Pickup Date', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="date" id="booking-pickup-date" name="booking_pickup_date" required aria-required="true">
                            </div>

                            <div class="form-group">
                                <label for="booking-delivery-date">
                                    <?php esc_html_e( 'Preferred Delivery Date', 'silvermaris-logistics' ); ?>
                                </label>
                                <input type="date" id="booking-delivery-date" name="booking_delivery_date">
                            </div>
                        </div>
                    </div>

                    <!-- Pickup Information -->
                    <div class="form-section">
                        <h3><?php esc_html_e( 'Pickup Information', 'silvermaris-logistics' ); ?></h3>

                        <div class="form-group">
                            <label for="booking-pickup-address">
                                <?php esc_html_e( 'Pickup Address', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <input type="text" id="booking-pickup-address" name="booking_pickup_address" required aria-required="true">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking-pickup-city">
                                    <?php esc_html_e( 'City', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="text" id="booking-pickup-city" name="booking_pickup_city" required aria-required="true">
                            </div>

                            <div class="form-group">
                                <label for="booking-pickup-zip">
                                    <?php esc_html_e( 'ZIP/Postal Code', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="text" id="booking-pickup-zip" name="booking_pickup_zip" required aria-required="true">
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Information -->
                    <div class="form-section">
                        <h3><?php esc_html_e( 'Delivery Information', 'silvermaris-logistics' ); ?></h3>

                        <div class="form-group">
                            <label for="booking-delivery-address">
                                <?php esc_html_e( 'Delivery Address', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <input type="text" id="booking-delivery-address" name="booking_delivery_address" required aria-required="true">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking-delivery-city">
                                    <?php esc_html_e( 'City', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="text" id="booking-delivery-city" name="booking_delivery_city" required aria-required="true">
                            </div>

                            <div class="form-group">
                                <label for="booking-delivery-zip">
                                    <?php esc_html_e( 'ZIP/Postal Code', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="text" id="booking-delivery-zip" name="booking_delivery_zip" required aria-required="true">
                            </div>
                        </div>
                    </div>

                    <!-- Package Information -->
                    <div class="form-section">
                        <h3><?php esc_html_e( 'Package Information', 'silvermaris-logistics' ); ?></h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking-weight">
                                    <?php esc_html_e( 'Weight (kg)', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                                </label>
                                <input type="number" id="booking-weight" name="booking_weight" step="0.1" required aria-required="true">
                            </div>

                            <div class="form-group">
                                <label for="booking-dimensions">
                                    <?php esc_html_e( 'Dimensions (L x W x H cm)', 'silvermaris-logistics' ); ?>
                                </label>
                                <input type="text" id="booking-dimensions" name="booking_dimensions" placeholder="e.g., 50 x 40 x 30">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="booking-description">
                                <?php esc_html_e( 'Package Description', 'silvermaris-logistics' ); ?> <span class="required">*</span>
                            </label>
                            <textarea id="booking-description" name="booking_description" rows="4" required aria-required="true"></textarea>
                        </div>
                    </div>

                    <!-- Additional Notes -->
                    <div class="form-section">
                        <div class="form-group">
                            <label for="booking-notes">
                                <?php esc_html_e( 'Additional Notes', 'silvermaris-logistics' ); ?>
                            </label>
                            <textarea id="booking-notes" name="booking_notes" rows="4"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-large">
                            <?php esc_html_e( 'Submit Booking Request', 'silvermaris-logistics' ); ?>
                        </button>
                    </div>
                </form>
            </div>

        </div><!-- #main -->

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
