<?php

function kkm_register_programs()
{
    register_post_type('kkm_program', array(
        'labels' => array(
            'name' => 'Программы',
            'singular_name' => 'Программа',
            'add_new_item' => 'Добавить программу',
            'edit_item' => 'Редактировать программу',
            'all_items' => 'Все программы',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-desktop',
        'rewrite' => array('slug' => 'programs', 'with_front' => false),
        'supports' => array('title', 'editor', 'page-attributes', 'revisions'),
    ));
}
add_action('init', 'kkm_register_programs');

add_filter('acf/fields/wysiwyg/toolbars', function ($toolbars) {
    $toolbars['Program Summary'] = array(
        1 => array('formatselect', 'fontselect', 'fontsizeselect', 'bold', 'italic', 'forecolor', 'bullist', 'numlist', 'link', 'unlink', 'undo', 'redo'),
    );
    return $toolbars;
});

add_action('admin_init', function () {
    if (!get_option('kkm_program_rewrite_ready')) {
        flush_rewrite_rules(false);
        update_option('kkm_program_rewrite_ready', true);
    }
});

add_action('acf/init', function () {
    acf_add_local_field_group(array(
        'key' => 'group_kkm_program_card',
        'title' => 'Карточка программы',
        'fields' => array(
            array(
                'key' => 'field_kkm_program_summary',
                'name' => 'kkm_program_summary',
                'label' => 'Краткое описание',
                'type' => 'wysiwyg',
                'toolbar' => 'program_summary',
                'media_upload' => 0,
            ),
            array(
                'key' => 'field_kkm_program_price',
                'name' => 'kkm_program_price',
                'label' => 'Цена',
                'type' => 'text',
            ),
            array(
                'key' => 'field_kkm_program_gallery',
                'name' => 'kkm_program_gallery',
                'label' => 'Изображения программы',
                'type' => 'gallery',
                'return_format' => 'id',
            ),
            array(
                'key' => 'field_kkm_program_download',
                'name' => 'kkm_program_download',
                'label' => 'Файл программы',
                'type' => 'file',
                'return_format' => 'id',
            ),
            array(
                'key' => 'field_kkm_program_documentation',
                'name' => 'kkm_program_documentation',
                'label' => 'Файл документации',
                'type' => 'file',
                'return_format' => 'id',
            ),
            array(
                'key' => 'field_kkm_program_price_details',
                'name' => 'kkm_program_price_details',
                'label' => 'Условия стоимости',
                'instructions' => 'Если заполнено, нажатие на цену прокручивает страницу к этому блоку.',
                'type' => 'wysiwyg',
            ),
            array(
                'key' => 'field_kkm_program_features',
                'name' => 'kkm_program_features',
                'label' => 'Функции программы',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Добавить функцию',
                'sub_fields' => array(
                    array(
                        'key' => 'field_kkm_program_feature_title',
                        'name' => 'title',
                        'label' => 'Название функции',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_kkm_program_feature_text',
                        'name' => 'text',
                        'label' => 'Описание функции',
                        'type' => 'wysiwyg',
                        'delay' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(array(array('param' => 'post_type', 'operator' => '==', 'value' => 'kkm_program'))),
    ));
});
