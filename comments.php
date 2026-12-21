<?php
/**
 * Comments list and form.
 *
 * @package Business_Starter
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area mt-5">
	<?php if ( have_comments() ) : ?>
		<h2 class="h4 mb-4">
			<?php
			$bizst_count = get_comments_number();
			/* translators: %s: number of comments. */
			printf( esc_html( _n( '%s comment', '%s comments', $bizst_count, 'business-starter' ) ), esc_html( number_format_i18n( $bizst_count ) ) );
			?>
		</h2>

		<ol class="comment-list list-unstyled">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="text-body-secondary"><?php esc_html_e( 'Comments are closed.', 'business-starter' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit'       => 'btn btn-primary',
			'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title h4">',
			'title_reply_after'  => '</h2>',
		)
	);
	?>
</section>
