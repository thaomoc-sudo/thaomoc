<?php
/**
 * Thai Van runtime: catalog shortcodes, sidebars and language-aware blocks.
 */

add_filter( 'pll_get_post_types', function ( $types ) {
	$types['product']              = 'product';
	$types['blocks']               = 'blocks';
	$types['wpcf7_contact_form']   = 'wpcf7_contact_form';
	return $types;
}, 10, 1 );

add_filter( 'pll_get_taxonomies', function ( $taxonomies ) {
	$taxonomies['product_cat'] = 'product_cat';
	$taxonomies['category']    = 'category';
	return $taxonomies;
}, 10, 1 );

add_filter( 'theme_mod_footer_block', 'thai_van_translate_block_mod' );
add_filter( 'theme_mod_html_shop_page_content', 'thai_van_shop_page_content' );
add_filter( 'option_woocommerce_shop_page_id', 'thai_van_translate_wc_page' );
add_filter( 'option_woocommerce_cart_page_id', 'thai_van_translate_wc_page' );

function thai_van_translate_wc_page( $page_id ) {
	if ( is_admin() || ! function_exists( 'pll_get_post' ) || ! function_exists( 'pll_current_language' ) ) {
		return $page_id;
	}
	$lang = pll_current_language();
	if ( ! $lang || 'vi' === $lang ) {
		return $page_id;
	}
	$translated = pll_get_post( (int) $page_id, $lang );
	return $translated ? (int) $translated : $page_id;
}

function thai_van_shop_page_content( $content ) {
	if ( thai_van_lang() !== 'en' || ! function_exists( 'pll_get_post' ) ) {
		return $content;
	}
	$en_id = pll_get_post( 8, 'en' );
	$page  = $en_id ? get_post( $en_id ) : null;
	if ( $page && $page->post_content ) {
		return $page->post_content;
	}
	return $content;
}

add_filter( 'wpseo_title', 'thai_van_shop_seo_title' );
add_filter( 'wpseo_metadesc', 'thai_van_shop_seo_desc' );

function thai_van_shop_seo_meta( $fallback, $key ) {
	if ( ! function_exists( 'is_shop' ) || ! is_shop() || thai_van_lang() !== 'en' || ! function_exists( 'pll_get_post' ) ) {
		return $fallback;
	}
	$en_id = pll_get_post( 8, 'en' );
	$value = $en_id ? get_post_meta( $en_id, $key, true ) : '';
	return $value ? $value : $fallback;
}

function thai_van_shop_seo_title( $title ) {
	return thai_van_shop_seo_meta( $title, '_yoast_wpseo_title' );
}

function thai_van_shop_seo_desc( $desc ) {
	return thai_van_shop_seo_meta( $desc, '_yoast_wpseo_metadesc' );
}

function thai_van_translate_block_mod( $block_id ) {
	/*
	 * Flatsome stores the Custom Footer Block setting as the UX Block slug,
	 * not its numeric post ID. Keep that value intact in wp-admin (including
	 * the Customizer) and translate it only for the public-facing preview.
	 */
	if ( is_admin() || ! is_string( $block_id ) || '' === $block_id ) {
		return $block_id;
	}

	$block = get_page_by_path( $block_id, OBJECT, 'blocks' );
	if ( ! $block ) {
		return $block_id;
	}

	$translated_id = thai_van_translated_block( $block->ID );
	if ( ! $translated_id ) {
		return $block_id;
	}

	$translated_slug = get_post_field( 'post_name', $translated_id );
	return $translated_slug ? $translated_slug : $block_id;
}

function thai_van_translated_block( $block_id ) {
	$block_id = (int) $block_id;
	if ( ! $block_id || ! function_exists( 'pll_get_post' ) || ! function_exists( 'pll_current_language' ) ) {
		return $block_id;
	}
	$translated = pll_get_post( $block_id, pll_current_language() );
	return $translated ? (int) $translated : $block_id;
}

function thai_van_lang() {
	return function_exists( 'pll_current_language' ) ? pll_current_language() : 'vi';
}

