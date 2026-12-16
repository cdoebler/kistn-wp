<?php

class WP_Theme {
	private string $version;
	private string|false $template;
	private string|false $theme_uri;
	private string|false $author;

	public function __construct(
		string $version = '1.0.0',
		string|false $template = '',
		string|false $theme_uri = '',
		string|false $author = '',
	) {
		$this->version   = $version;
		$this->template  = $template;
		$this->theme_uri = $theme_uri;
		$this->author    = $author;
	}

	public function get( string $header ): string|false {
		return match ( $header ) {
			'Version'  => $this->version,
			'Template' => $this->template,
			'ThemeURI' => $this->theme_uri,
			'Author'   => $this->author,
			default    => false,
		};
	}
}
