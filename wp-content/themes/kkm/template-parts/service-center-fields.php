<?php

function kkm_service_brands()
{
    $brands = get_field('kkm_service_brands', 'option');
    if ($brands) {
        return $brands;
    }

    return array(
        array('name' => 'MERTECH', 'asset' => 'mertech.svg', 'equipment' => "Весы прикассовые\nВесы с печатью этикеток\nТерминалы сбора данных"),
        array('name' => 'МАССА-К', 'asset' => 'massa-k.svg', 'show_name' => true),
    );
}

add_action('acf/init', function () {
    acf_add_local_field_group(array(
        'key' => 'group_kkm_service_center',
        'title' => 'Сервисный центр и карта',
        'fields' => array(
            array(
                'key' => 'field_kkm_service_brands',
                'name' => 'kkm_service_brands',
                'label' => 'Бренды сервисного центра',
                'instructions' => 'Пустой список показывает MERTECH и МАССА-К. Заполните список, чтобы заменить эти карточки.',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Добавить бренд',
                'sub_fields' => array(
                    array('key' => 'field_kkm_service_brand_name', 'name' => 'name', 'label' => 'Бренд', 'type' => 'text', 'required' => 1),
                    array('key' => 'field_kkm_service_brand_logo', 'name' => 'logo', 'label' => 'Логотип', 'type' => 'image', 'return_format' => 'id'),
                    array('key' => 'field_kkm_service_brand_equipment', 'name' => 'equipment', 'label' => 'Оборудование (по одному пункту на строку)', 'type' => 'textarea'),
                ),
            ),
            array(
                'key' => 'field_kkm_repair_rows',
                'name' => 'kkm_repair_rows',
                'label' => 'Условия ремонта',
                'instructions' => 'Добавляйте и перетаскивайте строки и колонки. Одна колонка занимает всю строку.',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Добавить строку',
                'sub_fields' => array(
                    array(
                        'key' => 'field_kkm_repair_row_widths',
                        'name' => 'widths',
                        'label' => 'Ширина колонок',
                        'instructions' => 'Разная ширина применяется в строках с двумя колонками.',
                        'type' => 'select',
                        'choices' => array('equal' => 'Одинаковая', 'wide-first' => 'Левая шире', 'wide-last' => 'Правая шире'),
                        'default_value' => 'equal',
                    ),
                    array(
                        'key' => 'field_kkm_repair_columns',
                        'name' => 'columns',
                        'label' => 'Колонки',
                        'type' => 'repeater',
                        'layout' => 'block',
                        'min' => 1,
                        'max' => 4,
                        'button_label' => 'Добавить колонку',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_kkm_repair_column_content',
                                'name' => 'content',
                                'label' => 'Содержимое',
                                'instructions' => 'Используйте «Добавить медиафайл» для изображения и «Вставить таблицу» для таблицы.',
                                'type' => 'wysiwyg',
                                'delay' => 1,
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(array(array(
            'param' => 'options_page',
            'operator' => '==',
            'value' => 'theme-general-settings',
        ))),
    ));
});

add_filter('acf/load_value/key=field_kkm_repair_rows', function ($rows, $post_id, $field) {
    if ($rows || acf_get_metadata($post_id, $field['name']) !== null) {
        return $rows;
    }

    $legacy = acf_get_metadata($post_id, 'kkm_repair_conditions');
    if (!$legacy) {
        return $rows;
    }

    return array(array(
        'field_kkm_repair_row_widths' => 'equal',
        'field_kkm_repair_columns' => array(array('field_kkm_repair_column_content' => $legacy)),
    ));
}, 20, 3);

add_action('acf/input/admin_enqueue_scripts', function () {
    $screen = get_current_screen();
    if ($screen && $screen->id === 'toplevel_page_theme-general-settings') {
        wp_enqueue_script('kkm-repair-editor', get_theme_file_uri('js/repair-editor.js'), array('acf-input'), '1.1', true);
    }
});
