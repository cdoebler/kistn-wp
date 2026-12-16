<?php

class WP_CLI {
	/** @var list<array{0: string, 1: string}> */
	public static array $calls = array();

	public static function log( string $message ): void {
		self::$calls[] = array( 'log', $message );
	}

	public static function success( string $message ): void {
		self::$calls[] = array( 'success', $message );
	}

	public static function error( string $message, bool $exit = true ): void {
		self::$calls[] = array( 'error', $message );
	}

	public static function add_command( string $name, object $handler ): void {}
}