/** Add reading time inside native Flatsome Blog Posts cards on Healthy Living pages. */
function thai_van_blog_post_reading_time() {
	if ( ! is_page( array( 1824, 7267 ) ) ) {
		return;
	}

	$post = get_post();
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	$minutes_by_slug = array(
		'tinh-dau-long-nao-giu-am-mua-lanh' => 5,
		'bot-que-gia-vi-nho-loi-ich-lon'    => 4,
		'mat-ong-rung-phan-biet-va-bao-quan' => 6,
		'thao-moc-ngam-chan-giac-ngu-sau'   => 4,
	);

	if ( isset( $minutes_by_slug[ $post->post_name ] ) ) {
		$minutes = $minutes_by_slug[ $post->post_name ];
	} else {
		$content = html_entity_decode( wp_strip_all_tags( $post->post_content ), ENT_QUOTES, get_bloginfo( 'charset' ) );
		preg_match_all( '/[\\p{L}\\p{N}]+/u', $content, $words );
		$minutes = max( 1, (int) ceil( count( $words[0] ) / 200 ) );
	}

	$label = thai_van_lang() === 'en' ? 'min read' : 'phút đọc';
	printf(
		'<span class="tv-reading-time"><span class="icon-clock" aria-hidden="true"></span><span>%1$s %2$s</span></span>',
		esc_html( (string) $minutes ),
		esc_html( $label )
	);
}
add_action( 'flatsome_blog_post_after', 'thai_van_blog_post_reading_time' );

add_filter( 'woocommerce_product_add_to_cart_text', function () {
	return thai_van_lang() === 'en' ? 'View details' : 'Xem chi tiết';
} );

add_filter( 'woocommerce_product_single_add_to_cart_text', function () {
	return thai_van_lang() === 'en' ? 'Order now' : 'Đặt mua ngay';
} );

function thai_van_product_plain_title( $name ) {
	$plain = trim( preg_replace( '/\s*\([^)]*\)/', '', (string) $name ) );
	return $plain ? $plain : (string) $name;
}

function thai_van_product_spec( $product ) {
	if ( preg_match( '/\(([^)]+)\)/', $product->get_name(), $match ) ) {
		return trim( $match[1] );
	}
	$excerpt = trim( wp_strip_all_tags( $product->get_short_description() ) );
	if ( $excerpt && strlen( $excerpt ) <= 16 ) {
		return $excerpt;
	}
	return '';
}

function thai_van_product_copy( $product ) {
	$lang = thai_van_lang();
	$spec = thai_van_product_spec( $product );
	$slug = $product->get_slug();
	if ( false !== strpos( $slug, 'tinh-dau-long-nao' ) ) {
		if ( 'en' === $lang ) {
			return array(
				'caption' => 'Keep warm – breathe easy',
				'blurb'   => ( $spec ? $spec . ' bottle' : 'This bottle' ) . ' — the familiar choice for the cold season and the family\'s sleep.',
				'points'  => array(
					'Pure camphor aroma, cool and gentle',
					'Steam a room, rub lightly or add to hot water',
					'A ' . ( $spec ? $spec : 'small' ) . ' bottle that travels easily',
				),
			);
		}
		return array(
			'caption' => 'Giữ ấm – thông mũi',
			'blurb'   => 'Chai ' . ( $spec ? $spec : '' ) . ' — lựa chọn quen thuộc cho mùa lạnh và giấc ngủ của cả nhà.',
			'points'  => array(
				'Hương long não nguyên chất, the nhẹ, dễ chịu',
				'Dùng xông phòng, thoa nhẹ hoặc nhỏ vào nước nóng',
				'Chai ' . ( $spec ? $spec : '' ) . ' tiện mang theo khi đi làm, đi xa',
			),
		);
	}
	$text       = wp_strip_all_tags( $product->get_description() );
	$parts      = preg_split( "/\n+/", trim( $text ) );
	$blurb      = isset( $parts[0] ) ? wp_trim_words( $parts[0], 32, '…' ) : '';
	return array(
		'caption' => '',
		'blurb'   => $blurb,
		'points'  => array(),
	);
}

