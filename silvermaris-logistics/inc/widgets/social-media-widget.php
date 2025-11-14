<?php
/**
 * Social Media Links Widget
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Silvermaris_Social_Media_Widget extends WP_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'silvermaris_social_media',
            esc_html__( 'Social Media Links', 'silvermaris-logistics' ),
            array(
                'description' => esc_html__( 'Display social media links with icons', 'silvermaris-logistics' ),
            )
        );
    }

    /**
     * Front-end display of widget
     */
    public function widget( $args, $instance ) {
        echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }

        $social_links = array(
            'facebook'  => array(
                'url'   => ! empty( $instance['facebook'] ) ? $instance['facebook'] : '',
                'label' => esc_html__( 'Facebook', 'silvermaris-logistics' ),
                'icon'  => '&#xF09A;',
            ),
            'twitter'   => array(
                'url'   => ! empty( $instance['twitter'] ) ? $instance['twitter'] : '',
                'label' => esc_html__( 'Twitter', 'silvermaris-logistics' ),
                'icon'  => '&#xF099;',
            ),
            'linkedin'  => array(
                'url'   => ! empty( $instance['linkedin'] ) ? $instance['linkedin'] : '',
                'label' => esc_html__( 'LinkedIn', 'silvermaris-logistics' ),
                'icon'  => '&#xF0E1;',
            ),
            'instagram' => array(
                'url'   => ! empty( $instance['instagram'] ) ? $instance['instagram'] : '',
                'label' => esc_html__( 'Instagram', 'silvermaris-logistics' ),
                'icon'  => '&#xF16D;',
            ),
            'youtube'   => array(
                'url'   => ! empty( $instance['youtube'] ) ? $instance['youtube'] : '',
                'label' => esc_html__( 'YouTube', 'silvermaris-logistics' ),
                'icon'  => '&#xF167;',
            ),
        );

        $has_links = false;
        foreach ( $social_links as $link ) {
            if ( ! empty( $link['url'] ) ) {
                $has_links = true;
                break;
            }
        }

        if ( $has_links ) :
            ?>
            <div class="social-media-widget">
                <ul class="social-links">
                    <?php foreach ( $social_links as $platform => $link ) : ?>
                        <?php if ( ! empty( $link['url'] ) ) : ?>
                            <li class="social-link-item">
                                <a href="<?php echo esc_url( $link['url'] ); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="<?php echo esc_attr( $link['label'] ); ?>"
                                   class="social-link social-link-<?php echo esc_attr( $platform ); ?>">
                                    <span class="social-icon" aria-hidden="true"><?php echo $link['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                                    <span class="social-label"><?php echo esc_html( $link['label'] ); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php
        endif;

        echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    /**
     * Back-end widget form
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Follow Us', 'silvermaris-logistics' );
        $facebook = ! empty( $instance['facebook'] ) ? $instance['facebook'] : '';
        $twitter = ! empty( $instance['twitter'] ) ? $instance['twitter'] : '';
        $linkedin = ! empty( $instance['linkedin'] ) ? $instance['linkedin'] : '';
        $instagram = ! empty( $instance['instagram'] ) ? $instance['instagram'] : '';
        $youtube = ! empty( $instance['youtube'] ) ? $instance['youtube'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
                <?php esc_html_e( 'Title:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $title ); ?>">
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'facebook' ) ); ?>">
                <?php esc_html_e( 'Facebook URL:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'facebook' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'facebook' ) ); ?>"
                   type="url"
                   value="<?php echo esc_url( $facebook ); ?>"
                   placeholder="https://facebook.com/yourpage">
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'twitter' ) ); ?>">
                <?php esc_html_e( 'Twitter URL:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'twitter' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'twitter' ) ); ?>"
                   type="url"
                   value="<?php echo esc_url( $twitter ); ?>"
                   placeholder="https://twitter.com/yourprofile">
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'linkedin' ) ); ?>">
                <?php esc_html_e( 'LinkedIn URL:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'linkedin' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'linkedin' ) ); ?>"
                   type="url"
                   value="<?php echo esc_url( $linkedin ); ?>"
                   placeholder="https://linkedin.com/company/yourcompany">
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'instagram' ) ); ?>">
                <?php esc_html_e( 'Instagram URL:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'instagram' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'instagram' ) ); ?>"
                   type="url"
                   value="<?php echo esc_url( $instagram ); ?>"
                   placeholder="https://instagram.com/yourprofile">
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'youtube' ) ); ?>">
                <?php esc_html_e( 'YouTube URL:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'youtube' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'youtube' ) ); ?>"
                   type="url"
                   value="<?php echo esc_url( $youtube ); ?>"
                   placeholder="https://youtube.com/c/yourchannel">
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['facebook'] = ( ! empty( $new_instance['facebook'] ) ) ? esc_url_raw( $new_instance['facebook'] ) : '';
        $instance['twitter'] = ( ! empty( $new_instance['twitter'] ) ) ? esc_url_raw( $new_instance['twitter'] ) : '';
        $instance['linkedin'] = ( ! empty( $new_instance['linkedin'] ) ) ? esc_url_raw( $new_instance['linkedin'] ) : '';
        $instance['instagram'] = ( ! empty( $new_instance['instagram'] ) ) ? esc_url_raw( $new_instance['instagram'] ) : '';
        $instance['youtube'] = ( ! empty( $new_instance['youtube'] ) ) ? esc_url_raw( $new_instance['youtube'] ) : '';
        return $instance;
    }
}
