<?php
// Add custom Theme Functions here

/**
 * Enqueue theme CSS & JS với version dựa trên file modification time
 */
add_action( 'wp_enqueue_scripts', function() {

    // Typography for every public-facing template, including Flatsome UX Blocks.
    wp_enqueue_style(
        'thai-van-roboto',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Roboto+Condensed:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
        array(),
        null
    );

    $css_file = get_stylesheet_directory() . '/assets/css/main.css';
    $js_file  = get_stylesheet_directory() . '/assets/js/main.js';

    wp_enqueue_style(
        'main-css',
        get_stylesheet_directory_uri() . '/assets/css/main.css',
        array(),
        file_exists( $css_file ) ? filemtime( $css_file ) : null
    );

    wp_enqueue_script(
        'main-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        array( 'jquery' ),
        file_exists( $js_file ) ? filemtime( $js_file ) : null,
        true
    );

    // Chỉ load trên trang /du-an/
    // if ( is_page( 'du-an' ) ) {

    //     $du_an_js_file = get_stylesheet_directory() . '/assets/js/my-du-an.js';
    //     $du_an_css_file = get_stylesheet_directory() . '/css/my-du-an-slider.css';

    //     wp_enqueue_style(
    //         'my-du-an-slider',
    //         get_stylesheet_directory_uri() . '/assets/css/my-du-an-slider.css',
    //         array(),
    //         file_exists( $du_an_css_file ) ? filemtime( $du_an_css_file ) : null
    //     );

    //     wp_enqueue_script(
    //         'my-du-an',
    //         get_stylesheet_directory_uri() . '/js/my-du-an.js',
    //         array( 'jquery' ),
    //         file_exists( $du_an_js_file ) ? filemtime( $du_an_js_file ) : null,
    //         true
    //     );
    // }

} );

/**
 * Language switcher for the Header UX Block.
 *
 * Insert [thai_van_language_switcher] into the Flatsome Header/UX Block. It
 * uses Polylang URLs at runtime, so each option points to the translation of
 * the currently viewed page rather than to a hard-coded URL.
 */
add_shortcode( 'thai_van_language_switcher', function() {
    if ( ! function_exists( 'pll_the_languages' ) ) {
        return '';
    }

    $languages = pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0 ) );
    if ( empty( $languages ) || ! is_array( $languages ) ) {
        return '';
    }

    $output = '<nav class="thai-van-language-switcher" aria-label="Language selector">';
    foreach ( $languages as $language ) {
        $code   = isset( $language['slug'] ) ? strtoupper( $language['slug'] ) : '';
        $url    = isset( $language['url'] ) ? $language['url'] : '';
        $active = ! empty( $language['current_lang'] );

        if ( $active || empty( $url ) ) {
            $output .= '<span class="is-active" aria-current="page">' . esc_html( $code ) . '</span>';
        } else {
            $output .= '<a href="' . esc_url( $url ) . '">' . esc_html( $code ) . '</a>';
        }
    }
    $output .= '</nav>';

    return $output;
} );

/**
 * Register editable interface strings in Languages > Translations.
 */
add_action( 'init', function() {
    if ( ! function_exists( 'pll_register_string' ) ) {
        return;
    }

    $strings = array(
        'menu_home'           => 'Home',
        'menu_about'          => 'About us',
        'menu_products'       => 'Products',
        'menu_healthy_living' => 'Healthy Living',
        'menu_contact'        => 'Contact',
        'button_view_details' => 'View details',
        'button_read_article' => 'Read article',
    );

    foreach ( $strings as $name => $string ) {
        pll_register_string( $name, $string, 'Thai Van interface', true );
    }
} );


/**
 * Preload critical fonts – chỉ preload 2 weights quan trọng nhất
 */
// add_action( 'wp_head', function() {
//     $font_dir = get_stylesheet_directory_uri() . '/fonts';
    
//     // Chỉ preload Regular và Semibold (dùng nhiều nhất)
//     $fonts = array(
//         'SF-Pro-Display-Regular.woff2',
//         'SF-Pro-Display-Semibold.woff2',
//     );
    
//     foreach ( $fonts as $font ) {
//         $font_path = get_stylesheet_directory() . '/fonts/' . $font;
//         if ( file_exists( $font_path ) ) {
//             echo '<link rel="preload" href="' . esc_url( $font_dir . '/' . $font ) . '" as="font" type="font/woff2" crossorigin="anonymous">' . "\n";
//         }
//     }
// }, 1 );


/**
 * Xóa emoji scripts/styles mặc định WordPress (WP Rocket có thể đã làm)
 */
add_action( 'init', function() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
});


/**
 * Xóa query strings từ static resources (cải thiện caching)
 */
add_filter( 'script_loader_src', 'zbiz_remove_script_version', 15, 1 );
add_filter( 'style_loader_src', 'zbiz_remove_script_version', 15, 1 );
function zbiz_remove_script_version( $src ) {
    if ( strpos( $src, 'ver=' ) && false === strpos( $src, 'flatsome-child' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}


require_once get_stylesheet_directory() . '/global/global.php';
require_once get_stylesheet_directory() . '/inc/thai-van/runtime.php';

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'thai-van-type',
		get_stylesheet_directory_uri() . '/assets/css/typography.css',
		array( 'flatsome-main' ),
		filemtime( get_stylesheet_directory() . '/assets/css/typography.css' )
	);
}, 100 );
