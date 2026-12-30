<?php

/**
 * Invisible robot protection shared by Contact Form 7 and the special-price form.
 * js/form-protection.js fills the proof once a visitor has used the page.
 */
const KKM_FORM_MIN_SECONDS = 3;
const KKM_FORM_MAX_SENDS = 5;

function kkm_form_signature($payload)
{
    return wp_hash('kkm_form|' . $payload);
}

function kkm_form_token()
{
    $payload = time() . '.' . wp_generate_password(12, false);
    return $payload . '.' . kkm_form_signature($payload);
}

/**
 * Returns the reason to reject the current request, or an empty string.
 */
function kkm_form_robot_reason($values)
{
    $read = static function ($name) {
        $value = $_POST[$name] ?? '';
        return is_string($value) ? wp_unslash($value) : 'invalid';
    };

    if ($read('kkm-homepage') !== '') {
        return 'trap field is filled';
    }

    $token = $read('_kkm_token');
    if (!preg_match('/^((\d{10})\.([A-Za-z0-9]{12}))\.([a-f0-9]+)$/D', $token, $parts)
        || !hash_equals(kkm_form_signature($parts[1]), $parts[4])) {
        return 'token is missing or wrong';
    }
    if (!hash_equals(strrev($parts[4]), $read('_kkm_proof'))) {
        return 'no visitor activity';
    }

    $age = time() - (int) $parts[2];
    if ($age < KKM_FORM_MIN_SECONDS || $age > 2 * DAY_IN_SECONDS) {
        return 'sent too fast or page is too old';
    }

    $text = implode("\n", array_filter($values, 'is_string'));
    $text = preg_replace('~https?://(?:www\.)?kkm\.kg(?=[/\s?#]|$)~i', '', $text);
    if (preg_match('~https?://|www\.|<a\s|\[url~i', $text)) {
        return 'foreign link';
    }

    // Counted per opened page: many clients can share one mobile operator address.
    $key = 'kkm_form_' . $parts[3];
    $sends = (int) get_transient($key);
    if ($sends >= KKM_FORM_MAX_SENDS) {
        return 'too many requests from one page';
    }
    set_transient($key, $sends + 1, 2 * DAY_IN_SECONDS);

    return '';
}

function kkm_form_blocked_message()
{
    return 'Заявка не отправлена. Уберите ссылки из текста, обновите страницу и попробуйте ещё раз или позвоните нам.';
}

function kkm_form_trap_field()
{
    return '<div hidden><label>Не заполняйте это поле <input type="text" name="kkm-homepage" value="" tabindex="-1" autocomplete="off"></label></div>';
}

add_filter('wpcf7_form_hidden_fields', function ($fields) {
    $fields['_kkm_token'] = kkm_form_token();
    $fields['_kkm_proof'] = '';
    return $fields;
});

add_filter('wpcf7_form_elements', function ($html) {
    return $html . kkm_form_trap_field();
});

add_filter('wpcf7_spam', function ($spam, $submission) {
    if ($spam) {
        return $spam;
    }

    $reason = kkm_form_robot_reason((array) $submission->get_posted_data());
    if ($reason === '') {
        return false;
    }
    $submission->add_spam_log(array('agent' => 'kkm', 'reason' => $reason));
    error_log('KKM form blocked: ' . $reason);
    return true;
}, 10, 2);

add_filter('wpcf7_display_message', function ($message, $status) {
    return $status === 'spam' ? kkm_form_blocked_message() : $message;
}, 10, 2);
