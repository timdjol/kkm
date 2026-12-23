<?php
$repair_rows = array();
foreach (get_field('field_kkm_repair_rows', 'option') ?: array() as $row) {
    $columns = array();
    foreach ($row['columns'] ?? array() as $column) {
        $html = trim(wp_kses_post($column['content'] ?? ''));
        if ($html !== '') {
            $columns[] = $html;
        }
    }
    if ($columns) {
        $widths = $row['widths'] ?? 'equal';
        $repair_rows[] = array(
            'columns' => $columns,
            'widths' => count($columns) === 2 && in_array($widths, array('wide-first', 'wide-last'), true) ? $widths : 'equal',
        );
    }
}
?>

<?php if ($content) : ?>
    <div class="kkm-prose kkm-service-intro"><?php echo wp_kses_post($content); ?></div>
<?php endif; ?>

<div class="kkm-service-brands">
    <?php foreach (kkm_service_brands() as $brand) : ?>
        <article class="kkm-service-brand">
            <h3 class="kkm-service-brand__logo">
                <?php if (!empty($brand['logo'])) : ?>
                    <?php echo wp_get_attachment_image((int) $brand['logo'], 'medium', false, array('alt' => $brand['name'])); ?>
                <?php elseif (!empty($brand['asset'])) : ?>
                    <img src="<?php echo esc_url(get_theme_file_uri('img/service/' . $brand['asset'])); ?>" alt="<?php echo empty($brand['show_name']) ? esc_attr($brand['name']) : ''; ?>" width="240" height="48">
                    <?php if (!empty($brand['show_name'])) : ?>
                        <span><?php echo esc_html($brand['name']); ?></span>
                    <?php endif; ?>
                <?php else : ?>
                    <?php echo esc_html($brand['name']); ?>
                <?php endif; ?>
            </h3>
            <p>Официальный дистрибьютор<br>Сертифицированный сервисный центр</p>
            <?php if (!empty($brand['equipment'])) : ?>
                <p class="kkm-service-brand__equipment">Оборудование</p>
                <ul>
                    <?php foreach (array_filter(array_map('trim', preg_split('/\R/u', $brand['equipment']))) as $item) : ?>
                        <li><?php echo esc_html($item); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>

<div class="kkm-repair-conditions">
    <h3>Условия ремонта</h3>
    <?php if ($repair_rows) : ?>
        <?php foreach ($repair_rows as $row) : ?>
            <div class="kkm-repair-conditions__row <?php echo esc_attr($row['widths']); ?>">
                <?php foreach ($row['columns'] as $html) : ?>
                    <div class="kkm-prose kkm-repair-conditions__column"><?php echo $html; ?></div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="kkm-prose">
            <p>Позвоните в сервисный центр, чтобы уточнить условия приёма техники. Подготовьте модель оборудования и описание неисправности.</p>
        </div>
    <?php endif; ?>
</div>
