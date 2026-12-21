<?php foreach (kkm_home_sections() as $id => $title) : ?>
    <section class="home-section" id="<?php echo esc_attr($id); ?>">
        <div class="container">
            <h2><?php echo esc_html($title); ?></h2>
            <?php $content = get_field('kkm_' . str_replace('-', '_', $id) . '_content', 'option'); ?>
            <?php if ($id === 'service-center') : ?>
                <?php require __DIR__ . '/service-center.php'; ?>
            <?php elseif ($content) : ?>
                <?php echo wp_kses_post($content); ?>
            <?php else : ?>
                <a class="more" href="https://arkad.pro/">Программы 1С и услуги по автоматизации</a>
            <?php endif; ?>
        </div>
    </section>
<?php endforeach; ?>
