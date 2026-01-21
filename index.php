<?php
/**
 * Main blog page template
 */

get_header(); ?>

<!-- Blog Header -->
<section class="blog-header">
    <div class="container">
        <h1 class="blog-title">Blog</h1>
        <p class="blog-description">
            In-depth articles, reviews, and guides to help you work smarter.
        </p>
    </div>
</section>

<!-- Category Filter -->
<section class="category-filter-section">
    <div class="container">
        <div class="category-filters">
            <a href="<?php echo home_url('/blog'); ?>" class="filter-btn active">
                All Articles
            </a>
            
            <?php
            // Get main categories, exclude 'Featured'
            $categories = get_categories(array(
                'orderby' => 'name',
                'order' => 'ASC',
                'hide_empty' => true,
                'exclude' => get_cat_ID('Featured'),
            ));
            
            foreach ($categories as $category) :
            ?>
                <a href="<?php echo get_category_link($category->term_id); ?>" class="filter-btn">
                    <?php echo esc_html($category->name); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Articles Grid -->
<section class="blog-articles-section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="articles-grid">
                <?php
                while (have_posts()) : the_post();
                    $category = get_the_category();
                    $reading_time = workflow_get_reading_time(get_the_ID());
                    $custom_excerpt = get_post_meta(get_the_ID(), 'custom_excerpt', true);
                    $excerpt_text = !empty($custom_excerpt) ? $custom_excerpt : wp_trim_words(get_the_excerpt(), 20);
                ?>
                    <article class="article-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="article-image">
                                <?php the_post_thumbnail('large'); ?>
                            </a>
                        <?php endif; ?>
                        
                        <div class="article-content">
                            <div class="article-meta">
                                <?php if (!empty($category)) : ?>
                                    <span class="article-category"><?php echo esc_html($category[0]->name); ?></span>
                                <?php endif; ?>
                                <span class="article-time"><?php echo esc_html($reading_time); ?> min read</span>
                            </div>
                            
                            <h3 class="article-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <p class="article-excerpt">
                                <?php echo esc_html($excerpt_text); ?>
                            </p>
                            
                            <div class="article-footer">
                                <span class="article-date"><?php echo get_the_date('M j, Y'); ?></span>
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    Read more <span class="arrow">→</span>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <!-- Pagination -->
            <div class="pagination">
                <?php
                echo paginate_links(array(
                    'prev_text' => '← Previous',
                    'next_text' => 'Next →',
                    'type' => 'list',
                ));
                ?>
            </div>
            
        <?php else : ?>
            <div class="no-posts">
                <h2>No articles found</h2>
                <p>There are no articles yet. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>