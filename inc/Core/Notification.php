<?php
/**
 * Send notification on every post update.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core;

use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Notification class.
 */
class Notification
{
	use HelperFunctions;
    use Hooker;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'post_updated', 'email', 10, 3 );
	}

	/**
	 * Send email notification when a post is updated.
	 *
	 * @param int     $post_id      Post ID.
	 * @param \WP_Post $post_after  Post object following the update.
	 * @param \WP_Post $post_before Post object before the update.
	 * @return void
	 */
	public function email( $post_id, $post_after = null, $post_before = null ) {
		// Early bailouts for common edge cases.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! isset( $post_before->ID, $post_after->ID ) || $post_before->ID !== $post_after->ID ) {
			return;
		}

		if ( ! $this->is_enabled( 'enable_notification_cb' ) ) {
			return;
		}

		// Skip the first save of a brand-new post (auto-draft → draft or publish).
		// This used to be detected by looking for revisions, which never exist for
		// post types without revision support, so those never sent any email.
		if ( 'auto-draft' === $post_before->post_status ) {
			return;
		}

		// Moving a post to or from the trash is not an edit (WordPress also changes
		// its slug, which would show up as a "Link" change).
		if ( 'trash' === $post_before->post_status || 'trash' === $post_after->post_status ) {
			return;
		}

		// Draft changes, including publishing a draft for the first time (that is
		// not an update of a published post), are sent only when draft
		// notifications are on.
		if ( ! $this->is_enabled( 'enable_draft_noti_cb' ) && 'draft' === $post_before->post_status ) {
			return;
		}

		if ( ! in_array( $post_before->post_type, $this->get_list( 'lmt_enable_noti_post_types', [ 'post' ] ), true ) ) {
			return;
		}

		// Build diff text only for changed fields.
		$diff = [];

		if ( $post_before->post_title !== $post_after->post_title ) {
			$diff[] = $this->diff_line( __( 'Title', 'wp-last-modified-info' ), $post_before->post_title, $post_after->post_title );
		}

		if ( $post_before->post_content !== $post_after->post_content ) {
			$diff[] = $this->diff_line( __( 'Content', 'wp-last-modified-info' ), $post_before->post_content, $post_after->post_content );
		}

		if ( $post_before->post_excerpt !== $post_after->post_excerpt ) {
			$diff[] = $this->diff_line( __( 'Excerpt', 'wp-last-modified-info' ), $post_before->post_excerpt, $post_after->post_excerpt );
		}

		if ( (int) $post_before->post_author !== (int) $post_after->post_author ) {
			$diff[] = $this->diff_line( __( 'Author', 'wp-last-modified-info' ), $this->author_name( $post_before->post_author ), $this->author_name( $post_after->post_author ) );
		}

		if ( $post_before->post_name !== $post_after->post_name ) {
			$diff[] = $this->diff_line( __( 'Link', 'wp-last-modified-info' ), $this->permalink( $post_before ), $this->permalink( $post_after ) );
		}

		if ( $post_before->comment_status !== $post_after->comment_status ) {
			$diff[] = $this->diff_line( __( 'Comment Status', 'wp-last-modified-info' ), $post_before->comment_status, $post_after->comment_status );
		}

		if ( $post_before->ping_status !== $post_after->ping_status ) {
			$diff[] = $this->diff_line( __( 'Ping Status', 'wp-last-modified-info' ), $post_before->ping_status, $post_after->ping_status );
		}

		$text = implode( "\n", $diff );
		$text = $this->do_filter( 'notification_content', $text, $post_id, $post_before, $post_after );

		if ( '' === $text ) {
			return; // Nothing changed.
		}

		// Collect recipients.
		$recipients = array_filter( array_map( 'trim', explode( ',', (string) $this->get_data( 'lmt_email_recipient', get_bloginfo( 'admin_email' ) ) ) ) );
		if ( $this->is_enabled( 'enable_author_noti_cb' ) ) {
			// The author after the change: when a post is given to someone else, the
			// previous author must not receive its new content.
			$author_email = get_the_author_meta( 'email', $post_after->post_author );
			if ( $author_email && ! in_array( $author_email, $recipients, true ) ) {
				$recipients[] = $author_email;
			}
		}
		$recipients = array_unique( array_filter( $recipients, 'is_email' ) );

		if ( ! $recipients ) {
			return;
		}

		// Placeholders describe the post as it is now (its new title and author);
		// the diff above already shows the old values.
		$subject = $this->generate_html( (string) $this->get_data( 'lmt_email_subject', $this->default_email_subject() ), $post_id, $post_after );
		$body    = $this->generate_html( (string) $this->get_data( 'lmt_email_message', $this->default_email_message() ), $post_id, $post_after, $text, 'body' );
		$headers = $this->do_filter( 'email_headers', [ 'Content-Type: text/html; charset=UTF-8' ] );

		// One e-mail each: a single message showed every address in To:, so an
		// author saw the site owner's and the other recipients' addresses.
		foreach ( $recipients as $recipient ) {
			wp_mail( $recipient, $subject, $body, $headers );
		}
	}

	/**
	 * Helper to produce a single diff line.
	 *
	 * @param string $label    Label for the diff line.
	 * @param string $old_item Old value.
	 * @param string $new_item New value.
	 * @return string
	 */
	private function diff_line( $label, $old_item, $new_item ) {
		return sprintf(
			'<strong>%1$s:</strong><br>%2$s<br>%3$s',
			esc_html( $label ),
			esc_html( __( 'Old:', 'wp-last-modified-info' ) ) . ' ' . esc_html( $old_item ),
			esc_html( __( 'New:', 'wp-last-modified-info' ) ) . ' ' . esc_html( $new_item )
		);
	}

	/**
	 * Helper to get author display name.
	 *
	 * @param int $user_id
	 * @return string
	 */
	private function author_name( $user_id ) {
		$name = get_the_author_meta( 'display_name', $user_id );

		return '' !== (string) $name ? $name : __( 'Unknown', 'wp-last-modified-info' );
	}

	/**
	 * Helper to get permalink for a post object.
	 *
	 * @param \WP_Post $post
	 * @return string
	 */
	private function permalink( $post ) {
		return esc_url( get_permalink( $post ) );
	}

	/**
	 * Replace email template variables.
	 *
	 * @param string   $text       Template text.
	 * @param int      $post_id    Post ID.
	 * @param \WP_Post $post       Post object.
	 * @param string   $diff_html  Diff HTML for body.
	 * @param string   $type       'subject' or 'body'.
	 * @return string
	 */
	private function generate_html( $text, $post_id, $post, $diff_html = '', $type = 'subject' ) {
		$text = (string) $text; // Stored without added slashes: keep real backslashes.

		// Decode the stored template *before* the placeholders are replaced, so that
		// escaped values (like the content diff) are not turned back into live HTML.
		if ( 'body' === $type ) {
			$text = htmlspecialchars_decode( $text );
		}

		// The user saving the post is the one who modified it; `_edit_last` is not
		// updated yet when `post_updated` runs, and not at all for REST saves.
		$modifier_id = get_current_user_id();
		if ( ! $modifier_id ) {
			$modifier_id = (int) $this->get_meta( $post_id, '_edit_last' );
		}

		$replacements = [
			'%author_name%'          => $this->author_name( $post->post_author ),
			'%modified_author_name%' => $this->author_name( $modifier_id ),
			'%post_title%'           => $post->post_title,
			'%post_type%'            => get_post_type( $post_id ),
			'%current_time%'         => date_i18n( $this->do_filter( 'notification_datetime_format', /* translators: Date and time of the change in notification e-mails. See https://www.php.net/manual/datetime.format.php */ __( 'j F, Y @ g:i a', 'wp-last-modified-info' ), $post_id ), current_time( 'timestamp', 0 ) ),
			'%site_name%'            => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'%site_url%'             => esc_url( home_url() ),
		];

		if ( 'body' === $type ) {
			$replacements = array_merge( $replacements, [
				'%post_link%'      => esc_url( get_permalink( $post_id ) ),
				'%post_edit_link%' => esc_url( (string) get_edit_post_link( $post_id, 'raw' ) ),
				'%admin_email%'    => sanitize_email( get_bloginfo( 'admin_email' ) ),
				'%post_diff%'      => nl2br( $diff_html ),
				'%post_title%'     => esc_html( $post->post_title ),
				'%site_name%'      => esc_html( get_bloginfo( 'name' ) ),
				'%author_name%'    => esc_html( $this->author_name( $post->post_author ) ),
				'%modified_author_name%' => esc_html( $this->author_name( $modifier_id ) ),
			] );
		}

		$text = str_replace( array_keys( $replacements ), array_values( $replacements ), $text );

		return 'subject' === $type
			? wp_strip_all_tags( $text )
			: $text;
	}
}
