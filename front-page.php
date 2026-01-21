<?php
/**
 * Template Name: Front Page
 * Description: Página de inicio para WorkFlow
 */

get_header(); ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">Trusted by 10,000+ remote workers</span>
            <h1 class="hero-title">
                Work smarter with the <span class="text-accent">right tools</span>
            </h1>
            <p class="hero-description">
                Honest, in-depth reviews of hardware and software that help developers,
                freelancers, and remote workers optimize their productivity.
            </p>
            <div class="hero-buttons">
                <a href="<?php echo home_url('/blog'); ?>" class="btn btn-primary">
                    Explore Articles <span class="arrow">→</span>
                </a>
                <a href="<?php echo home_url('/about'); ?>" class="btn btn-secondary">
                    About Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Editor's Picks Section -->
<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">FEATURED</span>
            <h2 class="section-title">Editor's Picks</h2>
            <a href="<?php echo home_url('/category/featured'); ?>" class="view-all">
                View all <span class="arrow">→</span>
            </a>
        </div>
        
        <div class="articles-grid">
            <?php
            $featured_args = array(
                'posts_per_page' => 3,
                'post_status' => 'publish',
                'meta_query' => array(
                    array(
                        'key' => 'is_featured',
                        'value' => '1',
                        'compare' => '='
                    )
                )
            );
            $featured_query = new WP_Query($featured_args);
            
            if ($featured_query->have_posts()) :
                while ($featured_query->have_posts()) : $featured_query->the_post();
                    $category = get_the_category();
                    $reading_time = get_post_meta(get_the_ID(), 'reading_time', true);
                    if (!$reading_time) {
                        $reading_time = ceil(str_word_count(get_the_content()) / 200);
                    }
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
                            <span class="article-author"><?php the_author(); ?></span>
                            <span class="article-date"><?php echo get_the_date('M j, Y'); ?></span>
                        </div>
                    </div>
                </article>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Browse by Category Section -->
<section class="categories-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">BROWSE</span>
            <h2 class="section-title">Explore by Category</h2>
            <p class="section-description">
                Find exactly what you need, from hardware recommendations to step-by-step guides.
            </p>
        </div>
        
        <div class="categories-grid">
            <?php
            $categories = array(
                array(
                    'slug' => 'hardware',
                    'name' => 'Hardware',
                    'description' => 'Keyboards, mice, monitors, and ergonomic gear',
                    'icon' => '💻'
                ),
                array(
                    'slug' => 'software-ai',
                    'name' => 'Software & AI',
                    'description' => 'Productivity apps, AI tools, and digital solutions',
                    'icon' => '⚙️'
                ),
                array(
                    'slug' => 'guides',
                    'name' => 'Guides',
                    'description' => 'Step-by-step tutorials and practical how-tos',
                    'icon' => '📖'
                ),
                array(
                    'slug' => 'comparisons',
                    'name' => 'Comparisons',
                    'description' => 'In-depth product and service comparisons',
                    'icon' => '🔄'
                )
            );
            
            foreach ($categories as $cat) :
                $category = get_category_by_slug($cat['slug']);
                $count = $category ? $category->count : 0;
            ?>
                <a href="<?php echo get_category_link($category); ?>" class="category-card">
                    <div class="category-icon"><?php echo $cat['icon']; ?></div>
                    <h3 class="category-name"><?php echo esc_html($cat['name']); ?></h3>
                    <p class="category-description"><?php echo esc_html($cat['description']); ?></p>
                    <span class="category-count"><?php echo $count; ?> articles</span>
                    <span class="category-arrow">→</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Recent Articles Section -->
<section class="recent-section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">LATEST</span>
            <h2 class="section-title">Recent Articles</h2>
            <a href="<?php echo home_url('/blog'); ?>" class="view-all">
                View all <span class="arrow">→</span>
            </a>
        </div>
        
        <div class="articles-grid">
            <?php
            $recent_args = array(
                'posts_per_page' => 6,
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC'
            );
            $recent_query = new WP_Query($recent_args);
            
            if ($recent_query->have_posts()) :
                while ($recent_query->have_posts()) : $recent_query->the_post();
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
                        
                        <div class="article-footer">
                            <span class="article-date"><?php echo get_the_date('M j, Y'); ?></span>
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Read more <span class="arrow">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <h2 class="newsletter-title">Stay ahead of the curve</h2>
            <p class="newsletter-description">
                Get weekly tips on productivity, tool recommendations, and exclusive guides delivered to your inbox.
            </p>
            
            <form class="newsletter-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="newsletter_signup">
                <?php wp_nonce_field('newsletter_signup_action', 'newsletter_nonce'); ?>
                <input 
                    type="email" 
                    name="email" 
                    placeholder="Enter your email" 
                    class="newsletter-input"
                    required
                >
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
            
            <p class="newsletter-privacy">
                No spam, unsubscribe anytime. We respect your privacy.
            </p>
        </div>
    </div>
</section>

<?php get_footer(); ?>