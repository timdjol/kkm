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

<div class="page">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<?php while (have_posts()) : the_post(); ?>
					<article class="kkm-prose kkm-text-page">
						<?php the_content(); ?>
					</article>
				<?php endwhile; ?>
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
