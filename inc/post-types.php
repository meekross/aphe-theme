<?php
/**
 * Custom Post Types for Aphè Theme
 *
 * @package aphe
 */

function aphe_register_post_types() {
    // Size Guide CPT
    $labels = array(
        'name'                  => _x( 'Size Guides', 'Post Type General Name', 'aphe' ),
        'singular_name'         => _x( 'Size Guide', 'Post Type Singular Name', 'aphe' ),
        'menu_name'             => __( 'Size Guides', 'aphe' ),
        'name_admin_bar'        => __( 'Size Guide', 'aphe' ),
        'archives'              => __( 'Size Guide Archives', 'aphe' ),
        'attributes'            => __( 'Size Guide Attributes', 'aphe' ),
        'parent_item_colon'     => __( 'Parent Size Guide:', 'aphe' ),
        'all_items'             => __( 'All Size Guides', 'aphe' ),
        'add_new_item'          => __( 'Add New Size Guide', 'aphe' ),
        'add_new'               => __( 'Add New', 'aphe' ),
        'new_item'              => __( 'New Size Guide', 'aphe' ),
        'edit_item'             => __( 'Edit Size Guide', 'aphe' ),
        'update_item'           => __( 'Update Size Guide', 'aphe' ),
        'view_item'             => __( 'View Size Guide', 'aphe' ),
        'view_items'            => __( 'View Size Guides', 'aphe' ),
        'search_items'          => __( 'Search Size Guide', 'aphe' ),
        'not_found'             => __( 'Not found', 'aphe' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'aphe' ),
        'featured_image'        => __( 'Featured Image', 'aphe' ),
        'set_featured_image'    => __( 'Set featured image', 'aphe' ),
        'remove_featured_image' => __( 'Remove featured image', 'aphe' ),
        'use_featured_image'    => __( 'Use as featured image', 'aphe' ),
        'insert_into_item'      => __( 'Insert into size guide', 'aphe' ),
        'uploaded_to_this_item' => __( 'Uploaded to this size guide', 'aphe' ),
        'items_list'            => __( 'Size Guides list', 'aphe' ),
        'items_list_navigation' => __( 'Size Guides list navigation', 'aphe' ),
        'filter_items_list'     => __( 'Filter size guides list', 'aphe' ),
    );
    $args = array(
        'label'                 => __( 'Size Guide', 'aphe' ),
        'description'           => __( 'Size Guides for Product Categories', 'aphe' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'revisions' ),
        'hierarchical'          => false,
        'public'                => false, // Not directly accessible via URL
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-ruler',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => false,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
        'show_in_rest'          => true, // Enable Gutenberg
    );
    register_post_type( 'aphe_size_guide', $args );
}
add_action( 'init', 'aphe_register_post_types', 0 );
