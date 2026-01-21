<?php get_header(); ?>

<main class="site-main" style="padding-top: 40px; padding-bottom: 80px;">
    
    <?php while ( have_posts() ) : the_post(); ?>
        
        <article class="container single-article">
            
            <div class="back-link-wrapper" style="margin-bottom: 20px;">
                <a href="<?php echo home_url('/blog'); ?>" class="back-link">← Volver al Blog</a>
            </div>

            <header class="entry-header">
                <div class="single-top-meta">
                    <span class="single-cat">
                        <?php
                        $cats = get_the_category();
                        echo ! empty($cats) ? esc_html($cats[0]->name) : 'Artículo';
                        ?>
                    </span>
                </div>

                <h1 class="single-title"><?php the_title(); ?></h1>

                <div class="single-meta article-meta">
                    <span>Por <?php the_author(); ?></span>
                    <span class="separator">•</span>
                    
                    <span><?php echo get_the_date('j F, Y'); ?></span>
                    
                    <?php if (function_exists('estimated_reading_time')): ?>
                        <span class="separator">•</span>
                        <span><?php echo estimated_reading_time(get_the_content()); ?> min lectura</span>
                    <?php endif; ?>
                </div>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="single-thumb">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="single-content entry-content">
                
                <div class="affiliate-box" style="background: #f8f9fa; border-left: 4px solid var(--color-primary); padding: 15px; margin-bottom: 30px; font-size: 15px; color: #555; line-height: 1.5;">
                    <strong>Transparencia:</strong> Algunos enlaces pueden ser de afiliados. Si compras a través de ellos, recibimos una pequeña comisión sin costo extra para ti. <a href="<?php echo home_url('/affiliate-disclosure'); ?>" style="text-decoration: underline; color: inherit;">Saber más</a>.
                </div>

                <?php the_content(); ?>
            </div>

            <footer class="entry-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid #eee;">
                <?php if(has_tag()): ?>
                    <div class="tags-list" style="font-size: 14px; color: #888;">
                        <strong>Etiquetas:</strong> <?php the_tags('', ', ', ''); ?>
                    </div>
                <?php endif; ?>
            </footer>

        </article>

    <?php endwhile; ?>

    <section class="related-section container">
        <div class="section-head">
            <h2>También te podría interesar</h2>
        </div>

        <div class="carousel">
            <?php
            // Lógica inteligente: Buscar posts de la MISMA categoría
            $cats = get_the_category();
            $cat_id = $cats ? $cats[0]->term_id : 0;

            $related = new WP_Query(array(
                'post_type'      => 'post',
                'posts_per_page' => 4, // Mostramos 4 para llenar el carrusel
                'post__not_in'   => array(get_the_ID()), // Excluir el actual
                'category__in'   => array($cat_id),      // Solo misma categoría
                'orderby'        => 'rand',              // Aleatorio
            ));

            if ( $related->have_posts() ) :
                while ( $related->have_posts() ) : $related->the_post(); ?>
                    
                    <article class="carousel-card">
                        <a class="carousel-thumb" href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) {
                                the_post_thumbnail('medium');
                            } else { ?>
                                <div class="thumb-placeholder"></div>
                            <?php } ?>
                        </a>

                        <div class="carousel-body">
                            <h3 class="carousel-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="carousel-excerpt">
                                <?php echo wp_trim_words( get_the_excerpt(), 12 ); ?>...
                            </p>
                        </div>
                    </article>

                <?php endwhile; 
                wp_reset_postdata();
            else: ?>
                <p style="color:#888;">Pronto habrá más artículos en esta categoría.</p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>