<?php
/**
 * Plugin Name: Post Grid Free
 * Plugin URI:  https://pickelements.com/postgrid
 * Description: Post Grid Free is a fully Responsive WordPress Plugin to display your WordPress post with different styles.
 * Version:     2.0.2
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Author:      Pickelements
 * Author URI:  https://pickelements.com
 * License:     GPLv2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: post-grid-free
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'PIC_POSTGRID_FREE_VERSION', '2.0.2' );
define( 'PIC_POSTGRID_FREE_PLUGIN_PATH', plugin_dir_url( __FILE__ ) );
define( 'pic_postgrid_free_plugin_dir', plugin_dir_path( __FILE__ ) );

/**
 * Register frontend assets. They are only enqueued when a grid is rendered
 * (see the shortcode callback), so pages without a grid load nothing.
 */
function pic_postgrid_free_init_scripts() {
	wp_register_style( 'pic-grid-font', plugins_url( '/public/css/font-awesome.css', __FILE__ ), array(), PIC_POSTGRID_FREE_VERSION );
	wp_register_style( 'pic-grid-public-css', plugins_url( '/public/css/post-grid-free-public.css', __FILE__ ), array(), PIC_POSTGRID_FREE_VERSION );
}
add_action( 'wp_enqueue_scripts', 'pic_postgrid_free_init_scripts' );

/**
 * Enqueue admin scripts and styles, only on the Post Grid screens.
 */
function pic_grid_admin_enqueue_scripts( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php', 'edit.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'picgridfree' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'pic-post-grid-admin-css', plugins_url( '/admin/css/post-grid-free-admin.css', __FILE__ ), array(), PIC_POSTGRID_FREE_VERSION );
	wp_enqueue_script( 'pic-post-grid-admin-js', plugins_url( '/admin/js/post-grid-free-admin.js', __FILE__ ), array( 'jquery', 'wp-color-picker' ), PIC_POSTGRID_FREE_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'pic_grid_admin_enqueue_scripts' );

/**
 * Register custom post type for Post Grid
 */
require_once pic_postgrid_free_plugin_dir . 'includes/post-types/post-grid-free-post-type.php';

/**
 * Include metaboxes for custom fields
 */
require_once pic_postgrid_free_plugin_dir . 'includes/meta-boxes/post-grid-free-metaboxes.php';

/**
 * Include shortcode for frontend display
 */
require_once pic_postgrid_free_plugin_dir . 'includes/shortcode/post-grid-free-shortcode.php';
