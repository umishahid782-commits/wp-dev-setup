<?php
/**
 * Astra Child theme functions.
 *
 * 5 action hooks, 3 filter hooks, custom role and custom enqueued styles.
 *
 * @package Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASTRA_CHILD_VERSION', '1.0.0' );

/* ------------------------------------------------------------------
 * ACTION HOOKS (5)
 * ---------------------------------------------------------------- */

// Action 1: enqueue parent and child styles.
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles' );
function astra_child_enqueue_styles() {
	$child_css = get_stylesheet_directory() . '/style.css';

	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ), // Astra's parent stylesheet handle.
		file_exists( $child_css ) ? filemtime( $child_css ) : ASTRA_CHILD_VERSION
	);
}

// Action 2: add theme supports after the theme is set up.
add_action( 'after_setup_theme', 'astra_child_setup' );
function astra_child_setup() {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
}

// Action 3: notice bar at the top of every page.
add_action( 'wp_body_open', 'astra_child_notice_bar' );
function astra_child_notice_bar() {
	echo '<div class="aima-notice-bar">Local WordPress Development Setup by Umaima Shahid</div>';
}

// Action 4: credit line in the footer.
add_action( 'wp_footer', 'astra_child_footer_credit' );
function astra_child_footer_credit() {
	echo '<p class="aima-footer-credit">Child theme by Umaima Shahid (DEC26-WD08-16)</p>';
}

// Action 5: create the custom role when the child theme is activated.
add_action( 'after_switch_theme', 'astra_child_add_custom_role' );
function astra_child_add_custom_role() {
	// Content Reviewer: can read and edit posts, but cannot publish or delete.
	add_role(
		'content_reviewer',
		__( 'Content Reviewer', 'astra-child' ),
		array(
			'read'                   => true,
			'edit_posts'             => true,
			'edit_others_posts'      => true,
			'edit_published_posts'   => true,
			'read_private_posts'     => true,
			'publish_posts'          => false,
			'delete_posts'           => false,
			'upload_files'           => false,
		)
	);

	// Extra capability for the built-in Editor role.
	$editor = get_role( 'editor' );
	if ( $editor ) {
		$editor->add_cap( 'manage_options_lite' );
	}
}

// Clean up the custom role when switching back to another theme.
add_action( 'switch_theme', 'astra_child_remove_custom_role' );
function astra_child_remove_custom_role() {
	remove_role( 'content_reviewer' );
	$editor = get_role( 'editor' );
	if ( $editor ) {
		$editor->remove_cap( 'manage_options_lite' );
	}
}

/* ------------------------------------------------------------------
 * FILTER HOOKS (3)
 * ---------------------------------------------------------------- */

// Filter 1: shorter excerpts.
add_filter( 'excerpt_length', 'astra_child_excerpt_length', 999 );
function astra_child_excerpt_length( $length ) {
	return 20;
}

// Filter 2: custom "read more" text for excerpts.
add_filter( 'excerpt_more', 'astra_child_excerpt_more', 999 );
function astra_child_excerpt_more( $more ) {
	return ' ... Read more';
}

// Filter 3: add a custom body class (used by style.css).
add_filter( 'body_class', 'astra_child_body_class' );
function astra_child_body_class( $classes ) {
	$classes[] = 'aima-child';
	return $classes;
}
