<?php

	// Custom Except Length
	function st_excerpt_length( $length ) {
		return 20;
	}
	add_filter( 'excerpt_length', 'st_excerpt_length' );
	
	// Define Post Thumbnails
	add_theme_support( 'post-thumbnails');
	add_image_size( 'banner', 2000, 800, true);
			
	// Add Theme Features
	add_post_type_support( 'page', 'excerpt' );
	
	// Add theme support for Gutenberg
	function st_setup() {
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
	}
	add_action( 'after_setup_theme', 'st_setup' );
	
	// Limit the core blocks
	add_filter( 'allowed_block_types_all', 'wpdocs_allowed_block_types', 10, 2 );
	
	function wpdocs_allowed_block_types ( $block_editor_context, $editor_context ) {
		if ( ! empty( $editor_context->post ) ) {
			return array(
				'core/image',
				'core/paragraph',
				'core/heading',
				'core/list',
				'core/list-item',
				'core/separator',
				'core/quote',
				'core/embed',
				'gravityforms/form'
			);
		}
	
		return $block_editor_context;
	}
		
	// Register Main Menu 
	add_action( 'init', 'register_my_menu' );

	function register_my_menu() {
		register_nav_menu( 'primary-menu', __( 'Primary Menu' ) );
		register_nav_menu( 'footer-menu', __( 'Footer Menu' ) );
	}
	
	class Add_button_of_Sublevel_Walker extends Walker_Nav_Menu {
		function start_lvl( &$output, $depth = 0, $args = array() ) {
				$indent = str_repeat("\t", $depth);
				$output .= "\n$indent<button type='button' aria-label='Toggle Sub Menu' class='toggle-sub-menu'>
				</button><ul class='sub-menu'>\n";
		}
		function end_lvl( &$output, $depth = 0, $args = array() ) {
				$indent = str_repeat("\t", $depth);
				$output .= "$indent</ul>\n";
		}
	}
	
	// Create custom post types
	function create_my_post_types() {
		register_post_type( 'testimonials',
			array(
				'labels' 				=> array(
				'name' 					=> __( 'Testimonials' ),
				'singular_name' 		=> __( 'Testimonial' ),
				'menu_name'         	=> __( 'Testimonials'),
				'name_admin_bar'     	=> __( 'Testimonials'),
				'add_new'            	=> __( 'Add New Testimonial'),
				'add_new_item'       	=> __( 'Add New Testimonial'),
				'edit_item'          	=> __( 'Edit Testimonial'),
				'new_item'           	=> __( 'New Testimonial'),
				'view_item'          	=> __( 'View Testimonial'),
				'search_items'       	=> __( 'Search Testimonials'),
				'not_found'          	=> __( 'No testimonials found'),
				'not_found_in_trash' 	=> __( 'No testimonials found in trash')
				),
				'supports' 				=> array( 'title', 'editor', 'thumbnail' ),
				'menu_icon'             => 'dashicons-heart',
				'show_in_rest'			=> true,
				'public' 				=> true,
			)
		);
		
		register_post_type( 'faqs',
			array(
				'labels' 				=> array(
				'name' 					=> __( 'FAQs' ),
				'singular_name' 		=> __( 'FAQ' ),
				'menu_name'         	=> __( 'FAQs'),
				'name_admin_bar'     	=> __( 'FAQs'),
				'add_new'            	=> __( 'Add New FAQ'),
				'add_new_item'       	=> __( 'Add New FAQ'),
				'edit_item'          	=> __( 'Edit FAQ'),
				'new_item'           	=> __( 'New FAQ'),
				'view_item'          	=> __( 'View FAQ'),
				'search_items'       	=> __( 'Search FAQs'),
				'not_found'          	=> __( 'No FAQs found'),
				'not_found_in_trash' 	=> __( 'No FAQs found in trash')
				),
				'supports' 				=> array( 'title', 'editor' ),
				'menu_icon'             => 'dashicons-editor-help',
				'show_in_rest'			=> true,
				'public' 				=> true,
			)
		);
	}
	
	// add_action( 'init', 'create_my_post_types' );
	
	
	// Create Custom Taxonomies
	function create_taxonomies() {
					
		register_taxonomy(  
			'filter',  
			array('post'),  
			array(
				'hierarchical' => true,  
				'label' => 'Filter',
				'query_var' => true,
				'show_ui' => true,
				'show_admin_column' => true,
				'show_in_rest' => true,
			)  
		);
	}
	
	// add_action( 'init', 'create_taxonomies', 0 );  
	
	
	// Create Gutenberg ACF Blocks
	function register_acf_block_types() {
		
		// register a testimonial block.
		acf_register_block_type(array(
			'name'              => 'testimonials',
			'title'             => __('Testimonials'),
			'description'       => __('A custom testimonial carousel block.'),
			'render_template'   => 'blocks/block-testimonials.php',
			'category'          => 'content',
			'icon'              => 'heart',
			'keywords'          => array( 'testimonial' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		acf_register_block_type(array(
			'name'              => 'faqs',
			'title'             => __('FAQs'),
			'description'       => __('A custom FAQ block.'),
			'render_template'   => 'blocks/block-faqs.php',
			'category'          => 'content',
			'icon'              => 'editor-help',
			'keywords'          => array( 'faq, question, answer' ),
			'supports' 			=> array( 'align' => false ),
		));
		
		acf_register_block_type(array(
			'name'              => 'resources-callout',
			'title'             => __('Resources Callout'),
			'description'       => __('A custom resources callout block.'),
			'render_template'   => 'blocks/block-resources-callout.php',
			'category'          => 'content',
			'icon'              => 'grid-view',
			'keywords'          => array( 'post, article, resource, resources' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		acf_register_block_type(array(
			'name'              => 'featured-resources',
			'title'             => __('Featured Resources'),
			'description'       => __('A custom featured resources block.'),
			'render_template'   => 'blocks/block-featured-resources.php',
			'category'          => 'content',
			'icon'              => 'excerpt-view',
			'keywords'          => array( 'post, article, resource, resources' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		acf_register_block_type(array(
			'name'              => 'features',
			'title'             => __('Features'),
			'description'       => __('A custom features block.'),
			'render_template'   => 'blocks/block-features.php',
			'category'          => 'content',
			'icon'              => 'list-view',
			'keywords'          => array( 'list, features' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		acf_register_block_type(array(
			'name'              => 'fact',
			'title'             => __('Fun Fact'),
			'description'       => __('A custom fun fact block.'),
			'render_template'   => 'blocks/block-fact.php',
			'category'          => 'content',
			'icon'              => 'buddicons-tracking',
			'keywords'          => array( 'fun, fact' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		// register a postcard block.
		acf_register_block_type(array(
			'name'              => 'postcard',
			'title'             => __('Postcard'),
			'description'       => __('A custom postcard block.'),
			'render_template'   => 'blocks/block-postcard.php',
			'category'          => 'content',
			'icon'              => 'id',
			'keywords'          => array( 'postcard', 'card' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		// register a card block.
		acf_register_block_type(array(
			'name'              => 'card',
			'title'             => __('Card'),
			'description'       => __('A custom card block.'),
			'render_template'   => 'blocks/block-card.php',
			'category'          => 'content',
			'icon'              => 'id',
			'keywords'          => array( 'card', 'postcard' ),
			'align' 			=> 'wide',
			'supports' 			=> array( 'align' => array( 'wide' ) ),
		));
		
		// register a carousel gallery block.
		acf_register_block_type(array(
			'name'              => 'carousel',
			'title'             => __('Carousel Gallery'),
			'description'       => __('A custom carousel gallery block.'),
			'render_template'   => 'blocks/block-gallery.php',
			'category'          => 'coblocks-galleries',
			'icon'              => 'format-gallery',
			'keywords'          => array( 'gallery', 'carousel' ),
			'align' 			=> 'wide',
			'supports' 			=> array( 'align' => array( 'wide' ) ),
		));
		
		// register a button block.
		acf_register_block_type(array(
			'name'              => 'button',
			'title'             => __('Button'),
			'description'       => __('A custom button block.'),
			'render_template'   => 'blocks/block-button.php',
			'category'          => 'common',
			'icon'              => 'external',
			'keywords'          => array( 'button', 'link', 'download' ),
			'supports' 			=> array( 'align' => false ),
		));
		
		// register a callout block.
		acf_register_block_type(array(
			'name'              => 'callout',
			'title'             => __('Callout'),
			'description'       => __('A custom callout block.'),
			'render_template'   => 'blocks/block-callout.php',
			'category'          => 'content',
			'icon'              => 'star-filled',
			'keywords'          => array( 'callout' ),
			'supports' 			=> array( 'align' => false ),
		));
		
		// register a callouts block.
		acf_register_block_type(array(
			'name'              => 'callouts',
			'title'             => __('Callouts'),
			'description'       => __('A custom callouts block.'),
			'render_template'   => 'blocks/block-callouts.php',
			'category'          => 'content',
			'icon'              => 'megaphone',
			'keywords'          => array( 'callout, callouts' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		// register a quote block.
		acf_register_block_type(array(
			'name'              => 'quote',
			'title'             => __('Big Quote'),
			'description'       => __('A custom quote block.'),
			'render_template'   => 'blocks/block-quote.php',
			'category'          => 'content',
			'icon'              => 'admin-users',
			'keywords'          => array( 'quote, bio, testimonial' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		// register a hero block.
		acf_register_block_type(array(
			'name'              => 'hero',
			'title'             => __('Hero'),
			'description'       => __('A custom hero block.'),
			'render_template'   => 'blocks/block-hero.php',
			'category'          => 'content',
			'icon'              => 'star-filled',
			'keywords'          => array( 'hero', 'banner' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		// register a gallery feature block.
		acf_register_block_type(array(
			'name'              => 'gallery-feature',
			'title'             => __('Gallery Feature'),
			'description'       => __('A custom gallery feature block.'),
			'render_template'   => 'blocks/block-gallery-feature.php',
			'category'          => 'content',
			'icon'              => 'format-image',
			'keywords'          => array( 'gallery', 'feature' ),
			'align' 			=> 'full',
			'supports' 			=> array( 'align' => array( 'full' ) ),
		));
		
		// register a gallery grid block.
		acf_register_block_type(array(
			'name'              => 'gallery-grid',
			'title'             => __('Gallery Grid'),
			'description'       => __('A custom gallery grid block.'),
			'render_template'   => 'blocks/block-gallery-grid.php',
			'category'          => 'content',
			'icon'              => 'images-alt2',
			'keywords'          => array( 'gallery' ),
			'align' 			=> 'wide',
			'supports' 			=> array( 'align' => array( 'wide' ) ),
		));
	}
	
	// Check if function exists and hook into setup.
	if( function_exists('acf_register_block_type') ) {
		 add_action('acf/init', 'register_acf_block_types');
	}	
	
	// Add Theme Options page
	if( function_exists('acf_add_options_page') ) {
		acf_add_options_page('Theme Settings');
	}
	
	// Add WooCommerce Support
	function mytheme_add_woocommerce_support() {
		add_theme_support( 'woocommerce', array(
			'thumbnail_image_width' => 300,
			'single_image_width'   => 500,
			'product_grid'         => array(
				'default_rows'    => 3,
				'min_rows'        => 2,
				'max_rows'        => 8,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 5,
			),
		));
	}
	add_action( 'after_setup_theme', 'mytheme_add_woocommerce_support' );

	
	// Load core scripts
	function st_scripts() {
		wp_enqueue_style( 'st-style', get_stylesheet_directory_uri() . '/assets/css/main.css', array(), filemtime( get_stylesheet_directory() . '/assets/css/main.css' ) );
		wp_enqueue_style( 'st-owl-style', get_stylesheet_directory_uri() . '/assets/css/owl.carousel.css', array() );
		if (is_page('privacy-policy')) {
			wp_enqueue_style( 'st-privacy-style', get_stylesheet_directory_uri() . '/assets/css/privacy.css', array( 'st-style' ), filemtime( get_stylesheet_directory() . '/assets/css/privacy.css' ) );
		}
		wp_enqueue_script( 'st-global', get_stylesheet_directory_uri() . '/assets/js/global-min.js', array( 'jquery' ), filemtime( get_stylesheet_directory() . '/assets/js/global-min.js' ), true );
		wp_enqueue_script( 'st-owl-js', get_stylesheet_directory_uri() . '/assets/js/owl.carousel.js', array(), false, true );
		
		// Move jQuery to footer
		if( ! is_admin() ) {
			wp_deregister_script( 'jquery' );
			wp_register_script( 'jquery', includes_url( '/js/jquery/jquery.js' ), false, NULL, true );
			wp_enqueue_script( 'jquery' );
		}
	}
	add_action( 'wp_enqueue_scripts', 'st_scripts' );
	
	// Load GSAP scripts
	function st_gsap_script() {
		wp_enqueue_script( 'gsap-js', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js', array(), false, true );
		wp_enqueue_script( 'gsap-scroll-js', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollToPlugin.min.js', array(), false, true );
		wp_enqueue_script( 'gsap-scrollTrigger-js', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/ScrollTrigger.min.js', array(), false, true );
	}
	add_action( 'wp_enqueue_scripts', 'st_gsap_script' );

	// Gutenberg scripts and styles
	function st_gutenberg_scripts() {
		wp_enqueue_style( 'st', get_stylesheet_directory_uri() . '/assets/css/admin-block-style.css', array(), filemtime( get_stylesheet_directory() . '/assets/css/admin-block-style.css' ) );
	}
	add_action( 'enqueue_block_editor_assets', 'st_gutenberg_scripts' );

?>