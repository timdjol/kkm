<?php

/***
 *Template name: Контакты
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

<?php
$latitude = get_field('lat', 'option');
$longitude = get_field('lng', 'option');
$office_latitude = 42.880533;
$office_longitude = 74.618751;
$valid_coordinates = is_numeric($latitude) && is_numeric($longitude)
    && abs((float) $latitude) <= 90 && abs((float) $longitude) <= 180;
if (!$valid_coordinates) {
    $latitude = $office_latitude;
    $longitude = $office_longitude;
}
$map_query = $latitude . ',' . $longitude;
$map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($map_query);
$map_embed_url = 'https://maps.google.com/maps?output=embed&z=17&q=' . rawurlencode($map_query);
?>

<section class="kkm-contact-map" aria-label="Как добраться">
    <div class="container">
        <div class="kkm-contact-map__details">
            <h2>Бишкек, ул. Михаила Фрунзе, 300</h2>
            <a class="more" href="<?php echo esc_url($map_url); ?>">Открыть в Google Картах</a>
        </div>
        <iframe class="kkm-contact-map__embed" src="<?php echo esc_url($map_embed_url); ?>"
                title="Расположение офиса KKM в Google Картах" loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
</section>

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
