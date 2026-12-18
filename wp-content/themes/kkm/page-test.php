<?php

/***
 *Template name: Home Test
 */
get_header(); ?>

<style>

    .tabs {
        list-style: none;
        padding: 0;
        margin: 0 0 15px;
        display: flex;
        gap: 12px;
    }

    .tabs .tab {
        cursor: pointer;
        padding: 10px 14px;
        /* border-radius: 8px; */
        background: #f2f2f2;
    }

    .tabs .tab.active {
        background: #ddd;
    }

    .tabs-contents .tab-pane {
        display: none;
    }

    .tabs-contents .tab-pane.active {
        display: block;
    }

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

    /* LEFT: tabs */
    #kkm-tabs.tabs {
        list-style: none;
        padding: 0;
        margin: 0 0 14px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    #kkm-tabs .tab {
        cursor: pointer;
        user-select: none;
        padding: 10px 14px;
        /* border-radius: 12px; */
        background: #f3f5f8;
        border: 1px solid rgba(0, 0, 0, .06);
        font-weight: 600;
        transition: .2s ease;
    }

    #kkm-tabs .tab:hover {
        transform: translateY(-1px);
    }

    #kkm-tabs .tab.active {
        background: #1f4f8f;
        border-color: #1f4f8f;
        color: #fff;
    }

    .tabs-contents .tab-pane {
        display: none;
    }

    .tabs-contents .tab-pane.active {
        display: block;
    }

    .hero-text {
        margin: 0;
        font-size: 16px;
        line-height: 1.55;
        color: #333;
    }

    .hero-list {
        margin: 12px 0 0;
        padding: 0;
        list-style: none;
    }

    .hero-list li {
        position: relative;
        padding-left: 22px;
        margin-bottom: 6px;
        font-size: 15px;
        color: #333;
    }

    .hero-list li::before {
        content: "✓";
        position: absolute;
        left: 0;
        top: 0;
        color: #1f4f8f;
        font-weight: 700;
    }

    /* RIGHT: contacts */
    .hero-contacts {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .contact-card {
        background: #fbfbfc;
        border: 1px solid rgba(0, 0, 0, .06);
        /* border-radius: 14px; */
        padding: 14px;
    }

    .contact-title {
        margin: 0 0 8px;
        font-size: 16px;
        font-weight: 700;
        color: #1f1f1f;
    }

    .contact-line {
        font-size: 14px;
        color: #444;
        margin-bottom: 10px;
    }

    .contact-phones {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .contact-phones a {
        font-weight: 700;
        color: #1f4f8f;
        text-decoration: none;
    }

    .contact-phones a:hover {
        text-decoration: underline;
    }

    .hero-kkm .buy {
        margin-top: 20px;
    }

    .hero-kkm .buy .more {
        font-size: 24px;
        display: block;
        text-align: center;
        font-family: Oswald, sans-serif;
        font-weight: bold;
        text-transform: uppercase;
        background-color: #005590;
        color: #fff;
    }

    .hero-kkm .buy .more:hover {
        background-color: #023a61;
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
        .hero-title {
            font-size: 34px;
        }

        .hero-grid {
            grid-template-columns: 1fr;
        }

        .hero-contacts {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .hero-card {
            padding: 16px;
            /* border-radius: 16px; */
        }

        .hero-title {
            font-size: 28px;
        }

        #kkm-tabs .tab {
            width: 100%;
            text-align: center;
            margin: 0;
        }
    }

    .promo {
        padding: 30px 0;
        background-color: #f5f5f5;
    }

    .promo-title {
        margin: 0 0 18px;
    }

    .promo-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    /* CARD */
    .promo-card {
        position: relative;
        /* border-radius: 18px; */
        overflow: hidden;
        min-height: 290px;
        display: grid;
        grid-template-columns: 1.2fr .8fr;
        align-items: stretch;
        padding: 18px;
        border: 1px solid rgba(0, 0, 0, .06);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
    }

    .promo-content {
        color: #fff;
        padding-right: 10px;
    }

    .promo-h {
        margin: 0 0 10px;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.15;
    }

    .promo-p {
        margin: 0 0 12px;
        font-size: 14px;
        line-height: 1.4;
        opacity: .95;
    }

    .promo-list {
        margin: 0 0 12px;
        padding-left: 18px;
        font-size: 14px;
        line-height: 1.35;
        opacity: .95;
    }

    .promo-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 16px;
        /* border-radius: 12px; */
        background: #fff;
        color: #222;
        font-weight: 800;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, .6);
        transition: .2s ease;
        position: absolute;
        bottom: 16px;
    }

    .promo-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 18px rgba(0, 0, 0, .18);
    }

    .promo-media {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .promo-media img {
        width: 100%;
        max-width: 210px;
        height: auto;
        object-fit: contain;
        filter: drop-shadow(0 12px 18px rgba(0, 0, 0, .25));
    }

    .footer {
        border-top: 1px solid #c3c6c8;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .promo-grid {
            grid-template-columns: 1fr;
        }

        .promo-card {
            grid-template-columns: 1.1fr .9fr;
        }
    }

    @media (max-width: 575px) {
        .promo-card {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .promo-media {
            justify-content: center;
        }

        .promo-media img {
            max-width: 150px;
        }
        .promo-btn{
        	position: relative;
            bottom: 0;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabsWrap = document.getElementById('kkm-tabs');
        if (!tabsWrap) return;

        const tabs = tabsWrap.querySelectorAll('.tab');
        const panes = document.querySelectorAll('.tabs-contents .tab-pane');

        tabsWrap.addEventListener('click', function(e) {
            const tab = e.target.closest('.tab');
            if (!tab) return;

            const id = tab.dataset.tab;

            tabs.forEach(t => t.classList.remove('active'));
            panes.forEach(p => p.classList.remove('active'));

            tab.classList.add('active');

            const pane = document.getElementById(id);
            if (pane) pane.classList.add('active');
        });
    });
</script>

<section class="hero-kkm" id="main">
    <div class="container">
        <div class="hero-card">
            <div class="hero-head">
                <h2 class="hero-title">Купить ККМ</h2>
            </div>

            <div class="hero-grid">
                <!-- LEFT -->
                <div class="hero-left">
                    <ul class="tabs" id="kkm-tabs">
                        <li class="tab active" data-tab="tab-1"><?php the_field('main_title1', 8) ?></li>
                        <li class="tab" data-tab="tab-2"><?php the_field('main_title2', 8) ?></li>
                    </ul>

                    <div class="tabs-contents">
                        <div class="tab-pane active" id="tab-1">
                            <?php the_field('main_descr1', 8) ?>
                        </div>
                        <div class="tab-pane" id="tab-2">
                            <?php the_field('main_descr2', 8) ?>
                        </div>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="hero-right">
                    <h4 class="hero-subtitle">Регистрация ККМ</h4>
                    <div class="hero-contacts">
                        <?php
                        if (have_rows('filials', 8)) :
                            while (have_rows('filials', 8)) : the_row(); ?>
                                <div class="contact-card">
                                    <h5 class="contact-title"><?php the_sub_field('title'); ?></h5>
                                    <div class="contact-line"><?php the_sub_field('address'); ?></div>
                                    <div class="contact-phones">
                                        <a href="tel:<?php the_sub_field('phone'); ?>"><?php the_sub_field('phone'); ?></a>
                                        <a href="tel:<?php the_sub_field('phone2'); ?>"><?php the_sub_field('phone2'); ?></a>
                                    </div>
                                </div>
                        <?php endwhile;
                        endif; ?>
                    </div>
                    <div class="btn-wrap buy">
                        <a href="<?php echo esc_url(home_url('/kupit-kkm/')); ?>" class="more">Купить ККМ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="products device" id="device">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Торговое оборудование</h2>
                <div class="tab">
                    <?php
                    $cat_args = array(
                        'orderby' => 'menu_order',
                        'order' => 'ASC',
                        'child_of'     => 0,
                        'parent'       => 10,
                        'meta_key' => 'show_home'
                    );
                    $categories = get_categories($cat_args);
                    $i = 0;

                    foreach ($categories as $category) {
                        $args = array(
                            'showposts' => -1,
                            'category__in' => array($category->term_id),
                            'ignore_sticky_posts' => 1
                        );
                        $i++;

                        $posts = get_posts($args);

                        if ($i == 1) {
                            echo '<button class="tablinks active" onclick="openCity(event, ' . $i . ')">' . $category->name . '</button>';
                        } else {
                            echo '<button class="tablinks" onclick="openCity(event, ' . $i . ')">' . $category->name . '</button>';
                        }
                    }
                    ?>
                </div>

                <?php
                $cat_args = array(
                    'orderby' => 'menu_order',
                    'order' => 'ASC',
                    'child_of'     => 0,
                    'parent'       => 10,
                    'meta_key' => 'show_home'
                );
                $categories = get_categories($cat_args);
                $j = 0;

                foreach ($categories as $category) {
                    $args = array(
                        'showposts' => -1,
                        'category__in' => array($category->term_id),
                        'ignore_sticky_posts' => 1
                    );
                    $j++;
                    $posts = get_posts($args);

                    if ($j == 1) {
                        echo '<div id="' . $j . '" class="tabcontent active">';
                    } else {
                        echo '<div id="' . $j . '" class="tabcontent">';
                    }
                    echo '<div class="row">';
                    foreach ($posts as $post) {
                        setup_postdata($post); ?>
                        <div class="col-lg-3 col-md-6">
                            <div class="products-item">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="img" style="background-image: url(<?php echo get_the_post_thumbnail_url() ?>)"></div>

                                    <?php kkm_product_badges(); ?>
                                    <h4><?php the_title(); ?></h4>
                                </a>
                                <?php
                                $price = get_field('price');
                                if ($price) : ?>
                                    <div class="price"><?= $price ?> сом</div>
                                <?php else : ?>
                                    <div class="price str"><?php the_field('phone3', 'option') ?></div>
                                <?php endif ?>

                            </div>
                        </div>
                <?php
                        wp_reset_postdata();
                    }
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<section class="promo" id="promo">
    <div class="container">
        <h2 class="promo-title">Скидки и акции</h2>

        <div class="promo-grid">
            <?php
            if (have_rows('sales', 8)) :
                while (have_rows('sales', 8)) : the_row(); ?>
                    <article class="promo-card" style="background: <?php the_sub_field('bg'); ?>">
                        <div class="promo-content">
                            <h3 class="promo-h"><?php the_sub_field('title'); ?></h3>
                            <?php the_sub_field('descr'); ?>
                            <?php if(get_sub_field('btn')): ?>
                                <a class="promo-btn" href="<?php the_sub_field('link'); ?>"><?php the_sub_field('btn'); ?></a>
                            <?php endif?>
                        </div>
                        <div class="promo-media">
                            <img src="<?php the_sub_field('image'); ?>" alt="<?php the_sub_field('title'); ?>" loading="lazy">
                        </div>
                    </article>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/home-sections'); ?>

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

</script>

<?php get_footer(); ?>
