<?php
/**
 * Load curated navigation sites for the NavHub content seed command.
 *
 * Source: https://nav-web.luomor.com/ (public navigation data reviewed on 2026-12-24).
 * Titles, links, descriptions, categories and image URLs are preserved.
 *
 * @package NavHub
 */

$navhub_ai_tools_file = get_theme_file_path( '/data/ai-tools.json' );
$navhub_ai_tools_json = file_exists( $navhub_ai_tools_file ) ? file_get_contents( $navhub_ai_tools_file ) : false;
$navhub_ai_tools      = $navhub_ai_tools_json ? json_decode( $navhub_ai_tools_json, true ) : array();

return is_array( $navhub_ai_tools ) ? $navhub_ai_tools : array();
