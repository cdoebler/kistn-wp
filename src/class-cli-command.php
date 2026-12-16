<?php
/**
 * WP-CLI command: wp kistn push
 *
 * @package Kistn
 */

/**
 * WP-CLI command handler for the inventory push command.
 */
class Kistn_Cli_Command {

	/**
	 * Constructor.
	 *
	 * @param Kistn_Inventory_Pusher $pusher Inventory pusher instance.
	 */
	public function __construct( private readonly Kistn_Inventory_Pusher $pusher ) {}

	/**
	 * Push inventory to the Kistn API.
	 *
	 * ## EXAMPLES
	 *
	 *   wp kistn push
	 *
	 * @when after_wp_load
	 */
	public function push(): void {
		WP_CLI::log( 'Pushing inventory...' );
		$result = $this->pusher->push();

		if ( null === $result ) {
			WP_CLI::success( 'Inventory unchanged, nothing pushed.' );
		} elseif ( $result ) {
			WP_CLI::success( 'Inventory pushed.' );
		} else {
			WP_CLI::error( 'Push failed, see the error log or the plugin settings page.' );
		}
	}
}
