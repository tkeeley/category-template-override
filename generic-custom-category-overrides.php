<?php
/**
 * Plugin Name: Custom Template Overrides
 * Description: Forces WordPress to use a custom category.php template from this plugin directory, protecting it from theme updates.
 * Version: 1.0
 * Author: Cup O Code
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Filter the template path to use our custom file for Category Archives.
 */
add_filter( 'template_include', 'generic_force_custom_category_template', 99 );

function generic_force_custom_category_template( $template ) {
    // Check if we are viewing a category archive
    if ( is_category() ) {
        // Define path to the local category.php in this plugin's folder
        $custom_template = plugin_dir_path( __FILE__ ) . 'category.php';

        // Check if the file actually exists before forcing it
        if ( file_exists( $custom_template ) ) {
            return $custom_template;
        }
    }

    // Otherwise return the normal template
    return $template;
}
