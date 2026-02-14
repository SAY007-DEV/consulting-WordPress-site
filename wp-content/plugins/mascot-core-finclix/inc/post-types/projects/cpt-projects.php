<?php
namespace MascotCoreFinclix\CPT\Projects;

use MascotCoreFinclix\Lib;

/**
 * Singleton class
 * class CPT_Projects
 * @package MascotCoreFinclix\CPT\Projects;
 */
final class CPT_Projects implements Lib\Mascot_Core_Finclix_Interface_PostType {

	/**
	 * @var string
	 */
	public  $ptKey;
	public 	$ptKeyRewriteBase;
	public  $ptTaxKey;
	public  $ptTaxKeyRewriteBase;
	private $ptMenuIcon;
	private $ptSingularName;
	private $ptPluralName;

	/**
	 * Call this method to get singleton
	 *
	 * @return CPT_Projects
	 */
	public static function Instance() {
		static $inst = null;
		if ($inst === null) {
			$inst = new CPT_Projects();
		}
		return $inst;
	}

	/**
	 * Private ctor so nobody else can instance it
	 *
	 */
	private function __construct() {
		$this->ptSingularName = esc_html__( 'Projects Item', 'mascot-core-finclix' );
		$this->ptPluralName = esc_html__( 'Projects', 'mascot-core-finclix' );
		$this->ptKey = 'projects';
		$this->ptKeyRewriteBase = $this->ptKey;
		$this->ptTaxKey = 'projects_category';
		$this->ptTaxKeyRewriteBase = str_replace( '_', '-', $this->ptTaxKey );
		$this->ptMenuIcon = 'dashicons-portfolio';
		add_filter( 'manage_edit-'.$this->ptKey.'_columns', array($this, 'customColumnsSettings') ) ;
		add_filter( 'manage_'.$this->ptKey.'_posts_custom_column', array($this, 'customColumnsContent') ) ;
		add_filter( 'rwmb_meta_boxes', array($this, 'regMetaBoxes') ) ;
	}

	/**
	 * @return string
	 */
	public function getPTKey() {
		return $this->ptKey;
	}

	/**
	 * @return string
	 */
	public function getPTTaxKey() {
		return $this->ptTaxKey;
	}

	/**
	 * registers custom post type & Tax
	 */
	public function register() {
		if ( class_exists( 'ReduxFramework' ) ) {
			if( ! mascot_core_finclix_get_redux_option( 'cpt-settings-projects-enable', true ) ) {
				return;
			}
		}

		$this->ptPluralName = mascot_core_finclix_get_redux_option( 'cpt-settings-projects-label', esc_html__( 'Projects', 'mascot-core-finclix' ) );
		$this->ptMenuIcon = mascot_core_finclix_get_redux_option( 'cpt-settings-projects-admin-dashicon', $this->ptMenuIcon );
		$this->ptKeyRewriteBase = mascot_core_finclix_get_redux_option( 'cpt-settings-projects-slug', $this->ptKeyRewriteBase );
		$this->ptTaxKeyRewriteBase = mascot_core_finclix_get_redux_option( 'cpt-settings-projects-cat-slug', $this->ptKeyRewriteBase );

		$this->registerCustomPostType();
		$this->registerCustomTax();
	}

