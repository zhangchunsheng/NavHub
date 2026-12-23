<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area nh-panel mt-6 px-5 py-6 sm:px-8 sm:py-8">

	<?php
	// You can start editing here -- including this comment!
	if ( have_comments() ) :
		?>
		<h2 class="comments-title text-xl font-semibold leading-8 text-slate-900 dark:text-white">
			<?php
			$comments_number = get_comments_number();
			if ( '1' === $comments_number ) {
				/* translators: %s: post title */
				printf( _x( 'One Reply to &ldquo;%s&rdquo;', 'comments title', 'twentyseventeen' ), get_the_title() );
			} else {
				printf(
					/* translators: 1: number of comments, 2: post title */
					_nx(
						'%1$s Reply to &ldquo;%2$s&rdquo;',
						'%1$s Replies to &ldquo;%2$s&rdquo;',
						$comments_number,
						'comments title',
						'twentyseventeen'
					),
					number_format_i18n( $comments_number ),
					get_the_title()
				);
			}
			?>
		</h2>

		<ol class="comment-list mt-6 list-none space-y-6 p-0 [&_.avatar]:h-10 [&_.avatar]:w-10 [&_.avatar]:rounded-full [&_.children]:ml-5 [&_.children]:mt-6 [&_.children]:list-none [&_.children]:space-y-6 [&_.children]:p-0 sm:[&_.children]:ml-12 [&_.comment-author]:flex [&_.comment-author]:items-center [&_.comment-author]:gap-2 [&_.comment-author]:text-sm [&_.comment-body]:rounded-xl [&_.comment-body]:border [&_.comment-body]:border-slate-200 [&_.comment-body]:bg-slate-50/60 [&_.comment-body]:p-4 dark:[&_.comment-body]:border-slate-800 dark:[&_.comment-body]:bg-slate-950/40 sm:[&_.comment-body]:p-5 [&_.comment-content]:mt-4 [&_.comment-content]:break-words [&_.comment-content]:text-sm [&_.comment-content]:leading-7 [&_.comment-content]:text-slate-600 dark:[&_.comment-content]:text-slate-300 [&_.comment-content_a]:text-nav-600 dark:[&_.comment-content_a]:text-nav-100 [&_.comment-content_p]:my-3 [&_.comment-meta]:flex [&_.comment-meta]:flex-wrap [&_.comment-meta]:items-center [&_.comment-meta]:justify-between [&_.comment-meta]:gap-3 [&_.comment-metadata]:text-xs [&_.comment-metadata]:text-slate-500 dark:[&_.comment-metadata]:text-slate-400 [&_.comment-metadata_a]:hover:text-nav-600 [&_.fn]:font-semibold [&_.fn]:text-slate-800 dark:[&_.fn]:text-slate-100 [&_.reply]:mt-4 [&_.reply]:text-sm [&_.comment-reply-link]:font-medium [&_.comment-reply-link]:text-nav-600 [&_.comment-reply-link]:hover:text-nav-700 dark:[&_.comment-reply-link]:text-nav-100 [&_.says]:sr-only">
			<?php
				wp_list_comments(
					array(
						'avatar_size' => 100,
						'style'       => 'ol',
						'short_ping'  => true,
					)
				);
			?>
		</ol>

		<?php


	endif; // Check for have_comments().

	// If comments are closed and there are comments, let's leave a little note, shall we?
	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
		?>

		<p class="no-comments mt-6 rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300"><?php _e( 'Comments are closed.', 'twentyseventeen' ); ?></p>
		<?php
	endif;
	?>

	<div class="[&_.cancel-comment-reply-link]:ml-2 [&_.cancel-comment-reply-link]:text-sm [&_.cancel-comment-reply-link]:font-normal [&_.comment-form-cookies-consent]:flex [&_.comment-form-cookies-consent]:items-center [&_.comment-form-cookies-consent]:gap-2 [&_.comment-form-cookies-consent_label]:mb-0 [&_.comment-form-cookies-consent_label]:font-normal [&_.comment-notes]:text-sm [&_.comment-notes]:leading-6 [&_.comment-notes]:text-slate-500 dark:[&_.comment-notes]:text-slate-400 [&_.comment-reply-title]:text-xl [&_.comment-reply-title]:font-semibold [&_.comment-reply-title]:text-slate-900 dark:[&_.comment-reply-title]:text-white [&_.comment-respond]:mt-8 [&_.comment-respond]:border-t [&_.comment-respond]:border-slate-200 [&_.comment-respond]:pt-6 dark:[&_.comment-respond]:border-slate-800 [&_.form-submit]:pt-1 [&_.logged-in-as]:text-sm [&_.logged-in-as]:leading-6 [&_.logged-in-as]:text-slate-500 dark:[&_.logged-in-as]:text-slate-400 [&_.logged-in-as_a]:text-nav-600 dark:[&_.logged-in-as_a]:text-nav-100 [&_.required]:text-red-600 [&_input:not([type=checkbox]):not([type=submit])]:mt-2 [&_input:not([type=checkbox]):not([type=submit])]:block [&_input:not([type=checkbox]):not([type=submit])]:w-full [&_input:not([type=checkbox]):not([type=submit])]:rounded-xl [&_input:not([type=checkbox]):not([type=submit])]:border [&_input:not([type=checkbox]):not([type=submit])]:border-slate-300 [&_input:not([type=checkbox]):not([type=submit])]:bg-white [&_input:not([type=checkbox]):not([type=submit])]:px-3 [&_input:not([type=checkbox]):not([type=submit])]:py-2 [&_input:not([type=checkbox]):not([type=submit])]:text-sm [&_input:not([type=checkbox]):not([type=submit])]:text-slate-800 [&_input:not([type=checkbox]):not([type=submit])]:outline-none [&_input:not([type=checkbox]):not([type=submit])]:placeholder:text-slate-400 focus:[&_input:not([type=checkbox]):not([type=submit])]:border-nav-600 focus:[&_input:not([type=checkbox]):not([type=submit])]:ring-2 focus:[&_input:not([type=checkbox]):not([type=submit])]:ring-nav-100 dark:[&_input:not([type=checkbox]):not([type=submit])]:border-slate-700 dark:[&_input:not([type=checkbox]):not([type=submit])]:bg-slate-950 dark:[&_input:not([type=checkbox]):not([type=submit])]:text-slate-200 [&_label]:mb-2 [&_label]:block [&_label]:text-sm [&_label]:font-medium [&_label]:text-slate-700 dark:[&_label]:text-slate-200 [&_textarea]:mt-2 [&_textarea]:block [&_textarea]:min-h-32 [&_textarea]:w-full [&_textarea]:rounded-xl [&_textarea]:border [&_textarea]:border-slate-300 [&_textarea]:bg-white [&_textarea]:px-3 [&_textarea]:py-2 [&_textarea]:text-sm [&_textarea]:text-slate-800 [&_textarea]:outline-none [&_textarea]:placeholder:text-slate-400 focus:[&_textarea]:border-nav-600 focus:[&_textarea]:ring-2 focus:[&_textarea]:ring-nav-100 dark:[&_textarea]:border-slate-700 dark:[&_textarea]:bg-slate-950 dark:[&_textarea]:text-slate-200">
		<?php comment_form( array( 'class_form' => 'comment-form mt-6 space-y-5', 'class_submit' => 'nh-button' ) ); ?>
	</div>

</div><!-- #comments -->
