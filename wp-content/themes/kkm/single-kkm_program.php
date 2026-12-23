<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <?php
    $summary = get_post_meta(get_the_ID(), 'kkm_program_summary', true);
    $price = get_post_meta(get_the_ID(), 'kkm_program_price', true);
    $price_details = get_field('field_kkm_program_price_details');
    $gallery = array_filter(array_map('intval', (array) get_field('field_kkm_program_gallery')), 'wp_attachment_is_image');
    $features = get_field('field_kkm_program_features') ?: array();
    $has_description = trim(get_the_content()) !== '';
    $downloads = array(
        'Скачать программу' => wp_get_attachment_url((int) get_field('field_kkm_program_download')),
        'Скачать документацию' => wp_get_attachment_url((int) get_field('field_kkm_program_documentation')),
    );
    $downloads = array_filter($downloads);
    ?>
    <div class="pagetitle">
        <div class="overlay"></div>
        <div class="container">
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
    <main class="single kkm-program-detail">
        <div class="container">
            <div class="row product-toolbar">
                <div class="col-lg-5">
                    <div class="btn-wrap">
                        <a class="more" href="<?php echo esc_url(home_url('/#automation')); ?>">← К списку программ</a>
                    </div>
                </div>
                <?php if ($price !== '') : ?>
                    <div class="col-lg-7">
                        <?php if ($price_details) : ?>
                            <a class="product-price kkm-program-detail__price" href="#program-price-details"><?php echo esc_html($price); ?></a>
                        <?php else : ?>
                            <div class="product-price kkm-program-detail__price"><?php echo esc_html($price); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($gallery || $summary !== '' || $downloads) : ?>
                <div class="row kkm-program-detail__intro">
                    <?php if ($gallery) : ?>
                        <div class="col-lg-5">
                            <?php if (count($gallery) > 1) : ?>
                                <div class="fotorama" data-allowfullscreen="true" data-nav="thumbs" data-width="100%">
                                    <?php foreach ($gallery as $image_id) : ?>
                                        <?php echo wp_get_attachment_image($image_id, 'large'); ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <?php echo wp_get_attachment_image(reset($gallery), 'large', false, array('class' => 'kkm-program-detail__cover')); ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($summary !== '' || $downloads) : ?>
                        <div class="<?php echo $gallery ? 'col-lg-7' : 'col-12'; ?>">
                            <?php if ($summary !== '') : ?>
                                <div class="kkm-prose kkm-program-detail__summary">
                                    <h2>Кратко о программе</h2>
                                    <p><?php echo esc_html($summary); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if ($downloads) : ?>
                                <div class="kkm-program-detail__downloads">
                                    <?php foreach ($downloads as $label => $url) : ?>
                                        <a class="more" href="<?php echo esc_url($url); ?>" download><?php echo esc_html($label); ?></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($has_description || $features) : ?>
                <section class="kkm-program-detail__description" aria-labelledby="program-description-title">
                    <h2 id="program-description-title">Описание</h2>
                    <?php if ($has_description) : ?>
                        <div class="kkm-prose kkm-program-detail__copy">
                            <?php the_content(); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($features) : ?>
                        <div class="kkm-program-detail__features">
                            <?php foreach ($features as $feature) : ?>
                                <?php $content_id = wp_unique_id('program-feature-'); ?>
                                <article class="kkm-prose kkm-program-detail__feature">
                                    <h3 class="kkm-program-detail__feature-title"><?php echo esc_html($feature['title']); ?></h3>
                                    <div class="kkm-program-detail__feature-text" id="<?php echo esc_attr($content_id); ?>">
                                        <div class="kkm-program-detail__feature-copy"><?php echo wp_kses_post($feature['text']); ?></div>
                                    </div>
                                    <button class="kkm-program-detail__feature-toggle" type="button" aria-controls="<?php echo esc_attr($content_id); ?>" aria-expanded="false" hidden>Показать больше</button>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <?php if ($price_details) : ?>
                <section class="kkm-prose kkm-program-detail__pricing" id="program-price-details">
                    <h2>Условия стоимости</h2>
                    <?php echo wp_kses_post($price_details); ?>
                </section>
            <?php endif; ?>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
