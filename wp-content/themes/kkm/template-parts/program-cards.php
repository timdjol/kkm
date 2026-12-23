<?php
$programs = new WP_Query(array(
    'post_type' => 'kkm_program',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'no_found_rows' => true,
    'orderby' => array('menu_order' => 'ASC', 'title' => 'ASC', 'ID' => 'ASC'),
));
$summary_tags = array_intersect_key(wp_kses_allowed_html('post'), array_flip(array(
    'p', 'br', 'div', 'span', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'h5', 'h6',
)));
$wide_preview = wp_get_environment_type() === 'local' && ($_GET['program_layout'] ?? '') === 'wide';
$grid_variant = $wide_preview ? ' kkm-program-grid--wide-preview' : ' kkm-program-grid--with-photos';
if (!$wide_preview && in_array($programs->post_count, array(2, 4), true)) {
    $grid_variant .= ' kkm-program-grid--pairs';
}
?>

<?php if ($programs->posts) : ?>
    <div class="kkm-program-grid<?php echo esc_attr($grid_variant); ?>">
        <?php foreach ($programs->posts as $program) : ?>
            <?php
            $summary = wp_kses(get_field('field_kkm_program_summary', $program->ID) ?: '', $summary_tags);
            $price = get_post_meta($program->ID, 'kkm_program_price', true);
            $photo_id = (int) (get_field('field_kkm_program_gallery', $program->ID)[0] ?? 0);
            $photo = $photo_id ? wp_get_attachment_image($photo_id, 'medium_large') : '';
            ?>
            <a class="kkm-program-card" href="<?php echo esc_url(get_permalink($program)); ?>">
                <?php if ($wide_preview && $photo) : ?>
                    <div class="kkm-program-card__photo"><?php echo $photo; ?></div>
                <?php endif; ?>
                <div class="kkm-program-card__body">
                    <h3><?php echo esc_html(get_the_title($program)); ?></h3>
                    <?php if (!$wide_preview && $photo) : ?>
                        <div class="kkm-program-card__cover"><?php echo $photo; ?></div>
                    <?php endif; ?>
                    <?php if ($summary !== '') : ?>
                        <div class="kkm-prose kkm-program-card__summary"><?php echo $summary; ?></div>
                    <?php endif; ?>
                    <?php if ($price !== '') : ?>
                        <p class="kkm-program-price"><?php echo esc_html($price); ?></p>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php elseif ($content) : ?>
    <?php echo wp_kses_post($content); ?>
<?php else : ?>
    <a class="more" href="https://arkad.pro/">Программы 1С и услуги по автоматизации</a>
<?php endif; ?>