add_action( 'woocommerce_before_single_product', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product ) {
		return;
	}
	$lang  = thai_van_lang();
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$home  = 'en' === $lang ? home_url( '/en/' ) : home_url( '/' );
	$shop  = 'en' === $lang ? home_url( '/en/san-pham/' ) : home_url( '/san-pham/' );
	$home_label = 'en' === $lang ? 'Home' : 'Trang chủ';
	$shop_label = 'en' === $lang ? 'Products' : 'Sản phẩm';
	echo '<section class="tv-product-hero"><div class="tv-product-hero-inner">';
	echo '<nav class="tv-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( $home ) . '">' . esc_html( $home_label ) . '</a><span>/</span><a href="' . esc_url( $shop ) . '">' . esc_html( $shop_label ) . '</a><span>/</span><span>' . esc_html( thai_van_product_plain_title( $product->get_name() ) ) . '</span></nav>';
	if ( $cat ) {
		echo '<p class="tv-eyebrow">' . esc_html( $cat ) . '</p>';
	}
	echo '<h1>' . esc_html( thai_van_product_plain_title( $product->get_name() ) ) . '</h1>';
	echo '</div></section>';
}, 12 );

add_action( 'woocommerce_before_single_product_summary', function () {
	if ( ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product ) {
		return;
	}
	$copy = thai_van_product_copy( $product );
	$spec = thai_van_product_spec( $product );
	$left = $copy['caption'];
	if ( ! $left ) {
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		$left  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	}
	echo '<div class="tv-gallery-caption"><span>' . esc_html( $left ) . '</span><span>' . esc_html( $spec ) . '</span></div>';
}, 30 );

add_action( 'woocommerce_single_product_summary', function () {
	if ( ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product ) {
		return;
	}
	$lang  = thai_van_lang();
	$copy  = thai_van_product_copy( $product );
	$spec  = thai_van_product_spec( $product );
	$price = 'en' === $lang ? 'Contact' : 'Liên hệ';
	$price_label = 'en' === $lang ? 'Price' : 'Giá bán';
	$price_note  = 'en' === $lang ? '(quoted by quantity)' : '(báo giá theo số lượng)';
	echo '<div class="tv-buy">';
	if ( $spec ) {
		echo '<p class="tv-buy-spec">' . esc_html( $spec ) . '</p>';
	}
	echo '<h2 class="tv-buy-title">' . esc_html( thai_van_product_plain_title( $product->get_name() ) ) . '</h2>';
	if ( $copy['blurb'] ) {
		echo '<p class="tv-buy-blurb">' . esc_html( $copy['blurb'] ) . '</p>';
	}
	echo '<div class="tv-price-row"><span>' . esc_html( $price_label ) . '</span><strong>' . esc_html( $price ) . '</strong><em>' . esc_html( $price_note ) . '</em></div>';
	if ( $copy['points'] ) {
		echo '<ul class="tv-checks">';
		foreach ( $copy['points'] as $point ) {
			echo '<li>' . thai_van_icon_svg( 'check' ) . '<span>' . esc_html( $point ) . '</span></li>';
		}
		echo '</ul>';
	}
	echo '</div>';
}, 21 );

add_action( 'woocommerce_single_product_summary', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$label = thai_van_lang() === 'en' ? 'Call now 0906 468 785' : 'Gọi ngay 0906 468 785';
	echo '<a class="button tv-call-now" href="tel:0906468785">' . thai_van_icon_svg( 'phone' ) . esc_html( $label ) . '</a>';
}, 29 );

add_action( 'woocommerce_single_product_summary', function () {
	if ( ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product ) {
		return;
	}
	$lang    = thai_van_lang();
	$label   = 'en' === $lang ? 'Order now' : 'Đặt mua ngay';
	$contact = 'en' === $lang ? home_url( '/en/lien-he/' ) : home_url( '/lien-he/' );
	$note    = 'en' === $lang
		? 'Order by hotline or Zalo 0906 468 785. Thai Van delivers nationwide. Pay when you receive the goods.'
		: 'Đặt hàng qua hotline hoặc Zalo 0906 468 785. Thái Vân giao hàng toàn quốc, thanh toán khi nhận hàng.';
	$url = add_query_arg( 'sp', $product->get_slug(), $contact );
	echo '<a class="button tv-order" href="' . esc_url( $url ) . '">' . thai_van_icon_svg( 'shopping-bag' ) . esc_html( $label ) . '</a>';
	echo '<p class="tv-order-note">' . esc_html( $note ) . '</p>';
}, 31 );

add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['title'] = thai_van_lang() === 'en' ? 'Product description' : 'Mô tả sản phẩm';
	}
	unset( $tabs['reviews'] );
	return $tabs;
}, 98 );

add_filter( 'woocommerce_product_related_products_heading', function () {
	return thai_van_lang() === 'en' ? 'Related products' : 'Sản phẩm cùng nhóm';
} );

