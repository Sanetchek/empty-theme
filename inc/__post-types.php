<?php
/**
 * Theme Settings submenu order.
 */

add_action('admin_menu', 'emptytheme_reorder_theme_settings_menu', 999);
function emptytheme_reorder_theme_settings_menu() {
    global $submenu;

    $pages = function_exists( 'emptytheme_get_theme_settings_pages' )
        ? emptytheme_get_theme_settings_pages()
        : array();

    if ( empty( $pages ) ) {
        return;
    }

    $parent = $pages[0]['slug'];

    if ( ! isset( $submenu[ $parent ] ) ) {
        return;
    }

    $original_submenu = $submenu[ $parent ];
    $submenu[ $parent ] = array();

    $new_order = array();

    foreach ( $pages as $page ) {
        $slug = $page['slug'];
        foreach ( $original_submenu as $item ) {
            if ( isset( $item[2] ) && $item[2] === $slug ) {
                $new_order[] = $item;
                break;
            }
        }
    }

    $submenu[ $parent ] = $new_order;
}
