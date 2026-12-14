<?php
/**
 * End-of-life admin notice.
 *
 * Shown to administrators until that user dismisses it. Dismissal is stored in user meta
 * so each account can dismiss it without hiding it from other users.
 *
 * @package Boldgrid_Backup
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'Boldgrid_Backup_Eol_Notice' ) ) {
	return;
}

/**
 * Final notice that development and support for this product are ending.
 */
class Boldgrid_Backup_Eol_Notice {

	/**
	 * User meta key. Shared by the free and premium editions so either one can record dismissal.
	 */
	const META_KEY = 'boldgrid_backup_eol_notice_dismissed';

	/**
	 * Ajax action used to persist dismissal.
	 */
	const AJAX_ACTION = 'boldgrid_backup_dismiss_eol_notice';

	/**
	 * DOM id for the notice.
	 */
	const NOTICE_ID = 'boldgrid-backup-eol-notice';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'admin_notices', array( Boldgrid_Backup_Eol_Notice, 'render' ) );
		add_action( 'network_admin_notices', array( Boldgrid_Backup_Eol_Notice, 'render' ) );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( Boldgrid_Backup_Eol_Notice, 'dismiss' ) );
	}

	/**
	 * Whether the current user should see the notice.
	 *
	 * @return bool
	 */
	protected static function current_user_can_see() {
		if ( is_network_admin() ) {
			return current_user_can( 'manage_network' );
		}

		return current_user_can( 'manage_options' );
	}

	/**
	 * Print the notice.
	 */
	public static function render() {
		if ( ! self::current_user_can_see() ) {
			return;
		}

		$user_id = get_current_user_id();
		if ( ! $user_id || get_user_meta( $user_id, self::META_KEY, true ) ) {
			return;
		}

		$message = 'Thank you for using Total Upkeep. We are glad we could help you protect your sites over the last few years. We are discontinuing this product. It will no longer receive updates, security patches, or new development. Existing installs may continue to function, but compatibility with newer versions of WordPress may degrade over time. Local backups and restores on your site may still work, but remote storage (such as Google Drive or Amazon S3) and other features that depend on our servers will no longer work. If you can still access remote backups, download any you need. Support for active customers remains available through Friday, February 12, 2027. After that date, this product and related services will be shut down, and product support will end. Please plan to move to another backup plugin.';
		$nonce   = wp_create_nonce( self::AJAX_ACTION );

		echo '<div class="notice notice-warning is-dismissible" id="' . esc_attr( self::NOTICE_ID ) . '"><p>';
		echo esc_html( $message );
		echo '</p></div>';

		$settings = array(
			'id'     => self::NOTICE_ID,
			'action' => self::AJAX_ACTION,
			'nonce'  => $nonce,
		);

		printf(
			'<script>(function(){var cfg=%s;document.addEventListener("click",function(event){var notice=document.getElementById(cfg.id);if(!notice){return;}var node=event.target;while(node&&node!==notice){var cls=(node.className&&typeof node.className==="string")?node.className:"";if(cls.indexOf("notice-dismiss")!==-1){var data=new FormData();data.append("action",cfg.action);data.append("nonce",cfg.nonce);if(window.fetch&&window.ajaxurl){window.fetch(window.ajaxurl,{method:"POST",credentials:"same-origin",body:data});}return;}node=node.parentNode;}});})();</script>',
			wp_json_encode( $settings )
		);
	}

	/**
	 * Store dismissal for the current user.
	 */
	public static function dismiss() {
		check_ajax_referer( self::AJAX_ACTION, 'nonce' );

		if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'manage_network' ) ) {
			wp_die( '', '', array( 'response' => 403 ) );
		}

		update_user_meta( get_current_user_id(), self::META_KEY, '1' );
		wp_die();
	}
}

Boldgrid_Backup_Eol_Notice::init();
