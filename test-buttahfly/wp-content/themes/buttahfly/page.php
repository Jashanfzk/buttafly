<?php include(TEMPLATEPATH . '/header.php'); ?>

<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
	<?php if (is_page('privacy-policy')) : ?>
		<?php include(TEMPLATEPATH . '/page-privacy-content.php'); ?>
	<?php else : ?>
		<div class="banner">
			<div class="banner__container">
				<header class="banner__header">
					<?php if (get_field('page_title')) { ?>
						<h1 class="banner__headline"><?php echo get_field('page_title'); ?></h1>
					<?php } else { ?>
						<h1 class="banner__headline"><?php the_title(); ?></h1>
					<?php } ?>
				</header>
			</div>
		</div>

		<article class="layout layout--page">
			<div class="container container--min">
				<div class="content-block">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
	<?php endif; ?>
								
<?php endwhile; endif; ?>

<?php get_footer(); ?>