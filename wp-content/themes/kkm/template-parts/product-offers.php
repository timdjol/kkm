<?php

add_action('acf/init', function () {
    // Register the fields by key without replacing the existing database field group.
    acf_add_local_field(array(
        'key' => 'field_kkm_product_price_two',
        'name' => 'kkm_product_price_two',
        'label' => 'Цена 2',
        'type' => 'number',
        'min' => 0,
        'step' => 'any',
        'wrapper' => array('width' => '20'),
    ));
    acf_add_local_field(array(
        'key' => 'field_kkm_product_price_comment',
        'name' => 'kkm_product_price_comment',
        'label' => 'Комментарий к цене 2',
        'instructions' => 'Цена 2 отображается на сайте, когда заполнен комментарий.',
        'type' => 'text',
        'maxlength' => 500,
        'wrapper' => array('width' => '60'),
    ));
});

add_filter('acf/load_field/key=field_64281a906361f', function ($field) {
    $field['label'] = 'Цена 1';
    $field['wrapper']['width'] = '20';
    return $field;
});

add_filter('acf/load_fields', function ($fields, $group) {
    if ($group['key'] !== 'group_64281a8c00dbb') {
        return $fields;
    }

    foreach ($fields as $index => $field) {
        if ($field['key'] === 'field_64281a906361f') {
            array_splice($fields, $index + 1, 0, array(
                acf_get_field('field_kkm_product_price_two'),
                acf_get_field('field_kkm_product_price_comment'),
            ));
            break;
        }
    }
    return $fields;
}, 10, 2);

function kkm_product_offer($product_id)
{
    $secondary = trim((string) get_field('field_kkm_product_price_two', $product_id));
    $comment = trim((string) get_field('field_kkm_product_price_comment', $product_id));
    $has_offer = $secondary !== '' && is_numeric($secondary) && (float) $secondary >= 0 && $comment !== '';

    return array(
        'primary' => trim((string) get_field('price', $product_id)),
        'secondary' => $has_offer ? $secondary : '',
        'comment' => $has_offer ? $comment : '',
    );
}

function kkm_submit_product_offer()
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_die('Используйте форму заявки на странице товара.', '', array('response' => 405));
    }

    $read_field = static function ($name) {
        $value = $_POST[$name] ?? '';
        return is_string($value) ? sanitize_text_field(wp_unslash($value)) : '';
    };
    $product_id = absint($read_field('product_id'));
    $product = $product_id ? get_post($product_id) : null;
    if (!$product || $product->post_type !== 'post' || $product->post_status !== 'publish' || $product->post_password !== '') {
        wp_die('Товар недоступен.', '', array('response' => 404));
    }

    $redirect = static function ($status) use ($product_id) {
        nocache_headers();
        wp_safe_redirect(add_query_arg('offer-request', $status, get_permalink($product_id)) . '#product-offer', 303);
        exit;
    };
    $offer = kkm_product_offer($product_id);
    $organization = $read_field('organization');
    $contact = $read_field('contact_name');
    $phone = $read_field('phone');
    $digits = preg_replace('/\D/', '', $phone);

    if (!wp_verify_nonce($read_field('offer_nonce'), 'kkm_product_offer_' . $product_id)
        || $offer['secondary'] === ''
        || $organization === '' || mb_strlen($organization) > 120 || $contact === '' || mb_strlen($contact) > 120
        || !preg_match('/^\+?[0-9 ()-]{7,32}$/D', $phone) || strlen($digits) < 7 || strlen($digits) > 15) {
        $redirect('invalid');
    }

    $robot_reason = kkm_form_robot_reason(array($organization, $contact));
    if ($robot_reason !== '') {
        error_log('KKM form blocked: ' . $robot_reason);
        $redirect('blocked');
    }

    $recipient = sanitize_email((string) get_field('email2', 'option'));
    if (!is_email($recipient)) {
        $redirect('failed');
    }

    $fingerprint = wp_hash(($_SERVER['REMOTE_ADDR'] ?? '') . '|' . $product_id . '|' . $digits);
    $throttle_key = 'kkm_offer_' . $fingerprint;
    if (get_transient($throttle_key)) {
        $redirect('sent');
    }

    $message = implode("\n", array(
        'Товар: ' . get_the_title($product_id),
        'Страница: ' . get_permalink($product_id),
        'Цена 2: ' . $offer['secondary'] . ' сом',
        'Условия: ' . $offer['comment'],
        '',
        'Организация / маркет: ' . $organization,
        'Контактное лицо: ' . $contact,
        'Телефон: ' . $phone,
    ));

    if (wp_mail($recipient, 'Заявка на специальную цену с kkm.kg', $message)) {
        set_transient($throttle_key, 1, MINUTE_IN_SECONDS);
        $redirect('sent');
    }
    $redirect('failed');
}
add_action('admin_post_kkm_product_offer', 'kkm_submit_product_offer');
add_action('admin_post_nopriv_kkm_product_offer', 'kkm_submit_product_offer');
