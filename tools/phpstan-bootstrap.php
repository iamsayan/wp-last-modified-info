<?php
/**
 * Constants for PHPStan. The plugin defines them at runtime in
 * wp-last-modified-info.php, which PHPStan does not run.
 */

define( 'WPLMI_VERSION', '0.0.0' );
define( 'WPLMI_FILE', dirname( __DIR__ ) . '/wp-last-modified-info.php' );
define( 'WPLMI_PATH', dirname( __DIR__ ) . '/' );
define( 'WPLMI_URL', 'https://example.org/wp-content/plugins/wp-last-modified-info/' );
define( 'WPLMI_BASENAME', 'wp-last-modified-info/wp-last-modified-info.php' );
