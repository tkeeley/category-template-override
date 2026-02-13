<?php
/**
 * Plugin Name: Custom Template Overrides
 * Description: Forces WordPress to use a custom category.php template from this plugin directory, protecting it from theme updates and includes category ordering.
 * Version: 2.0
 * Author: Cup O Code | Tim Keeley
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Filter the template path to use our custom file for Category Archives.
 */
add_action( 'wp_head', 'aspire_custom_category_styles' );

function aspire_custom_category_styles() {
    ?>
    <style>
        /* Sidebar Styles - Global for Shortcode & Category Page */
        .aspire-sidebar-widget {
            padding: 0 15px;
            font-family: 'Poppins', sans-serif !important;
        }

        .aspire-sidebar-widget h2.widget-title {
            color: #303e48 !important;
            font-size: 1.4em !important;
            font-weight: 500 !important;
            line-height: 1.2 !important;
            margin: 0 0 15px 0 !important;
            padding: 0 !important;
        }

        /* The Divider Line */
        .aspire-sidebar-divider {
            width: 100%; 
            height: 2px;
            background-color: #68ABE4;
            margin-bottom: 30px;
            display: block;
        }
        
        .aspire-sidebar-widget ul {
            list-style: none !important; 
            padding: 0 !important; 
            margin: 0 !important;
        }

        .aspire-sidebar-widget ul li a {
            color: #303E48 !important;
            font-size: 20px !important; /* Updated to 20px */
            font-weight: 300 !important;
            font-style: normal !important;
            text-decoration: none;
            line-height: 1.6;
            transition: color 0.3s ease;
            display: block;
        }

        .aspire-sidebar-widget ul li a:hover {
            color: #0171bb !important;
        }

        .aspire-sidebar-widget ul li {
            margin-bottom: 12px;
            padding-bottom: 0px;
            border-bottom: none;
            line-height: 1.6;
        }
        
        .aspire-sidebar-widget ul li:last-child {
            margin-bottom: 0;
        }

        /* Search Form Styling */
        .aspire-sidebar-search form {
            display: flex;
            align-items: center;
            width: 100%;
            position: relative;
            border-top: 1px solid rgb(222, 222, 222) !important; /* User specified */
            border-top-left-radius: 5px !important; /* User specified */
            overflow: hidden; /* Ensure radius clips children */
        }
        
        .aspire-sidebar-search input.search-field {
            flex-grow: 1;
            border: 1px solid #e1e1e1;
            padding: 10px 15px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-style: italic; /* Added italic */
            color: #999; /* Made more grey */
            height: 45px;
            border-radius: 0; 
            border-top-left-radius: 5px !important; /* Added explicit radius for user */
            box-sizing: border-box;
        }
        
        .aspire-sidebar-search button.search-submit {
            background-color: rgb(104, 171, 228); /* Updated color */
            border: none;
            color: #fff;
            padding: 0;
            height: 45px;
            width: 45px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0;
            min-width: 45px;
        }
        
        .aspire-sidebar-search button.search-submit svg {
            fill: #fff;
            width: 18px;
            height: 18px;
        }

        /* Mobile Responsive Styles */
        .aspire-mobile-category-dropdown {
            display: none; /* Hidden by default on Desktop/Tablet */
            margin-bottom: 30px;
        }

        .aspire-mobile-category-dropdown select {
            width: 100%;
            padding: 12px 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: #303E48;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
            cursor: pointer;
        }

        @media (max-width: 1023px) {
            /* Hide Sidebar on Mobile & Tablet */
            .aspire-sidebar-column {
                display: none !important;
            }
            
            /* Show Dropdown on Mobile & Tablet */
            .aspire-mobile-category-dropdown {
                display: block !important;
            }
        }

        @media (min-width: 1024px) {
            .aspire-sidebar-column {
                border-left: 1px solid rgb(241, 241, 241) !important;
                padding-left: 30px !important;
            }
        }
    </style>
    <?php
}

