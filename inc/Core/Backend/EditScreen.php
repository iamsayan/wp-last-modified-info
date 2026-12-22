<?php
/**
 * Post edit screen.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Backend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Backend;

use Wplmi\Helpers\Ajax;
use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Post Edit Screen class.
 */
class EditScreen
{
	use Ajax;
    use Hooker;
    use HelperFunctions; // includes SettingsData

	/**
	 * Modified dates chosen or kept by a save in this request, by post ID.
	 *
	 * @since 1.9.10
	 * @var array<int, string>
	 */
	private static $kept = [];

	/**
	 * The modified date a save in this request chose or kept (a picked date, a
	 * bulk edit date or a locked date), if any. WooCommerce sets the date to
	 * now again when it saves the product right after, and reads it from here.
	 *
	 * @since 1.9.10
	 * @param int $post_id Post ID.
	 * @return string Site-local date, or an empty string.
	 */
	public static function kept_date( $post_id ) {
		return isset( self::$kept[ (int) $post_id ] ) ? self::$kept[ (int) $post_id ] : '';
	}

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'post_submitbox_misc_actions', 'submitbox_edit', 5 );
		$this->action( 'quick_edit_custom_box', 'quick_edit', 10, 2 );
		$this->action( 'bulk_edit_custom_box', 'bulk_edit', 10, 2 );
		$this->ajax( 'process_bulk_edit', 'bulk_save' );
		$this->filter( 'wp_insert_post_data', 'update_data', 9999, 2 );
		$this->action( 'wp_insert_post', 'lock_new_post', 10, 3 );
	}

	/**
	 * Lock the modified date of a new post when "Lock New Posts" is on.
	 *
	 * Runs once, when the post is created (the auto-draft in the editors, or a
	 * post created directly). The editor then shows "Lock Modified Date" checked,
	 * and the author can still uncheck it. A value already set by the code that
	 * created the post is kept.
	 *
	 * @since 1.9.7
	 * @param int      $post_id Post ID.
	 * @param \WP_Post $post    Post.
	 * @param bool     $update  Whether an existing post was updated. Left out by old
	 *                          two-argument calls: then the post counts as existing.
	 */
	public function lock_new_post( $post_id, $post = null, $update = true ) {
		if ( $update || ! $this->is_enabled( 'lock_new_posts' ) || ! $post instanceof \WP_Post ) {
			return;
		}

		if ( ! in_array( $post->post_type, $this->lockable_post_types(), true ) ) {
			return;
		}

		if ( ! $this->do_filter( 'lock_new_post', true, $post ) ) {
			return;
		}

		add_post_meta( $post_id, '_lmt_disableupdate', 'yes', true );
	}

	/**
	 * Post Submit Box HTML output.
	 *
	 * @param \WP_Post $post WP Post
	 */
	public function submitbox_edit( $post ) {
		if ( in_array( $post->post_status, [ 'auto-draft', 'future' ] ) ) {
			return;
		}

		$datemodified = $post->post_modified;

		$jj = mysql2date( 'd', $datemodified, false );
		$mm = mysql2date( 'm', $datemodified, false );
		$aa = mysql2date( 'Y', $datemodified, false );
		$hh = mysql2date( 'H', $datemodified, false );
		$mn = mysql2date( 'i', $datemodified, false );
		$ss = mysql2date( 's', $datemodified, false );

		$stop_update = $this->get_meta( $post->ID, '_lmt_disableupdate' ); ?>

		<div class="misc-pub-section curtime misc-pub-last-updated">
			<span id="wplmi-timestamp"> <?php esc_html_e( 'Updated on:', 'wp-last-modified-info' ) ?> <strong><?php
				/* translators: Post modified date and time format. See https://www.php.net/manual/datetime.format.php */
				echo esc_html( get_the_modified_time( __( 'M j, Y \a\t H:i', 'wp-last-modified-info' ), $post ) );
			?></strong></span>
			<a href="#edit_timestampmodified" class="edit-timestampmodified hide-if-no-js" role="button"><span aria-hidden="true"><?php esc_html_e( 'Edit', 'wp-last-modified-info' ); ?></span> <span class="screen-reader-text"><?php esc_html_e( 'Edit modified date and time', 'wp-last-modified-info' ); ?></span></a>
			<fieldset id="timestampmodifieddiv" class="hide-if-js" data-prefix="<?php esc_attr_e( 'Updated on:', 'wp-last-modified-info' ); ?>" data-separator="<?php esc_attr_e( 'at', 'wp-last-modified-info' ); ?>" style="padding-top: 5px;line-height: 1.76923076;">
				<legend class="screen-reader-text"><?php esc_html_e( 'Last modified date and time', 'wp-last-modified-info' ); ?></legend>
				<div class="timestamp-wrap">
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Month', 'wp-last-modified-info' ); ?></span>
						<select id="mmm" name="mmm" class="time-modified">
							<?php $this->month_options( $mm ); ?>
						</select>
					</label>
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Day', 'wp-last-modified-info' ); ?></span>
						<input type="text" id="jjm" class="time-modified jjm-edit" name="jjm" value="<?= esc_attr( $jj ); ?>" size="2" maxlength="2" autocomplete="off" />
					</label>, <label>
						<span class="screen-reader-text"><?php esc_html_e( 'Year', 'wp-last-modified-info' ); ?></span>
						<input type="text" id="aam" class="time-modified aam-edit" name="aam" value="<?= esc_attr( $aa ); ?>" size="4" maxlength="4" autocomplete="off" />
					</label> <?php esc_html_e( 'at', 'wp-last-modified-info' ); ?><label>
						<span class="screen-reader-text"><?php esc_html_e( 'Hour', 'wp-last-modified-info'); ?></span>
						<input type="text" id="hhm" class="time-modified hhm-edit" name="hhm" value="<?= esc_attr( $hh ); ?>" size="2" maxlength="2" autocomplete="off"/>
					</label><?php esc_html_e(':', 'wp-last-modified-info'); ?><label>
						<span class="screen-reader-text"><?php esc_html_e( 'Minute', 'wp-last-modified-info' ); ?></span>
						<input type="text" id="mnm" class="time-modified mnm-edit" name="mnm" value="<?= esc_attr( $mn ); ?>" size="2" maxlength="2" autocomplete="off" />
					</label>
				</div>
				<label for="wplmi_disable" class="wplmi-disable-update" style="display:block;margin: 5px 0;" title="<?php esc_attr_e( 'Keep this checked, if you do not want to change modified date and time on this post.', 'wp-last-modified-info' ); ?>">
					<input type="checkbox" id="wplmi_disable" name="disableupdate" <?php if ( $stop_update == 'yes' ) { echo 'checked'; } ?>><span><?php esc_html_e( 'Lock Modified Date', 'wp-last-modified-info' ); ?></span>
				</label>
				<?php

				$currentlocal = current_time( 'timestamp', 0 );
				$mm_current = gmdate( 'm', $currentlocal );
				$jj_current = gmdate( 'd', $currentlocal );
				$aa_current = gmdate( 'Y', $currentlocal );
				$hh_current = gmdate( 'H', $currentlocal );
				$mn_current = gmdate( 'i', $currentlocal );

				$vals = [
					'mmm' => [ $mm, $mm_current ],
					'jjm' => [ $jj, $jj_current ],
					'aam' => [ $aa, $aa_current ],
					'hhm' => [ $hh, $hh_current ],
					'mnm' => [ $mn, $mn_current ],
				];

				foreach ( $vals as $key => $val ) {
					echo '<input type="hidden" id="hidden_' . esc_attr( $key ). '" name="hidden_' . esc_attr( $key ) . '" value="' . esc_attr( $val[0] ). '">';
					echo '<input type="hidden" id="cur_' . esc_attr( $key ) . '" name="cur_' . esc_attr( $key ) . '" value="' . esc_attr( $val[1] ) . '">';
				} ?>

				<input type="hidden" id="ssm" name="ssm" value="<?= esc_attr( $ss ); ?>">
				<input type="hidden" id="wplmi-change-modified" name="wplmi_change" value="no">
				<input type="hidden" id="wplmi-disable-hidden" name="wplmi_disable" value="<?= ( $stop_update ) ? esc_attr( $stop_update ) : 'no'; ?>">
				<input type="hidden" id="wplmi-post-modified" name="wplmi_modified" value="<?= esc_attr( $datemodified ); ?>">

				<p id="wplmi-meta" class="wplmi-meta-options">
					<a href="#edit_timestampmodified" class="save-timestamp hide-if-no-js button"><?php esc_html_e( 'OK', 'wp-last-modified-info' ); ?></a>
					<a href="#edit_timestampmodified" class="cancel-timestamp hide-if-no-js button-cancel"><?php esc_html_e( 'Cancel', 'wp-last-modified-info' ); ?></a>&nbsp;&nbsp;&nbsp;
				</p>
			</fieldset>
		</div><?php
	}

	/**
	 * Quick edit HTML output.
	 *
	 * @param string  $column_name  Current column name
	 * @param string  $post_type    Post type
	 */
	public function quick_edit( $column_name, $post_type = '' ) {
		if ( 'lastmodified' !== $column_name ) {
			return;
		} ?>

		<fieldset id="inline-edit-col-modified-date" class="inline-edit-date">
			<legend><span class="title"><?php esc_html_e( 'Modified', 'wp-last-modified-info' ); ?></span></legend>
				<div class="timestamp-wrap">
					<label class="inline-edit-group">
						<span class="screen-reader-text"><?php esc_html_e( 'Month', 'wp-last-modified-info' ); ?></span>
						<select id="mmm" class="time-modified" name="mmm">
							<?php $this->month_options(); ?>
						</select>
					</label>
					<label class="inline-edit-group">
						<span class="screen-reader-text"><?php esc_html_e( 'Day', 'wp-last-modified-info' ); ?></span>
						<input type="text" id="jjm" class="time-modified tm-jjm" name="jjm" value="" size="2" maxlength="2" autocomplete="off" />
					</label>, <label>
						<span class="screen-reader-text"><?php esc_html_e( 'Year', 'wp-last-modified-info' ); ?></span>
						<input type="text" id="aam" class="time-modified tm-aam" name="aam" value="" size="4" maxlength="4" autocomplete="off" />
					</label> <?php esc_html_e( 'at', 'wp-last-modified-info' ); ?> <label>
						<span class="screen-reader-text"><?php esc_html_e( 'Hour', 'wp-last-modified-info' ); ?></span>
						<input type="text" id="hhm" class="time-modified tm-hhm" name="hhm" value="" size="2" maxlength="2" autocomplete="off" />
					</label>:<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Minute', 'wp-last-modified-info' ); ?></span>
						<input type="text" id="mnm" class="time-modified tm-mnm" name="mnm" value="" size="2" maxlength="2" autocomplete="off" />
					</label>&nbsp;&nbsp;<label for="wplmi_disable">
						<input type="checkbox" id="wplmi_disable" name="disableupdate" />
						<span class="checkbox-title"><?php esc_html_e( 'Lock Modified Date', 'wp-last-modified-info' ); ?></span>
					</label>
				</div>
				<input type="hidden" id="ssm" name="ssm" value="">
				<input type="hidden" id="wplmi-change-modified" name="wplmi_change" value="no">
				<input type="hidden" id="wplmi-disable-hidden" name="wplmi_disable" value="">
				<input type="hidden" id="wplmi-post-modified" name="wplmi_modified" value="">
			</fieldset>
		<?php
	}

	/**
	 * Bulk edit HTML output.
	 *
	 * @param string  $column_name  Current column name
	 * @param string  $post_type    Post type
	 */
	public function bulk_edit( $column_name, $post_type = '' ) {
		if ( 'lastmodified' !== $column_name ) {
			return;
		} ?>

        <div class="inline-edit-col wplmi-bulkedit">
		    <fieldset class="inline-edit-date">
		    	<legend><span class="title"><?php esc_html_e( 'Modified', 'wp-last-modified-info' ); ?></span></legend>
		    	<div class="timestamp-wrap">
		    		<label class="inline-edit-group">
		    			<span class="screen-reader-text"><?php esc_html_e( 'Month', 'wp-last-modified-info' ); ?></span>
		    			<select id="mmm" class="time-modified" name="mmm">
		    			<option value="none">— <?php esc_html_e( 'No Change', 'wp-last-modified-info' ); ?> —</option>
		    				<?php $this->month_options(); ?>
		    			</select>
		    		</label>
		    		<label class="inline-edit-group">
		    			<span class="screen-reader-text"><?php esc_html_e( 'Day', 'wp-last-modified-info' ); ?></span>
		    			<input type="text" id="jjm" class="time-modified tm-jjm" name="jjm" value="" size="2" maxlength="2" placeholder="<?php esc_attr_e( 'Day', 'wp-last-modified-info' ); ?>" autocomplete="off" />
		    		</label>, <label>
		    			<span class="screen-reader-text"><?php esc_html_e( 'Year', 'wp-last-modified-info' ); ?></span>
		    			<input type="text" id="aam" class="time-modified tm-aam" name="aam" value="" size="4" maxlength="4" placeholder="<?php esc_attr_e( 'Year', 'wp-last-modified-info' ); ?>" autocomplete="off" />
		    		</label> <?php esc_html_e( 'at', 'wp-last-modified-info' ); ?> <label>
		    			<span class="screen-reader-text"><?php esc_html_e( 'Hour', 'wp-last-modified-info' ); ?></span>
		    			<input type="text" id="hhm" class="time-modified tm-hhm" name="hhm" value="" size="2" maxlength="2" placeholder="<?php esc_attr_e( 'Hour', 'wp-last-modified-info' ); ?>" autocomplete="off" />
		    		</label>:<label>
		    			<span class="screen-reader-text"><?php esc_html_e( 'Minute', 'wp-last-modified-info' ); ?></span>
		    			<input type="text" id="mnm" class="time-modified tm-mnm" name="mnm" value="" size="2" maxlength="2" placeholder="<?php esc_attr_e( 'Min', 'wp-last-modified-info' ); ?>" autocomplete="off" />
		    		</label>&nbsp;&nbsp;<label for="wplmi-disable-update">
						<span class="select-title"><?php esc_html_e( 'Update Status', 'wp-last-modified-info' ); ?></span>
						<select id="wplmi-disable-update" class="disable-update" name="disable_update">
		    			    <option value="none">— <?php esc_html_e( 'No Change', 'wp-last-modified-info' ); ?> —</option>
						    <option value="yes"><?php esc_html_e( 'Lock Modified Date', 'wp-last-modified-info' ); ?></option>
							<option value="no"><?php esc_html_e( 'Un-Lock Modified Date', 'wp-last-modified-info' ); ?></option>
						</select>
		    		</label>
		    	</div>
		    </fieldset>
	    </div>
		<?php
	}

	/**
	 * Print the month options used by the classic, quick and bulk edit forms.
	 *
	 * @since 1.9.7
	 * @param string $selected Selected month number ("01" to "12"), if any.
	 */
	private function month_options( $selected = '' ) {
		global $wp_locale;

		for ( $i = 1; $i < 13; $i++ ) {
			$monthnum  = zeroise( $i, 2 );
			$monthtext = $wp_locale->get_month_abbrev( $wp_locale->get_month( $i ) );
			printf(
				'<option value="%1$s" data-text="%2$s"%3$s>%4$s-%5$s</option>',
				esc_attr( $monthnum ),
				esc_attr( $monthtext ),
				selected( $monthnum, $selected, false ),
				esc_html( $monthnum ),
				esc_html( $monthtext )
			);
		}
	}

	/**
     * Process bulk post meta data update
     */
	public function bulk_save() {
		// security check
		$this->verify_nonce( 'wplmi_edit_nonce' );

		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$post_ids = ! empty( $_POST['post_ids'] ) ? wp_parse_id_list( array_map( 'intval', (array) wp_unslash( $_POST['post_ids'] ) ) ) : []; // sanitize & cast IDs

		if ( $post_ids ) { // only proceed if we have posts to bulk-edit
			// Raw date parts; an empty part means "keep the post's current value".
			$parts = [];
			foreach ( [ 'month', 'day', 'year', 'hour', 'minute' ] as $part ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Missing
				$parts[ $part ] = trim( sanitize_text_field( wp_unslash( $_POST[ 'modified_' . $part ] ?? '' ) ) );
			}

			// phpcs:ignore WordPress.Security.NonceVerification.Missing
			$disable = sanitize_text_field( wp_unslash( $_POST['modified_disable'] ?? 'none' ) ); // lock status
			if ( ! in_array( $disable, [ 'yes', 'no', 'none' ], true ) ) {
				$disable = 'none';
			}

			// flags to decide which meta to update
			$update_date   = '' !== $parts['month'] && 'none' !== $parts['month']; // month selector != “No Change”
			$update_status = 'none' !== $disable; // disable selector != “No Change”

			foreach ( $post_ids as $post_id ) {
				// Skip auto-drafts and scheduled posts
				if ( in_array( get_post_status( $post_id ), [ 'auto-draft', 'future' ], true ) ) {
					continue;
				}

				// Skip posts the user can't edit
				if ( ! current_user_can( 'edit_post', $post_id ) ) {
					continue;
				}

				// Update modified datetime
				if ( $update_date ) {
					$newdate = $this->build_bulk_datetime( $post_id, $parts );
					if ( $newdate ) {
						// Only a flag: update_data() applies it and stores _wplmi_last_modified
						// when WordPress runs the bulk edit. Writing that meta here kept a date
						// that was never applied when WordPress skipped the post (someone else
						// was editing it), and WooCommerce then restored it.
						$this->update_meta( $post_id, 'wplmi_bulk_update_datetime', $newdate );
					}
				}

				// Update lock/unlock preference
				if ( $update_status ) {
					$this->update_meta( $post_id, '_lmt_disableupdate', $disable );
				}
			}
		}

		$this->success();
	}

	/**
	 * Save post modified info to db.
	 *
	 * @param array   $data     Sanitized post data about to be saved.
	 * @param array   $postarr  Raw post data passed to wp_insert_post(), including the plugin's form and REST fields.
	 *
	 * @return array
	 */
	public function update_data( $data, $postarr = [] ) {
		if ( empty( $postarr['ID'] ) || in_array( $postarr['post_status'] ?? '', [ 'auto-draft', 'future' ], true ) ) {
			return $data;
		}

		// Revisions (autosaves, previews) and post types the plugin does not manage
		// (menus, orders, oEmbed cache…). An autosave revision would otherwise write
		// its own time into the parent post's _wplmi_last_modified meta. Private post
		// types with an admin screen and WooCommerce variations are managed: they
		// show the lock and their saved date is restored after stock changes.
		if ( ! $this->manages_post_type( $data['post_type'] ?? '' ) ) {
			return $data;
		}

		$current_post_id = (int) $postarr['ID'];

		// The stored modified date, used whenever the date must not change. Read
		// from the database: callers may pass their own post_modified (WooCommerce
		// passes the current time when it saves a product), which a lock must not keep.
		$stored_modified     = (string) get_post_field( 'post_modified', $current_post_id, 'raw' );
		$stored_modified_gmt = (string) get_post_field( 'post_modified_gmt', $current_post_id, 'raw' );

		if ( $this->do_filter( 'force_update_author_id', false ) ) {
		    $this->update_meta( $current_post_id, '_edit_last', get_current_user_id() );
		}

		// Check bulk edit state. The flag is written before WordPress runs the bulk
		// edit, which may then skip the post (someone else is editing it) or fail, so
		// a flag is used only by a bulk edit save and is dropped by any other save.
		$bulk_datetime = $this->get_meta( $current_post_id, 'wplmi_bulk_update_datetime' );
		if ( ! empty( $bulk_datetime ) && empty( $postarr['bulk_edit'] ) ) {
			$this->delete_meta( $current_post_id, 'wplmi_bulk_update_datetime' );
			$bulk_datetime = '';
		}
		if ( ! empty( $bulk_datetime ) ) {
			$data['post_modified']     = $bulk_datetime;
			$data['post_modified_gmt'] = get_gmt_from_date( $bulk_datetime );
			// Bulk publishing a draft sets its publish date to now.
			$data = $this->not_before_published( $data );

			$this->delete_meta( $current_post_id, 'wplmi_bulk_update_datetime' );
			$this->update_meta( $current_post_id, '_wplmi_last_modified', $data['post_modified'] );
			self::$kept[ $current_post_id ] = $data['post_modified'];

		    return $data;
		}

		// Get disable state.
		$disabled = $this->get_meta( $current_post_id, '_lmt_disableupdate' );

		// Whether this save keeps a chosen or locked date instead of "now".
		$keep = false;

		/**
		 * Handle post editor save
		 */
		if ( ! isset( $postarr['wplmi_modified'], $postarr['wplmi_change'], $postarr['wplmi_disable'] ) ) {
			/**
			 * Handle Block editor save
			 */
			if ( ! empty( $postarr['wplmi_lockmodifiedupdate'] ) ) {
				$disabled = $postarr['wplmi_lockmodifiedupdate'];
			}

			if ( 'yes' === $disabled && $this->is_valid_datetime( $stored_modified ) ) {
				$data['post_modified']     = $stored_modified;
				$data['post_modified_gmt'] = $this->is_valid_datetime( $stored_modified_gmt ) ? $stored_modified_gmt : get_gmt_from_date( $stored_modified );
				$data                      = $this->not_before_published( $data );
				$keep                      = true;
			} else {
				$data['post_modified']     = current_time( 'mysql' );
				$data['post_modified_gmt'] = current_time( 'mysql', 1 );
			}

			// The block editor saves the post through the REST API and then, if any
			// legacy meta box is present, sends a second request to post.php. Keep the
			// chosen date for that follow-up request only, for a short time, so that a
			// later unrelated save does not reuse an old date.
			$temp_key  = 'wplmi_temp_date_' . $current_post_id;
			$temp_date = get_transient( $temp_key );

			// Clean up the post meta used by older versions for the same purpose.
			if ( '' !== (string) $this->get_meta( $current_post_id, 'wplmi_temp_date' ) ) {
				$this->delete_meta( $current_post_id, 'wplmi_temp_date' );
			}

			// Parse like core's REST `date` field: a value with a time zone offset
			// (`Z`, `+02:00`) is converted to site time; one without is site time.
			// strtotime() + gmdate() used to keep the clock time and drop the offset.
			$dates = ! empty( $postarr['wplmi_modified_rest'] ) ? rest_get_date_with_gmt( (string) $postarr['wplmi_modified_rest'] ) : null;
			$modified_timestamp = ! empty( $dates[0] ) ? strtotime( $dates[0] ) : false;
			if ( false !== $modified_timestamp ) {
				// A date before the publish date becomes the publish date (checked
				// below against the date being saved, not the stored one); it used
				// to be dropped silently and replaced with the current time.
				$data['post_modified']     = gmdate( 'Y-m-d H:i:s', $modified_timestamp );
				$data['post_modified_gmt'] = $dates[1];
				$data                      = $this->not_before_published( $data );
				$keep                      = true;

				set_transient( $temp_key, $data['post_modified'], $this->do_filter( 'temp_date_expiration', MINUTE_IN_SECONDS, $current_post_id ) );
			} elseif ( ! empty( $temp_date ) && $this->is_valid_datetime( $temp_date ) && isset( $_REQUEST['meta-box-loader'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				// Only the editor's follow-up request that saves the meta boxes may
				// reuse the date. Any other save in the next minute (a second save to
				// fix a typo, another user, a plugin) used to get it back too.
				$data['post_modified']     = $temp_date;
				$data['post_modified_gmt'] = get_gmt_from_date( $temp_date );
				$keep                      = true;

				delete_transient( $temp_key );
			}
		} else {
			/**
			 * Handle Classic editor save
			 */
			$modified = ! empty( $postarr['wplmi_modified'] ) ? sanitize_text_field( $postarr['wplmi_modified'] ) : '';
			if ( ! $this->is_valid_datetime( $modified ) ) {
				$modified = $stored_modified; // never trust a malformed date from the request
			}
			$change   = ! empty( $postarr['wplmi_change'] ) ? sanitize_text_field( $postarr['wplmi_change'] ) : 'no';
			$disabled = ! empty( $postarr['wplmi_disable'] ) ? sanitize_text_field( $postarr['wplmi_disable'] ) : $disabled;
			if ( ! in_array( $disabled, [ 'yes', 'no' ], true ) ) {
				$disabled = 'no';
			}

			// Update meta
			$this->update_meta( $current_post_id, '_lmt_disableupdate', $disabled );

			// Check if disable is set to 'yes'
			if ( 'yes' === $disabled && $this->is_valid_datetime( $modified ) ) {
				$data['post_modified']     = $modified;
				$data['post_modified_gmt'] = get_gmt_from_date( $modified );
				$data                      = $this->not_before_published( $data );
				$keep                      = true;
			} else {
				$data['post_modified']     = current_time( 'mysql' );
				$data['post_modified_gmt'] = current_time( 'mysql', 1 );
			}

			// the date was changed in the form
			if ( 'yes' === $change ) {
				$newdate = $this->build_datetime( $postarr );

				if ( $this->is_valid_datetime( $newdate ) ) {
					$data['post_modified']     = $newdate;
					$data['post_modified_gmt'] = get_gmt_from_date( $newdate );
					$keep                      = true;
				}
			}
		}

		// Never earlier than the publish date being saved (publishing a draft or
		// moving the publish date forward changes it in this same save).
		$data = $this->not_before_published( $data );

		// Update post meta for future reference
		$this->update_meta( $current_post_id, '_wplmi_last_modified', $data['post_modified'] );

		// Kept for the rest of the request: a nested save without the plugin's
		// fields (WooCommerce saving the product) must not forget it.
		if ( $keep ) {
			self::$kept[ $current_post_id ] = $data['post_modified'];
		}

		return $data;
	}

	/**
	 * Keep a locked modified date from being earlier than the publish date.
	 *
	 * A post locked while it was a draft (for example by "Lock New Posts") would
	 * otherwise be published with the date it was created as its modified date.
	 * It gets the publish date instead, as WordPress does for a new post.
	 *
	 * @param array $data Post data about to be saved.
	 * @return array
	 */
	private function not_before_published( array $data ): array {
		$published = $data['post_date'] ?? '';
		if ( ! $this->is_valid_datetime( $published ) || $data['post_modified'] >= $published ) {
			return $data;
		}

		// A draft or pending post without a chosen publish date has no real one
		// yet: WordPress sets its date to now on every save, so a locked or picked
		// date was always moved to now. Checked again when the post is published.
		if ( '0000-00-00 00:00:00' === ( $data['post_date_gmt'] ?? '' ) ) {
			return $data;
		}

		// Never move the modified date into the future (a draft can carry a future
		// publish date).
		if ( $published > current_time( 'mysql' ) ) {
			return $data;
		}

		$published_gmt = $data['post_date_gmt'] ?? '';

		$data['post_modified']     = $published;
		$data['post_modified_gmt'] = $this->is_valid_datetime( $published_gmt ) ? $published_gmt : get_gmt_from_date( $published );

		return $data;
	}

	/**
	 * Build the bulk-edit date for one post.
	 *
	 * Empty fields keep the post's current value (previously they fell back to
	 * 1 January 1970). Returns an empty string for an impossible date or a date
	 * earlier than the publish date.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $parts   Submitted month, day, year, hour and minute.
	 * @return string
	 */
	private function build_bulk_datetime( int $post_id, array $parts ): string {
		$current = (string) get_post_field( 'post_modified', $post_id, 'raw' );
		$base    = $this->is_valid_datetime( $current ) ? strtotime( $current ) : current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested

		$mm = $this->clamp( $parts['month'], 1, 12, (int) gmdate( 'n', $base ) );
		$jj = $this->clamp( $parts['day'], 1, 31, (int) gmdate( 'j', $base ) );
		$aa = $this->clamp( $parts['year'], 1000, 9999, (int) gmdate( 'Y', $base ) );
		$hh = $this->clamp( $parts['hour'], 0, 23, (int) gmdate( 'G', $base ) );
		$mn = $this->clamp( $parts['minute'], 0, 59, (int) gmdate( 'i', $base ) );

		$newdate = sprintf( '%04d-%02d-%02d %02d:%02d:00', $aa, $mm, $jj, $hh, $mn );

		if ( ! wp_checkdate( $mm, $jj, $aa, $newdate ) ) {
			return '';
		}

		if ( strtotime( $newdate ) < (int) get_post_time( 'U', false, $post_id ) ) {
			return '';
		}

		return $newdate;
	}

	/**
	 * Build a Y-m-d H:i:s string from the classic and quick edit inputs (mmm, jjm, aam, hhm, mnm, ssm).
	 *
	 * Out-of-range parts are clamped; the caller validates the result.
	 *
	 * @param array $postarr
	 * @return string
	 */
	private function build_datetime( array $postarr ): string {
		$mm = $this->clamp( sanitize_text_field( $postarr['mmm'] ?? '' ), 1, 12, 1 );
		$jj = $this->clamp( sanitize_text_field( $postarr['jjm'] ?? '' ), 1, 31, 1 );
		$aa = $this->clamp( sanitize_text_field( $postarr['aam'] ?? '' ), 0, 9999, 1970 );
		$hh = $this->clamp( sanitize_text_field( $postarr['hhm'] ?? '' ), 0, 23, 12 );
		$mn = $this->clamp( sanitize_text_field( $postarr['mnm'] ?? '' ), 0, 59, 0 );
		$ss = $this->clamp( sanitize_text_field( $postarr['ssm'] ?? '' ), 0, 59, 0 );

		return sprintf( '%04d-%02d-%02d %02d:%02d:%02d', $aa, $mm, $jj, $hh, $mn, $ss );
	}

	/**
	 * Check that a value is a real `Y-m-d H:i:s` date.
	 *
	 * @param mixed $value Value to check.
	 * @return bool
	 */
	private function is_valid_datetime( $value ): bool {
		if ( ! is_string( $value ) || ! preg_match( '/^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):(\d{2})$/', $value, $m ) ) {
			return false;
		}

		return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) && (int) $m[4] < 24 && (int) $m[5] < 60 && (int) $m[6] < 60;
	}

	/**
	 * Clamp a numeric input between min/max with fallback.
	 *
	 * @param mixed $value
	 * @param int   $min
	 * @param int   $max
	 * @param int   $fallback
	 * @return int
	 */
	private function clamp( $value, int $min, int $max, int $fallback ): int {
		return is_numeric( $value ) ? max( $min, min( $max, (int) $value ) ) : $fallback;
	}
}
