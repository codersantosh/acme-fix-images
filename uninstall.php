<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * Removes the plugin's own settings option. This plugin stores no
 * other settings, metadata, or tables; core media-size options and
 * attachment metadata are deliberately left alone.
 *
 * @package Acme_Fix_Images
 * @since   2.0.6
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'acme_fix_images_options' );
