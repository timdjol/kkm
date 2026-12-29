<?php

/**
 * Sends site mail through the kkm.kg mail server.
 * Define KKM_SMTP_USER and KKM_SMTP_PASSWORD in wp-config.php, never in the theme.
 */
function kkm_smtp_enabled()
{
    return defined('KKM_SMTP_USER') && is_email(KKM_SMTP_USER)
        && defined('KKM_SMTP_PASSWORD') && KKM_SMTP_PASSWORD !== ''
        && !function_exists('wp_mail_smtp');
}

add_filter('wp_mail_from', function ($from) {
    return kkm_smtp_enabled() ? KKM_SMTP_USER : $from;
}, 100);

add_filter('wp_mail_from_name', function ($name) {
    return kkm_smtp_enabled() ? 'kkm.kg' : $name;
}, 100);

add_action('phpmailer_init', function ($mailer) {
    if (!kkm_smtp_enabled()) {
        return;
    }

    $mailer->isSMTP();
    $mailer->Host = 'mail.kkm.kg';
    $mailer->Port = 465;
    $mailer->SMTPSecure = 'ssl';
    $mailer->SMTPAuth = true;
    $mailer->AuthType = 'LOGIN';
    $mailer->Username = KKM_SMTP_USER;
    $mailer->Password = KKM_SMTP_PASSWORD;
    $mailer->Sender = KKM_SMTP_USER;
    // The mail server rejects clients that introduce themselves as kkm.kg.
    $mailer->Helo = 'www.kkm.kg';
    $mailer->Timeout = 15;
}, 100);

add_action('wp_mail_failed', function ($error) {
    if (kkm_smtp_enabled()) {
        error_log('KKM mail: ' . $error->get_error_message());
    }
});
