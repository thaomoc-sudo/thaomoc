<?php
/**
 * Related products, laid out as a three-column group like the Thai Van sample.
 *
 * @package Flatsome Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$type             = get_theme_mod( 'related_products', 'slider' );
$repeater_classes = array();

if ( 'hidden' === $type ) {
	return;
}
if ( 'grid' === $type ) {
	$type = 'row';
}

if ( get_theme_mod( 'category_force_image_height' ) ) {
	$repeater_classes[] = 'has-equal-box-heights';
}
if ( get_theme_mod( 'equalize_product_box' ) ) {
	$repeater_classes[] = 'equalize-box';
}

$repeater['type']         = $type;
$repeater['columns']      = get_theme_mod( 'related_products_pr_row', 4 );
$repeater['columns__md']  = get_theme_mod( 'related_products_pr_row_tablet', 3 );
$repeater['columns__sm']  = get_theme_mod( 'related_products_pr_row_mobile', 2 );
$repeater['class']        = implode( ' ', $repeater_classes );
$repeater['slider_style'] = 'reveal';
$repeater['row_spacing']  = 'small';

if ( $related_products ) :
	$related_products = array_slice( $related_products, 0, 3 );
	if ( function_exists( 'wp_increase_content_media_count' ) ) {
		$content_media_count = wp_increase_content_media_count( 0 );
		if ( $content_media_count < wp_omit_loading_attr_threshold() ) {
			wp_increase_content_media_count( wp_omit_loading_attr_threshold() - $content_media_count );
		}
	}

	$lang  = function_exists( 'pll_current_language' ) ? pll_current_language() : 'vi';
	$shop  = 'en' === $lang ? home_url( '/en/san-pham/' ) : home_url( '/san-pham/' );
	$all   = 'en' === $lang ? 'View all' : 'Xem tất cả';
	?>
	<div class="related related-products-wrapper product-section">
		<?php
		$heading = apply_filters( 'woocommerce_product_related_products_heading', __( 'Related products', 'woocommerce' ) );
		if ( $heading ) :
			?>
			<div class="tv-related-head">
				<h3 class="product-section-title product-section-title-related"><?php echo esc_html( $heading ); ?></h3>
				<a class="tv-related-all" href="<?php echo esc_url( $shop ); ?>"><?php echo esc_html( $all ); ?> <span aria-hidden="true">→</span></a>
			</div>
		<?php endif; ?>

		<?php get_flatsome_repeater_start( $repeater ); ?>
		<?php
		foreach ( $related_products as $related_product ) :
			$post_object = get_post( $related_product->get_id() );
			setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
			wc_get_template_part( 'content', 'product' );
		endforeach;
		?>
		<?php get_flatsome_repeater_end( $repeater ); ?>
	</div>
	<?php
endif;

wp_reset_postdata();
