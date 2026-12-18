<?php

/***
 *Template name: Second
 */
get_header(); ?>

<style>

    /* HERO BLOCK */
    .hero-kkm {
        padding: 20px 0 10px;
    }

    .hero-card {
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .08);
        /* border-radius: 18px; */
        box-shadow: 0 8px 24px rgba(0, 0, 0, .06);
        padding: 22px;
    }

    .hero-head {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .hero-title {
        margin: 0;
        font-weight: 700;
        font-size: 42px;
        line-height: 1.1;
        text-align: center;
        color: #1f4f8f;
        /* можешь подогнать под фирменный */
    }

    /* GRID */
    .hero-grid {
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        gap: 22px;
        align-items: start;
    }

    .hero-subtitle {
        margin: 0 0 12px;
        font-size: 20px;
        font-weight: 700;
        color: #2b2b2b;
    }

    /* ===== DEVICE BLOCK (твой код) ===== */
    .device {
        padding: 40px 0;
        background: #fff;
    }

    /* чтобы строки не прилипали к краям */
    .device .container {
        max-width: 1200px;
    }

    /* 1) ДВЕ ВЕРХНИЕ СТРОКИ: .row.device-item */
    .device .row.device-item {
        background: #fff;
        border: 1px solid #e9eef3;
        /* border-radius: 10px; */
        box-shadow: 0 10px 26px rgba(0, 0, 0, .06);
        padding: 24px;
        margin: 0 0 20px;
        align-items: center;
    }

    @media (max-width: 767px) {
        .device .row.device-item {
            padding: 18px;
        }
    }

    /* картинка слева */
    .device .row.device-item .col-md-4 img {
        width: 100%;
        max-width: 260px;
        height: auto;
        display: block;
        margin: 0 auto;
        object-fit: contain;
    }

    /* тексты справа */
    .device .row.device-item .col-md-8 p {
        margin: 0 0 10px;
        font-size: 17px;
        line-height: 1.45;
        color: #2b2b2b;
    }

    /* первый абзац выделяем как заголовок */
    .device .row.device-item .col-md-8 p:first-child {
        font-size: 20px;
        font-weight: 800;
        color: #1b4d8f;
        margin-bottom: 12px;
    }

    /* кнопки-ссылки (Инструкция/Описание) */
    .device .row.device-item ul {
        list-style: none;
        padding: 0;
        margin: 14px 0 0;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .device .row.device-item ul li a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        /* border-radius: 8px; */
        border: 1px solid #dfe7ef;
        background: #f6f8fb;
        text-decoration: none;
        font-weight: 800;
        color: #1b4d8f;
        transition: .2s ease;
    }

    .device .row.device-item ul li a:hover {
        background: #1b4d8f;
        border-color: #1b4d8f;
        color: #fff;
    }

    /* 2) НИЖНИЕ 4 КАРТОЧКИ (внутри col-lg-3): .device-item */
    .device .col-lg-3 .device-item,
    .device .col-md-6 .device-item {
        background: #fff;
        border: 1px solid #e9eef3;
        /* border-radius: 12px; */
        box-shadow: 0 10px 26px rgba(0, 0, 0, .05);
        padding: 18px;
        text-align: center;
        height: 100%;
        transition: .2s ease;
        margin-bottom: 18px;
    }

    .device .col-lg-3 .device-item:hover,
    .device .col-md-6 .device-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 34px rgba(0, 0, 0, .08);
    }

    /* картинка товара */
    .device .col-lg-3 .device-item img,
    .device .col-md-6 .device-item img {
        width: 100%;
        height: 140px;
        object-fit: contain;
        display: block;
        margin: 0 auto 10px;
    }

    /* название */
    .device .col-lg-3 .device-item h5,
    .device .col-md-6 .device-item h5 {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 8px;
        color: #2b2b2b;
    }

    /* цена */
    .device .col-lg-3 .device-item .price,
    .device .col-md-6 .device-item .price {
        font-size: 18px;
        font-weight: 900;
        color: #1b4d8f;
    }

    /* чтобы нижний ряд красиво дышал */
    .device .row+.row {
        margin-top: 10px;
    }

    /* ===== Аккордеон "Описание" ===== */
    .device .desc-toggle {
        border: 1px solid #dfe7ef;
        background: #f6f8fb;
        color: #1b4d8f;
        font-weight: 800;
        padding: 10px 16px;
        /* border-radius: 8px; */
        cursor: pointer;
        transition: .2s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .device .desc-toggle:hover {
        background: #1b4d8f;
        border-color: #1b4d8f;
        color: #fff;
    }

    /* стрелочка */
    .device .desc-toggle .chev {
        width: 10px;
        height: 10px;
        display: inline-block;
        border-right: 2px solid currentColor;
        border-bottom: 2px solid currentColor;
        transform: rotate(45deg);
        transition: .2s ease;
        position: relative;
        top: -2px;
    }

    .device .desc-toggle[aria-expanded="true"] .chev {
        transform: rotate(-135deg);
        top: 2px;
    }

    .device .desc-accordion {
        margin-top: 14px;
        padding: 14px 16px;
        border: 1px solid #e9eef3;
        /* border-radius: 10px; */
        background: #ffffff;
    }

    .device .desc-accordion p {
        margin: 0 0 10px;
        line-height: 1.5;
    }

    .device .desc-list {
        margin: 0;
        padding-left: 18px;
    }

    .device .desc-list li {
        margin: 6px 0;
    }
</style>

<nav class="section-nav" aria-label="Разделы регистрации ККМ">
    <div class="container">
        <ul>
            <li><a href="<?php echo esc_url(home_url('/#device')); ?>">Оборудование</a></li>
            <li><a href="#docs">Документы</a></li>
            <li><a href="#plan">Тарифы</a></li>
            <li><a href="#cto">ЦТО</a></li>
        </ul>
    </div>
</nav>

<div class="device" id="device">
    <div class="container">
        <div class="row">
            <?php
            $i=0;
            if (have_rows('devices', 8)) :
                while (have_rows('devices', 8)) : the_row();$i++;?>
                    <div class="row device-item">
                        <div class="col-md-4">
                            <img src="<?php the_sub_field('image'); ?>" alt="<?php the_sub_field('title'); ?>">
                        </div>
                        <div class="col-md-8">
                            <h5><?php the_sub_field('title'); ?></h5>
                            <?php the_sub_field('short_descr'); ?>
                            <ul>
                                <li><a href="<?php the_sub_field('file'); ?>" target="_blank">Инструкция</a></li>
                                <li>
                                    <button class="desc-toggle" type="button" aria-expanded="false" aria-controls="desc-<?= $i; ?>">
                                        Описание
                                        <span class="chev" aria-hidden="true"></span>
                                    </button>
                                </li>
                            </ul>
                            <div class="desc-accordion" id="desc-<?= $i; ?>" hidden>
                                <?php the_sub_field('descr'); ?>
                            </div>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
        <div class="row">
            <?php
            if (have_rows('devices_extra', 8)) :
                while (have_rows('devices_extra', 8)) : the_row(); ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="device-item">
                            <img src="<?php the_sub_field('image'); ?>" alt="<?php the_sub_field('title'); ?>">
                            <h5><?php the_sub_field('title'); ?></h5>
                            <div class="price"><?php the_sub_field('price'); ?></div>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>

<div class="register" id="docs">
    <div class="container">
        <h2><?php the_field('reg-title', 8) ?></h2>
        <div class="row">
            <?php
            if (have_rows('reg', 8)) :
                while (have_rows('reg', 8)) : the_row(); ?>
                    <div class="col-md-6">
                        <div class="register-item">
                            <h4><?php the_sub_field('title'); ?></h4>
                            <?php the_sub_field('descr'); ?>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>

<div class="plans" id="plan">
    <div class="container">
        <h2><?php the_field('plan-title', 8) ?></h2>
        <div class="row">
            <?php
            if (have_rows('plan', 8)) :
                while (have_rows('plan', 8)) : the_row(); ?>
                    <div class="col-md-4">
                        <div class="plans-item">
                            <h4><?php the_sub_field('title'); ?></h4>
                            <div class="price"><?php the_sub_field('price'); ?></div>
                            <div class="descr"><?php the_sub_field('descr'); ?></div>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>

<div class="centerblock" id="cto">
    <div class="container">
        <div class="row justify-content-center">
            <h2><?php the_field('sto-title', 8) ?></h2>
            <?php
            $m = 0;
            if (have_rows('sto', 8)) :
                while (have_rows('sto', 8)) : the_row();
                    $m++; ?>
                    <div class="col-md-4">
                        <div class="centerblock-item">
                            <img src="<?php the_sub_field('image'); ?>" alt="">
                            <h4><?php the_sub_field('title'); ?></h4>
                            <div class="address"><?php the_sub_field('address'); ?></div>
                            <div class="phone"><a href="tel:"><?php the_sub_field('phone'); ?></a></div>
                            <div class="btn-wrap">
                                <a href="#callback<?= $m ?>" class="more">Отправить вопрос</a>
                            </div>
                        </div>
                        <div class="hidden">
                            <div id="callback<?= $m ?>" class="form-callback">
                                <h3><?php the_sub_field('title'); ?></h3>
                                <?php the_sub_field('email'); ?>
                            </div>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>


<script>
    function openCity(evt, cityName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(cityName).style.display = "block";
        evt.currentTarget.className += " active";
    }

    function openCount(evt, countName) {
        var j, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontentt");
        for (j = 0; j < tabcontent.length; j++) {
            tabcontent[j].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinkss");
        for (j = 0; j < tablinks.length; j++) {
            tablinks[j].className = tablinks[j].className.replace(" active", "");
        }
        document.getElementById(countName).style.display = "block";
        evt.currentTarget.className += " active";
    }
</script>

<script>
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.desc-toggle');
        if (!btn) return;

        const id = btn.getAttribute('aria-controls');
        const panel = document.getElementById(id);
        if (!panel) return;

        const isOpen = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!isOpen));
        panel.hidden = isOpen; // true => скрыть, false => показать
    });
</script>

<?php get_footer(); ?>