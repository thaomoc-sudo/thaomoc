<?php
/**
 * MT Tabs with UX Text (Flatsome UX Builder)
 * Mỗi tab có UX Text riêng
 */

/* ==================================================
 * 1. HÀM HỖ TRỢ
 * ================================================== */

function rflatsome_ux_builder_template( $path ) {
    ob_start();
    include get_template_directory() . '/inc/builder/shortcodes/templates/' . $path;
    return ob_get_clean();
}

function rflatsome_ux_builder_thumbnail( $name ) {
    return get_template_directory_uri() . '/inc/builder/shortcodes/thumbnails/' . $name . '.svg';
}

function muatheme_com_convert_name($str) {
    $str = remove_accents($str);
    $str = preg_replace('/[^A-Za-z0-9\- ]/', '', $str);
    $str = str_replace(' ', '-', $str);
    return strtolower($str);
}

/* ==================================================
 * 2. KHAI BÁO UX BUILDER
 * ================================================== */

function rdev_ux_builder_element(){

    // TAB CHA
    add_ux_builder_shortcode('muatheme_com_tabs', array(
        'type'      => 'container',
        'name'      => __('MT Tabs with Image'),
        'category'  => __('Content'),
        'template'  => rflatsome_ux_builder_template('tabgroup.html'),
        'allow'     => array('muatheme_com_tab'),

        'children' => array(
            'draggable' => false,
            'addable_spots' => array('center'),
        ),

        'options' => array(
            'title' => array(
                'type' => 'textfield',
                'heading' => 'Tabs Title',
                'default' => '',
            ),
        ),
    ));

    // TAB CON – MỖI TAB CÓ UX TEXT RIÊNG
    add_ux_builder_shortcode('muatheme_com_tab', array(
        'type'     => 'container',
        'name'     => __('MT Tab Panel'),
        'template' => rflatsome_ux_builder_template('tab.html'),
        'require'  => array('muatheme_com_tabs'),
        'hidden'   => true,
        'wrap'     => false,

        'options' => array(
            'title' => array(
                'type' => 'textfield',
                'heading' => 'Tab Title',
                'default' => 'Tab Title',
            ),

            'img' => array(
                'type' => 'image',
                'heading' => 'Icon',
            ),

            'img_act' => array(
                'type' => 'image',
                'heading' => 'Icon Active',
            ),

            'ux_text' => array(
                'type' => 'textarea',
                'heading' => 'UX Text (hiển thị trên ảnh)',
            ),

            'text_top' => array(
                'type' => 'textfield',
                'heading' => 'Text Top',
                'default' => '50%',
            ),

            'text_left' => array(
                'type' => 'textfield',
                'heading' => 'Text Left',
                'default' => '50%',
            ),
        ),
    ));
}
add_action('ux_builder_setup', 'rdev_ux_builder_element');

/* ==================================================
 * 3. SHORTCODE TAB CHA (RENDER)
 * ================================================== */

function muatheme_com_tab_func($params, $content = null){

    $GLOBALS['tabs'] = array();
    $GLOBALS['tab_count'] = 0;

    extract(shortcode_atts(array(
        'title' => '',
        'class' => '',
    ), $params));

    do_shortcode($content);

    $tabs_nav = array();
    $tabs_content = array();

    foreach ($GLOBALS['tabs'] as $key => $tab) {

        $active = ($key === 0) ? ' active' : '';
        $id = muatheme_com_convert_name($tab['title']);

        $tabs_nav[] = '
        <li class="tab'.$active.'">
            <a href="#tab_'.$id.'">
                '.flatsome_get_image($tab['img'], 'thumbnail').'
                '.flatsome_get_image($tab['img_act'], 'thumbnail').'
                <h3>'.$tab['title'].'</h3>
                                <div class="tab-ux-text"
                    style="top:'.$tab['text_top'].';left:'.$tab['text_left'].';">
                    '.do_shortcode($tab['ux_text']).'
                </div>
            </a>
        </li>';

        $tabs_content[] = '
        <div class="panel'.$active.'" id="tab_'.$id.'">
            <div class="tab-image-overlay">

            </div>
            '.do_shortcode($tab['content']).'
        </div>';
    }

    return '
    <div class="tabbed-content muatheme-tabs '.$class.'">
        '.($title ? '<h3 class="tabs-title">'.$title.'</h3>' : '').'
      
        <div class="tab-panels">'.implode('', $tabs_content).'</div>
          <ul class="nav">'.implode('', $tabs_nav).'</ul>
    </div>';
}

/* ==================================================
 * 4. SHORTCODE TAB CON (LƯU DỮ LIỆU)
 * ================================================== */

function muatheme_com_ux_tab($params, $content = null){

    extract(shortcode_atts(array(
        'title'     => '',
        'img'       => '',
        'img_act'   => '',
        'ux_text'   => '',
        'text_top'  => '50%',
        'text_left' => '50%',
    ), $params));

    $x = $GLOBALS['tab_count'];

    $GLOBALS['tabs'][$x] = array(
        'title'     => $title,
        'img'       => $img,
        'img_act'   => $img_act,
        'ux_text'   => $ux_text,
        'text_top'  => $text_top,
        'text_left' => $text_left,
        'content'   => $content,
    );

    $GLOBALS['tab_count']++;
}

/* ==================================================
 * 5. ĐĂNG KÝ SHORTCODE
 * ================================================== */

add_shortcode('muatheme_com_tabs', 'muatheme_com_tab_func');
add_shortcode('muatheme_com_tab', 'muatheme_com_ux_tab');
