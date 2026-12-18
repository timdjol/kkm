<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="<?php bloginfo('charset'); ?>" />

	<title><?php the_field('pagetitle', 'option')?> | <?php wp_title("", true); ?></title>
	<meta name="description" content="<?php bloginfo('description'); ?>">

	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Template Basic Images Start -->
	<meta property="og:image" content="path/to/image.jpg">
	<link rel="icon" href="<?php echo get_stylesheet_directory_uri(); ?>/img/favicon.png">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_stylesheet_directory_uri(); ?>/img/favicon.png">
	<!-- Template Basic Images End -->
    <link rel="canonical" href="https://kkm.kg/" />

	<!-- Custom Browsers Color Start -->
	<meta name="theme-color" content="#000">
	<!-- Custom Browsers Color End -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&family=Oswald:wght@300;400;500;600;700&display=swap"
		rel="stylesheet">
	<?php wp_head(); ?>
	<?php
if(get_field('google', 'option')){
 the_field('google', 'option');
}
?>

<script src="https://www.google.com/recaptcha/api.js?render=6Lco2mclAAAAAE8vYdXPxZpTJnbtU6D3cwmX-xeB"></script>
</head>

<body>
    <?php
if(get_field('googletag', 'option')){
 the_field('googletag', 'option');
}
?>

<div class="site-header">
<header>
		<div class="container">
			<div class="row">
				<div class="col-md-2">
					<div class="logo">
					<a href="<?php echo get_home_url(); ?>"><img src="<?php the_field('logo', 'option')?>" alt=""></a>
					</div>
				</div>
				<div class="col-md-10">
					<ul>
						<li><a href="tel:<?php the_field('phone1', 'option')?>"><?php the_field('phone1', 'option')?></a></li>
						<li><a href="tel:<?php the_field('phone2', 'option')?>"><?php the_field('phone2', 'option')?></a></li>
						<li><a href="mailto:<?php the_field('email1', 'option')?>"><?php the_field('email1', 'option')?></a></li>
						<li><a href="mailto:<?php the_field('email2', 'option')?>"><?php the_field('email2', 'option')?></a></li>
					</ul>
				</div>
			</div>
		</div>
	</header>
	<?php get_template_part('template-parts/section-navigation'); ?>
</div>
