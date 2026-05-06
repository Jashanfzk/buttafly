<?php
$hero_image = '';
if (has_post_thumbnail(get_the_ID())) {
	$hero_image_data = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'banner');
	if (!empty($hero_image_data[0])) {
		$hero_image = $hero_image_data[0];
	}
}

$intro_title = function_exists('get_field') ? get_field('privacy_intro_title') : '';
$intro_text = function_exists('get_field') ? get_field('privacy_intro_text') : '';

if (!$intro_title) {
	$intro_title = __('Who We Are', 'buttahfly');
}

if (!$intro_text) {
	$home_url = home_url('/');
	$intro_text = sprintf(
		/* translators: %s is the site URL. */
		__('Our website address is: %s', 'buttahfly'),
		$home_url
	);
}
?>

<section
	class="privacy-hero"
	<?php if ($hero_image) : ?>
		style="background-image: linear-gradient(rgba(88, 159, 65, 0.65), rgba(35, 116, 11, 0.7)), url('<?php echo esc_url($hero_image); ?>');"
	<?php endif; ?>
>
	<div class="banner__container">
		<h1 class="banner__headline privacy-hero__title"><?php the_title(); ?></h1>
	</div>
</section>

<section class="privacy-intro">
	<div class="banner__container">
		<div class="privacy-intro__card">
			<h2 class="privacy-intro__title"><?php echo esc_html($intro_title); ?></h2>
			<p class="privacy-intro__text"><?php echo esc_html($intro_text); ?></p>
		</div>
	</div>
</section>

<article class="layout layout--page privacy-page">
	<div class="container container--min">
		<div class="content-block privacy-content">
			<?php the_content(); ?>
		</div>
	</div>
</article>
