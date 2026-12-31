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
