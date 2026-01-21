<?php 
/* Template Name: Hardware Page Custom */
get_header(); 
?>

<main class="site-main custom-page-wrapper">
    <div class="container">
        
        <div class="back-nav">
            <a href="<?php echo home_url('/blog'); ?>" class="back-link">
                &larr; Volver al Blog
            </a>
        </div>
        
        <header class="hub-header">
            <span class="hub-label">CATEGORÍA</span>
            <h1 class="hub-title">Hardware</h1>
            <p class="hub-description">
                Teclados, ratones, monitores y equipamiento ergonómico.
            </p>
        </header>

        <?php 
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
        $args = array(
            'category_name'  => 'hardware-cat', 
            'posts_per_page' => 9,
            'paged'          => $paged,
            'post_status'    => 'publish'
        );
        $hardware_query = new WP_Query( $args );
        ?>

        <?php if ( $hardware_query->have_posts() ) : ?>
            
            <div class="articles-grid">
                <?php while ( $hardware_query->have_posts() ) : $hardware_query->the_post(); ?>
                    
                    <article class="article-card">
                        <a href="<?php the_permalink(); ?>" class="article-image-link">
                            <div class="article-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); /* Usamos large para mejor calidad */ ?>
                                <?php else : ?>
                                    <div class="placeholder-img"></div>
                                <?php endif; ?>
                            </div>
                        </a>
                        
                        <div class="article-content">
                            <div class="article-meta">
                                <span class="article-category">HARDWARE</span>
                                <?php if (function_exists('estimated_reading_time')): ?>
                                    <span class="article-time"><?php echo estimated_reading_time( get_the_content() ); ?></span>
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
                                <a href="<?php the_permalink(); ?>" class="read-more">Leer más →</a>
                            </div>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php echo paginate_links(array('total' => $hardware_query->max_num_pages, 'current' => $paged)); ?>
            </div>
            <?php wp_reset_postdata(); ?>

        <?php else : ?>
            <div class="no-posts-box">
                <p>No hay artículos en la categoría 'Hardware'.</p>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>