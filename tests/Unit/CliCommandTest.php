<?php

beforeEach( function () {
    WP_CLI::$calls = array();
} );

test('push reports the pusher outcome via WP_CLI', function ( ?bool $result, string $level, string $message ) {
    $pusher = Mockery::mock( Kistn_Inventory_Pusher::class );
    $pusher->expects( 'push' )->once()->andReturn( $result );

    ( new Kistn_Cli_Command( $pusher ) )->push();

    expect( WP_CLI::$calls )->toBe( array( array( 'log', 'Pushing inventory...' ), array( $level, $message ) ) );
})->with( array(
    'pushed'    => array( true, 'success', 'Inventory pushed.' ),
    'unchanged' => array( null, 'success', 'Inventory unchanged, nothing pushed.' ),
    'failed'    => array( false, 'error', 'Push failed, see the error log or the plugin settings page.' ),
) );
