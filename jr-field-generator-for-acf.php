<?php
/*
Plugin Name: JR Field Generator For ACF
Description: Generate Advanced Custom Fields field groups with AI (Gemini) so you can create ACF JSON exports in minutes instead of hours.
Version: 1.0.0
Author: Mohammed Jabir
Author URI: https://mohammedjabir.com/
Text Domain: jr-field-generator-for-acf
Domain Path: /languages
Contributors: jabir20
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Requires PHP: 7.4
Requires at least: 5.5
Tested up to: 6.9
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL to a file under this plugin directory.
 *
 * @param string $relative_path Path relative to the main plugin file directory, e.g. 'assets/css/foo.css'.
 */
function jr_field_gen_plugin_url( $relative_path ) {
	return plugins_url( ltrim( $relative_path, '/' ), __FILE__ );
}

/**
 * Whether Advanced Custom Fields (free or Pro) is active.
 *
 * @return bool
 */
function jr_field_gen_is_acf_active() {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	$plugins = array(
		'advanced-custom-fields/acf.php',
		'advanced-custom-fields-pro/acf.php',
	);

	foreach ( $plugins as $plugin_basename ) {
		if ( is_plugin_active( $plugin_basename ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Admin notice when ACF is not active (plugin screens only).
 */
function jr_field_gen_admin_notice_acf_required() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( empty( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$page = sanitize_key( wp_unslash( $_GET['page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$our_pages = array( 'jr-field-generator', 'jr-field-generator-api-settings', 'jr-field-generator-how-to-use' );
	if ( ! in_array( $page, $our_pages, true ) ) {
		return;
	}

	if ( jr_field_gen_is_acf_active() ) {
		return;
	}

	echo '<div class="notice notice-error"><p>';
	echo esc_html__( 'Advanced Custom Fields is required. Install and activate the free or Pro version to import the JSON this tool creates.', 'jr-field-generator-for-acf' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'jr_field_gen_admin_notice_acf_required', 5 );

// Include admin pages
require_once plugin_dir_path(__FILE__) . 'admin/settings-page.php';
require_once plugin_dir_path(__FILE__) . 'admin/generator-page.php';
require_once plugin_dir_path(__FILE__) . 'admin/how-to-use-page.php';

/**
 * Sanitize Gemini API key on save (Settings API).
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function jr_field_gen_sanitize_api_key( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}
	return sanitize_text_field( $value );
}

/**
 * Get API key from the prefixed option.
 *
 * @return string
 */
function jr_field_gen_get_api_key() {
	return (string) get_option( 'jr_field_gen_api_key', '' );
}

// Register settings
function jr_field_gen_register_settings() {
	register_setting(
		'jr_field_gen_api_options',
		'jr_field_gen_api_key',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'jr_field_gen_sanitize_api_key',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'jr_field_gen_register_settings' );

// Admin menu
function jr_field_gen_admin_menu() {

    // Main AI generator menu right below ACF menu
    add_menu_page(
        __( 'JR Field Generator', 'jr-field-generator-for-acf' ),
        __( 'JR Field Generator', 'jr-field-generator-for-acf' ),
        'manage_options',
        'jr-field-generator',
        'jr_field_gen_generator_page',
        'dashicons-art',
        90 // This places it after ACF
    );

    // API Settings
    add_submenu_page(
        'jr-field-generator',
        __( 'API Settings', 'jr-field-generator-for-acf' ),
        __( 'API Settings', 'jr-field-generator-for-acf' ),
        'manage_options',
        'jr-field-generator-api-settings',
        'jr_field_gen_settings_page'
    );

    // How to use
    add_submenu_page(
        'jr-field-generator',
        __( 'How to use', 'jr-field-generator-for-acf' ),
        __( 'How to use', 'jr-field-generator-for-acf' ),
        'manage_options',
        'jr-field-generator-how-to-use',
        'jr_field_gen_how_to_use_page'
    );
}
add_action('admin_menu', 'jr_field_gen_admin_menu');

/**
 * Enqueue admin styles and generator script (WordPress.org-friendly assets).
 */
function jr_field_gen_enqueue_admin_assets( $hook_suffix ) {
	if ( empty( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$page = sanitize_key( wp_unslash( $_GET['page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$pages = array( 'jr-field-generator', 'jr-field-generator-api-settings', 'jr-field-generator-how-to-use' );
	if ( ! in_array( $page, $pages, true ) ) {
		return;
	}

	$base = plugin_dir_url( __FILE__ );
	$path = plugin_dir_path( __FILE__ );
	$css_rel = 'assets/css/admin-acf-ai.css';
	$css_path = $path . $css_rel;
	$ver_css = file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0';

	wp_enqueue_style(
		'jr-field-generator-admin',
		$base . $css_rel,
		array(),
		$ver_css
	);

	if ( 'jr-field-generator' === $page ) {
		$js_rel = 'assets/js/admin-generator.js';
		$js_path = $path . $js_rel;
		$ver_js = file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.0.0';

		wp_enqueue_script(
			'jr-field-generator',
			$base . $js_rel,
			array( 'jquery' ),
			$ver_js,
			true
		);

		/* translators: %d: number of fields the user entered. %m: maximum fields allowed per generation run. */
		$i18n_too_many = __( "You entered %d fields.\nMaximum per generation is %m fields.\n\nPlease split your list into smaller chunks and run again.", 'jr-field-generator-for-acf' );

		$api_key = jr_field_gen_get_api_key();

		wp_localize_script(
			'jr-field-generator',
			'jrFieldGenerator',
			array(
				'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
				'maxFields'  => 70,
				'siteName'   => sanitize_file_name( get_bloginfo( 'name' ) ),
				'hasApiKey'  => '' !== trim( $api_key ),
				'i18n'       => array(
					'empty'      => __( 'Please enter at least one field.', 'jr-field-generator-for-acf' ),
					'tooMany'    => $i18n_too_many,
					'generating' => __( 'Generating...', 'jr-field-generator-for-acf' ),
					'error'      => __( 'An error occurred. Please try again.', 'jr-field-generator-for-acf' ),
					'needApiKey' => __( 'Please connect your API key first. Open API Settings, paste your Gemini key, and save.', 'jr-field-generator-for-acf' ),
				),
				'nonce'      => wp_create_nonce( 'jr_field_gen_generate' ),
			)
		);
	}
}
add_action( 'admin_enqueue_scripts', 'jr_field_gen_enqueue_admin_assets' );
