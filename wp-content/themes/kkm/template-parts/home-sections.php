<?php foreach (kkm_home_sections() as $id => $title) : ?>
    <section class="home-section" id="<?php echo esc_attr($id); ?>">
        <div class="container">
            <h2><?php echo esc_html($title); ?></h2>
            <?php $content = get_field('kkm_' . str_replace('-', '_', $id) . '_content', 'option'); ?>
            <?php if ($content) : ?>
                <?php echo wp_kses_post($content); ?>
            <?php elseif ($id === 'service-center') : ?>
                <?php $phone = get_field('phone1', 'option'); ?>
                <?php if ($phone) : ?>
                    <a class="more" href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>">Позвонить в сервисный центр</a>
                <?php endif; ?>
            <?php else : ?>
                <a class="more" href="https://arkad.pro/">Программы 1С и услуги по автоматизации</a>
            <?php endif; ?>
        </div>
    </section>
<?php endforeach; ?>
