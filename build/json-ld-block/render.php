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
$json = $attributes['json'];
if ( !empty( $json ) ) { 
	if ( json_validate( $json ) ) {
		add_action( 'wp_footer', function() use( $json ) {
			wp_print_inline_script_tag(
		                wp_json_encode( json_decode( $json ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ),
                		array(
                        		'type' => 'application/ld+json',
                		)
        		);
		});
	} else {
		?><pre><code>Invalid JSON:<?php echo $json; ?></code></pre><?
	}
}
