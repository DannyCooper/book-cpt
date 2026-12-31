<?php

namespace BookCPT;

/**
 * Registers plugin blocks.
 */
class Block {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_blocks' ] );
		add_filter( 'block_categories_all', [ $this, 'register_block_category' ] );
		add_filter( 'wp_theme_json_data_blocks', [ $this, 'inherit_button_styles' ] );
		add_action( 'enqueue_block_assets', [ $this, 'add_site_colors' ] );
	}

	/**
	 * Registers the Books block category.
	 *
	 * @param array<int, array<string, string>> $categories Block categories.
	 * @return array<int, array<string, string>>
	 */
	public function register_block_category( $categories ) {
		return array_merge(
			[
				[
					'slug'  => 'book-cpt',
					'title' => __( 'Books', 'book-cpt' ),
				],
			],
			$categories
		);
	}

	/**
	 * Gives the purchase links block the theme's button styles as its defaults.
	 *
	 * The editor only looks up button element styles for core/button, so without
	 * this its style controls show the page's text color and font instead. Refs
	 * keep following the theme and any changes made in the Styles screen.
	 *
	 * @param \WP_Theme_JSON_Data $theme_json Theme JSON data.
	 * @return \WP_Theme_JSON_Data
	 */
	public function inherit_button_styles( $theme_json ) {
		$ref = function ( $path ) {
			return [ 'ref' => 'styles.elements.button.' . $path ];
		};

		return $theme_json->update_with(
			[
				'version' => 3,
				'styles'  => [
					'blocks' => [
						'book-cpt/purchase-links' => [
							'color'      => [
								'text'       => $ref( 'color.text' ),
								'background' => $ref( 'color.background' ),
							],
							'typography' => [
								'fontSize'   => 'var(--wp--preset--font-size--small)',
								'fontWeight' => $ref( 'typography.fontWeight' ),
								'lineHeight' => $ref( 'typography.lineHeight' ),
							],
							'border'     => [
								'radius' => $ref( 'border.radius' ),
							],
							'spacing'    => [
								'padding' => [
									'top'    => $ref( 'spacing.padding.top' ),
									'right'  => $ref( 'spacing.padding.right' ),
									'bottom' => $ref( 'spacing.padding.bottom' ),
									'left'   => $ref( 'spacing.padding.left' ),
								],
							],
						],
					],
				],
			]
		);
	}

	/**
	 * Passes the theme's background and text colors to the purchase links block.
	 *
	 * Without both colors the block keeps the light defaults in its stylesheet.
	 */
	public function add_site_colors() {
		$colors     = wp_get_global_styles( [ 'color' ] );
		$background = $colors['background'] ?? '';
		$text       = $colors['text'] ?? '';

		if ( ! is_string( $background ) || ! is_string( $text ) || '' === $background || '' === $text ) {
			return;
		}

		wp_add_inline_style(
			'book-cpt-purchase-links-style',
			sprintf(
				'.book-cpt-purchase-links{--bpl-site-background:%s;--bpl-site-foreground:%s}',
				$background,
				$text
			)
		);
	}

	/**
	 * Registers block types.
	 */
	public function register_blocks() {
		register_block_type( BOOK_CPT_PATH . 'build/purchase-links' );
	}
}

new Block();
