<?php
/**
 * Single post content.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry__header">
		<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
		<h1 class="page__title"><?php the_title(); ?></h1>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="entry__image"><?php the_post_thumbnail( 'large' ); ?></div>
	<?php endif; ?>
	<div class="entry__content">
		<?php
		the_content();
		wp_link_pages();
		?>
	</div>
</article>
