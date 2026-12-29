<?php get_header(); ?>

<div class="pagetitle">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php the_title(); ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="single">
    <div class="container">
        <?php $product_offer = kkm_product_offer(get_queried_object_id()); ?>
        <div class="row product-toolbar">
            <div class="col-lg-5">
                <div class="btn-wrap">
                    <a class="more" href="<?php echo esc_url(home_url('/#device')); ?>">← Вернуться к каталогу товаров</a>
                </div>
            </div>
            <?php if ($product_offer['primary'] !== '') : ?>
                <div class="col-lg-7">
                    <div class="product-price<?php if ($product_offer['secondary'] !== '') echo ' kkm-product-offer__primary'; ?>">Цена: <?php echo esc_html($product_offer['primary']); ?> сом</div>
                </div>
            <?php endif; ?>
        </div>
        <div class="row">
            <div class="col-lg-5">
                <div class="img-wrap">
                    <?php kkm_product_badges(); ?>
                    <div class="fotorama" data-allowfullscreen="true" data-nav="thumbs" data-loop="true" data-autoplay="3000">
                        <img loading="lazy" src="<?php echo get_the_post_thumbnail_url() ?>" alt="">
                        <?php
                        if (have_rows('images')) :
                            while (have_rows('images')) : the_row(); ?>
                                <img loading="lazy" src="<?php the_sub_field('image'); ?>" alt="">
                        <?php endwhile;
                        endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <?php if ($product_offer['secondary'] !== '') : ?>
                    <?php get_template_part('template-parts/product-offer'); ?>
                <?php endif; ?>
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                        <h4>Описание</h4>
                        <?php if (get_field('is_sale')) : ?>
                            <div class="sale-descr"><?php the_field('is_sale_descr') ?></div>
                        <?php endif;
                        the_content(); ?>
                    <?php endwhile; ?>
                <?php else : ?>
                <?php endif; ?>
                <?php
                if (have_rows('files')) : ?>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="tech files">
                                <h4>Файлы</h4>
                                <ul>
                                    <?php while (have_rows('files')) : the_row(); ?>
                                        <li><a target="_blank" href="<?php the_sub_field('file'); ?>" class="more"><?php the_sub_field('title'); ?></a></li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($product_offer['secondary'] === '') : ?>
                    <div class="btn-wrap">
                        <a href="#order" class="more">Оставить заявку</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
        if (have_rows('tech')) : ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="tech">
                        <h4>Технические характеристики</h4>
                        <table>
                            <?php while (have_rows('tech')) : the_row(); ?>
                                <tr>
                                    <td><?php the_sub_field('title'); ?></td>
                                    <td><?php the_sub_field('value'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>


<div class="products related">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Похожие</h2>
                <div class="owl-carousel owl-catalog">
                    <?php $categories = get_the_category($post->ID);
                    if ($categories) {
                        $category_ids = array();
                        foreach ($categories as $individual_category) $category_ids[] = $individual_category->term_id;
                        $args = array(
                            'category__in' => $category_ids, // Сортировка производится по категориям
                            'post__not_in' => array($post->ID),
                            'post_type' => 'post',
                            'showposts' => 4, //Количество выводимых записей
                            'ignore_sticky_posts' => 1
                        ); // Запрещаем повторение ссылок
                        $my_query = new wp_query($args);
                        if ($my_query->have_posts()) {
                            while ($my_query->have_posts()) {
                                $my_query->the_post();
                    ?>
                                <div class="products-item">
                                    <a href="<?php the_permalink(); ?>">
                                        <div class="img" style="background-image: url(<?php echo get_the_post_thumbnail_url() ?>)"></div>
                                        <?php kkm_product_badges(); ?>
                                        <?php if (get_field('is_sale') && get_field('is_sale_descr')) : ?>
                                            <div class="sale-descr"><?php the_field('is_sale_descr'); ?></div>
                                        <?php endif; ?>
                                        <h4><?php the_title(); ?></h4>
                                    </a>
                                    <?php get_template_part('template-parts/product-card-price'); ?>

                                </div>
                    <?php
                            }
                        }
                        wp_reset_query();
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bottom-nav">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul>
                    <li><a href="<?php echo get_home_url(); ?>#kkm">ККМ Онлайн</a></li>
                    <li><a href="<?php echo get_home_url(); ?>#device">Торговое оборудование</a></li>
                    <li><a href="<?php echo get_home_url(); ?>#official">Официальная информация</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
