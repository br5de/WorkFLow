<?php 
/* Template Name: Software Page Custom */
get_header(); 
?>

<main class="site-main" style="padding: 60px 0 80px;">
    <div class="container">
        
        <div class="back-navigation" style="margin-bottom: 20px;">
            <a href="<?php echo home_url('/blog'); ?>" class="back-link">
                &larr; Back to Blog
            </a>
        </div>

        <header class="page-header-custom" style="margin-bottom: 50px; text-align: left;">
            <span style="font-size: 13px; font-weight: 700; color: var(--color-primary); letter-spacing: 1px; text-transform: uppercase; display: block; margin-bottom: 12px;">
                CATEGORY
            </span>

            <h1 style="font-family: var(--font-secondary); font-size: 56px; line-height: 1.1; color: var(--color-dark); margin: 0 0 16px;">
                Software & AI
            </h1>

            <div style="font-size: 20px; color: var(--color-text-light); max-width: 700px; line-height: 1.6;">
                Latest reviews on productivity apps, AI tools, and development environments.
            </div>
        </header>

        <?php 
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

        // CONSULTA: Busca categoría 'software-cat'
        $args = array(
            'category_name'  => 'software-cat', 
            'posts_per_page' => 9,
            'paged'          => $paged,
            'post_status'    => 'publish'
        );

        $software_query = new WP_Query( $args );
        ?>

        <?php if ( $software_query->have_posts() ) : ?>
            
            <div class="articles-grid">
                <?php while ( $software_query->have_posts() ) : $software_query->the_post(); ?>
                    
                    <article class="article-card">
                        <div class="article-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php else : ?>
                                    <div style="width:100%; height:220px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; color:#999;">No Image</div>
                                <?php endif; ?>
                            </a>
                        </div>
                        
                        <div class="article-content">
                            <div class="article-meta">
                                <span class="article-category">SOFTWARE</span>
                                
                                <?php if (function_exists('estimated_reading_time')): ?>
                                    <span class="article-time"><?php echo estimated_reading_time( get_the_content() ); ?> min read</span>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="article-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <div class="article-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 18); ?>
                            </div>
                            
                            <div class="article-footer">
                                <span class="article-date"><?php echo get_the_date('M j, Y'); ?></span>
                                <a href="<?php the_permalink(); ?>" class="read-more">Read more →</a>
                            </div>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php
                echo paginate_links( array(
                    'total'     => $software_query->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '←',
                    'next_text' => '→',
                ) );
                ?>
            </div>

            <?php wp_reset_postdata(); ?>

        <?php else : ?>
            <div class="no-posts" style="text-align:center; padding: 60px 0;">
                <h2>No articles found</h2>
                <p>Make sure posts are assigned to 'Software & AI' category (slug: software-cat).</p>
            </div>
        <?php endif; ?>

    </div>
</main>
<?php get_footer(); ?>