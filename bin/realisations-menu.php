<?php
/**
 * The furniture types under "Mobilier" in a menu (the main one by default, or the one at the menu
 * location given: footer…), in their order: each opens the réalisations list filtered on it
 * (/type-de-mobilier/{slug}/). Replaces the items under Mobilier.
 *
 *   wp @woodpro eval-file wp-content/themes/hm-woodpro/bin/realisations-menu.php
 *   wp @woodpro eval-file wp-content/themes/hm-woodpro/bin/realisations-menu.php footer
 *
 * Run again after adding types (or add them in Appearance › Menus › Types de mobilier).
 */

namespace Woodpro\Bin;

$location = $args[0] ?? 'primary'; // phpcs:ignore -- eval-file's arguments.
$menu     = wp_get_nav_menu_object( get_nav_menu_locations()[ $location ] ?? 0 );
$parent   = $menu ? current( array_filter( wp_get_nav_menu_items( $menu ), fn( $item ) => ! $item->menu_item_parent && 'MOBILIER' === mb_strtoupper( $item->title ) ) ) : null;
if ( ! $parent ) {
	\WP_CLI::error( sprintf( 'No "Mobilier" item at the top of the menu at "%s".', $location ) );
}

// The items under Mobilier (and theirs).
$items   = wp_get_nav_menu_items( $menu );
$removed = [];
$under   = [ (int) $parent->ID ];
while ( $under ) {
	$id = array_shift( $under );
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent === $id ) {
			$under[]   = (int) $item->ID;
			$removed[] = $item->title;
			wp_delete_post( $item->ID, true );
		}
	}
}

$types = get_terms( [ 'taxonomy' => 'type-mobilier', 'hide_empty' => false ] );
foreach ( $types as $i => $type ) {
	wp_update_nav_menu_item( $menu->term_id, 0, [
		'menu-item-object'    => 'type-mobilier',
		'menu-item-object-id' => $type->term_id,
		'menu-item-type'      => 'taxonomy',
		'menu-item-parent-id' => $parent->ID,
		'menu-item-status'    => 'publish',
		'menu-item-position'  => (int) $parent->menu_order + 1 + $i,
	] );
}

// Whole menu renumbered in tree order (each item after its parent), as Appearance › Menus saves it.
$items    = wp_get_nav_menu_items( $menu );
$children = [];
foreach ( $items as $item ) {
	$children[ (int) $item->menu_item_parent ][] = $item;
}
$order = 0;
$walk  = function ( int $parent_id ) use ( &$walk, &$order, $children ) {
	foreach ( $children[ $parent_id ] ?? [] as $item ) {
		wp_update_post( [ 'ID' => $item->ID, 'menu_order' => ++$order ] );
		$walk( (int) $item->ID );
	}
};
$walk( 0 );

\WP_CLI::success( sprintf( '%d types under Mobilier (%s). Removed: %s.', count( $types ), $menu->name, $removed ? implode( ', ', $removed ) : 'nothing' ) );
