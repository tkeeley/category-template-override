<?php
/**
 * Plugin Name: Aspire Custom Category Template Overrides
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
add_action( 'wp_head', 'aspire_custom_category_styles' );
add_action( 'pre_get_posts', 'aspire_category_show_all_posts' );

/**
 * Show all posts on category archive pages.
 */
function aspire_category_show_all_posts( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_category() ) {
        $query->set( 'posts_per_page', -1 );
    }
}

function aspire_custom_category_styles() {
    ?>
    <style>
        /* Sidebar Styles - Global for Shortcode & Category Page */
        .aspire-sidebar-widget {
            padding: 0 15px;
            font-family: 'Poppins', sans-serif !important;
            width: 100%;
            box-sizing: border-box;
            text-align: left;
        }

        @media (max-width: 1023px) {
            .aspire-sidebar-widget {
                min-width: 100%; /* Full width on mobile */
            }
        }

        .aspire-sidebar-widget h2.widget-title {
            color: #303e48 !important;
            /*font-size: 1.4em !important; */
            font-weight: 500 !important;
            line-height: 1.2 !important;
            margin: 0 0 15px 0 !important;
            padding: 0 !important;
            /* Prevents wrapping */
    white-space: nowrap !important;
    
    /* Dynamically scales: Min size, Preferred size (vw), Max size */
    font-size: clamp(12px, 2.5vw, 1.4em) !important;
            
        }

        /* The Divider Line */
        .aspire-sidebar-divider {
            width: 100%; 
            height: 2px;
            background-color: #68ABE4;
            margin-bottom: 30px;
            display: block;
        }
        
        .aspire-sidebar-widget ul,
        .aspire-category-list ul {
            list-style: none !important; 
            padding: 0 !important; 
            margin: 0 !important;
        }

        .aspire-sidebar-widget ul li a,
        .aspire-category-list ul li a {
            color: #303E48 !important;
            font-size: 20px !important;
            font-weight: 300 !important;
            font-style: normal !important;
            text-decoration: none !important;
            line-height: 1.6 !important;
            transition: color 0.3s ease;
            display: block !important;
        }

        .aspire-sidebar-widget ul li a:hover,
        .aspire-category-list ul li a:hover {
            color: #0171bb !important;
        }

        .aspire-sidebar-widget ul li,
        .aspire-category-list ul li {
            margin-bottom: 12px !important;
            padding-bottom: 0px !important;
            border-bottom: none !important;
            line-height: 1.6 !important;
        }
        
        .aspire-sidebar-widget ul li:last-child,
        .aspire-category-list ul li:last-child {
            margin-bottom: 0 !important;
        }

        /* Search Form Styling */
        .aspire-sidebar-search form {
            display: flex;
            flex-wrap: nowrap; /* Keep input and button on one line */
            align-items: center;
            width: 100%;
            max-width: 100%;
            position: relative;
            border-top: 1px solid rgb(222, 222, 222) !important; /* User specified */
            border-top-left-radius: 5px !important; /* User specified */
            overflow: hidden; /* Ensure radius clips children */
            box-sizing: border-box;
        }
        
        .aspire-sidebar-search input.search-field {
            flex: 1 1 0; /* Allow shrinking below content size */
            min-width: 0; 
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
            width: 20px;
            height: 20px; /* Fixed height to match width */
            display: block;
            margin: auto;
            overflow: visible; 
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
        $current_order = array_filter( array_map( 'intval', explode( ',', $current_order_string ) ) );
    }

    // Get all categories for the "Add" dropdown
    $all_categories = get_categories( array( 'hide_empty' => false ) );
    
    // Build the list of categories currently in the display list
    $display_cats = array();
    foreach ( $current_order as $cat_id ) {
        $cat = get_category( $cat_id );
        if ( $cat && ! is_wp_error( $cat ) ) {
            $display_cats[] = $cat;
        }
    }
    ?>
    <div class="wrap">
        <h1>Category Order Settings</h1>
        
        <div class="card" style="max-width: 800px; padding: 20px; margin-bottom: 20px;">
            <h3>Shortcode Usage</h3>
            <p>You can display this custom category list on any page or post using the following shortcode:</p>
            <code>[aspire_category_list]</code>
            <p><em>(Optional: You can add a class like <code>[aspire_category_list class="my-custom-list"]</code>)</em></p>
        </div>

        <p>Manage which categories appear in your sidebar and their display order. Drag and drop to reorder. <br>
        *Make sure to click Save Changes to apply changes to your menu</p>

        <div style="margin-bottom: 20px; background: #fff; border: 1px solid #ccd0d4; padding: 15px; max-width: 500px;">
            <label for="add_category_select"><strong>Add Category:</strong></label><br>
            <select id="add_category_select" style="width: 200px; margin-top: 5px;">
                <option value="">Select Category...</option>
                <?php 
                foreach ( $all_categories as $cat ) {
                    if ( ! in_array( $cat->term_id, $current_order ) ) {
                        echo '<option value="' . esc_attr( $cat->term_id ) . '" data-name="' . esc_attr( $cat->name ) . '">';
                        echo esc_html( $cat->name );
                        echo '</option>';
                    }
                }
                ?>
            </select>
            <button type="button" id="aspire_add_cat_btn" class="button">Add to List</button>
        </div>

        <form method="post" action="">
            <?php wp_nonce_field( 'aspire_category_order_nonce' ); ?>
            <input type="hidden" id="aspire_category_sort_order" name="aspire_category_sort_order" value="<?php echo esc_attr( $current_order_string ); ?>" />
            
            <ul id="aspire-sortable-list" style="max-width: 500px; background: #fff; border: 1px solid #ccd0d4; margin-top: 0;">
                <?php if ( empty( $display_cats ) ) : ?>
                    <li class="empty-msg" style="padding: 15px; color: #999;">No categories added yet.</li>
                <?php endif; ?>
                <?php foreach ( $display_cats as $cat ) : ?>
                    <li id="cat_<?php echo $cat->term_id; ?>" data-id="<?php echo $cat->term_id; ?>" style="padding: 10px; border-bottom: 1px solid #eee; cursor: move; background: #f9f9f9; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <span class="dashicons dashicons-menu" style="color: #ccc; margin-right: 10px;"></span>
                            <strong><?php echo esc_html( $cat->name ); ?></strong> 
                            <span style="color: #999; font-size: 0.9em;">(ID: <?php echo $cat->term_id; ?>)</span>
                        </div>
                        <button type="button" class="remove-cat-btn" style="background: none; border: none; color: #a00; cursor: pointer; padding: 5px;" title="Remove">
                            <span class="dashicons dashicons-trash"></span>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <p class="submit">
                <input type="submit" name="aspire_save_order" id="submit" class="button button-primary" value="Save Changes">
            </p>
        </form>

        <script>
            jQuery(document).ready(function($) {
                var $list = $("#aspire-sortable-list");
                var $input = $("#aspire_category_sort_order");
                var $select = $("#add_category_select");

                function updateOrder() {
                    var order = [];
                    $list.find("li").each(function() {
                        var id = $(this).data('id');
                        if (id) order.push(id);
                    });
                    $input.val(order.join(','));
                }

                $list.sortable({
                    update: updateOrder
                });
                $list.disableSelection();

                // Add Category
                $("#aspire_add_cat_btn").on("click", function() {
                    var val = $select.val();
                    var name = $select.find("option:selected").data('name');
                    
                    if (!val) return;

                    $(".empty-msg").remove();

                    var item = '<li id="cat_' + val + '" data-id="' + val + '" style="padding: 10px; border-bottom: 1px solid #eee; cursor: move; background: #f9f9f9; display: flex; align-items: center; justify-content: space-between;">' +
                        '<div><span class="dashicons dashicons-menu" style="color: #ccc; margin-right: 10px;"></span>' +
                        '<strong>' + name + '</strong> <span style="color: #999; font-size: 0.9em;">(ID: ' + val + ')</span></div>' +
                        '<button type="button" class="remove-cat-btn" style="background: none; border: none; color: #a00; cursor: pointer; padding: 5px;" title="Remove"><span class="dashicons dashicons-trash"></span></button>' +
                        '</li>';
                    
                    $list.append(item);
                    $select.find("option:selected").remove();
                    $select.val("");
                    updateOrder();
                });

                // Remove Category
                $list.on("click", ".remove-cat-btn", function() {
                    var $li = $(this).closest("li");
                    var id = $li.data('id');
                    var name = $li.find("strong").text();

                    $select.append('<option value="' + id + '" data-name="' + name + '">' + name + '</option>');
                    $li.remove();
                    updateOrder();

                    if ($list.find("li").length === 0) {
                        $list.append('<li class="empty-msg" style="padding: 15px; color: #999;">No categories added yet.</li>');
                    }
                });
            });
        </script>
    </div>
    <?php
}

