<?php
/**
 * Fallback index template.
 * WordPress requires this file to exist in every theme.
 * Page-specific content is handled by dedicated templates.
 */
get_header();
?>
<section class="section" style="background:var(--clr-bg);">
  <div class="container">
    <?php if (have_posts()): ?>
    <div class="blog-grid" role="list">
      <?php while (have_posts()): the_post(); ?>
      <article class="blog-card" role="listitem">
        <?php if (has_post_thumbnail()): ?>
        <div class="blog-thumb">
          <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
            <?php the_post_thumbnail('medium_large', ['alt' => '', 'loading' => 'lazy']); ?>
          </a>
        </div>
        <?php endif; ?>
        <div class="blog-body">
          <h2 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <p class="blog-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 22, '…'); ?></p>
          <a href="<?php the_permalink(); ?>" class="blog-read-more">Read more →</a>
        </div>
      </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
    <?php else: ?>
    <p style="text-align:center;color:var(--clr-text-muted);">No content found.</p>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
