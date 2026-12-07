<?php

/**
 * Thêm các ảnh đại diện, comment, trái tim ở giữa ảnh đại diện
 * và content bài viết
 * trong danh sách bài viết
 */

add_action( 'flatsome_blog_post_before', 'zbiz_show_category_only_blog_archive' );
function zbiz_show_category_only_blog_archive() {

    global $wp;

    $is_blog_root  = ( trim( $wp->request, '/' ) === 'blog' );
    $is_blog_paged = preg_match( '#^blog/page/\d+#', trim( $wp->request, '/' ) );
    $is_category   = is_category();

    if ( $is_blog_root || $is_blog_paged || $is_category ) {

        $categories = get_the_category();
        if ( empty( $categories ) ) return;

        // Lấy category đầu tiên
        $category     = $categories[0];
        $category_url = get_category_link( $category->term_id );
        ?>
        <div class="blogpost__category">
            <a href="<?php echo esc_url( $category_url ); ?>">
                <?php echo esc_html( $category->name ); ?>
            </a>
        </div>
        <?php
    }
}
