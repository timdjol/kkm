<?php
/***
 *Template name: Home
 */
get_header(); ?>

<div class="slider">
	<div class="owl-carousel owl-slider">
		<?php
		if (have_rows('slider')) :
			while (have_rows('slider')) : the_row(); ?>
				<div class="slider-item" style="background-image: url(<?php the_sub_field('image'); ?>)">
					<div class="overlay"></div>
					<div class="container">
						<div class="row">
							<?php
							if (get_sub_field('position') == 'справа') : ?>
								<div class="col-md-6"></div>
								<div class="col-md-6">
									<div class="text-wrap">
										<h2><?php the_sub_field('title'); ?></h2>
										<div class="descr"><?php the_sub_field('descr'); ?></div>
										<?php
										if (get_sub_field('link')) : ?>
											<div class="btn-wrap">
												<a href="<?php the_sub_field('link'); ?>" class="more">Подробнее</a>
											</div>
										<?php endif ?>
									</div>
								</div>
							<?php elseif (get_sub_field('position') == 'по центру') : ?>
								<div class="col-lg-6 offset-lg-3">
									<div class="text-wrap">
										<h2><?php the_sub_field('title'); ?></h2>
										<div class="descr"><?php the_sub_field('descr'); ?></div>
										<?php
										if (get_sub_field('link')) : ?>
											<div class="btn-wrap">
												<a href="<?php the_sub_field('link'); ?>" class="more">Подробнее</a>
											</div>
										<?php endif ?>
									</div>
								</div>
							<?php else : ?>
								<div class="col-md-6">
									<div class="text-wrap">
										<h2><?php the_sub_field('title'); ?></h2>
										<div class="descr"><?php the_sub_field('descr'); ?></div>
										<?php
										if (get_sub_field('link')) : ?>
											<div class="btn-wrap">
												<a href="<?php the_sub_field('link'); ?>" class="more">Подробнее</a>
											</div>
										<?php endif ?>
									</div>
								</div>
							<?php endif ?>

						</div>
					</div>
				</div>
		<?php endwhile;
		endif; ?>
	</div>
</div>

<div class="catalog" id="kkm">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h2>Купить ККМ Онлайн</h2>
			</div>
		</div>
		<?php
		$my_query = null;
		$my_query = new WP_Query(
			array(
				'post_type' => 'post',
				'cat' => 9,
				'post_status' => 'publish',
				'posts_per_page' => 6,
				'orderby' 	=> 'date',
				'order' 		=> 'DESC'
			)
		);
		if ($my_query->have_posts()) {
			while ($my_query->have_posts()) : $my_query->the_post(); ?>
				<div class="row catalog-item">
					<div class="col-md-3">
						<a href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail(); ?>
						</a>
					</div>
					<div class="col-md-9">
						<h5><?php the_title(); ?></h5>
						<?php the_excerpt(); ?>
						<div class="row prod">
						<?php
							if (have_rows('extra_products')) :
									while (have_rows('extra_products')) : the_row(); ?>
								<div class="col-md-6">
								<a href="<?php the_sub_field('link'); ?>">
								    <div class="prod-item">
									<img src="<?php the_sub_field('image'); ?>" alt="<?php the_sub_field('title'); ?>">
									<div class="text-wrap">
										<h5><?php the_sub_field('title'); ?></h5>
										<div class="price"><?php the_sub_field('price'); ?></div>
									</div>
								</div>
								</a>
							</div>
								<?php endwhile;
								endif; ?>
								</div>
						<div class="btn-wrap">
							<a href="<?php the_permalink(); ?>" class="more">Подробнее</a>
						</div>
					</div>
				</div>
		<?php endwhile;
		}
		wp_reset_query();
		?>
		<style>
		.prod a{
		    color: #333;
		    text-decoration: none;
		}
		</style>
	</div>
</div>

<div class="register">
	<div class="container">
		<h2><?php the_field('reg-title') ?></h2>
		<div class="row">
			<?php
			if (have_rows('reg')) :
				while (have_rows('reg')) : the_row(); ?>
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

<div class="plans">
	<div class="container">
		<h2><?php the_field('plan-title') ?></h2>
		<div class="row">
			<?php
			if (have_rows('plan')) :
				while (have_rows('plan')) : the_row(); ?>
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

<div class="centerblock">
	<div class="container">
		<div class="row justify-content-center">
			<h2><?php the_field('sto-title') ?></h2>
			<?php
			$m=0;
			if (have_rows('sto')) :
				while (have_rows('sto')) : the_row();$m++; ?>
					<div class="col-md-4">
						<div class="centerblock-item">
							<img src="<?php the_sub_field('image'); ?>" alt="">
							<h4><?php the_sub_field('title'); ?></h4>
							<div class="address"><?php the_sub_field('address'); ?></div>
							<div class="phone"><a href="tel:"><?php the_sub_field('phone'); ?></a></div>
							<div class="btn-wrap">
								<a href="#callback<?=$m?>" class="more">Отправить вопрос</a>
							</div>
						</div>
						<div class="hidden">
                        	<div id="callback<?=$m?>" class="form-callback">
                        	    <h3><?php the_sub_field('title'); ?></h3>
                        		<?php the_sub_field('email');?>
                        	</div>
                        </div>
					</div>
			<?php endwhile;
			endif; ?>
		</div>
	</div>
</div>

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
							'showposts' => 6,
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
					<a class="all" href="https://kkm.kg/category/torgovoe-oborudovanie/">Торговое оборудование</a>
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
						'showposts' => 6,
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
						echo '<div class="owl-carousel owl-products">';
						foreach ($posts as $post) {
							setup_postdata($post); ?>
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

<?php get_template_part('template-parts/home-sections'); ?>

<div class="official" id="official">
	<div class="container">
		<h2>Официальная информация</h2>
		<div class="row">
			<?php
			if (have_rows('official', 8)) :
				while (have_rows('official', 8)) : the_row(); ?>
					<div class="col-lg-3 col-md-4">
						<a href="<?php the_sub_field('link'); ?>" target="_blank">
							<div class="official-item">
								<?php the_sub_field('title'); ?>
							</div>
						</a>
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

</script>

<?php get_footer(); ?>