<?php
/**
 * Custom Category Template for Aspire Wealth Group
 * Forces the WordPress loop to respect the category archive
 */
get_header(); ?>

<style>
    /* Global Layout - Fluid with specific padding */
    .aspire-custom-category-section {
        padding-top: 60px;
        padding-bottom: 90px;
    }
    
    /* Desktop Padding */
    @media (min-width: 1024px) {
        .aspire-custom-category-section {
            padding-left: 300px;
            /* padding-right: 150px; */
        }
    }
    
    /* Mobile/Tablet Padding */
    @media (max-width: 1023px) {
        .aspire-custom-category-section {
            padding-left: 20px;
            padding-right: 20px;
        }
    }

    /* Page Title styling to match 'Blog' */
    .archive-title {
        font-family: 'Poppins', sans-serif; /* Explicitly set font */
        color: #303e48;
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 40px;
    }



    /* Main Column - Default (Mobile/Tablet) */
    .aspire-main-column {
        width: 100%;
        flex: 1 1 auto;
    }

    /* Main Column - Desktop (Sidebar Visible) */
    @media (min-width: 1024px) {
        .aspire-main-column {
            flex: 1 1 0; 
            min-width: 0;
        }
    }

    /* FORCE FULL WIDTH for the grid container to prevent squishing */
    .aspire-custom-category-section .h-section-grid-container {
        max-width: 100% !important;
        width: 100% !important; 
    }
</style>

