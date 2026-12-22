<?php
/**
 * File: test-class-boldgrid-backup-eol-notice.php
 *
 * @package    Boldgrid_Backup
 * @subpackage Boldgrid_Backup/tests/includes
 * @copyright  BoldGrid
 * @author     BoldGrid <support@boldgrid.com>
 */

/**
 * Class: Test_Boldgrid_Backup_Eol_Notice
 */
class Test_Boldgrid_Backup_Eol_Notice extends WP_UnitTestCase {

	/**
	 * Loading the file must register the hooks, without a separate call to init().
	 */
	public function test_loading_file_registers_hooks() {
		require_once BOLDGRID_BACKUP_PATH . '/includes/class-boldgrid-backup-eol-notice.php';

		$render  = array( 'Boldgrid_Backup_Eol_Notice', 'render' );
		$dismiss = array( 'Boldgrid_Backup_Eol_Notice', 'dismiss' );

		$this->assertSame( 10, has_action( 'admin_notices', $render ) );
		$this->assertSame( 10, has_action( 'network_admin_notices', $render ) );
		$this->assertSame( 10, has_action( 'wp_ajax_boldgrid_backup_dismiss_eol_notice', $dismiss ) );
	}
}
