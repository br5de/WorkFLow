<?php
/**
 * Blog index template (Posts page)
 * File: home.php
 */

get_header(); ?>

<!-- Blog Header -->
<section class="blog-header">
  <div class="container">
    <h1 class="blog-title"><?php echo esc_html(get_the_title(get_option('page_for_posts')) ?: 'Blog'); ?></h1>
    <p class="blog-description">
      In-depth articles, reviews, and guides to help you work smarter.
    </p>
  </div>
</section>

<!-- Category Filter -->
<section class="category-filter-section">
  <div class="container">
    <div class="category-filters">
      <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="filter-btn active">
        All Articles
      </a>

      <?php
      // Get categories (exclude "Featured" if it exists)
      $featured_id = get_cat_ID('Featured');

      $categories = get_categories(array(
        'orderby'    => 'name',
        'order'      => 'ASC',
        'hide_empty' => true,
        'exclude'    => $featured_id ? array($featured_id) : array(),
      ));

      foreach ($categories as $category) :
      ?>
        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="filter-btn">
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
        <?php while (have_posts()) : the_post();

          $cats = get_the_category();
          $primary_cat = (!empty($cats)) ? $cats[0]->name : 'Article';

          // Reading time (uses helper from your clean functions.php)
          $reading_time = function_exists('estimated_reading_time')
            ? estimated_reading_time(get_the_content())
            : '—';

          $excerpt_text = has_excerpt()
            ? get_the_excerpt()
            : wp_trim_words(wp_strip_all_tags(get_the_content()), 22);

        ?>
          <article class="article-card">

            <?php if (has_post_thumbnail()) : ?>
              <a href="<?php the_permalink(); ?>" class="article-image">
                <?php the_post_thumbnail('large'); ?>
              </a>
            <?php else : ?>
              <a href="<?php the_permalink(); ?>" class="article-image">
                <div class="thumb-placeholder"></div>
              </a>
            <?php endif; ?>

            <div class="article-content">
              <div class="article-meta">
                <span class="article-category"><?php echo esc_html($primary_cat); ?></span>
                <span class="article-time"><?php echo esc_html($reading_time); ?></span>
              </div>

              <h3 class="article-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h3>

              <p class="article-excerpt">
                <?php echo esc_html($excerpt_text); ?>
              </p>

              <div class="article-footer">
                <span class="article-date"><?php echo esc_html(get_the_date('M j, Y')); ?></span>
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
          'type'      => 'list',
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
