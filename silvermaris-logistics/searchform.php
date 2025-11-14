<?php
/**
 * Search form template
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="search-field">
        <span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'silvermaris-logistics' ); ?></span>
        <input type="search"
               id="search-field"
               class="search-field"
               placeholder="<?php echo esc_attr__( 'Search...', 'silvermaris-logistics' ); ?>"
               value="<?php echo get_search_query(); ?>"
               name="s"
               required />
    </label>
    <button type="submit" class="search-submit">
        <span class="screen-reader-text"><?php esc_html_e( 'Search', 'silvermaris-logistics' ); ?></span>
        <span aria-hidden="true"><?php esc_html_e( 'Search', 'silvermaris-logistics' ); ?></span>
    </button>
</form>
