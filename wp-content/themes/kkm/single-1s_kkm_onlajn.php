<?php 
/***
 * Template name: KKM 1C
 * Template Post Type: post
 */
get_header(); ?>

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
		<div class="row">
					<div class="col-lg-4">
						<div class="img-wrap">
							<!-- <div class="sticker stock-in"><?php the_field('status') ?></div> -->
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
						<div class="btnwrap">
						    <ul>
								<li><a href="#order" class="more">Оставить заявку</a></li>
								<?php
								if (have_rows('extra_links')) :
									while (have_rows('extra_links')) : the_row(); ?>
										<li><a href="<?php the_sub_field('link'); ?>" class="more"><?php the_sub_field('title'); ?></a></li>
								<?php endwhile;
								endif; ?>
							</ul>
    					</div>
					</div>
					<div class="col-lg-8">
						<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
								<h4>Описание</h4>
								<?php the_content(); ?>
							<?php endwhile; ?>
						<?php else : ?>
						<?php endif; ?>
						<div class="row prod">
						<?php
							if (have_rows('extra_products')) :
									while (have_rows('extra_products')) : the_row(); ?>
								<div class="col-md-6">
								<div class="prod-item">
									<img src="<?php the_sub_field('image'); ?>" alt="<?php the_sub_field('title'); ?>">
									<div class="text-wrap">
										<h5><?php the_sub_field('title'); ?></h5>
										<div class="price"><?php the_sub_field('price'); ?></div>
									</div>
								</div>
							    </div>
								<?php endwhile;
								endif; ?>
								</div>
						<?php if (get_field('price')) : ?>
							<div class="price_title">Цена: </div>
							<?php
							$price = intval(get_field('price'));
							$sale = intval(get_field('sale_price'));
							if (get_field('sale_price')) : ?>
								<div class="price ins"><?php the_field('price') ?> сом</div>
								<div class="sticker sale">Скидка <?php echo $price - $sale; ?> сом</div>
								<div class="sale_price"><?php echo $sale ?> сом</div>
							<?php else : ?>
								<div class="price"><?php the_field('price') ?> сом</div>
							<?php endif ?>
						<?php endif ?>
						
					</div>
				</div>
				<?php
				if (have_rows('tech')) : ?>
					<div class="row">
						<div class="col-md-8">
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
			    <?php $categories = get_the_category($post->ID);
					if ($categories) {
						$category_ids = array();
						foreach ($categories as $individual_category) $category_ids[] = $individual_category->term_id;
						$args = array(
							'category__in' => $category_ids, // Сортировка производится по категориям
							'post__not_in' => array($post->ID),
							'post_type' => 'post',
							'showposts' => 3, //Количество выводимых записей
							'ignore_sticky_posts' => 1
						); // Запрещаем повторение ссылок
						$my_query = new wp_query($args);
						if ($my_query->have_posts()) { ?>
        				<h2>Похожие</h2>
        				<div class="owl-carousel owl-catalog">
        					<?php while ($my_query->have_posts()) {
        								$my_query->the_post(); ?>
								<div class="products-item">
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail() ?>
										<?php kkm_product_badges(); ?>
										<h4><?php the_title(); ?></h4>
										<?php
											$price = intval(get_field('price'));
											$sale = intval(get_field('sale_price'));
											if (get_field('sale_price')) : ?>
												<div class="price ins"><?php the_field('price') ?> сом</div>
												<div class="sticker sale">Скидка <?php echo $price - $sale; ?> сом</div>
												<div class="sale_price"><?php echo $sale ?> сом</div>
											<?php elseif (get_field('price')) : ?>
												<div class="price"><?php the_field('price') ?> сом</div>
											<?php endif ?>
									</a>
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