add_filter( 'theme_mod_related_products', function ( $value ) {
	return ( function_exists( 'is_product' ) && is_product() ) ? 'grid' : $value;
} );

add_filter( 'theme_mod_related_products_pr_row', function ( $value ) {
	return ( function_exists( 'is_product' ) && is_product() ) ? 3 : $value;
} );

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
	return $args;
} );

add_action( 'woocommerce_after_shop_loop_item', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$label = thai_van_lang() === 'en' ? 'View details' : 'Xem chi tiết';
	echo '<a class="button tv-loop-more" href="' . esc_url( get_permalink() ) . '">' . esc_html( $label ) . ' <span aria-hidden="true">→</span></a>';
}, 15 );

/**
 * Output product short description directly beneath the product title in Flatsome/WooCommerce loops.
 */
function thai_van_loop_product_short_description() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$excerpt = trim( wp_strip_all_tags( $product->get_short_description() ) );
	if ( '' === $excerpt ) {
		return;
	}
	printf( '<p class="tv-product-short-desc">%s</p>', esc_html( $excerpt ) );
}
add_action( 'woocommerce_shop_loop_item_title', 'thai_van_loop_product_short_description', 15 );

/**
 * Add localized Featured / Nổi bật badge on featured WooCommerce products outside single-product related loops.
 */
function thai_van_loop_featured_badge( $text, $post, $product, $badge_style ) {
	if ( ( function_exists( 'is_product' ) && is_product() ) || ! $product instanceof WC_Product || ! $product->is_featured() ) {
		return $text;
	}
	$label = thai_van_lang() === 'en' ? 'Featured' : 'Nổi bật';
	return $text . '<div class="callout badge tv-featured-badge"><div class="badge-inner">' . esc_html( $label ) . '</div></div>';
}
add_filter( 'flatsome_product_labels', 'thai_van_loop_featured_badge', 10, 4 );

/**
 * Render "View details / Xem chi tiết" CTA inside product cards outside single-product related loops.
 */
function thai_van_loop_product_details_button() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$label = thai_van_lang() === 'en' ? 'View details' : 'Xem chi tiết';
	printf(
		'<div class="tv-loop-action"><a class="button primary tv-btn-arrow tv-loop-more" href="%s">%s</a></div>',
		esc_url( get_permalink( $product->get_id() ) ),
		esc_html( $label )
	);
}
add_action( 'flatsome_product_box_after', 'thai_van_loop_product_details_button', 30 );

add_filter( 'wpseo_breadcrumb_links', function ( $links ) {
	if ( thai_van_lang() === 'en' && isset( $links[0]['text'] ) ) {
		$links[0]['text'] = 'Home';
	}
	return $links;
} );

add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$block = thai_van_translated_block( 6936 );
	$side  = do_shortcode( '[block id="' . $block . '"]' );
	$back  = thai_van_lang() === 'en' ? 'All articles' : 'Tất cả bài viết';
	$blog  = thai_van_lang() === 'en' ? home_url( '/en/song-khoe/' ) : home_url( '/song-khoe/' );
	$image = get_the_post_thumbnail( get_the_ID(), 'large', array( 'class' => 'tv-post-cover' ) );
	$link  = '<p class="tv-back"><a href="' . esc_url( $blog ) . '">' . thai_van_icon_svg( 'arrow-left' ) . esc_html( $back ) . '</a></p>';
	return '<div class="tv-single-post"><div class="tv-single-main">' . $image . $content . $link . '</div><aside class="tv-single-side">' . $side . '</aside></div>';
}, 12 );

add_action( 'woocommerce_after_single_product_summary', function () {
	if ( ! is_product() ) {
		return;
	}
	$block = thai_van_translated_block( 6934 );
	echo '<aside class="tv-product-sidebar">' . do_shortcode( '[block id="' . $block . '"]' ) . '</aside>';
}, 8 );

add_filter( 'body_class', function ( $classes ) {
	if ( ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return $classes;
	}

	$category = isset( $_GET['danh-muc'] ) ? sanitize_title( wp_unslash( $_GET['danh-muc'] ) ) : '';
	if ( in_array( $category, array( 'tinh-dau', 'que', 'mat-ong', 'cham-soc' ), true ) ) {
		$classes[] = 'tv-category-' . $category;
	}

	return $classes;
} );

