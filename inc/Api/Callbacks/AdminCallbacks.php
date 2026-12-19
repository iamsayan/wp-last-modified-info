<?php
/**
 * Admin callbacks.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Api\Callbacks
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Api\Callbacks;

use Wplmi\Base\BaseController;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Admin callbacks class.
 */
class AdminCallbacks extends BaseController
{
	use HelperFunctions;

	/**
	 * Call dashboard template.
	 */
	public function adminDashboard() {
		return require_once( "$this->plugin_path/templates/admin.php" );
	}

	/**
	 * Settings screen layout, set by Dashboard::setFields().
	 *
	 * @var array
	 */
	public $layout = [];

	/**
	 * Field callbacks, set by Dashboard::setFields().
	 *
	 * @var \Wplmi\Api\Callbacks\ManagerCallbacks|null
	 */
	public $manager = null;

	/**
	 * Section header (kept for back compatibility).
	 *
	 * @param string $title       Title.
	 * @param string $description Description.
	 */
	public function sectionHeader( $title, $description ) { ?>
		<div class="wplmi-section__header">
			<h2 class="wplmi-section__title"><?php echo esc_html( $title ); ?></h2>
			<p class="wplmi-section__description"><?php echo wp_kses_post( $description ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the sections of a settings tab.
	 *
	 * @since 1.9.8
	 * @param string $tab Tab key from Dashboard::get_layout().
	 */
	public function render_tab( $tab ) {
		if ( empty( $this->layout[ $tab ] ) || ! $this->manager ) {
			return;
		}

		foreach ( $this->layout[ $tab ]['sections'] as $key => $section ) { ?>
			<section class="wplmi-section" id="wplmi-section-<?php echo esc_attr( $tab . '-' . $key ); ?>">
				<?php $this->sectionHeader( $section['title'], $section['description'] ); ?>
				<div class="wplmi-section__body">
					<?php foreach ( $section['fields'] as $field => $label ) {
						$this->render_field( $field, $label );
					} ?>
				</div>
			</section>
			<?php
		}
	}

	/**
	 * Render one settings row: the label and the field.
	 *
	 * @since 1.9.8
	 * @param string $field ManagerCallbacks method.
	 * @param string $label Field label.
	 */
	private function render_field( $field, $label ) {
		if ( ! method_exists( $this->manager, $field ) ) {
			return;
		}

		$id = 'wplmi_' . $field; ?>
		<div class="wplmi-field wplmi_el_<?php echo esc_attr( $field ); ?>">
			<div class="wplmi-field__label">
				<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
			</div>
			<div class="wplmi-field__control">
				<?php
				$this->manager->$field(
					[
						'label_for' => $id,
						'class'     => 'wplmi_el_' . $field,
					]
				);
				?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render a settings tab: the sections in the settings form (kept for back
	 * compatibility; the template uses render_tab()).
	 *
	 * @param array $attr Section attributes: id, class, title, description, name.
	 */
	public function doSettingsSection( $attr ) { ?>
		<div id="<?php echo esc_attr( $attr['id'] ); ?>" class="wplmi-panel <?php echo esc_attr( $attr['class'] ); ?>">
			<section class="wplmi-section">
				<?php $this->sectionHeader( $attr['title'], $attr['description'] ); ?>
				<div class="wplmi-section__body">
					<?php do_settings_sections( $attr['name'] ); ?>
				</div>
			</section>
		</div>
		<?php
	}
}