	/**
	 * Regsiters custom post type
	 */
	private function registerCustomPostType() {

		$labels = array(
			'name'					=> $this->ptPluralName,
			'singular_name'			=> $this->ptPluralName . ' ' . esc_html__( 'Item', 'mascot-core-finclix' ),
			'menu_name'				=> $this->ptPluralName,
			'name_admin_bar'		=> $this->ptPluralName,
			'archives'				=> esc_html__( 'Item Archives', 'mascot-core-finclix' ),
			'attributes'			=> esc_html__( 'Item Attributes', 'mascot-core-finclix' ),
			'parent_item_colon'		=> esc_html__( 'Parent Item:', 'mascot-core-finclix' ),
			'all_items'				=> esc_html__( 'All Items', 'mascot-core-finclix' ),
			'add_new_item'			=> esc_html__( 'Add New Item', 'mascot-core-finclix' ),
			'add_new'				=> esc_html__( 'Add New', 'mascot-core-finclix' ),
			'new_item'				=> esc_html__( 'New Item', 'mascot-core-finclix' ),
			'edit_item'				=> esc_html__( 'Edit Item', 'mascot-core-finclix' ),
			'update_item'			=> esc_html__( 'Update Item', 'mascot-core-finclix' ),
			'view_item'				=> esc_html__( 'View Item', 'mascot-core-finclix' ),
			'view_items'			=> esc_html__( 'View Items', 'mascot-core-finclix' ),
			'search_items'			=> esc_html__( 'Search Item', 'mascot-core-finclix' ),
			'not_found'				=> esc_html__( 'Not found', 'mascot-core-finclix' ),
			'not_found_in_trash'	=> esc_html__( 'Not found in Trash', 'mascot-core-finclix' ),
			'featured_image'		=> esc_html__( 'Featured Image', 'mascot-core-finclix' ),
			'set_featured_image'	=> esc_html__( 'Set featured image', 'mascot-core-finclix' ),
			'remove_featured_image'	=> esc_html__( 'Remove featured image', 'mascot-core-finclix' ),
			'use_featured_image'	=> esc_html__( 'Use as featured image', 'mascot-core-finclix' ),
			'insert_into_item'		=> esc_html__( 'Insert into item', 'mascot-core-finclix' ),
			'uploaded_to_this_item'	=> esc_html__( 'Uploaded to this item', 'mascot-core-finclix' ),
			'items_list'			=> esc_html__( 'Items list', 'mascot-core-finclix' ),
			'items_list_navigation'	=> esc_html__( 'Items list navigation', 'mascot-core-finclix' ),
			'filter_items_list'		=> esc_html__( 'Filter items list', 'mascot-core-finclix' ),
		);

		$args = array(
			'label'						=> $this->ptSingularName,
			'description'				=> esc_html__( 'Post Type Description', 'mascot-core-finclix' ),
			'labels'					=> $labels,
			'supports'					=> array( 'title', 'thumbnail', 'editor', 'excerpt', 'page-attributes' ),
			'taxonomies'				=> array( $this->ptTaxKey ),
			'hierarchical'				=> false,
			'public'					=> true,
			'show_ui'					=> true,
			'show_in_menu'				=> true,
			'menu_position'				=> 31,
			'menu_icon'					=> $this->ptMenuIcon,
			'show_in_admin_bar'			=> true,
			'show_in_nav_menus'			=> true,
			'can_export'				=> true,
			'has_archive'				=> false,
			'exclude_from_search'		=> false,
			'publicly_queryable'		=> true,
			'capability_type'			=> 'page',
			'rewrite'					=> array( 'slug' => $this->ptKeyRewriteBase, 'with_front' => false ),
		);
		register_post_type( $this->ptKey, $args );

	}

	/**
	 * Regsiters custom Taxonomy
	 */
	private function registerCustomTax() {

		$labels = array(
			'name'						=> _x( 'Projects Categories', 'Taxonomy General Name', 'mascot-core-finclix' ),
			'singular_name'				=> _x( 'Project Category', 'Taxonomy Singular Name', 'mascot-core-finclix' ),
			'menu_name'					=> $this->ptSingularName . esc_html__( ' Categories', 'mascot-core-finclix' ),
			'all_items'					=> esc_html__( 'All ', 'mascot-core-finclix' ) . $this->ptSingularName . esc_html__( ' Categories', 'mascot-core-finclix' ),
			'parent_item'				=> esc_html__( 'Parent Item', 'mascot-core-finclix' ),
			'parent_item_colon'			=> esc_html__( 'Parent Item:', 'mascot-core-finclix' ),
			'new_item_name'				=> esc_html__( 'New ', 'mascot-core-finclix' ) . $this->ptSingularName . esc_html__( ' Category', 'mascot-core-finclix' ),
			'add_new_item'				=> esc_html__( 'Add ', 'mascot-core-finclix' ) . $this->ptSingularName . esc_html__( ' Category', 'mascot-core-finclix' ),
			'edit_item'					=> esc_html__( 'Edit ', 'mascot-core-finclix' ) . $this->ptSingularName . esc_html__( ' Category', 'mascot-core-finclix' ),
			'update_item'				=> esc_html__( 'Update ', 'mascot-core-finclix' ) . $this->ptSingularName . esc_html__( ' Category', 'mascot-core-finclix' ),
			'view_item'					=> esc_html__( 'View ', 'mascot-core-finclix' ) . $this->ptSingularName . esc_html__( ' Category', 'mascot-core-finclix' ),
			'separate_items_with_commas'=> esc_html__( 'Separate items with commas', 'mascot-core-finclix' ),
			'add_or_remove_items'		=> esc_html__( 'Add or remove items', 'mascot-core-finclix' ),
			'choose_from_most_used'		=> esc_html__( 'Choose from the most used', 'mascot-core-finclix' ),
			'popular_items'				=> esc_html__( 'Popular Items', 'mascot-core-finclix' ),
			'search_items'				=> esc_html__( 'Search Items', 'mascot-core-finclix' ),
			'not_found'					=> esc_html__( 'Not Found', 'mascot-core-finclix' ),
			'no_terms'					=> esc_html__( 'No items', 'mascot-core-finclix' ),
			'items_list'				=> esc_html__( 'Items list', 'mascot-core-finclix' ),
			'items_list_navigation'		=> esc_html__( 'Items list navigation', 'mascot-core-finclix' ),
		);
		$args = array(
			'labels'					=> $labels,
			'hierarchical'				=> true,
			'public'					=> true,
			'show_ui'					=> true,
			'show_admin_column'			=> true,
			'show_in_nav_menus'			=> true,
			'show_tagcloud'				=> true,
			'rewrite'					=> array( 'slug' => $this->ptTaxKeyRewriteBase, 'with_front' => false ),
		);
		register_taxonomy( $this->ptTaxKey, array( $this->ptKey ), $args );
	}

