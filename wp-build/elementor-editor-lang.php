<?php
/**
 * U-teal · Elementor editor: show posts in the language of the page being edited
 *
 * Where: wp-admin › Snippets › Add New
 *   Title: "Elementor editor: loop language"
 *   Type: PHP · Run snippet everywhere · Activate
 *   (Paste everything BELOW the opening "<?php" line.)
 *
 * Why (Nadja, 1 Dec 2026): on the German Home page the News loop shows the ENGLISH
 * articles inside the Elementor editor, but the public page is correct (German).
 * Cause: on the public site Polylang filters queries by the page's language. The
 * editor loads the loop through admin-ajax, where Polylang uses the admin language
 * filter (English) instead. This only changes what the editor PREVIEW shows; it
 * does nothing on the public site.
 *
 * Status: UNTESTED. After activating, open Home – DE in Elementor, reload the
 * editor and check that the News cards are German. Deactivate if anything odd.
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! function_exists( 'pll_get_post_language' ) || ! wp_doing_ajax() ) {
		return;
	}
	if ( empty( $_REQUEST['action'] ) || 'elementor_ajax' !== $_REQUEST['action'] ) {
		return;
	}
	$editor_post_id = isset( $_REQUEST['editor_post_id'] ) ? absint( $_REQUEST['editor_post_id'] ) : 0;
	if ( ! $editor_post_id || $query->get( 'lang' ) ) {
		return;
	}
	$lang = pll_get_post_language( $editor_post_id );
	if ( $lang ) {
		$query->set( 'lang', $lang );
	}
} );
