<?php get_header(); ?>

<?php while (have_posts()): the_post(); ?>

<div class="page-hero" style="padding-block:clamp(2.5rem,6vw,4rem);">
  <div class="container">
    <div class="page-hero-inner">
      <?php $cats = get_the_category(); if ($cats): ?>
      <div style="margin-bottom:.75rem;">
        <span class="badge badge-accent"><?php echo esc_html($cats[0]->name); ?></span>
      </div>
      <?php endif; ?>
      <h1 class="page-hero-title" style="font-size:clamp(1.6rem,4vw,2.5rem);"><?php the_title(); ?></h1>
      <div style="display:flex;align-items:center;justify-content:center;gap:1rem;margin-top:1rem;flex-wrap:wrap;font-size:.875rem;color:rgba(255,255,255,.7);">
        <span>By <?php the_author(); ?></span>
        <span aria-hidden="true">&bull;</span>
        <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
        <span aria-hidden="true">&bull;</span>
        <span><?php echo reading_time(); ?> min read</span>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">Blog</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php echo wp_trim_words(get_the_title(), 5, '…'); ?></span>
      </nav>
    </div>
  </div>
</div>

<section class="section" style="background:var(--clr-bg);">
  <div class="container">
    <div class="blog-archive-layout">

      <!-- Article -->
      <main id="main-content">
        <article>
          <?php if (has_post_thumbnail()): ?>
          <div style="border-radius:var(--radius-xl);overflow:hidden;margin-bottom:2rem;box-shadow:var(--shadow-md);">
            <?php the_post_thumbnail('large', ['style'=>'width:100%;height:auto;', 'alt' => get_the_title(), 'loading' => 'eager']); ?>
          </div>
          <?php endif; ?>

          <div class="single-post-content">
            <?php the_content(); ?>
          </div>

          <!-- Tags -->
          <?php $tags = get_the_tags(); if ($tags): ?>
          <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--clr-border);">
            <span style="font-size:.85rem;font-weight:600;color:var(--clr-text-muted);margin-right:.75rem;">Tags:</span>
            <?php foreach ($tags as $tag): ?>
            <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
               class="badge badge-primary"
               style="margin-right:.5rem;text-decoration:none;">
              <?php echo esc_html($tag->name); ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <!-- Author Box -->
          <div style="margin-top:2rem;background:var(--clr-bg);border-radius:var(--radius-xl);padding:2rem;display:flex;gap:1.5rem;align-items:flex-start;border:1px solid var(--clr-border);">
            <div style="width:64px;height:64px;border-radius:50%;background:var(--clr-primary);display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-size:1.5rem;font-weight:800;color:white;flex-shrink:0;" aria-hidden="true">
              <?php echo strtoupper(substr(get_the_author(), 0, 1)); ?>
            </div>
            <div>
              <div style="font-family:var(--font-heading);font-size:1rem;font-weight:700;color:var(--clr-text);">Written by <?php the_author(); ?></div>
              <div style="font-size:.85rem;color:var(--clr-accent);font-weight:600;margin-bottom:.5rem;">Wealth Tree Investments</div>
              <p style="font-size:.875rem;color:var(--clr-text-muted);line-height:1.6;"><?php echo get_the_author_meta('description'); ?></p>
            </div>
          </div>

          <!-- Post Navigation -->
          <nav style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:2rem;" aria-label="Post navigation">
            <?php
            $prev = get_previous_post();
            $next = get_next_post();
            ?>
            <?php if ($prev): ?>
            <a href="<?php echo esc_url(get_permalink($prev)); ?>" style="background:var(--clr-white);border:1px solid var(--clr-border);border-radius:var(--radius-lg);padding:1.25rem;text-decoration:none;transition:var(--transition);" onmouseover="this.style.borderColor='var(--clr-primary)'" onmouseout="this.style.borderColor='var(--clr-border)'" aria-label="Previous article: <?php echo esc_attr($prev->post_title); ?>">
              <div style="font-size:.75rem;color:var(--clr-text-muted);margin-bottom:.375rem;">← Previous Article</div>
              <div style="font-size:.9rem;font-weight:600;color:var(--clr-text);line-height:1.4;"><?php echo esc_html(wp_trim_words($prev->post_title, 8, '…')); ?></div>
            </a>
            <?php else: ?>
            <div></div>
            <?php endif; ?>

            <?php if ($next): ?>
            <a href="<?php echo esc_url(get_permalink($next)); ?>" style="background:var(--clr-white);border:1px solid var(--clr-border);border-radius:var(--radius-lg);padding:1.25rem;text-decoration:none;text-align:right;transition:var(--transition);" onmouseover="this.style.borderColor='var(--clr-primary)'" onmouseout="this.style.borderColor='var(--clr-border)'" aria-label="Next article: <?php echo esc_attr($next->post_title); ?>">
              <div style="font-size:.75rem;color:var(--clr-text-muted);margin-bottom:.375rem;">Next Article →</div>
              <div style="font-size:.9rem;font-weight:600;color:var(--clr-text);line-height:1.4;"><?php echo esc_html(wp_trim_words($next->post_title, 8, '…')); ?></div>
            </a>
            <?php endif; ?>
          </nav>
        </article>

        <!-- Related Posts -->
        <?php
        $related = new WP_Query([
            'posts_per_page'      => 3,
            'post__not_in'        => [get_the_ID()],
            'category__in'        => wp_get_post_categories(get_the_ID()),
            'ignore_sticky_posts' => true,
        ]);
        if ($related->have_posts()):
        ?>
        <div style="margin-top:3rem;">
          <h2 style="font-family:var(--font-heading);font-size:1.3rem;font-weight:700;color:var(--clr-text);margin-bottom:1.5rem;">Related Articles</h2>
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.5rem;" role="list" aria-label="Related articles">
            <?php while ($related->have_posts()): $related->the_post(); ?>
            <article class="blog-card" role="listitem">
              <?php if(has_post_thumbnail()): ?>
              <div class="blog-thumb" style="aspect-ratio:16/9;">
                <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                  <?php the_post_thumbnail('medium', ['alt'=>'','loading'=>'lazy']); ?>
                </a>
              </div>
              <?php endif; ?>
              <div class="blog-body" style="padding:1.25rem;">
                <h3 class="blog-title" style="font-size:.95rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <a href="<?php the_permalink(); ?>" class="blog-read-more" aria-label="Read: <?php the_title_attribute(); ?>">Read →</a>
              </div>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>
          </div>
        </div>
        <?php endif; ?>
      </main>

      <!-- Sidebar -->
      <aside aria-label="Article sidebar">
        <div class="sidebar-widget">
          <h3 class="widget-title">Share This Article</h3>
          <?php $url = urlencode(get_permalink()); $title_enc = urlencode(get_the_title()); ?>
          <div style="display:flex;flex-direction:column;gap:.625rem;">
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"
               class="btn btn-sm" style="background:#1877F2;color:white;border:none;justify-content:center;" aria-label="Share on Facebook">
              Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $url; ?>&text=<?php echo $title_enc; ?>" target="_blank" rel="noopener noreferrer"
               class="btn btn-sm" style="background:#1DA1F2;color:white;border:none;justify-content:center;" aria-label="Share on Twitter">
              Twitter / X
            </a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"
               class="btn btn-sm" style="background:#0A66C2;color:white;border:none;justify-content:center;" aria-label="Share on LinkedIn">
              LinkedIn
            </a>
            <a href="https://wa.me/?text=<?php echo $title_enc; ?>%20<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"
               class="btn btn-sm" style="background:#25D366;color:white;border:none;justify-content:center;" aria-label="Share on WhatsApp">
              WhatsApp
            </a>
          </div>
        </div>

        <?php if (is_active_sidebar('blog-sidebar')): ?>
          <?php dynamic_sidebar('blog-sidebar'); ?>
        <?php endif; ?>

        <div class="sidebar-widget" style="background:var(--clr-primary);border:none;">
          <h3 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;color:white;margin-bottom:.5rem;">Free Consultation</h3>
          <p style="font-size:.85rem;color:rgba(255,255,255,.75);margin-bottom:1rem;line-height:1.6;">Have questions? Speak to our advisors for personalised guidance.</p>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="width:100%;justify-content:center;">Book Now →</a>
        </div>
      </aside>

    </div>
  </div>
</section>

<?php endwhile; ?>

<?php
function reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    return max(1, ceil($word_count / 200));
}
?>

<?php get_footer(); ?>
