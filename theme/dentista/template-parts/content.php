<?php
/**
 * Post summary card (blog index, archives, search).
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'dentista-card' ); ?>
		</a>
	<?php endif; ?>
	<div class="post-card__body">
		<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
		<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="post-card__excerpt"><?php the_excerpt(); ?></div>
		<a class="post-card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'dentista' ); ?> &rarr;</a>
	</div>
</article>
