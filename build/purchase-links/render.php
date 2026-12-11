<?php
/**
 * Server-side render callback for the purchase links block.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 *
 * @package book-cpt
 */

$post_id = $block->context['postId'] ?? get_the_ID();
if ( ! $post_id || 'book' !== get_post_type( $post_id ) ) {
	return;
}

$button_label = $attributes['buttonLabel'] ?? __( 'Buy this book', 'book-cpt' );
// Style controls apply to the toggle button, not the wrapper around the dropdown.
$style  = $attributes['style'] ?? [];
$preset = function ( $attribute, $type, $custom ) use ( $attributes ) {
	return empty( $attributes[ $attribute ] ) ? $custom : 'var:preset|' . $type . '|' . $attributes[ $attribute ];
};

$color               = $style['color'] ?? [];
$color['text']       = $preset( 'textColor', 'color', $color['text'] ?? null );
$color['background'] = $preset( 'backgroundColor', 'color', $color['background'] ?? null );
$color['gradient']   = $preset( 'gradient', 'gradient', $color['gradient'] ?? null );

$typography               = $style['typography'] ?? [];
$typography['fontSize']   = $preset( 'fontSize', 'font-size', $typography['fontSize'] ?? null );
$typography['fontFamily'] = $preset( 'fontFamily', 'font-family', $typography['fontFamily'] ?? null );

$border          = $style['border'] ?? [];
$border['color'] = $preset( 'borderColor', 'color', $border['color'] ?? null );

$toggle_styles = wp_style_engine_get_styles(
	[
		'color'      => array_filter( $color ),
		'typography' => array_filter( $typography ),
		'border'     => array_filter( $border ),
		'spacing'    => array_filter( [ 'padding' => $style['spacing']['padding'] ?? null ] ),
		'shadow'     => $style['shadow'] ?? null,
	]
);

$links = \BookCPT\PurchaseLinks::render( (int) $post_id, $button_label, $toggle_styles['css'] ?? '' );

if ( $links ) {
	printf( '<div %s>%s</div>', get_block_wrapper_attributes(), $links );
}
