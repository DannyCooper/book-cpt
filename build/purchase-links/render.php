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

$button_label = $attributes['buttonLabel'] ?? '';

// The style controls apply to the buttons, not the wrapper around them.
$style  = $attributes['style'] ?? [];
$preset = function ( $attribute, $type, $custom ) use ( $attributes ) {
	return empty( $attributes[ $attribute ] ) ? $custom : 'var:preset|' . $type . '|' . $attributes[ $attribute ];
};

$color               = $style['color'] ?? [];
$color['text']       = $preset( 'textColor', 'color', $color['text'] ?? null );
$color['background'] = $preset( 'backgroundColor', 'color', $color['background'] ?? null );
$color['gradient']   = $preset( 'gradient', 'gradient', $color['gradient'] ?? null );

$typography               = $style['typography'] ?? [];

// Core makes a custom size fluid only on the first match in the block, which
// would leave the two buttons at different sizes.
if ( ! empty( $typography['fontSize'] ) ) {
	$typography['fontSize'] = wp_get_typography_font_size_value( [ 'size' => $typography['fontSize'] ] );
}

$typography['fontSize']   = $preset( 'fontSize', 'font-size', $typography['fontSize'] ?? null );
$typography['fontFamily'] = $preset( 'fontFamily', 'font-family', $typography['fontFamily'] ?? null );

$border          = $style['border'] ?? [];
$border['color'] = $preset( 'borderColor', 'color', $border['color'] ?? null );

$shared_styles = [
	'typography' => array_filter( $typography ),
	'spacing'    => array_filter( [ 'padding' => $style['spacing']['padding'] ?? null ] ),
];

$main_styles = wp_style_engine_get_styles(
	$shared_styles + [
		'color'  => array_filter( $color ),
		'border' => array_filter( $border ),
		'shadow' => $style['shadow'] ?? null,
	]
);

// The dropdown button matches the main button's size and shape but stays an outline.
$secondary_styles = wp_style_engine_get_styles(
	$shared_styles + [
		'border' => array_filter( array_intersect_key( $border, array_flip( [ 'radius', 'width', 'style' ] ) ) ),
		// A real border replaces the outline drawn with a shadow in the stylesheet.
		'shadow' => empty( $border['width'] ) ? null : 'none',
	]
);

$links = \BookCPT\PurchaseLinks::render( (int) $post_id, $button_label, $main_styles['css'] ?? '', $secondary_styles['css'] ?? '' );

if ( $links ) {
	printf( '<div %s>%s</div>', get_block_wrapper_attributes(), $links );
}
