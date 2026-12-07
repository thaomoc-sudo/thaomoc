<?php
/**
 * Single posts use the Thai Van article hero. Archives keep the parent header.
 *
 * @package Flatsome Child
 */

if ( ! is_singular( 'post' ) ) {
	include get_template_directory() . '/template-parts/posts/partials/entry-header.php';
	return;
}

$lang       = function_exists( 'pll_current_language' ) ? pll_current_language() : 'vi';
$home       = 'en' === $lang ? home_url( '/en/' ) : home_url( '/' );
$blog       = 'en' === $lang ? home_url( '/en/song-khoe/' ) : home_url( '/song-khoe/' );
$home_label = 'en' === $lang ? 'Home' : 'Trang chủ';
$blog_label = 'en' === $lang ? 'Healthy living' : 'Sống khỏe';
$cats       = get_the_category();
$cat        = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
$text       = wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) );
$words      = preg_match_all( '/\S+/u', $text );
$minutes    = max( 3, (int) ceil( $words / 180 ) );
$read       = 'en' === $lang ? $minutes . ' min read' : $minutes . ' phút đọc';

if ( 'en' === $lang ) {
	$date = get_the_date( 'j F Y' );
} else {
	$months = array( 1 => 'tháng 1', 'tháng 2', 'tháng 3', 'tháng 4', 'tháng 5', 'tháng 6', 'tháng 7', 'tháng 8', 'tháng 9', 'tháng 10', 'tháng 11', 'tháng 12' );
	$date   = (int) get_the_date( 'j' ) . ' ' . $months[ (int) get_the_date( 'n' ) ] . ', ' . get_the_date( 'Y' );
}
?>
<header class="entry-header tv-post-hero">
	<div class="tv-post-hero-inner">
		<nav class="tv-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( $home ); ?>"><?php echo esc_html( $home_label ); ?></a>
			<span>/</span>
			<a href="<?php echo esc_url( $blog ); ?>"><?php echo esc_html( $blog_label ); ?></a>
			<?php if ( $cat ) : ?>
				<span>/</span>
				<span><?php echo esc_html( $cat ); ?></span>
			<?php endif; ?>
		</nav>
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<p class="tv-post-meta">
			<span><?php echo esc_html( $date ); ?></span>
			<span class="tv-dot">/</span>
			<span><?php echo esc_html( $read ); ?></span>
			<?php if ( $cat ) : ?>
				<span class="tv-dot">/</span>
				<span><?php echo esc_html( $cat ); ?></span>
			<?php endif; ?>
		</p>
	</div>
</header>
