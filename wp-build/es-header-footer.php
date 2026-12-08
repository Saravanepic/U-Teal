<?php
/**
 * U-teal · Create "Header – ES" and "Footer – ES" as exact copies of the English ones
 *
 * Where: wp-admin › Snippets › Add New
 *   Title: "ES header + footer copy (run once)"
 *   Type: PHP · Run snippet everywhere · Activate
 *   (Paste everything BELOW the opening "<?php" line.)
 *
 * What: does what the "+" of Connect Polylang does, but without the Theme Builder screen:
 *   - copies Header (192) and Footer (193) with all their Elementor data and settings
 *   - sets the language of the copies to Spanish (es) and links them as translations
 *   - leaves both as DRAFT (nothing changes on the live site)
 * Runs once when you open any wp-admin page (flag option), then does nothing.
 * Afterwards: deactivate and delete the snippet. Claude then points the copies to the
 * Spanish menus / links, and publishes after your OK.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'uteal_es_hf_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) {
		return; // Polylang not active: do nothing, try again next time.
	}
	$sources = array(
		192 => 'Header – ES',
		193 => 'Footer – ES',
	);
	$created = array();
	foreach ( $sources as $src_id => $title ) {
		$src = get_post( $src_id );
		if ( ! $src || 'elementor_library' !== $src->post_type ) {
			continue;
		}
		$new_id = wp_insert_post( array(
			'post_type'   => 'elementor_library',
			'post_status' => 'draft',
			'post_title'  => $title,
			'post_author' => $src->post_author,
		) );
		if ( is_wp_error( $new_id ) || ! $new_id ) {
			continue;
		}
		foreach ( get_post_meta( $src_id ) as $key => $values ) {
			if ( in_array( $key, array( '_edit_lock', '_edit_last', '_elementor_conditions', '_elementor_css', '_wp_old_slug' ), true ) ) {
				continue;
			}
			foreach ( $values as $value ) {
				update_post_meta( $new_id, $key, wp_slash( maybe_unserialize( $value ) ) );
			}
		}
		// Same location rule as the English one (Connect Polylang filters it by language).
		update_post_meta( $new_id, '_elementor_conditions', array( 'include/general' ) );
		pll_set_post_language( $new_id, 'es' );
		$translations       = function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( $src_id ) : array( 'en' => $src_id );
		$translations['es'] = $new_id;
		pll_save_post_translations( $translations );
		$created[ $src_id ] = $new_id;
	}
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'uteal_es_hf_done', wp_json_encode( $created ), false );
} );
