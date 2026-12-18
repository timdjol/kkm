<?php

add_filter('acf/load_field/key=field_64281a9763620', function ($field) {
    $field['choices'] = array(
        'В наличии' => 'В наличии',
        'Под заказ' => 'Под заказ',
    );
    return $field;
});

add_filter('acf/load_value/key=field_64281a9763620', function ($value) {
    return $value === 'Нет в наличии' ? 'Под заказ' : $value;
});

add_action('acf/init', function () {
    acf_add_local_field_group(array(
        'key' => 'group_kkm_product_badges',
        'title' => 'Дополнительные отметки товара',
        'fields' => array(
            array(
                'key' => 'field_kkm_custom_stock',
                'name' => 'kkm_custom_stock',
                'label' => 'Свой статус наличия',
                'instructions' => 'Заполните, чтобы показать этот текст вместо стандартного статуса.',
                'type' => 'text',
                'maxlength' => 50,
            ),
            array(
                'key' => 'field_kkm_custom_badge',
                'name' => 'kkm_custom_badge',
                'label' => 'Своя отметка',
                'instructions' => 'Можно использовать вместе с отметками «Новинка» и «Акция».',
                'type' => 'text',
                'maxlength' => 50,
            ),
        ),
        'location' => array(array(array(
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'post',
        ))),
    ));

    $fields = array();
    foreach (kkm_home_sections(false) as $id => $title) {
        $name = 'kkm_' . str_replace('-', '_', $id);
        $fields[] = array(
            'key' => 'field_' . $name . '_title',
            'name' => $name . '_title',
            'label' => 'Название раздела «' . $title . '»',
            'type' => 'text',
            'default_value' => $title,
        );
        $fields[] = array(
            'key' => 'field_' . $name . '_content',
            'name' => $name . '_content',
            'label' => 'Содержание раздела «' . $title . '»',
            'type' => 'wysiwyg',
        );
    }

    acf_add_local_field_group(array(
        'key' => 'group_kkm_home_sections',
        'title' => 'Разделы главной страницы',
        'fields' => $fields,
        'location' => array(array(array(
            'param' => 'options_page',
            'operator' => '==',
            'value' => 'theme-general-settings',
        ))),
    ));
});

function kkm_home_sections($use_options = true)
{
    $sections = array(
        'service-center' => 'Сервисный центр',
        'automation' => 'Программы автоматизации и учета',
    );

    if ($use_options) {
        foreach ($sections as $id => $title) {
            $custom_title = trim((string) get_field('kkm_' . str_replace('-', '_', $id) . '_title', 'option'));
            $sections[$id] = $custom_title !== '' ? $custom_title : $title;
        }
    }

    return $sections;
}

function kkm_product_badges()
{
    $status = trim((string) get_field('kkm_custom_stock'));
    if ($status === '') {
        $status = (string) get_field('status');
    }
    if ($status === 'Нет в наличии') {
        $status = 'Под заказ';
    }

    $badges = array_filter(array(
        $status === 'В наличии' ? 'stock-in' : 'stock-out' => $status,
        'new' => get_field('is_new') ? 'Новинка' : '',
        'sale' => get_field('is_sale') ? 'Акция' : '',
        'custom' => trim((string) get_field('kkm_custom_badge')),
    ), 'strlen');

    if (!$badges) {
        return;
    }
    ?>
    <div class="product-badges">
        <?php foreach ($badges as $type => $label) : ?>
            <span class="sticker <?php echo esc_attr($type); ?>"><?php echo esc_html($label); ?></span>
        <?php endforeach; ?>
    </div>
    <?php
}