<div class="h-section h-section-global-spacing aspire-custom-category-section">
    <div class="h-section-grid-container h-section-fluid-container">
        
        <header class="archive-header custom-category-template">
            <h1 class="archive-title">
                <?php echo single_cat_title('', false); ?>
            </h1>
        </header>

        <!-- Mobile Category Dropdown (Visible only on mobile) -->
        <div class="aspire-mobile-category-dropdown">
            <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
                <?php
                $args = array(
                    'show_option_none' => 'Select a Category',
                    'show_count'       => 1,
                    'orderby'          => 'name',
                    'echo'             => 0,
                    'selected'         => get_query_var('cat'),
                    'value_field'      => 'term_id',
                );

                // Use our custom sorted helper if available
                if ( function_exists( 'aspire_get_sorted_category_ids' ) ) {
                    $sorted_ids = aspire_get_sorted_category_ids();
                    if ( ! empty( $sorted_ids ) ) {
                        $args['include'] = $sorted_ids;
                        $args['orderby'] = 'include';
                    }
                }
                
                $select = wp_dropdown_categories( $args );
                
                // Inject id and onchange handler
                $select = preg_replace(
                    "#<select([^>]*)>#",
                    "<select$1 onchange='return this.form.submit()'>",
                    $select
                );
                
                // Should output simple select, but we need to handle the jump.
                // Actually, standard wp_dropdown_categories with 'echo'=>0 and simple JS is better.
                ?>
                <select name="cat" id="mobile-cat" class="postform" onchange="location = this.options[this.selectedIndex].value;">
                    <option value="">Select a Category</option>
                    <?php 
                    $categories = get_categories( $args );
                    foreach( $categories as $category ) {
                        $selected = ( is_category( $category->term_id ) ) ? 'selected' : '';
                        echo '<option value="' . get_category_link( $category->term_id ) . '" ' . $selected . '>' . $category->name . ' (' . $category->count . ')</option>';
                    }
                    ?>
                </select>
            </form>
        </div>

    <div class="aspire-category-container" style="display: flex; flex-wrap: wrap; gap: 60px;">
        
        <!-- Main Content Column -->
        <div class="aspire-main-column">
            <?php if ( have_posts() ) : ?>
                <!-- Main Grid Container -->
                <div class="h-row justify-content-lg-start align-items-lg-stretch gutters-col-lg-2">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <!-- Individual Post Column - Switched to col-lg-4 (3 per row) for compact cards -->
                        <div class="h-column h-column-container d-flex h-col-lg-4 h-col-md-6 h-col-12" style="margin-bottom: 30px;">
                            <div class="h-column__inner" style="background-color: #ffffff; border-radius: 5px; box-shadow: 0px 1px 3px 2px rgba(189, 189, 189, 0.4); padding: 0; display: flex; flex-direction: column; overflow: hidden; transition: box-shadow 0.3s ease;">
                                
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="colibri-post-thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium_large', array('style' => 'width: 100%; height: auto; display: block;')); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <div class="post-content-wrap" style="padding: 30px; flex-grow: 1; display: flex; flex-direction: column;">
                                    <div class="h-blog-categories" style="margin-bottom: 10px;">
                                        <span class="colibri-post-category" style="color: #0171bb; font-size: 16px; font-weight: 400; text-transform: uppercase;">
                                            <?php 
                                            // Use the current category context if available, or just the first category
                                            $categories = get_the_category();
                                            if ( ! empty( $categories ) ) {
                                                echo esc_html( $categories[0]->name );
                                            }
                                            ?>
                                        </span>
                                    </div>

                                    <div class="h-blog-title">
                                        <a href="<?php the_permalink(); ?>" style="text-decoration: none;">
                                            <h2 class="colibri-word-wrap" style="color: #303e48; font-size: 21.6px; font-weight: 500; line-height: 1.2; margin: 0 0 15px;">
                                                <?php the_title(); ?>
                                            </h2>
                                        </a>
                                    </div>

                                    <div class="colibri-post-excerpt" style="color: #303e48; font-size: 17px; font-weight: 300; line-height: 25.5px; margin-bottom: 20px; flex-grow: 1;">
                                        <?php the_excerpt(); ?>
                                    </div>

                                    <div class="h-read-more custom-cat-temp-link">
                                        <span class="h-button__outer">
                                            <a class="h-button" href="<?php the_permalink(); ?>" style="color: #68abe4; font-size: 16px; font-weight: 400;">
                                                Read More
                                                <span class="h-svg-icon custom-cat-temp-chev h-button__icon" style="width: 10px; height: 1em; fill: currentColor; display: inline-flex; align-items: center;">
                                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 512" style="height: 100%; width: auto;">
                                                        <path d="M0 128l32-32 160 160L32 416 0 384l127-128z"></path>
                                                    </svg>
                                                </span>
                                            </a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="pagination" style="margin-top: 40px;">
                    <?php the_posts_pagination( array(
                        'mid_size'  => 2,
                        'prev_text' => 'Previous',
                        'next_text' => 'Next',
                    ) ); ?>
                </div>

            <?php else : ?>
                <p>No posts found in this category.</p>
            <?php endif; ?>
        </div>

        <!-- Sidebar Column - Flexible Width 20% -->
        <div class="aspire-sidebar-column" style="flex: 0 0 20%; max-width: 20%;">
            <div class="aspire-sidebar-widget">
                <!-- Title -->
                <h2 class="widget-title">Categories</h2>
                
                <!-- Divider -->
                <div class="aspire-sidebar-divider"></div>

                <!-- Categories List -->
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <?php 
                    // Safe method: Use helper to get sorted IDs
                    $args = array(
                        'title_li'   => '',
                        'show_count' => false,
                        'style'      => 'list',
                    );

                    // Check if our plugin helper exists and get sorted IDs
                    if ( function_exists( 'aspire_get_sorted_category_ids' ) ) {
                        $sorted_ids = aspire_get_sorted_category_ids();
                        if ( ! empty( $sorted_ids ) ) {
                            $args['include'] = $sorted_ids;
                            $args['orderby'] = 'include';
                        }
                    }

                    wp_list_categories( $args ); 
                    ?>
                </ul>

                <!-- Spacer -->
                <div style="height: 40px;"></div>

                <!-- Search Form -->
                <div class="aspire-sidebar-search">
                    <form role="search" method="get" class="search-form colibri_search_form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="search" class="search-field" placeholder="Search..." value="<?php echo get_search_query(); ?>" name="s" />
                        <button type="submit" class="search-submit">
                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="search" viewBox="0 0 1672.2646 1896.0833">
                                <path d="M1152 832q0-185-131.5-316.5T704 384 387.5 515.5 256 832t131.5 316.5T704 1280t316.5-131.5T1152 832zm512 832q0 52-38 90t-90 38q-54 0-90-38l-343-342q-179 124-399 124-143 0-273.5-55.5t-225-150-150-225T0 832t55.5-273.5 150-225 225-150T704 128t273.5 55.5 225 150 150 225T1408 832q0 220-124 399l343 343q37 37 37 90z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
</div>

<?php get_footer(); ?>