add_shortcode( 'thai_van_products', function () {
	$lang = thai_van_lang();
	$map  = array(
		'tinh-dau'  => $lang === 'en' ? 'essential-oils' : 'tinh-dau',
		'que'       => $lang === 'en' ? 'cinnamon-powder' : 'que',
		'mat-ong'   => $lang === 'en' ? 'wild-honey' : 'mat-ong',
		'cham-soc'  => $lang === 'en' ? 'body-care' : 'cham-soc',
	);
	$selected = isset( $_GET['danh-muc'] ) ? sanitize_title( wp_unslash( $_GET['danh-muc'] ) ) : '';
	$slug     = isset( $map[ $selected ] ) ? $map[ $selected ] : '';

	$args = array(
		'status' => 'publish',
		'limit'  => 40,
		'lang'   => $lang,
		'return' => 'objects',
	);
	if ( $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term ) {
			$args['category'] = array( $slug );
		}
	}
	if ( function_exists( 'pll_current_language' ) ) {
		$args['lang'] = $lang;
	}
	$products = function_exists( 'wc_get_products' ) ? wc_get_products( $args ) : array();
	if ( function_exists( 'pll_current_language' ) ) {
		$products = array_values( array_filter( $products, function ( $product ) use ( $lang ) {
			$post_lang = pll_get_post_language( $product->get_id() );
			return ! $post_lang || $post_lang === $lang;
		} ) );
	}

	$button  = $lang === 'en' ? 'View details' : 'Xem chi tiết';
	$badge   = $lang === 'en' ? 'Featured' : 'Nổi bật';
	$heading = $lang === 'en' ? 'All products' : 'Tất cả sản phẩm';
	$lead    = $lang === 'en' ? 'Choose natural herbal products that suit your family\'s daily care.' : 'Lựa chọn những sản phẩm thảo mộc thiên nhiên phù hợp với nhu cầu chăm sóc sức khỏe của gia đình bạn.';
	$search  = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	$sort    = isset( $_GET['sap-xep'] ) ? sanitize_key( wp_unslash( $_GET['sap-xep'] ) ) : '';
	$base    = $lang === 'en' ? home_url( '/en/san-pham' ) : home_url( '/san-pham' );
	if ( $search ) {
		$products = array_values( array_filter( $products, function ( $product ) use ( $search ) {
			return false !== stripos( $product->get_name(), $search );
		} ) );
	}
	if ( 'ten' === $sort ) {
		usort( $products, function ( $a, $b ) {
			return strcasecmp( $a->get_name(), $b->get_name() );
		} );
	}
	$featured = array( 'tinh-dau-long-nao-cao-cap', 'tinh-dau-que-treo-xe', 'bo-que-cao-cap', 'bot-que-thao-duoc-cao-cap' );
	$chips    = $lang === 'en'
		? array( '' => 'All products', 'tinh-dau' => 'Essential oils', 'que' => 'Cinnamon', 'mat-ong' => 'Wild honey', 'cham-soc' => 'Body care' )
		: array( '' => 'Tất cả sản phẩm', 'tinh-dau' => 'Tinh dầu', 'que' => 'Quế & bột quế', 'mat-ong' => 'Mật ong rừng', 'cham-soc' => 'Chăm sóc cơ thể' );
	$html  = '<div class="tv-shop-board"><h2>' . esc_html( $heading ) . '</h2><p class="tv-lead">' . esc_html( $lead ) . '</p><div class="tv-chip-row">';
	foreach ( $chips as $key => $label ) {
		$url   = $key ? add_query_arg( 'danh-muc', $key, $base ) : $base;
		$class = $selected === $key ? ' class="is-active"' : '';
		$html .= '<a' . $class . ' href="' . esc_url( $url ) . '">' . thai_van_icon_svg( 'leaf' ) . esc_html( $label ) . '</a>';
	}
	$count_label = $lang === 'en' ? count( $products ) . ' products' : count( $products ) . ' sản phẩm';
	$html .= '</div><form class="tv-shop-tools" method="get" action="' . esc_url( $base ) . '">';
	if ( $selected ) {
		$html .= '<input type="hidden" name="danh-muc" value="' . esc_attr( $selected ) . '">';
	}
	$html .= '<label class="tv-search">' . thai_van_icon_svg( 'search' ) . '<input type="search" name="q" value="' . esc_attr( $search ) . '" placeholder="' . esc_attr( $lang === 'en' ? 'Search products...' : 'Tìm sản phẩm theo tên...' ) . '"></label>';
	$html .= '<span class="tv-result">' . esc_html( $count_label ) . '</span>';
	$html .= '<select name="sap-xep" onchange="this.form.submit()"><option value="">' . esc_html( $lang === 'en' ? 'Newest' : 'Mới nhất' ) . '</option><option value="ten"' . selected( $sort, 'ten', false ) . '>' . esc_html( $lang === 'en' ? 'Name' : 'Tên' ) . '</option></select></form>';
	$html .= '<div class="tv-feature-grid tv-shop-grid">';
	foreach ( $products as $product ) {
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
		$img   = get_the_post_thumbnail_url( $product->get_id(), 'large' );
		$url   = get_permalink( $product->get_id() );
		$slug  = $product->get_slug();
		$spec  = '';
		if ( preg_match( '/\(([^)]+)\)/', $product->get_name(), $match ) ) {
			$spec = $match[1];
		}
		$html .= '<article class="tv-feature-card">';
		$html .= '<a class="tv-feature-media" href="' . esc_url( $url ) . '">';
		if ( in_array( $slug, $featured, true ) ) {
			$html .= '<span class="tv-badge">' . esc_html( $badge ) . '</span>';
		}
		$html .= '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( $product->get_name() ) . '"></a>';
		$html .= '<div class="tv-feature-body"><span class="tv-chip">' . thai_van_icon_svg( 'leaf' ) . esc_html( $cat ) . '</span>';
		$html .= '<h3><a href="' . esc_url( $url ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
		$html .= '<p class="tv-spec">' . esc_html( $spec ) . '</p>';
		$html .= '<a class="tv-more" href="' . esc_url( $url ) . '">' . esc_html( $button ) . thai_van_icon_svg( 'arrow-right' ) . '</a></div></article>';
	}
	$html .= '</div></div>';
	return $html;
} );

