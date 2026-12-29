<?php
$card_offer = kkm_product_offer(get_the_ID());
$card_price = $card_offer['secondary'] !== '' ? $card_offer['secondary'] : $card_offer['primary'];
?>
<div class="product-card-pricing">
    <?php if ($card_price !== '') : ?>
        <div class="price"><strong class="product-card-pricing__amount"><?php echo esc_html($card_price); ?></strong> сом</div>
    <?php else : ?>
        <div class="price str"><?php echo esc_html((string) get_field('phone3', 'option')); ?></div>
    <?php endif; ?>
    <div class="product-card-pricing__comment"><?php echo esc_html($card_offer['comment']); ?></div>
</div>
