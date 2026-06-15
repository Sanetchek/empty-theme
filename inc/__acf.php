<?php
/**
 * Custom Meta Boxes for Post Types
 */

// Setting up the path to JSON ACF files
add_filter( 'acf/settings/save_json', function( $path ) {
	return get_template_directory() . '/acf-json';
} );

add_filter( 'acf/settings/load_json', function( $paths ) {
	$paths[] = get_template_directory() . '/acf-json';
	return $paths;
} );