add_shortcode( 'thai_van_product_sidebar', function () {
	$lang  = thai_van_lang();
	$base  = $lang === 'en' ? home_url( '/en/san-pham' ) : home_url( '/san-pham' );
	$items = $lang === 'en'
		? array(
			''         => 'All products',
			'tinh-dau' => 'Essential oils',
			'que'      => 'Cinnamon & cinnamon powder',
			'mat-ong'  => 'Wild honey',
			'cham-soc' => 'Body care',
		)
		: array(
			''         => 'Tất cả sản phẩm',
			'tinh-dau' => 'Tinh dầu',
			'que'      => 'Quế & bột quế',
			'mat-ong'  => 'Mật ong rừng',
			'cham-soc' => 'Chăm sóc cơ thể',
		);
	$current = isset( $_GET['danh-muc'] ) ? sanitize_title( wp_unslash( $_GET['danh-muc'] ) ) : '';
	$title   = $lang === 'en' ? 'Product categories' : 'Danh mục sản phẩm';
	$cta     = $lang === 'en' ? 'For the health of every family' : 'Vì sức khỏe của mọi gia đình';
	$more    = $lang === 'en' ? 'Learn more' : 'Tìm hiểu thêm';
	$about   = $lang === 'en' ? home_url( '/en/gioi-thieu' ) : home_url( '/gioi-thieu' );
	$icons   = array( '' => 'layout-grid', 'tinh-dau' => 'droplets', 'que' => 'flame', 'mat-ong' => 'hexagon', 'cham-soc' => 'heart-pulse' );
	$slugs   = array(
		''         => '',
		'tinh-dau' => $lang === 'en' ? 'essential-oils' : 'tinh-dau',
		'que'      => $lang === 'en' ? 'cinnamon-powder' : 'que',
		'mat-ong'  => $lang === 'en' ? 'wild-honey' : 'mat-ong',
		'cham-soc' => $lang === 'en' ? 'body-care' : 'cham-soc',
	);
	$html = '<div class="tv-cat-box"><h3>' . thai_van_icon_svg( 'layout-grid' ) . esc_html( $title ) . '</h3>';
	foreach ( $items as $key => $label ) {
		$url   = $key ? add_query_arg( 'danh-muc', $key, $base ) : $base;
		$class = $current === $key ? ' class="is-active"' : '';
		$count = thai_van_catalog_count( $lang, $slugs[ $key ] );
		$html .= '<a' . $class . ' href="' . esc_url( $url ) . '"><span>' . thai_van_icon_svg( $icons[ $key ] ) . esc_html( $label ) . '</span><span>' . (int) $count . ' ' . thai_van_icon_svg( 'chevron-right' ) . '</span></a>';
	}
	$html .= '</div><div class="tv-side-promo"><span class="tv-icon-circle">' . thai_van_icon_svg( 'leaf' ) . '</span><h3>' . esc_html( $cta ) . '</h3><a href="' . esc_url( $about ) . '">' . esc_html( $more ) . ' ' . thai_van_icon_svg( 'arrow-right' ) . '</a></div>';
	return $html;
} );

