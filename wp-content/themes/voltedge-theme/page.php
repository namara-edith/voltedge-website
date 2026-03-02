<?php
/**
 * Voltedge Electronics - Single Page Template
 * @package voltedge-theme
 */

get_header(); ?>

<div class="vt-container vt-page-content">
  <main class="vt-main-content">
    <?php
    if ( have_posts() ) :
      while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('vt-page'); ?>>
          <header class="vt-page-header">
            <h1 class="vt-page-title"><?php the_title(); ?></h1>
          </header>
          <div class="vt-page-body">
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile;
    endif;
    ?>
  </main>
</div>

<?php get_footer(); ?>