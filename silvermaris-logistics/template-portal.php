<?php
/**
 * Template Name: Customer Portal (Full Width)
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
    <div class="content-area no-sidebar">

        <div id="main" class="site-main customer-portal" role="main">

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

            <!-- Portal Features -->
            <div class="portal-features">

                <!-- Track Shipment -->
                <div class="portal-section">
                    <div class="portal-card">
                        <h2><?php esc_html_e( 'Track Your Shipment', 'silvermaris-logistics' ); ?></h2>
                        <p><?php esc_html_e( 'Enter your tracking number to get real-time updates on your shipment.', 'silvermaris-logistics' ); ?></p>

                        <form id="tracking-form" class="tracking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                            <?php wp_nonce_field( 'silvermaris_tracking_form', 'tracking_nonce' ); ?>
                            <input type="hidden" name="action" value="silvermaris_tracking_form">

                            <div class="form-group">
                                <label for="tracking-number" class="screen-reader-text">
                                    <?php esc_html_e( 'Tracking Number', 'silvermaris-logistics' ); ?>
                                </label>
                                <input type="text"
                                       id="tracking-number"
                                       name="tracking_number"
                                       placeholder="<?php esc_attr_e( 'Enter tracking number', 'silvermaris-logistics' ); ?>"
                                       required
                                       aria-required="true">
                                <button type="submit" class="btn">
                                    <?php esc_html_e( 'Track', 'silvermaris-logistics' ); ?>
                                </button>
                            </div>
                        </form>

                        <div id="tracking-results" class="tracking-results"></div>
                    </div>
                </div>

                <!-- Customer Login/Dashboard -->
                <div class="portal-section">
                    <?php if ( is_user_logged_in() ) : ?>
                        <!-- Dashboard for logged in users -->
                        <div class="customer-dashboard">
                            <h2><?php esc_html_e( 'Welcome Back!', 'silvermaris-logistics' ); ?></h2>

                            <div class="dashboard-grid">
                                <div class="dashboard-card">
                                    <h3><?php esc_html_e( 'My Shipments', 'silvermaris-logistics' ); ?></h3>
                                    <p><?php esc_html_e( 'View and manage all your shipments.', 'silvermaris-logistics' ); ?></p>
                                    <a href="#" class="btn btn-outline">
                                        <?php esc_html_e( 'View Shipments', 'silvermaris-logistics' ); ?>
                                    </a>
                                </div>

                                <div class="dashboard-card">
                                    <h3><?php esc_html_e( 'New Booking', 'silvermaris-logistics' ); ?></h3>
                                    <p><?php esc_html_e( 'Create a new shipment booking.', 'silvermaris-logistics' ); ?></p>
                                    <a href="<?php echo esc_url( home_url( '/booking/' ) ); ?>" class="btn btn-outline">
                                        <?php esc_html_e( 'New Booking', 'silvermaris-logistics' ); ?>
                                    </a>
                                </div>

                                <div class="dashboard-card">
                                    <h3><?php esc_html_e( 'Documents', 'silvermaris-logistics' ); ?></h3>
                                    <p><?php esc_html_e( 'Access your shipping documents.', 'silvermaris-logistics' ); ?></p>
                                    <a href="#" class="btn btn-outline">
                                        <?php esc_html_e( 'View Documents', 'silvermaris-logistics' ); ?>
                                    </a>
                                </div>

                                <div class="dashboard-card">
                                    <h3><?php esc_html_e( 'Invoices', 'silvermaris-logistics' ); ?></h3>
                                    <p><?php esc_html_e( 'View and download invoices.', 'silvermaris-logistics' ); ?></p>
                                    <a href="#" class="btn btn-outline">
                                        <?php esc_html_e( 'View Invoices', 'silvermaris-logistics' ); ?>
                                    </a>
                                </div>

                                <div class="dashboard-card">
                                    <h3><?php esc_html_e( 'Account Settings', 'silvermaris-logistics' ); ?></h3>
                                    <p><?php esc_html_e( 'Update your profile and preferences.', 'silvermaris-logistics' ); ?></p>
                                    <a href="<?php echo esc_url( get_edit_user_link() ); ?>" class="btn btn-outline">
                                        <?php esc_html_e( 'Settings', 'silvermaris-logistics' ); ?>
                                    </a>
                                </div>

                                <div class="dashboard-card">
                                    <h3><?php esc_html_e( 'Support', 'silvermaris-logistics' ); ?></h3>
                                    <p><?php esc_html_e( 'Get help with your shipments.', 'silvermaris-logistics' ); ?></p>
                                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline">
                                        <?php esc_html_e( 'Contact Support', 'silvermaris-logistics' ); ?>
                                    </a>
                                </div>
                            </div>

                            <div class="dashboard-logout">
                                <a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>">
                                    <?php esc_html_e( 'Logout', 'silvermaris-logistics' ); ?>
                                </a>
                            </div>
                        </div>
                    <?php else : ?>
                        <!-- Login form for guests -->
                        <div class="portal-card">
                            <h2><?php esc_html_e( 'Customer Login', 'silvermaris-logistics' ); ?></h2>
                            <p><?php esc_html_e( 'Access your account to manage shipments and view documents.', 'silvermaris-logistics' ); ?></p>

                            <?php
                            wp_login_form(
                                array(
                                    'echo'           => true,
                                    'redirect'       => get_permalink(),
                                    'form_id'        => 'loginform',
                                    'label_username' => esc_html__( 'Username or Email', 'silvermaris-logistics' ),
                                    'label_password' => esc_html__( 'Password', 'silvermaris-logistics' ),
                                    'label_remember' => esc_html__( 'Remember Me', 'silvermaris-logistics' ),
                                    'label_log_in'   => esc_html__( 'Log In', 'silvermaris-logistics' ),
                                    'remember'       => true,
                                )
                            );
                            ?>

                            <div class="login-links">
                                <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>">
                                    <?php esc_html_e( 'Forgot Password?', 'silvermaris-logistics' ); ?>
                                </a>
                                <?php if ( get_option( 'users_can_register' ) ) : ?>
                                    <span class="separator">|</span>
                                    <a href="<?php echo esc_url( wp_registration_url() ); ?>">
                                        <?php esc_html_e( 'Register', 'silvermaris-logistics' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Quick Quote Calculator -->
                <div class="portal-section">
                    <div class="portal-card">
                        <h2><?php esc_html_e( 'Quick Quote Calculator', 'silvermaris-logistics' ); ?></h2>
                        <p><?php esc_html_e( 'Get an instant quote for your shipment.', 'silvermaris-logistics' ); ?></p>

                        <form id="quote-calculator" class="quote-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="quote-from">
                                        <?php esc_html_e( 'From (ZIP)', 'silvermaris-logistics' ); ?>
                                    </label>
                                    <input type="text" id="quote-from" name="quote_from" required>
                                </div>

                                <div class="form-group">
                                    <label for="quote-to">
                                        <?php esc_html_e( 'To (ZIP)', 'silvermaris-logistics' ); ?>
                                    </label>
                                    <input type="text" id="quote-to" name="quote_to" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="quote-weight">
                                        <?php esc_html_e( 'Weight (kg)', 'silvermaris-logistics' ); ?>
                                    </label>
                                    <input type="number" id="quote-weight" name="quote_weight" step="0.1" required>
                                </div>

                                <div class="form-group">
                                    <label for="quote-service">
                                        <?php esc_html_e( 'Service Type', 'silvermaris-logistics' ); ?>
                                    </label>
                                    <select id="quote-service" name="quote_service" required>
                                        <option value=""><?php esc_html_e( 'Select service', 'silvermaris-logistics' ); ?></option>
                                        <option value="standard"><?php esc_html_e( 'Standard', 'silvermaris-logistics' ); ?></option>
                                        <option value="express"><?php esc_html_e( 'Express', 'silvermaris-logistics' ); ?></option>
                                        <option value="overnight"><?php esc_html_e( 'Overnight', 'silvermaris-logistics' ); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn">
                                    <?php esc_html_e( 'Calculate Quote', 'silvermaris-logistics' ); ?>
                                </button>
                            </div>

                            <div id="quote-result" class="quote-result"></div>
                        </form>
                    </div>
                </div>

            </div><!-- .portal-features -->

        </div><!-- #main -->

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