/**
 * Filter the template path to use our custom file for Category Archives.
 */
add_filter( 'template_include', 'aspire_force_custom_category_template', 99 );

function aspire_force_custom_category_template( $template ) {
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

/**
 * Register Admin Settings for Category Order
 */
add_action( 'admin_menu', 'aspire_category_order_menu' );
add_action( 'admin_init', 'aspire_category_order_settings' );
add_action( 'admin_enqueue_scripts', 'aspire_category_order_scripts' );

function aspire_category_order_menu() {
    add_options_page(
        'Aspire Category Order',
        'Category Order',
        'manage_options',
        'aspire-category-order',
        'aspire_category_order_page'
    );
}

function aspire_category_order_settings() {
    register_setting( 'aspire-category-order-group', 'aspire_category_sort_order' );
}

function aspire_category_order_scripts( $hook ) {
    if ( 'settings_page_aspire-category-order' !== $hook ) {
        return;
    }
    wp_enqueue_script( 'jquery-ui-sortable' );
}

function aspire_category_order_page() {
    // Save Order Logic
    if ( isset( $_POST['aspire_save_order'] ) && check_admin_referer( 'aspire_category_order_nonce' ) ) {
        if ( isset( $_POST['aspire_category_sort_order'] ) ) {
            // Sanitize the input - remove any non-numeric and non-comma characters to be safe
            $order = preg_replace( '/[^0-9,]/', '', $_POST['aspire_category_sort_order'] );
            update_option( 'aspire_category_sort_order', $order );
            echo '<div class="updated"><p>Category order saved.</p></div>';
        }
    }

    // Get current order
    $current_order_string = get_option( 'aspire_category_sort_order', '' );
    $current_order = array();
    if ( ! empty( $current_order_string ) ) {
        $current_order = explode( ',', $current_order_string );
    }

    // Get all categories
    $categories = get_categories( array( 'hide_empty' => false ) );
    
    // Sort categories for display based on saved order + remaining
    $sorted_cats = array();
    $unsorted_cats = array();

    foreach ( $categories as $cat ) {
        if ( in_array( $cat->term_id, $current_order ) ) {
            $sorted_cats[] = $cat; 
        } else {
            $unsorted_cats[] = $cat;
        }
    }

    // Sort the $sorted_cats array according to the keys in $current_order
    usort( $sorted_cats, function($a, $b) use ($current_order) {
        $pos_a = array_search($a->term_id, $current_order);
        $pos_b = array_search($b->term_id, $current_order);
        return $pos_a - $pos_b;
    });

    // Merge: Saved Order first, then alphabetically for the rest
    $display_cats = array_merge( $sorted_cats, $unsorted_cats );
    ?>
    <div class="wrap">
        <h1>Category Order Settings</h1>
        
        <div class="card" style="max-width: 800px; padding: 20px; margin-bottom: 20px;">
            <h3>Shortcode Usage</h3>
            <p>You can display this custom category list on any page or post using the following shortcode:</p>
            <code>[aspire_category_list]</code>
            <p><em>(Optional: You can add a class like <code>[aspire_category_list class="my-custom-list"]</code>)</em></p>
        </div>

        <p>Drag and drop the categories below to set the display order for the Category page sidebar.</p>

        <form method="post" action="">
            <?php wp_nonce_field( 'aspire_category_order_nonce' ); ?>
            <input type="hidden" id="aspire_category_sort_order" name="aspire_category_sort_order" value="<?php echo esc_attr( $current_order_string ); ?>" />
            
            <ul id="aspire-sortable-list" style="max-width: 500px; background: #fff; border: 1px solid #ccd0d4;">
                <?php foreach ( $display_cats as $cat ) : ?>
                    <li id="cat_<?php echo $cat->term_id; ?>" data-id="<?php echo $cat->term_id; ?>" style="padding: 10px; border-bottom: 1px solid #eee; cursor: move; background: #f9f9f9;">
                        <span class="dashicons dashicons-menu" style="color: #ccc; margin-right: 10px;"></span>
                        <strong><?php echo esc_html( $cat->name ); ?></strong> 
                        <span style="color: #999; font-size: 0.9em;">(ID: <?php echo $cat->term_id; ?>)</span>
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <p class="submit">
                <input type="submit" name="aspire_save_order" id="submit" class="button button-primary" value="Save Order">
            </p>
        </form>

        <script>
            jQuery(document).ready(function($) {
                $("#aspire-sortable-list").sortable({
                    update: function(event, ui) {
                        var order = [];
                        $("#aspire-sortable-list li").each(function() {
                            order.push($(this).data('id'));
                        });
                        $("#aspire_category_sort_order").val(order.join(','));
                    }
                });
                $("#aspire-sortable-list").disableSelection();
            });
        </script>
    </div>
    <?php
}

/**
 * Helper function to retrieve ALL category IDs in the custom sorted order.
 * Returns an array of IDs safe to pass to 'include' arg of wp_list_categories.
 */
function aspire_get_sorted_category_ids() {
    // 1. Get all categories (ensure we don't miss any)
    $all_cats = get_categories( array( 'hide_empty' => false ) );
    
    // 2. Get saved custom order
    $custom_order_string = get_option( 'aspire_category_sort_order' );
    $saved_order = array();
    if ( ! empty( $custom_order_string ) ) {
        $saved_order = array_filter( array_map( 'intval', explode( ',', $custom_order_string ) ) );
    }

    if ( empty( $saved_order ) ) {
        // If no custom order, just return null or empty to let WP default sort
        return array();
    }

    // 3. Separate categories into "Featured" (in saved list) and "Others"
    $featured_cats = array();
    $other_cats = array();

    foreach ( $all_cats as $cat ) {
        if ( in_array( $cat->term_id, $saved_order ) ) {
            $featured_cats[] = $cat;
        } else {
            $other_cats[] = $cat;
        }
    }

    // 4. Sort "Featured" according to the saved_order key positions
    usort( $featured_cats, function( $a, $b ) use ( $saved_order ) {
        $pos_a = array_search( $a->term_id, $saved_order );
        $pos_b = array_search( $b->term_id, $saved_order );
        return $pos_a - $pos_b;
    });

    // 5. Sort "Others" alphabetically by name
    usort( $other_cats, function( $a, $b ) {
        return strcasecmp( $a->name, $b->name );
    });

    // 6. Merge and extract IDs
    $final_sorted_cats = array_merge( $featured_cats, $other_cats );
    $sorted_ids = wp_list_pluck( $final_sorted_cats, 'term_id' );

    return $sorted_ids;
}

/**
 * Shortcode: [aspire_category_list]
 * Displays the category list with the custom order.
 * Usage: [aspire_category_list] or [aspire_category_list class="my-class"]
 */
add_shortcode( 'aspire_category_list', 'aspire_category_list_shortcode' );

function aspire_category_list_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'class' => 'aspire-category-list',
    ), $atts );

    $sorted_ids = aspire_get_sorted_category_ids();
    
    $args = array(
        'title_li'   => '',
        'style'      => 'list',
        'echo'       => false,
    );

    // If we have a custom order, force WP to use it via 'include' + 'orderby=include'
    if ( ! empty( $sorted_ids ) ) {
        $args['include'] = $sorted_ids;
        $args['orderby'] = 'include';
    }

    $output = '<div class="aspire-sidebar-widget ' . esc_attr( $atts['class'] ) . '">';
    
    // Title
    $output .= '<h2 class="widget-title">Categories</h2>';
    
    // Divider
    $output .= '<div class="aspire-sidebar-divider"></div>';

    // List
    $output .= '<ul>';
    $output .= wp_list_categories( $args );
    $output .= '</ul>';
    
    $output .= '</div>';

    return $output;
}