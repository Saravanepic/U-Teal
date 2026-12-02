<?php
/**
 * U-teal · Blog posts: button text "Let's talk" (Nadja, 1 Dec 2026)
 *
 * Where: wp-admin › Snippets › Add New
 *   Title: "Blog button text (run once)"
 *   Type: PHP · Run snippet everywhere · Activate
 *   (Paste everything BELOW the opening "<?php" line.)
 *
 * What: in the 6 blog posts (EN 640/642/644, DE 641/643/645) replaces the button label
 *   EN "Book a conversation"  ->  "Let’s talk"
 *   DE "Gespräch vereinbaren" ->  "Lassen Sie uns sprechen"  (same as the header button)
 * Only the label text changes; the rest of each post stays byte-for-byte the same.
 * Runs once on the next page load (flag option), then does nothing. Deactivate/delete
 * the snippet afterwards. Check the buttons on the 6 posts.
 */
add_action( 'init', function () {
	if ( get_option( 'uteal_btn_text_done' ) ) {
		return;
	}
	$map = array(
		'>Book a conversation</a>'    => '>Let’s talk</a>',
		'>Gespräch vereinbaren</a>'   => '>Lassen Sie uns sprechen</a>',
	);
	foreach ( array( 640, 641, 642, 643, 644, 645 ) as $id ) {
		$post = get_post( $id );
		if ( ! $post || 'post' !== $post->post_type ) {
			continue;
		}
		$new = str_replace( array_keys( $map ), array_values( $map ), $post->post_content );
		if ( $new !== $post->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $new ) ) );
		}
	}
	update_option( 'uteal_btn_text_done', 1, false );
}, 99 );
