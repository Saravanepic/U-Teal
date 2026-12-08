<?php
/**
 * U-teal · Create the Spanish case study template as an exact copy of the German one
 *
 * Where: wp-admin › Snippets › Add New
 *   Title: "ES case study template (run once)"
 *   Type: PHP · Run snippet everywhere · Activate
 *   (Paste everything BELOW the opening "<?php" line.)
 *
 * What: copies template 364 ("Case study – single – DE") with all its Elementor data, sets the
 *   copy to Spanish, links it as translation of the English template (224) and leaves it as a
 *   DRAFT. Claude then translates the fixed texts and publishes. The old empty draft 809 stays
 *   untouched (trash it afterwards).
 * Runs once when you open any wp-admin page, then does nothing. Delete the snippet afterwards.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'uteal_es_case_tpl_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) {
		return;
	}
	$src_id = 364;
	$src    = get_post( $src_id );
	if ( ! $src || 'elementor_library' !== $src->post_type ) {
		return;
	}
	$new_id = wp_insert_post( array(
		'post_type'   => 'elementor_library',
		'post_status' => 'draft',
		'post_title'  => 'Case study – single – ES (new)',
		'post_author' => $src->post_author,
	) );
	if ( is_wp_error( $new_id ) || ! $new_id ) {
		return;
	}
	foreach ( get_post_meta( $src_id ) as $key => $values ) {
		if ( in_array( $key, array( '_edit_lock', '_edit_last', '_elementor_conditions', '_elementor_css', '_wp_old_slug' ), true ) ) {
			continue;
		}
		foreach ( $values as $value ) {
			update_post_meta( $new_id, $key, wp_slash( maybe_unserialize( $value ) ) );
		}
	}
	update_post_meta( $new_id, '_elementor_conditions', array( 'include/singular/case_study' ) );
	pll_set_post_language( $new_id, 'es' );
	// Link with the English template (224); the German one (364) is already in that group.
	$translations       = function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( 224 ) : array( 'en' => 224 );
	$translations['es'] = $new_id;
	pll_save_post_translations( $translations );
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'uteal_es_case_tpl_done', $new_id, false );
} );
