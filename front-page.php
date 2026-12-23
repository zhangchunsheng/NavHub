<?php
/**
 * Use the same Vue home (and PHP fallback) for static and blog front pages.
 *
 * @package NavHub
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

require get_theme_file_path( '/index.php' );
