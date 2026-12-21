<?php
/**
 * One post as a Bootstrap card (blog grid, archives, related posts).
 *
 * @package Business_Starter
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card h-100 post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="ratio ratio-16x9 d-block" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'bizst-card', array( 'class' => 'card-img-top object-fit-cover' ) ); ?>
		</a>
	<?php endif; ?>
	<div class="card-body d-flex flex-column">
		<?php if ( 'post' === get_post_type() ) : ?>
			<div class="mb-2"><?php bizst_post_categories(); ?></div>
		<?php endif; ?>
		<h2 class="card-title h5"><a class="stretched-link text-reset text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="card-text text-body-secondary small flex-grow-1"><?php the_excerpt(); ?></div>
		<?php if ( 'post' === get_post_type() ) : ?>
			<div class="small text-body-secondary mt-2 position-relative z-2"><?php bizst_posted_on(); ?></div>
		<?php endif; ?>
	</div>
</article>
