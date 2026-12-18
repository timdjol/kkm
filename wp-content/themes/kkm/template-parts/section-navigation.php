<?php
$home_template = get_page_template_slug((int) get_option('page_on_front'));
$links = array(
    $home_template === 'page-home.php' ? 'kkm' : 'main' => 'Купить ККМ',
    'device' => 'Торговое оборудование',
    $home_template === 'page-home.php' ? 'official' : 'promo' => $home_template === 'page-home.php' ? 'Официальная информация' : 'Скидки и акции',
) + kkm_home_sections();
?>
<nav class="section-nav" aria-label="Разделы сайта">
    <div class="container">
        <ul>
            <?php foreach ($links as $id => $title) : ?>
                <li><a href="<?php echo esc_url(home_url('/#' . $id)); ?>"><?php echo esc_html($title); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>
