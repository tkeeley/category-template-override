<?php
/**
 * Custom Category Template
 * Forces the WordPress loop to respect the category archive
 */
get_header(); ?>

<div class="content-area" style="padding: 50px 20px; max-width: 1200px; margin: 0 auto;">
    <header class="archive-header">
        <h1 class="archive-title" style="margin-bottom: 30px;">
            <?php echo single_cat_title('', false); ?>
        </h1>
    </header>

    <?php if ( have_posts() ) : ?>
        <!-- Main Grid Container -->
        <div class="h-row justify-content-lg-start align-items-lg-stretch gutters-col-lg-2">
            <?php while ( have_posts() ) : the_post(); ?>
                <!-- Individual Post Column -->
                <div class="h-column h-column-container d-flex h-col-lg-4 h-col-md-6 h-col-12" style="margin-bottom: 30px;">
                    <div class="h-column__inner" style="background-color: #ffffff; border-radius: 5px; box-shadow: 0px 1px 3px 2px rgba(189, 189, 189, 0.4); padding: 0; display: flex; flex-direction: column; overflow: hidden;">
                        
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

                            <div class="h-read-more">
                                <span class="h-button__outer">
                                    <a class="h-button" href="<?php the_permalink(); ?>" style="color: #68abe4; font-size: 16px; font-weight: 400; text-decoration: none;">
                                        Read More &rarr;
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

<?php get_footer(); ?>