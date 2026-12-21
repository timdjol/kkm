<?php
$equipment = kkm_service_equipment();
$status = isset($_GET['repair-request']) && is_string($_GET['repair-request'])
    ? sanitize_key(wp_unslash($_GET['repair-request']))
    : '';
$messages = array(
    'sent' => 'Заявка отправлена.',
    'invalid' => 'Проверьте поля заявки и отправьте её ещё раз.',
    'failed' => 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните в сервисный центр.',
);
$status = isset($messages[$status]) ? $status : '';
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

<?php if ($equipment) : ?>
    <details id="service-request" class="kkm-repair-request"<?php if ($status) echo ' open'; ?>>
        <summary>Оставить заявку</summary>
        <form class="kkm-repair-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="kkm_repair_request">
            <?php wp_nonce_field('kkm_repair_request', 'repair_nonce', false); ?>
            <div hidden><label>Сайт компании <input name="company_website" tabindex="-1" autocomplete="off"></label></div>
            <?php if ($status) : ?>
                <p class="kkm-repair-notice <?php echo esc_attr($status); ?>" role="status"><?php echo esc_html($messages[$status]); ?></p>
            <?php endif; ?>
            <div class="kkm-repair-form__row">
                <label>Вид оборудования
                    <select name="equipment_type" required>
                        <option value="">Выберите вид</option>
                        <?php foreach ($equipment as $type => $models) : ?>
                            <option value="<?php echo esc_attr($type); ?>"><?php echo esc_html($type); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Модель оборудования
                    <select name="equipment_model" required>
                        <option value="">Выберите модель</option>
                        <?php foreach ($equipment as $type => $models) : ?>
                            <optgroup label="<?php echo esc_attr($type); ?>">
                                <?php foreach ($models as $model) : ?>
                                    <option value="<?php echo esc_attr($model); ?>"><?php echo esc_html($model); ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <label>Описание неисправности
                <textarea name="fault" rows="4" maxlength="2000" required></textarea>
            </label>
            <label>Место покупки
                <textarea name="purchase" rows="2" maxlength="500" placeholder="Когда и где купили, продавец и его контакты" required></textarea>
            </label>
            <div class="kkm-repair-form__row">
                <label>ФИО или название организации
                    <input name="customer" maxlength="150" required>
                </label>
                <label>Телефон контактного лица
                    <input type="tel" name="phone" maxlength="30" autocomplete="tel" inputmode="tel" required>
                </label>
            </div>
            <p class="kkm-repair-form__note">Заявка не является обязательством сервисного центра принять технику на ремонт и выполнить ремонт.</p>
            <button type="submit">Отправить заявку</button>
        </form>
    </details>
<?php endif; ?>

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
            <p>Опишите неисправность и укажите модель оборудования в заявке. Сервисный центр свяжется с вами, чтобы уточнить порядок приёма техники.</p>
        </div>
    <?php endif; ?>
</div>
