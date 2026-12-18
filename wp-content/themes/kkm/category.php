<?php get_header(); ?>

<div class="pagetitle">
	<div class="overlay"></div>
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1><?php single_cat_title(); ?></h1>
			</div>
		</div>
	</div>
</div>

<div class="page category">
	<div class="container">
		<div class="row">
			<div class="col-md-3">
				<div class="sidebar">
					<ul>
					<?php
			
					$cats = get_categories( array(
	'orderby'      => 'menu_order',
    'order'        => 'ASC',
    'hide_empty'   => 1,
	'parent'  => 10
) );

foreach ( $cats as $cat ) {

	echo '<li><a href="' . get_category_link( $cat->term_id ) . '">' . $cat->name . '</a></li>';
}
?>
					</ul>
				</div>
			</div>
			<div class="col-md-9">
				<div class="row">
					<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
							<div class="col-md-4">
								<div class="products-item">
								<a href="<?php the_permalink(); ?>">
									<div class="img" style="background-image: url(<?php echo get_the_post_thumbnail_url() ?>)"></div>
									<?php kkm_product_badges(); ?>
									<?php if (get_field('is_sale') && get_field('is_sale_descr')) : ?>
									    <div class="sale-descr"><?php the_field('is_sale_descr'); ?></div>
									<?php endif; ?>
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
						<?php endwhile; ?>
					<?php else : ?>
					<?php endif; ?>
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