	/**
	 * Custom Columns Settings
	 */
	public function customColumnsSettings( $columns ) {

		$columns = array(
			'cb'			=> '<input type="checkbox" />',
			'title'			=> esc_html__( 'Title', 'mascot-core-finclix' ),
			'thumbnail'		=> esc_html__( 'Thumbnail', 'mascot-core-finclix' ),
			'category'		=> esc_html__( 'Category', 'mascot-core-finclix' ),
			'date'			=> esc_html__( 'Date', 'mascot-core-finclix' ),
		);
		return $columns;
	}

	/**
	 * Custom Columns Content
	 */
	public function customColumnsContent( $columns ) {
		global $post;
		switch( $columns ) {
			case 'category' :
				$post_terms = array();
				$taxonomy 	= $this->ptTaxKey;
				$post_type 	= get_post_type( $post->ID );
				$terms 		= get_the_terms( $post->ID, $taxonomy );

				if ( ! empty( $terms ) ) {
					foreach ( $terms as $term ) {
						$post_terms[] = "<a href='edit.php?post_type={$post_type}&{$taxonomy}={$term->slug}'> " . esc_html( sanitize_term_field( 'name', $term->name, $term->term_id, $taxonomy, 'edit' ) ) . "</a>";
					}
					echo join( ', ', $post_terms );
				}
				else echo '<i>No categories.</i>';
			break;

			case 'thumbnail' :
				echo get_the_post_thumbnail( $post->ID, array( 64, 64 ) );
			break;

			default :
			break;
		}
	}

	/**
	 * Registers Meta Boxes
	 */
	public function regMetaBoxes( $meta_boxes ) {
		$meta_boxes[] = array(
			'id'		 => 'projects_meta_box',
			'title'	  => esc_html__( 'Projects Meta Box', 'mascot-core-finclix' ),
			'post_types' => $this->ptKey,
			'priority'   => 'high',
			'fields'	 => array(
				array(
					'id'     => 'finclix_' . 'projects_mb_settings',
					// Group field
					'type'   => 'group',
					// Clone whole group?
					'clone'  => false,
					// Drag and drop clones to reorder them?
					'sort_clone' => false,
					// Sub-fields
					'fields' => array(
						array(
							'id'	=> 'project_subtitle',
							'name'		=> esc_html__( 'Project Sub Title', 'mascot-core-finclix' ),
							'type'	=> 'text',
						),
						array(
							'id'	=> 'project_icon',
							'name'		=> esc_html__( 'Icon', 'mascot-core-finclix' ),
							'type'	=> 'icon',
							'icon_file'  => MASCOT_CORE_FINCLIX_ABS_PATH . 'assets/flaticon-set-business/icon-list.json',
							'icon_css' => MASCOT_CORE_FINCLIX_ASSETS_URI . '/flaticon-set-business/style.css',
						),
					),
				),
			),
		);
		return $meta_boxes;
	}

}