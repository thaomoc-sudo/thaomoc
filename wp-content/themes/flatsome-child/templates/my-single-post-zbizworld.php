<?php

/**
 * Thêm các ảnh đại diện, comment, trái tim ở giữa ảnh đại diện
 * và content bài viết
 * trong danh sách bài viết
 */

function zbiz_insert_between_image_and_content( $content ) {

    // CHỈ CHẠY CHO CPT business-training
    if ( ! is_singular( 'business-training' ) ) {
        return $content;
    }

    global $post;
    if ( ! $post ) {
        return $content;
    }

    // ===== LẤY DỮ LIỆU =====
    $author_id   = $post->post_author;
    $author_name = get_the_author_meta( 'display_name', $author_id );
    $date        = get_the_date( 'd/m/Y' );
    $comment_cnt = get_comments_number();

    $categories  = get_the_category();
    $category    = $categories ? $categories[0] : null;

    // ===== HTML META =====
    $meta_html  = '<div class="singlepost-metawrap">';
    $meta_html .= '<div class="singlepost-metawrapleft">';

    // ACTIONS
    $meta_html .= '<div class="singlepost-actions">';

    if ( function_exists( 'pixfort_likes' ) ) {
        ob_start();
        pixfort_likes();
        $meta_html .= '<span class="singlelike">' . ob_get_clean() . '</span>';
    }

    $meta_html .= '
        <span class="singlecomment">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16">
                <path fill="#BBB" d="M6.1875,16 L6.1875,12.5044405 C2.784375,12.5044405 0,9.69094139 0,6.25222025 C0,2.81349911 2.784375,0 6.1875,0 L11.8125,0 C15.215625,0 18,2.81349911 18,6.25222025 C18,9.69094139 15.215625,12.5044405 11.8125,12.5044405 L10.321875,12.5044405 L6.1875,16 Z"></path>
            </svg>' . esc_html( $comment_cnt ) . '
        </span>
    </div>';

    // AUTHOR
    $custom_avatar = get_user_meta( $author_id, 'avatar', true );
    $avatar_html   = $custom_avatar
        ? '<img src="' . esc_url( $custom_avatar ) . '" class="singleauthor-avatar-img" alt="' . esc_attr( $author_name ) . '">'
        : get_avatar( $author_id, 32, '', $author_name, [ 'class' => 'singleauthor-avatar-img' ] );

    $meta_html .= '
        <div class="singlepost-author">
            <span class="singleauthor-avatar">' . $avatar_html . '</span>
            <span>' . esc_html( $author_name ) . '</span>
        </div>
    </div>';

    // RIGHT
    $meta_html .= '<div class="singlepost-metawrapright">';

    if ( $category ) {
        $meta_html .= '
            <div class="singlepost-category">
                <a href="' . esc_url( get_category_link( $category->term_id ) ) . '">
                    ' . esc_html( $category->name ) . '
                </a>
            </div>';
    }

    $meta_html .= '
        <div class="singlepost-date">
            <i class="icon-clock"></i> ' . esc_html( $date ) . '
        </div>
    </div>
</div>';

    // QUAN TRỌNG: báo Gutenberg đây là HTML block
    return '<!-- wp:html -->' . $meta_html . '<!-- /wp:html -->' . $content;
}

// CHẠY SAU GUTENBERG
add_filter( 'the_content', 'zbiz_insert_between_image_and_content', 20 );


/**
 * Hiển thị bài viết liên quan trong footer
 * File: functions.php hoặc inc/related-posts-footer.php
 */

/**
 * Hook vào footer để hiển thị bài viết liên quan
 */


/**
 * Shortcode: Related Posts for Flatsome
 * Usage: [zbiz_related_posts]
 */
function zbiz_related_posts_shortcode( $atts ) {

    // Chỉ hiển thị ở single post
    if ( ! is_single() ) {
        return '';
    }

    global $post;

    // Lấy category bài viết hiện tại
    $categories = get_the_category( $post->ID );
    if ( empty( $categories ) ) {
        return '';
    }

    $category_ids = wp_list_pluck( $categories, 'term_id' );

    // Query bài viết liên quan
    $args = array(
        'post_type'           => 'post',
        'posts_per_page'      => 6,
        'post__not_in'        => array( $post->ID ),
        'category__in'        => $category_ids,
        'orderby'             => 'rand',
        'ignore_sticky_posts' => 1,
    );

    $related_posts = new WP_Query( $args );

    if ( ! $related_posts->have_posts() ) {
        return '';
    }

    // Lấy danh sách ID
    $post_ids = wp_list_pluck( $related_posts->posts, 'ID' );

    ob_start();
    ?>
    <section class="related-posts-footer">
        <div class="container">
            <div class="related-posts-header">
                <h3 class="related-posts-title">Bài Viết Liên Quan</h3>
             
            </div>

            <div class="related-posts-content blog-carousel-posts">
                <?php
                echo do_shortcode(
                    '[blog_posts 
                        style="normal" 
                        columns="3" 
                        columns__md="1"
                        slider_nav_style="circle"
                        show_date="false" 
                        excerpt="false"
                        slider_bullets="true"
                        show_category="label" 
                        show_date="text" 
                        comments="false"
                        image_height="56.25%"
                        text_align="left"
                        ids="' . implode( ',', $post_ids ) . '"
                    ]'
                );
                ?>
            </div>
        </div>
    </section>

    <?php

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode( 'zbiz_related_posts', 'zbiz_related_posts_shortcode' );
