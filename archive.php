<?php
/**
 * Template for displaying archive pages (Blog)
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
            <?php
            $current_category = get_queried_object();
            $current_cat_id = is_category() ? $current_category->term_id : 0;
            
            // All Articles button
            $all_active = (!is_category() && !is_tag() && !is_search()) ? 'active' : '';
            ?>
            
            <a href="<?php echo home_url('/blog'); ?>" class="filter-btn <?php echo $all_active; ?>">
                All Articles
            </a>
            
            <?php
            // Get main categories
            $categories = get_categories(array(
                'orderby' => 'name',
                'order' => 'ASC',
                'hide_empty' => true,
                'exclude' => get_cat_ID('Featured'), // Exclude Featured category
            ));
            
            foreach ($categories as $category) :
                $active = ($current_cat_id == $category->term_id) ? 'active' : '';
            ?>
                <a href="<?php echo get_category_link($category->term_id); ?>" class="filter-btn <?php echo $active; ?>">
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
                    $reading_time = get_post_meta(get_the_ID(), 'reading_time', true);
                    if (!$reading_time) {
                        $reading_time = ceil(str_word_count(get_the_content()) / 200);
                    }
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
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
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
                <p>There are no articles in this category yet. Check back soon!</p>
                <a href="<?php echo home_url('/blog'); ?>" class="btn btn-primary">View All Articles</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* Blog Header */
.blog-header {
    padding: 60px 0 40px;
    background-color: var(--color-bg);
    border-bottom: 1px solid var(--color-border);
}

.blog-title {
    font-size: 48px;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 12px;
    font-family: var(--font-secondary);
}

.blog-description {
    font-size: 18px;
    color: var(--color-text-light);
}

/* Category Filter */
.category-filter-section {
    padding: 30px 0;
    background-color: white;
    border-bottom: 1px solid var(--color-border);
    position: sticky;
    top: 73px;
    z-index: 100;
}

.category-filters {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: center;
}

.filter-btn {
    padding: 10px 20px;
    border-radius: 24px;
    font-size: 14px;
    font-weight: 600;
    background-color: var(--color-bg-light);
    color: var(--color-text);
    transition: var(--transition);
    border: 2px solid transparent;
}

.filter-btn:hover {
    background-color: var(--color-primary);
    color: white;
    transform: translateY(-2px);
}

.filter-btn.active {
    background-color: var(--color-secondary);
    color: white;
    border-color: var(--color-secondary);
}

/* Blog Articles Section */
.blog-articles-section {
    padding: 60px 0;
    background-color: var(--color-bg-light);
}

/* Pagination */
.pagination {
    margin-top: 60px;
    display: flex;
    justify-content: center;
}

.pagination ul {
    display: flex;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination li {
    margin: 0;
}

.pagination a,
.pagination span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    height: 44px;
    padding: 0 16px;
    background-color: white;
    color: var(--color-text);
    border-radius: 8px;
    font-weight: 600;
    transition: var(--transition);
    border: 1px solid var(--color-border);
}

.pagination a:hover {
    background-color: var(--color-primary);
    color: white;
    border-color: var(--color-primary);
    transform: translateY(-2px);
}

.pagination .current {
    background-color: var(--color-secondary);
    color: white;
    border-color: var(--color-secondary);
}

/* No Posts */
.no-posts {
    text-align: center;
    padding: 80px 20px;
}

.no-posts h2 {
    font-size: 32px;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 16px;
}

.no-posts p {
    font-size: 18px;
    color: var(--color-text-light);
    margin-bottom: 32px;
}

/* Responsive */
@media (max-width: 768px) {
    .blog-header {
        padding: 40px 0 30px;
    }
    
    .blog-title {
        font-size: 36px;
    }
    
    .category-filter-section {
        padding: 20px 0;
        position: static;
    }
    
    .category-filters {
        justify-content: flex-start;
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: 10px;
    }
    
    .filter-btn {
        flex-shrink: 0;
    }
    
    .blog-articles-section {
        padding: 40px 0;
    }
}
</style>

<?php get_footer(); ?>