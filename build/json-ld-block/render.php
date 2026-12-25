<?php
/**
 * PHP file to use when rendering the block type on the server to show on the front end.
 *
 * The following variables are exposed to the file:
 *     $attributes (array): The block attributes.
 *     $content (string): The block default content.
 *     $block (WP_Block): The block instance.
 *
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */
$json = json_decode( $attributes['json'] );
if ( !empty( $json ) ) { 
	add_action( 'wp_footer', function() use( $json ) {
		wp_print_inline_script_tag(
			wp_json_encode( $json, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ),
			array(
				'type' => 'application/ld+json',
			)
		);
	});
} else {
	if ( !empty( $attributes['json'] ) ) {
		?><pre><code>Invalid JSON:<?php echo esc_html( $attributes['json'] ); ?></code></pre><?
	}
}