function thai_van_catalog_count( $lang, $cat_slug ) {
	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'lang'           => $lang,
	);
	if ( $cat_slug ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $cat_slug,
			),
		);
	}
	return count( get_posts( $args ) );
}

function thai_van_icon_svg( $name ) {
	$icons = array(
		'leaf'          => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
		'shield-check'  => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'award'         => '<path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/>',
		'heart-pulse'   => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/>',
		'arrow-right'   => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'arrow-left'    => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
		'calendar-days' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/>',
		'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'          => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'map-pin'       => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'globe'         => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
		'message'       => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
		'send'          => '<path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/>',
		'trophy'        => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>',
		'users'         => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'star'          => '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>',
		'gem'           => '<path d="M6 3h12l4 6-10 13L2 9Z"/><path d="M11 3 8 9l4 13 4-13-3-6"/><path d="M2 9h20"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
		'layout-grid'   => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
		'droplets'      => '<path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/>',
		'flame'         => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
		'hexagon'       => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>',
		'search'        => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'factory'       => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/>',
		'handshake'     => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.79 0l2.96 2.66"/><path d="m18 15-2-2"/><path d="m15 18-2-2"/>',
		'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'zoom-in'       => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/>',
		'building'      => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
		'info'          => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
		'check'         => '<path d="M20 6 9 17l-5-5"/>',
		'shopping-bag'  => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
	);
	if ( 'zalo' === $name ) {
		return '<svg class="tv-svg tv-svg-zalo" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.1 2C6.6 2 2.2 6.1 2.2 11.1c0 2.7 1.4 5.1 3.6 6.7l-.8 3.7 3.9-1.5c1 .3 2 .5 3.1.5 5.5 0 9.9-4.1 9.9-9.1S17.6 2 12.1 2zm-1.7 6.4H8.1V7.1h2.3V5.8H8.1V4.6h3.8v6.1h-1.5V8.4zm5.8 2.3h-1.4l-2-2.8v2.8h-1.4V4.6h1.4l2 2.7V4.6h1.4v6.1z"/></svg>';
	}
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="tv-svg tv-svg-' . esc_attr( $name ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}

add_shortcode( 'tv_icon', function ( $atts ) {
	$atts = shortcode_atts( array( 'name' => 'leaf' ), $atts, 'tv_icon' );
	return thai_van_icon_svg( sanitize_key( $atts['name'] ) );
} );

function thai_van_post_in_lang( $slug, $type, $lang ) {
	$posts = get_posts( array(
		'name'           => $slug,
		'post_type'      => $type,
		'post_status'    => 'publish',
		'posts_per_page' => 5,
		'lang'           => '',
	) );
	foreach ( $posts as $post ) {
		$post_lang = function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $post->ID ) : 'vi';
		if ( $post_lang === $lang ) {
			return $post;
		}
	}
	return $posts ? $posts[0] : null;
}

add_shortcode( 'thai_van_related_posts', function () {
	$lang  = thai_van_lang();
	$slugs = array(
		'tinh-dau-long-nao-giu-am-mua-lanh',
		'bot-que-gia-vi-nho-loi-ich-lon',
		'mat-ong-rung-phan-biet-va-bao-quan',
		'thao-moc-ngam-chan-giac-ngu-sau',
	);
	$html  = '';
	$count = 0;
	foreach ( $slugs as $slug ) {
		if ( $count >= 3 ) {
			break;
		}
		$post = thai_van_post_in_lang( $slug, 'post', $lang );
		if ( ! $post || (int) $post->ID === (int) get_the_ID() ) {
			continue;
		}
		$terms = get_the_terms( $post->ID, 'category' );
		$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
		$img   = get_the_post_thumbnail_url( $post->ID, 'medium' );
		$html .= '<a class="tv-related-item" href="' . esc_url( get_permalink( $post ) ) . '">';
		if ( $img ) {
			$html .= '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( get_the_title( $post ) ) . '">';
		}
		$html .= '<span><span class="tv-eyebrow">' . esc_html( $cat ) . '</span><strong>' . esc_html( get_the_title( $post ) ) . '</strong></span></a>';
		$count++;
	}
	return $html;
} );

