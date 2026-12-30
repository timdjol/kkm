<?php
$product_id = get_the_ID();
$offer = kkm_product_offer($product_id);
$status = $_GET['offer-request'] ?? '';
$messages = array(
    'sent' => 'Заявка отправлена.',
    'invalid' => 'Проверьте название организации, ФИО и телефон и отправьте заявку ещё раз.',
    'blocked' => kkm_form_blocked_message(),
    'failed' => 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам.',
);
?>
<div class="kkm-product-offer" id="product-offer">
    <div class="kkm-product-offer__grid">
        <div class="product-price kkm-product-offer__price" aria-label="Цена 2"><?php echo esc_html($offer['secondary']); ?> сом</div>
        <p class="kkm-product-offer__comment"><?php echo esc_html($offer['comment']); ?></p>
        <button type="button" class="more" data-open-product-offer aria-haspopup="dialog">Оставить заявку</button>
        <p>Чтобы получить лучшую цену, оставьте заявку.</p>
    </div>
    <?php if (is_string($status) && isset($messages[$status])) : ?>
        <p class="kkm-product-offer__notice" role="status"><?php echo esc_html($messages[$status]); ?></p>
    <?php endif; ?>
</div>

<dialog class="kkm-offer-dialog" aria-labelledby="kkm-offer-title">
    <div class="kkm-offer-dialog__header">
        <h2 id="kkm-offer-title">Форма заявки</h2>
        <form method="dialog">
            <button type="submit" aria-label="Закрыть">×</button>
        </form>
    </div>
    <form class="kkm-offer-dialog__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="kkm_product_offer">
        <input type="hidden" name="product_id" value="<?php echo esc_attr($product_id); ?>">
        <?php wp_nonce_field('kkm_product_offer_' . $product_id, 'offer_nonce', false); ?>
        <input type="hidden" name="_kkm_token" value="<?php echo esc_attr(kkm_form_token()); ?>">
        <input type="hidden" name="_kkm_proof" value="">
        <?php echo kkm_form_trap_field(); ?>
        <label>Название организации / маркета
            <input type="text" name="organization" maxlength="120" autocomplete="organization" required>
        </label>
        <label>ФИО контактного сотрудника
            <input type="text" name="contact_name" maxlength="120" autocomplete="name" required>
        </label>
        <label>Телефон
            <input type="tel" name="phone" minlength="7" maxlength="32" autocomplete="tel" required>
        </label>
        <button type="submit" class="more">Отправить</button>
    </form>
</dialog>
