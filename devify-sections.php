<?php
/**
 * Plugin Name:       Devify Sections
 * Plugin URI:        https://github.com/saadsk-tech/devify-sections
 * Description:       A multi-purpose kit of 12 custom Elementor section widgets with full content and style controls. Build complete, polished page sections visually — heroes, stats, pricing, testimonials, FAQs and more — with a clean shared architecture.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Saad Sohail
 * Author URI:        https://devify.digital
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       devify-sections
 * Domain Path:       /languages
 *
 * @package Devify_Sections
 */

defined( 'ABSPATH' ) || exit;

define( 'DVS_VERSION', '1.0.0' );
define( 'DVS_DIR', plugin_dir_path( __FILE__ ) );
define( 'DVS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Boot once Elementor has loaded; otherwise show a friendly notice.
 */
add_action( 'plugins_loaded', 'dvs_init' );
function dvs_init(): void {
	load_plugin_textdomain( 'devify-sections', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'dvs_elementor_missing_notice' );
		return;
	}

	add_action( 'elementor/elements/categories_registered', 'dvs_register_category' );
	add_action( 'elementor/widgets/register', 'dvs_register_widgets' );
	add_action( 'wp_enqueue_scripts', 'dvs_enqueue' );
	add_action( 'elementor/editor/before_enqueue_scripts', 'dvs_enqueue' );
}

/**
 * Admin notice when Elementor is not active.
 */
function dvs_elementor_missing_notice(): void {
	echo '<div class="notice notice-warning"><p>';
	esc_html_e( 'Devify Sections requires Elementor to be installed and activated.', 'devify-sections' );
	echo '</p></div>';
}

/**
 * Register the shared widget category.
 *
 * @param \Elementor\Elements_Manager $manager Categories manager.
 */
function dvs_register_category( \Elementor\Elements_Manager $manager ): void {
	$manager->add_category(
		'devify-sections',
		array(
			'title' => esc_html__( 'Devify Sections', 'devify-sections' ),
			'icon'  => 'eicon-section',
		)
	);
}

/**
 * Load and register every widget class.
 *
 * @param \Elementor\Widgets_Manager $manager Widgets manager.
 */
function dvs_register_widgets( \Elementor\Widgets_Manager $manager ): void {
	$widgets = array(
		'Hero',
		'Stats',
		'Faq',
		'Steps',
		'CtaBand',
		'Testimonials',
		'Pricing',
		'TrustBar',
		'FeatureCards',
		'IconList',
		'CalloutBanner',
		'TeamGrid',
	);

	foreach ( $widgets as $name ) {
		$slug = 'class-dvs-' . strtolower( preg_replace( '/(?<!^)([A-Z])/', '-$1', $name ) ) . '.php';
		$file = DVS_DIR . 'widgets/' . $slug;
		if ( file_exists( $file ) ) {
			require_once $file;
			$fqcn = '\\DevifySections\\DVS_' . $name;
			if ( class_exists( $fqcn ) ) {
				$manager->register( new $fqcn() );
			}
		}
	}
}

/**
 * Enqueue the kit stylesheet and script on the frontend and in the editor.
 */
function dvs_enqueue(): void {
	wp_enqueue_style( 'devify-sections', DVS_URL . 'assets/sections.css', array(), DVS_VERSION );
	wp_enqueue_script( 'devify-sections', DVS_URL . 'assets/sections.js', array(), DVS_VERSION, true );
}