/* Legacy implementation retained as reference; the shortcode is no longer registered or used.
add_shortcode( 'thai_van_blog_board', function () {
	$lang  = thai_van_lang();
	$order = array(
		'tinh-dau-long-nao-giu-am-mua-lanh',
		'bot-que-gia-vi-nho-loi-ich-lon',
		'mat-ong-rung-phan-biet-va-bao-quan',
		'thao-moc-ngam-chan-giac-ngu-sau',
	);
	$reads = array(
		'tinh-dau-long-nao-giu-am-mua-lanh'  => 5,
		'bot-que-gia-vi-nho-loi-ich-lon'     => 4,
		'mat-ong-rung-phan-biet-va-bao-quan' => 4,
		'thao-moc-ngam-chan-giac-ngu-sau'    => 4,
	);
	$posts = array();
	foreach ( $order as $slug ) {
		$post = thai_van_post_in_lang( $slug, 'post', $lang );
		if ( $post ) {
			$posts[] = $post;
		}
	}
	$more = get_posts( array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 4,
		'lang'           => $lang,
		'post__not_in'   => wp_list_pluck( $posts, 'ID' ),
	) );
	$posts = array_merge( $posts, $more );
	if ( ! $posts ) {
		return '';
	}
	$read_label = $lang === 'en' ? 'min read' : 'phút đọc';
	$button     = $lang === 'en' ? 'Read article' : 'Đọc bài viết';
	$first      = array_shift( $posts );
	$minutes    = isset( $reads[ $first->post_name ] ) ? $reads[ $first->post_name ] : 4;
	$terms      = get_the_terms( $first->ID, 'category' );
	$cat        = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$url        = get_permalink( $first );
	$img        = get_the_post_thumbnail_url( $first->ID, 'large' );
	$excerpt    = wp_trim_words( wp_strip_all_tags( $first->post_content ), 28, '…' );
	$html       = '<article class="tv-blog-feature"><a class="tv-blog-feature-media" href="' . esc_url( $url ) . '"><img src="' . esc_url( $img ) . '" alt="' . esc_attr( get_the_title( $first ) ) . '"></a><div><span class="tv-chip">' . thai_van_icon_svg( 'leaf' ) . esc_html( $cat ) . '</span><h2><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $first ) ) . '</a></h2><p>' . esc_html( $excerpt ) . '</p><p class="tv-date">' . thai_van_icon_svg( 'calendar-days' ) . esc_html( get_the_date( 'd.m.Y', $first ) ) . ' ' . thai_van_icon_svg( 'clock' ) . esc_html( $minutes . ' ' . $read_label ) . '</p><a class="tv-more" href="' . esc_url( $url ) . '">' . esc_html( $button ) . thai_van_icon_svg( 'arrow-right' ) . '</a></div></article><div class="tv-blog-list">';
	foreach ( $posts as $post ) {
		$terms   = get_the_terms( $post->ID, 'category' );
		$cat     = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
		$url     = get_permalink( $post );
		$img     = get_the_post_thumbnail_url( $post->ID, 'thumbnail' );
		$excerpt = wp_trim_words( wp_strip_all_tags( $post->post_content ), 22, '…' );
		$minutes = isset( $reads[ $post->post_name ] ) ? $reads[ $post->post_name ] : 4;
		$html   .= '<article class="tv-blog-row"><a href="' . esc_url( $url ) . '"><img src="' . esc_url( $img ) . '" alt=""></a><div><span class="tv-chip">' . esc_html( $cat ) . '</span><h3><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h3><p>' . esc_html( $excerpt ) . '</p></div><span class="tv-date">' . thai_van_icon_svg( 'clock' ) . esc_html( $minutes . ' ' . $read_label ) . '</span></article>';
	}
	$html .= '</div>';
	return $html;
} );
*/
