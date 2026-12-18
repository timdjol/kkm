<?php

require_once __DIR__ . '/template-parts/catalog-fields.php';

//connection
function custom_scripts()
{
	wp_enqueue_style('main', get_template_directory_uri() . '/css/main.min.css', array(), 3.7);
	wp_enqueue_style('style', get_template_directory_uri() . '/style.css', array('main'), '1.5');
	wp_enqueue_script('kkm-section-navigation', get_template_directory_uri() . '/js/section-navigation.js', array(), '1.0', true);
	wp_enqueue_script('scripts', get_template_directory_uri() . '/js/scripts.min.js', array(), 2.1);
}
add_action('wp_enqueue_scripts', 'custom_scripts');


register_nav_menus(array(
	'main-menu' => __('Main Menu', 'kkm'),
	'cat-menu' => __('Category Menu', 'kkm')
));

//support
add_theme_support('post-thumbnails');
add_theme_support('do_shortcode');

//thumbnail
add_image_size( 'news', 500, 500, true);

//ACF
if( function_exists('acf_add_options_page') ) {
	acf_add_options_page(array(
		'page_title'    => 'Контактные данные',
		'menu_title'    => 'Контактные данные',
		'menu_slug'     => 'theme-general-settings',
		'capability'    => 'edit_posts',
		'redirect'      => false
	));	
}

//Excerpt
function custom_excerpt_length($length)
{
	return 30;
}
add_filter('excerpt_length', 'custom_excerpt_length', 999);
add_filter('excerpt_more', function ($more) {
	return ' ...';
});

// Удаляет ссылки RSS-лент записи и комментариев
remove_action('wp_head', 'feed_links', 2);
// Удаляет ссылки RSS-лент категорий и архивов
remove_action('wp_head', 'feed_links_extra', 3);
// Удаляет RSD ссылку для удаленной публикации
remove_action('wp_head', 'rsd_link');
// Удаляет ссылку Windows для Live Writer
remove_action('wp_head', 'wlwmanifest_link');
// Удаляет короткую ссылку
remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
// Удаляет информацию о версии WordPress
remove_action('wp_head', 'wp_generator');
// Удаляет ссылки на предыдущую и следующую статьи
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);

//role
add_action('admin_init', 'my_remove_menu_pages');
function my_remove_menu_pages()
{
	global $user_ID;
	if (current_user_can('editor')) {
		remove_menu_page('tools.php'); // Инструменты
		remove_menu_page('edit-comments.php');
		remove_menu_page('profile.php');
		remove_menu_page('themes.php');
		remove_menu_page('users.php');
		remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag');
	}
}
$role_object = get_role('editor');
if ($role_object) {
	$role_object->add_cap('edit_theme_options');
}

//hide logo WP
function pss_remove_wp_logo($wp_admin_bar)
{
	$wp_admin_bar->remove_node('wp-logo');
}
add_action('admin_bar_menu', 'pss_remove_wp_logo', 999);

//свой текст в футере админки start 
function wph_admin_footer_text()
{
	echo '<i>KKM</i> ';
}
add_filter('admin_footer_text', 'wph_admin_footer_text');

function my_login_logo()
{
	echo '
		<style type="text/css">
        #login h1 a { background-image: url(' . get_bloginfo('template_directory') . '/img/logo.png); background-size: contain; width: 100%; height: 90px; }
		</style>';
}
add_action('login_head', 'my_login_logo');

add_action('admin_head', 'my_custom_fonts');

function my_custom_fonts()
{
	echo '<style>
		#wp-admin-bar-new-content, #wp-admin-bar-comments{
			display: none !important;
		}
	</style>';
}

function enable_extended_upload( $mime_types = array() ) {

    // уже были
    $mime_types['exe'] = 'application/octet-stream';
    $mime_types['rar'] = 'application/x-rar-compressed';
    $mime_types['sql'] = 'application/sql';
    $mime_types['apk'] = 'application/vnd.android.package-archive';
    $mime_types['bsf'] = 'application/octet-stream';

    // новые 1C форматы
    $mime_types['cf']  = 'application/octet-stream';
    $mime_types['cfe'] = 'application/octet-stream';
    $mime_types['epf'] = 'application/octet-stream';
    $mime_types['dt']  = 'application/octet-stream';
    $mime_types['1cd'] = 'application/octet-stream';

    return $mime_types;
}
add_filter('upload_mimes', 'enable_extended_upload');

add_filter( 'pre_site_transient_update_core', '__return_null' );

//Single Template
	add_filter('single_template', 'my_single_template');
	function my_single_template($single) {
		global $wp_query, $post;
		foreach((array)get_the_category() as $cat) {
			if(file_exists(get_template_directory() . '/single-' . $cat->slug . '.php')) {
				return get_template_directory() . '/single-' . $cat->slug . '.php';
			} elseif(file_exists('/single-' . $cat->term_id . '.php')) {
				return get_template_directory() . '/single-' . $cat->term_id . '.php';
			}
		}
		return $single;
	}
