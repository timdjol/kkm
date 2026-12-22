<?php
$programs = new WP_Query(array(
    'post_type' => 'kkm_program',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'no_found_rows' => true,
    'orderby' => array('menu_order' => 'ASC', 'title' => 'ASC', 'ID' => 'ASC'),
));
?>

<?php if ($programs->posts) : ?>
    <div class="kkm-program-grid<?php echo $programs->post_count === 4 ? ' kkm-program-grid--pairs' : ''; ?>">
        <?php foreach ($programs->posts as $program) : ?>
            <?php
            $summary = get_post_meta($program->ID, 'kkm_program_summary', true);
            $price = get_post_meta($program->ID, 'kkm_program_price', true);
            ?>
            <a class="kkm-program-card" href="<?php echo esc_url(get_permalink($program)); ?>">
                <h3><?php echo esc_html(get_the_title($program)); ?></h3>
                <?php if ($summary !== '') : ?>
                    <p class="kkm-program-card__summary"><?php echo esc_html($summary); ?></p>
                <?php endif; ?>
                <?php if ($price !== '') : ?>
                    <p class="kkm-program-price"><?php echo esc_html($price); ?></p>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php elseif ($content) : ?>
    <?php echo wp_kses_post($content); ?>
<?php else : ?>
    <a class="more" href="https://arkad.pro/">Программы 1С и услуги по автоматизации</a>
<?php endif; ?>
