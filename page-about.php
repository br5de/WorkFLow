<?php
/**
 * Template Name: About Page
 * Description: Página About para WorkFlow
 */

get_header(); ?>

<main class="wf-about">
  <div class="container wf-about__container">
    <?php while (have_posts()) : the_post(); ?>
      <header class="wf-about__hero">
        <h1 class="wf-about__title"><?php the_title(); ?></h1>
        <div class="wf-about__intro">
          <?php
            // Primer párrafo como intro (si estás usando Gutenberg)
            the_content();
          ?>
        </div>
      </header>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
