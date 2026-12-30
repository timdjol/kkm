<?php

require_once __DIR__ . '/template-parts/catalog-fields.php';
require_once __DIR__ . '/template-parts/form-protection.php';
require_once __DIR__ . '/template-parts/product-offers.php';
require_once __DIR__ . '/template-parts/mail.php';
require_once __DIR__ . '/template-parts/service-center-fields.php';
require_once __DIR__ . '/template-parts/program-fields.php';

function kkm_setup_theme()
{
    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'kkm'),
        'cat-menu' => __('Category Menu', 'kkm'),
    ));

    add_theme_support('post-thumbnails');
    add_theme_support('do_shortcode');
    add_image_size('news', 500, 500, true);
}
add_action('after_setup_theme', 'kkm_setup_theme');

function kkm_enqueue_assets()
{
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style('main', $theme_uri . '/css/main.min.css', array(), '3.7');
    wp_enqueue_style('style', $theme_uri . '/style.css', array('main'), '1.22');
    wp_enqueue_script('kkm-section-navigation', $theme_uri . '/js/section-navigation.js', array(), '1.1', true);
    wp_enqueue_script('scripts', $theme_uri . '/js/scripts.min.js', array(), '2.1');
    wp_enqueue_script('kkm-form-protection', $theme_uri . '/js/form-protection.js', array(), '1.0', true);
    wp_enqueue_script('kkm-form-progress', $theme_uri . '/js/form-progress.js', array(), '1.0', true);

    if (is_singular('kkm_program')) {
        wp_enqueue_script('kkm-program-features', $theme_uri . '/js/program-features.js', array(), '1.0', true);
    }

    if (is_singular('post') && kkm_product_offer(get_queried_object_id())['secondary'] !== '') {
        wp_enqueue_script('kkm-product-offer', $theme_uri . '/js/product-offer.js', array(), '1.0', true);
    }
}
add_action('wp_enqueue_scripts', 'kkm_enqueue_assets');

function kkm_register_contact_options()
{
    if (!function_exists('acf_add_options_page')) {
        return;
    }

    acf_add_options_page(array(
        'page_title' => 'Контактные данные',
        'menu_title' => 'Контактные данные',
        'menu_slug' => 'theme-general-settings',
        'capability' => 'edit_posts',
        'redirect' => false,
    ));
}
add_action('acf/init', 'kkm_register_contact_options');

add_filter('excerpt_length', function () {
    return 30;
}, 999);
add_filter('excerpt_more', function () {
    return ' ...';
});

remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head', 10);
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);

function kkm_configure_editor_capabilities()
{
    $editor = get_role('editor');

    if ($editor && empty($editor->capabilities['edit_theme_options'])) {
        $editor->add_cap('edit_theme_options');
    }
}
if (is_admin()) {
    add_action('init', 'kkm_configure_editor_capabilities');
}

function kkm_hide_editor_menus()
{
    if (!current_user_can('editor')) {
        return;
    }

    remove_menu_page('tools.php');
    remove_menu_page('edit-comments.php');
    remove_menu_page('profile.php');
    remove_menu_page('themes.php');
    remove_menu_page('users.php');
    remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=category');
}
add_action('admin_menu', 'kkm_hide_editor_menus', 999);

function kkm_customize_admin_bar($admin_bar)
{
    $admin_bar->remove_node('wp-logo');

    if (is_admin()) {
        $admin_bar->remove_node('new-content');
        $admin_bar->remove_node('comments');
    }
}
add_action('admin_bar_menu', 'kkm_customize_admin_bar', 999);

add_filter('admin_footer_text', function () {
    return '<i>KKM</i> ';
});

function kkm_customize_login_logo()
{
    $logo_url = esc_url(get_template_directory_uri() . '/img/logo.png');
    ?>
    <style>
        #login h1 a {
            background-image: url('<?php echo $logo_url; ?>');
            background-size: contain;
            width: 100%;
            height: 90px;
        }
    </style>
    <?php
}
add_action('login_head', 'kkm_customize_login_logo');

function kkm_extend_upload_mimes($mime_types)
{
    return array_merge($mime_types, array_fill_keys(
        array('exe', 'rar', 'sql', 'apk', 'bsf', 'cf', 'cfe', 'epf', 'dt', '1cd'),
        'application/octet-stream'
    ));
}
add_filter('upload_mimes', 'kkm_extend_upload_mimes');

add_filter('pre_site_transient_update_core', '__return_null');

function kkm_select_category_single_template($single_template)
{
    $categories = get_the_category(get_queried_object_id());
    $theme_dir = get_template_directory();

    foreach ($categories as $category) {
        $slug_template = $theme_dir . '/single-' . $category->slug . '.php';
        if (is_file($slug_template)) {
            return $slug_template;
        }

        $id_template = $theme_dir . '/single-' . $category->term_id . '.php';
        if (is_file($id_template)) {
            return $id_template;
        }
    }

    return $single_template;
}
add_filter('single_template', 'kkm_select_category_single_template');
