<?php
/**
 * Plugin Name: Image box - Elementor Widget
 * Description: An advanced image box widget for Elementor with customizable labels and layouts
 * Version: 1.0.0
 * Author: The Brandsmen
 * Author URI: https://www.thebrandsmen.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: image-box-elementor-widget
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'IMAGE_BOX_ELEMENTOR_VERSION', '1.0.0' );
define( 'IMAGE_BOX_ELEMENTOR_FILE', __FILE__ );
define( 'IMAGE_BOX_ELEMENTOR_DIR', dirname( __FILE__ ) );
define( 'IMAGE_BOX_ELEMENTOR_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function activate_image_box_elementor() {
	// Activation code here if needed
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_image_box_elementor() {
	// Deactivation code here if needed
}

register_activation_hook( __FILE__, 'activate_image_box_elementor' );
register_deactivation_hook( __FILE__, 'deactivate_image_box_elementor' );

/**
 * Check for Elementor availability
 */
function image_box_elementor_check_requirements() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', function() {
			?>
			<div class="notice notice-warning is-dismissible">
				<p><?php esc_html_e( 'Image Box - Elementor Widget requires Elementor to be installed and activated.', 'image-box-elementor-widget' ); ?></p>
			</div>
			<?php
		});
		return false;
	}
	return true;
}

/**
 * Initialize the plugin
 */
function image_box_elementor_init() {
	// Check if Elementor is installed and activated
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Include the widget file
	$widget_file = IMAGE_BOX_ELEMENTOR_DIR . '/includes/class-image-box-widget.php';
	
	if ( ! file_exists( $widget_file ) ) {
		error_log( 'Image Box Widget file not found: ' . $widget_file );
		return;
	}

	require_once $widget_file;

	// Check if class exists
	if ( ! class_exists( '\ImageBox\Widgets\Image_Box_Widget' ) ) {
		error_log( 'Image Box Widget class not found' );
		return;
	}

	// Register the widget
	\Elementor\Plugin::instance()->widgets_manager->register( new \ImageBox\Widgets\Image_Box_Widget() );
}

/**
 * Enqueue frontend scripts and styles
 */
function image_box_elementor_enqueue_frontend_assets() {
	wp_enqueue_style(
		'image-box-widget-style',
		IMAGE_BOX_ELEMENTOR_URL . 'assets/css/image-box-widget.css',
		array(),
		IMAGE_BOX_ELEMENTOR_VERSION
	);
}

add_action( 'elementor/widgets/register', 'image_box_elementor_init' );
add_action( 'wp_enqueue_scripts', 'image_box_elementor_enqueue_frontend_assets' );

/**
 * Load plugin text domain for translations
 */
function image_box_elementor_load_textdomain() {
	load_plugin_textdomain( 'image-box-elementor-widget', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

add_action( 'plugins_loaded', 'image_box_elementor_load_textdomain' );
