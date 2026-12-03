<?php
/**
 * Fallback template (blog index and anything without a more specific template).
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container page">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<h1 class="page__title"><?php single_post_title(); ?></h1>
	<?php elseif ( is_archive() ) : ?>
		<h1 class="page__title"><?php the_archive_title(); ?></h1>
	<?php elseif ( is_search() ) : ?>
		<h1 class="page__title">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Search results for: %s', 'dentista' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
			?>
		</h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="posts">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