/**
 * Helper function to retrieve ONLY selected category IDs in the custom sorted order.
 * Returns an array of IDs safe to pass to 'include' arg of wp_list_categories.
 */
function aspire_get_sorted_category_ids() {
    // 1. Get saved custom order
    $custom_order_string = get_option( 'aspire_category_sort_order' );
    $saved_order = array();
    if ( ! empty( $custom_order_string ) ) {
        $saved_order = array_filter( array_map( 'intval', explode( ',', $custom_order_string ) ) );
    }

    if ( empty( $saved_order ) ) {
        // If no custom order, return empty array (or maybe return all categories if that's preferred, 
        // but user asked for "complete control over manually adding/deleting")
        return array();
    }

    return $saved_order;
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
    
    // Mobile Dropdown (Visible only on mobile/tablet via CSS)
    $output .= '<div class="aspire-mobile-category-dropdown">';
    $output .= '<form action="' . esc_url( home_url( '/' ) ) . '" method="get">';
    $output .= '<select name="cat" id="mobile-cat-shortcode" class="postform" onchange="location = this.options[this.selectedIndex].value;">';
    $output .= '<option value="">Select a Category</option>';
    
    $dropdown_args = array('hide_empty' => false);
    if (!empty($sorted_ids)) {
        $dropdown_args['include'] = $sorted_ids;
        $dropdown_args['orderby'] = 'include';
    }
    $categories = get_categories( $dropdown_args );
    foreach( $categories as $category ) {
        $selected = ( is_category( $category->term_id ) ) ? 'selected' : '';
        $output .= '<option value="' . get_category_link( $category->term_id ) . '" ' . $selected . '>' . $category->name . ' (' . $category->count . ')</option>';
    }
    $output .= '</select>';
    $output .= '</form>';
    $output .= '</div>';

    // Desktop/Default Title
    $output .= '<h2 class="widget-title">Categories</h2>';
    
    // Divider
    $output .= '<div class="aspire-sidebar-divider"></div>';

    // List
    $output .= '<ul style="list-style: none !important; padding: 0 !important; margin: 0 !important;">';
    $output .= wp_list_categories( $args );
    $output .= '</ul>';

    // Spacer
    $output .= '<div style="height: 40px;"></div>';

    // Search Form
    $output .= '<div class="aspire-sidebar-search">';
    $output .= '<form role="search" method="get" class="search-form colibri_search_form" action="' . esc_url( home_url( '/' ) ) . '">';
    $output .= '<input type="search" class="search-field" placeholder="Search..." value="' . get_search_query() . '" name="s" />';
    $output .= '<button type="submit" class="search-submit">';
    $output .= '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="search" viewBox="0 0 1672.2646 1896.0833">';
    $output .= '<path d="M1152 832q0-185-131.5-316.5T704 384 387.5 515.5 256 832t131.5 316.5T704 1280t316.5-131.5T1152 832zm512 832q0 52-38 90t-90 38q-54 0-90-38l-343-342q-179 124-399 124-143 0-273.5-55.5t-225-150-150-225T0 832t55.5-273.5 150-225 225-150T704 128t273.5 55.5 225 150 150 225T1408 832q0 220-124 399l343 343q37 37 37 90z"></path>';
    $output .= '</svg>';
    $output .= '</button>';
    $output .= '</form>';
    $output .= '</div>';
    
    $output .= '</div>';

    return $output;
}