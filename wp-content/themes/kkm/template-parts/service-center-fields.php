<?php

function kkm_service_equipment()
{
    $rows = get_field('kkm_service_equipment', 'option');
    if (!$rows) {
        return array(
            'Прикассовые весы' => array('MERTECH M-ER 335 ACLP-150.20', 'TXXHD Bluetooth'),
            'Весы с печатью этикеток' => array('MERTECH M-ER 725', 'MERTECH M-ER 727'),
            'Терминалы сбора данных' => array('MERTECH MovFast S55', 'CipherLab 8001'),
        );
    }

    $equipment = array();
    foreach ($rows as $row) {
        $type = trim($row['type'] ?? '');
        $models = array_filter(array_map('trim', preg_split('/\R/u', $row['models'] ?? '')));
        if ($type !== '' && $models) {
            $equipment[$type] = array_unique(array_merge($equipment[$type] ?? array(), $models));
        }
    }

    return $equipment;
}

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
                'key' => 'field_kkm_service_equipment',
                'name' => 'kkm_service_equipment',
                'label' => 'Виды и модели оборудования',
                'instructions' => 'Пустой список показывает примеры. Заполните список, чтобы задать свои виды и модели.',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Добавить вид оборудования',
                'sub_fields' => array(
                    array('key' => 'field_kkm_service_equipment_type', 'name' => 'type', 'label' => 'Вид оборудования', 'type' => 'text', 'required' => 1),
                    array('key' => 'field_kkm_service_equipment_models', 'name' => 'models', 'label' => 'Модели (по одной на строку)', 'type' => 'textarea', 'required' => 1),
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
            array(
                'key' => 'field_kkm_service_email',
                'name' => 'kkm_service_email',
                'label' => 'Почта для заявок на ремонт',
                'instructions' => 'Если не заполнена, заявки поступают на второй email из контактных данных.',
                'type' => 'email',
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

function kkm_submit_repair_request()
{
    $read = static function ($key) {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? wp_unslash($value) : '';
    };
    $respond = static function ($status) {
        wp_safe_redirect(home_url('/?repair-request=' . $status . '#service-request'), 303);
        exit;
    };

    if ($read('company_website') !== '' || !wp_verify_nonce($read('repair_nonce'), 'kkm_repair_request')) {
        $respond('invalid');
    }

    $type = sanitize_text_field($read('equipment_type'));
    $model = sanitize_text_field($read('equipment_model'));
    $fault = sanitize_textarea_field($read('fault'));
    $purchase = sanitize_textarea_field($read('purchase'));
    $customer = sanitize_text_field($read('customer'));
    $phone = sanitize_text_field($read('phone'));
    $equipment = kkm_service_equipment();

    if (!in_array($model, $equipment[$type] ?? array(), true)
        || $fault === '' || $purchase === '' || $customer === ''
        || !preg_match('/^\+?[0-9 ()-]{7,30}$/D', $phone)
        || strlen(preg_replace('/\D/', '', $phone)) < 7
        || mb_strlen($fault) > 2000 || mb_strlen($purchase) > 500
        || mb_strlen($customer) > 150) {
        $respond('invalid');
    }

    $recipient = get_field('kkm_service_email', 'option') ?: get_field('email2', 'option');
    if (!is_email($recipient)) {
        $recipient = get_option('admin_email');
    }
    $message = "Вид оборудования: $type\nМодель: $model\nНеисправность: $fault\n"
        . "Сведения о покупке: $purchase\nВладелец: $customer\nТелефон: $phone";

    $respond(wp_mail($recipient, 'Заявка в сервисный центр KKM', $message) ? 'sent' : 'failed');
}

add_action('admin_post_nopriv_kkm_repair_request', 'kkm_submit_repair_request');
add_action('admin_post_kkm_repair_request', 'kkm_submit_repair_request');
