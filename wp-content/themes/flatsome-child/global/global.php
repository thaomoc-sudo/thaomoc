<?php 


require_once get_stylesheet_directory() . '/templates/my-single-post-zbizworld.php';

require_once get_stylesheet_directory() . '/templates/my-archive-post-zbizworld.php';

require_once get_stylesheet_directory() . '/inc/home/my-home-zbizworld.php';

require_once get_stylesheet_directory() . '/inc/shortocdes/my-tab-with-image.php';




function zbizworld_enqueue_homepage_style() {

    // Site typography is Roboto, enqueued from functions.php.


    $tv_page = is_front_page() || ( function_exists( 'is_shop' ) && is_shop() ) || is_page( array( 7251, 7253, 'gioi-thieu', 'about-us', 'giay-phep-kinh-doanh', 'giai-thuong', 'lien-he', 'trang-chu', 'song-khoe', 'san-pham', 'daythang' ) );
    if ( $tv_page ) {
        wp_enqueue_style(
            'zbizworld-home-style',
            get_stylesheet_directory_uri() . '/assets/css/pages/my-home.css',
            array('flatsome-main'),
            filemtime( get_stylesheet_directory() . '/assets/css/pages/my-home.css' )
        );
    }


    global $wp;

    $request = trim( $wp->request, '/' );
    $is_blog_root  = ( $request === 'blog' || $request === 'song-khoe' || $request === 'en/song-khoe' );
    $is_blog_paged = preg_match( '#^(en/)?(blog|song-khoe)/page/\d+#', $request );
    $is_category   = is_category();

    if ( $is_blog_root || $is_blog_paged || $is_category || is_page( 'song-khoe' ) ) {

        wp_enqueue_style(
            'zbiz-archive-post',
            get_stylesheet_directory_uri() . '/assets/css/blogs/my-archive-post.css',
            array('flatsome-main'),
            filemtime( get_stylesheet_directory() . '/assets/css/blogs/my-archive-post.css' )
        );
    }

    
    if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() ) ) {
        wp_enqueue_style(
            'thai-van-archive-product',
            get_stylesheet_directory_uri() . '/assets/css/plugins/woocommerce/my-archive-product.css',
            array( 'flatsome-main' ),
            filemtime( get_stylesheet_directory() . '/assets/css/plugins/woocommerce/my-archive-product.css' )
        );
    }

    if ( function_exists( 'is_product' ) && is_product() ) {
        wp_enqueue_style(
            'thai-van-single-product',
            get_stylesheet_directory_uri() . '/assets/css/plugins/woocommerce/my-single-product.css',
            array( 'flatsome-main' ),
            filemtime( get_stylesheet_directory() . '/assets/css/plugins/woocommerce/my-single-product.css' )
        );
    }

    if ( is_single() ) {
        wp_enqueue_style(
            'zbiz-single-post',
            get_stylesheet_directory_uri() . '/assets/css/blogs/my-single-post.css',
            array('flatsome-main'),
            filemtime( get_stylesheet_directory() . '/assets/css/blogs/my-single-post.css' )
        );
    }

    // if ( is_page( 'website' ) ) {

    //     wp_enqueue_style(
    //         'zbiz-website',
    //         get_stylesheet_directory_uri() . '/assets/css/my-website.css',
    //         array( 'flatsome-main' ),
    //         filemtime( get_stylesheet_directory() . '/assets/css/my-website.css' )
    //     );

    // } 




    // if ( str_contains( $_SERVER['REQUEST_URI'], '/du-an/' ) ) {

    //     wp_enqueue_style(
    //         'zbiz-du-an',
    //         get_stylesheet_directory_uri() . '/assets/css/my-du-an.css',
    //         array( 'flatsome-main' ),
    //         filemtime( get_stylesheet_directory() . '/assets/css/my-du-an.css' )
    //     );

    // }




}
add_action( 'wp_enqueue_scripts', 'zbizworld_enqueue_homepage_style', 20 );


/**
 * Preconnect tới Google Fonts để giảm thời gian DNS lookup
 */
add_filter( 'wp_resource_hints', 'zbiz_resource_hints', 10, 2 );
function zbiz_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin' => '',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
    }
    return $urls;
}


/**
* Cho phép upload file webp
**/

// Cho phép upload WebP

// Force sử dụng GD Library
add_filter( 'wp_image_editors', function() {
    return array( 'WP_Image_Editor_GD' );
});


function allow_webp_upload( $mimes ) {
    $mimes['webp'] = 'image/webp';
    return $mimes;
}
add_filter( 'upload_mimes', 'allow_webp_upload' );

// Hiển thị thumbnail WebP trong Media Library
function webp_is_displayable( $result, $path ) {
    if ( $result === false ) {
        $displayable_image_types = array( IMAGETYPE_WEBP );
        $info = @getimagesize( $path );
        if ( ! empty( $info ) && in_array( $info[2], $displayable_image_types ) ) {
            $result = true;
        }
    }
    return $result;
}
add_filter( 'file_is_displayable_image', 'webp_is_displayable', 10, 2 );