<?php

namespace BookCPT;

/**
 * Taxonomies class.
 */
class Taxonomies {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ) );
	}

    /**
     * Register taxonomies for the books custom post type.
     */
    public function register() {
        /* Register the Book Genre taxonomy. */
        register_taxonomy(
            'book_genre',
            array( 'book' ),
            array(
                'public'            => true,
                'show_ui'           => true,
                'show_in_nav_menus' => true,
                'show_in_rest'      => true,
                'show_tagcloud'     => true,
                'show_admin_column' => true,
                'hierarchical'      => true,
                'query_var'         => 'book_genre',

                /* The rewrite handles the URL structure. */
                'rewrite'           => array(
                    'slug'         => 'books/genre',
                    'with_front'   => false,
                    'hierarchical' => true,
                    'ep_mask'      => EP_NONE,
                ),

                /* Labels used when displaying taxonomy and terms. */
                'labels'            => array(
                    'name'                       => __( 'Book Genres', 'book-cpt' ),
                    'singular_name'              => __( 'Book Genre', 'book-cpt' ),
                    'menu_name'                  => __( 'Genres', 'book-cpt' ),
                    'name_admin_bar'             => __( 'Genre', 'book-cpt' ),
                    'search_items'               => __( 'Search Genres', 'book-cpt' ),
                    'popular_items'              => __( 'Popular Genres', 'book-cpt' ),
                    'all_items'                  => __( 'All Genres', 'book-cpt' ),
                    'edit_item'                  => __( 'Edit Genre', 'book-cpt' ),
                    'view_item'                  => __( 'View Genre', 'book-cpt' ),
                    'update_item'                => __( 'Update Genre', 'book-cpt' ),
                    'add_new_item'               => __( 'Add New Genre', 'book-cpt' ),
                    'new_item_name'              => __( 'New Genre Name', 'book-cpt' ),
                    'parent_item'                => __( 'Parent Genre', 'book-cpt' ),
                    'parent_item_colon'          => __( 'Parent Genre:', 'book-cpt' ),
                    'separate_items_with_commas' => null,
                    'add_or_remove_items'        => null,
                    'choose_from_most_used'      => null,
                    'not_found'                  => null,
                ),
            )
        );

        /* Register the Book Series taxonomy. */
        register_taxonomy(
            'book_series',
            array( 'book' ),
            array(
                'public'            => true,
                'show_ui'           => true,
                'show_in_nav_menus' => true,
                'show_in_rest'      => true,
                'show_tagcloud'     => true,
                'show_admin_column' => true,
                'hierarchical'      => true,
                'query_var'         => 'book_series',

                /* The rewrite handles the URL structure. */
                'rewrite'           => array(
                    'slug'         => 'books/series',
                    'with_front'   => false,
                    'hierarchical' => true,
                    'ep_mask'      => EP_NONE,
                ),

                /* Labels used when displaying taxonomy and terms. */
                'labels'            => array(
                    'name'                       => __( 'Book Series', 'book-cpt' ),
                    'singular_name'              => __( 'Book Series', 'book-cpt' ),
                    'menu_name'                  => __( 'Series', 'book-cpt' ),
                    'name_admin_bar'             => __( 'Series', 'book-cpt' ),
                    'search_items'               => __( 'Search Series', 'book-cpt' ),
                    'popular_items'              => __( 'Popular Series', 'book-cpt' ),
                    'all_items'                  => __( 'All Series', 'book-cpt' ),
                    'edit_item'                  => __( 'Edit Series', 'book-cpt' ),
                    'view_item'                  => __( 'View Series', 'book-cpt' ),
                    'update_item'                => __( 'Update Series', 'book-cpt' ),
                    'add_new_item'               => __( 'Add New Series', 'book-cpt' ),
                    'new_item_name'              => __( 'New Series Name', 'book-cpt' ),
                    'parent_item'                => __( 'Parent Series', 'book-cpt' ),
                    'parent_item_colon'          => __( 'Parent Series:', 'book-cpt' ),
                    'separate_items_with_commas' => null,
                    'add_or_remove_items'        => null,
                    'choose_from_most_used'      => null,
                    'not_found'                  => null,
                ),
            )
        );

        /* Register the Book Author taxonomy. */
        register_taxonomy(
            'book_author',
            array( 'book' ),
            array(
                'public'            => true,
                'show_ui'           => true,
                'show_in_nav_menus' => true,
                'show_in_rest'      => true,
                'show_tagcloud'     => true,
                'show_admin_column' => true,
                'hierarchical'      => false,
                'query_var'         => 'book_author',

                'rewrite'           => array(
                    'slug'       => 'books/author',
                    'with_front' => false,
                    'ep_mask'    => EP_NONE,
                ),

                'labels'            => array(
                    'name'                       => __( 'Book Authors', 'book-cpt' ),
                    'singular_name'              => __( 'Book Author', 'book-cpt' ),
                    'menu_name'                  => __( 'Authors', 'book-cpt' ),
                    'name_admin_bar'             => __( 'Author', 'book-cpt' ),
                    'search_items'               => __( 'Search Authors', 'book-cpt' ),
                    'popular_items'              => __( 'Popular Authors', 'book-cpt' ),
                    'all_items'                  => __( 'All Authors', 'book-cpt' ),
                    'edit_item'                  => __( 'Edit Author', 'book-cpt' ),
                    'view_item'                  => __( 'View Author', 'book-cpt' ),
                    'update_item'                => __( 'Update Author', 'book-cpt' ),
                    'add_new_item'               => __( 'Add New Author', 'book-cpt' ),
                    'new_item_name'              => __( 'New Author Name', 'book-cpt' ),
                    'separate_items_with_commas' => __( 'Separate authors with commas', 'book-cpt' ),
                    'add_or_remove_items'        => __( 'Add or remove authors', 'book-cpt' ),
                    'choose_from_most_used'      => __( 'Choose from the most used authors', 'book-cpt' ),
                    'not_found'                  => __( 'No authors found.', 'book-cpt' ),
                ),
            )
        );

        /* Register the Product Type taxonomy (book, bundle, box set, ...). */
        register_taxonomy(
            'book_type',
            array( 'book' ),
            array(
                'public'             => false,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_nav_menus'  => false,
                'show_in_rest'       => true,
                'show_tagcloud'      => false,
                'show_admin_column'  => true,
                'hierarchical'       => true,
                'rewrite'            => false,
                'query_var'          => false,
                'labels'             => array(
                    'name'          => __( 'Product Types', 'book-cpt' ),
                    'singular_name' => __( 'Product Type', 'book-cpt' ),
                    'menu_name'     => __( 'Product Types', 'book-cpt' ),
                    'all_items'     => __( 'All Product Types', 'book-cpt' ),
                    'edit_item'     => __( 'Edit Product Type', 'book-cpt' ),
                    'add_new_item'  => __( 'Add New Product Type', 'book-cpt' ),
                    'search_items'  => __( 'Search Product Types', 'book-cpt' ),
                ),
            )
        );

        /* Seed the default terms once; editors can add more later. */
        if ( ! get_option( 'book_cpt_book_type_seeded' ) ) {
            foreach ( array( 'Book', 'Bundle', 'Box Set', 'Audiobook' ) as $name ) {
                if ( ! term_exists( $name, 'book_type' ) ) {
                    wp_insert_term( $name, 'book_type' );
                }
            }
            update_option( 'book_cpt_book_type_seeded', 1 );
        }
    }
}

new Taxonomies();
