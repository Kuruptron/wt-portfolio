<?php get_header(); ?>

<div class="page-hero">
  <div class="container">
    <div class="page-hero-inner">
      <?php if (is_category()): ?>
        <h1 class="page-hero-title"><?php single_cat_title(); ?></h1>
        <p class="page-hero-subtitle"><?php echo category_description(); ?></p>
      <?php elseif (is_tag()): ?>
        <h1 class="page-hero-title">Tag: <?php single_tag_title(); ?></h1>
      <?php elseif (is_author()): ?>
        <h1 class="page-hero-title">Articles by <?php the_author(); ?></h1>
      <?php else: ?>
        <h1 class="page-hero-title">Blog & Insights</h1>
        <p class="page-hero-subtitle">Financial wisdom, market updates, and investment insights from our expert team.</p>
      <?php endif; ?>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page">Blog</span>
      </nav>
    </div>
  </div>
</div>

<section class="section" style="background:var(--clr-bg);">
  <div class="container">
    <div class="blog-archive-layout">

      <!-- Main Content -->
      <main id="main-content">
        <?php if (have_posts()): ?>
        <div class="blog-grid" role="list" aria-label="Blog articles">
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
              <div class="blog-meta">
                <?php $cats = get_the_category(); if ($cats): ?>
                <span class="blog-cat"><?php echo esc_html($cats[0]->name); ?></span>
                <span aria-hidden="true">&bull;</span>
                <?php endif; ?>
                <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
              </div>
              <h2 class="blog-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <p class="blog-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 22, '…'); ?></p>
              <a href="<?php the_permalink(); ?>" class="blog-read-more" aria-label="Read: <?php the_title_attribute(); ?>">
                Read article
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6z"/></svg>
              </a>
            </div>
          </article>
          <?php endwhile; ?>
        </div>

        <nav class="pagination" aria-label="Posts pagination">
          <?php
          the_posts_pagination([
              'mid_size'  => 2,
              'prev_text' => '← Prev',
              'next_text' => 'Next →',
              'before_page_number' => '<span class="sr-only">Page </span>',
          ]);
          ?>
        </nav>

        <?php else: ?>
        <div style="text-align:center;padding:4rem 2rem;background:var(--clr-white);border-radius:var(--radius-xl);border:1px solid var(--clr-border);">
          <div style="margin-bottom:1rem;" aria-hidden="true"><?php echo wt_icon('newspaper', 64, 'rgba(94,20,43,0.2)'); ?></div>
          <h2 style="font-family:var(--font-heading);font-size:1.25rem;font-weight:700;color:var(--clr-text);">No articles yet</h2>
          <p style="color:var(--clr-text-muted);margin-top:.5rem;">Check back soon — our team is working on insightful financial content.</p>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary" style="margin-top:1.5rem;">← Back to Home</a>
        </div>
        <?php endif; ?>
      </main>

      <!-- Sidebar -->
      <aside aria-label="Blog sidebar">
        <!-- Search -->
        <div class="sidebar-widget">
          <h3 class="widget-title">Search Articles</h3>
          <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="sr-only" for="sidebar-search">Search for articles</label>
            <div style="display:flex;gap:.5rem;">
              <input type="search" id="sidebar-search" name="s" class="form-input" placeholder="Search…" value="<?php echo get_search_query(); ?>" style="flex:1;padding:.625rem .875rem;">
              <button type="submit" class="btn btn-primary btn-sm" aria-label="Search">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
              </button>
            </div>
          </form>
        </div>

        <!-- Categories -->
        <div class="sidebar-widget">
          <h3 class="widget-title">Categories</h3>
          <ul style="display:flex;flex-direction:column;gap:.375rem;" aria-label="Blog categories">
            <?php
            $cats = get_categories(['hide_empty' => false]);
            foreach($cats as $cat):
            ?>
            <li>
              <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
                 style="display:flex;justify-content:space-between;align-items:center;font-size:.875rem;color:var(--clr-text-muted);padding:.375rem 0;border-bottom:1px solid var(--clr-border);transition:var(--transition);"
                 onmouseover="this.style.color='var(--clr-primary)'" onmouseout="this.style.color='var(--clr-text-muted)'">
                <?php echo esc_html($cat->name); ?>
                <span style="background:var(--clr-bg);border-radius:var(--radius-full);padding:.125rem .5rem;font-size:.75rem;font-weight:600;color:var(--clr-text-muted);">
                  <?php echo $cat->count; ?>
                </span>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Recent Posts -->
        <div class="sidebar-widget">
          <h3 class="widget-title">Recent Articles</h3>
          <?php
          $recent = new WP_Query(['posts_per_page' => 4, 'post_status' => 'publish']);
          if ($recent->have_posts()):
          ?>
          <ul style="display:flex;flex-direction:column;gap:1rem;" aria-label="Recent articles">
            <?php while ($recent->have_posts()): $recent->the_post(); ?>
            <li style="display:flex;gap:.75rem;align-items:flex-start;">
              <?php if (has_post_thumbnail()): ?>
              <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1" style="flex-shrink:0;">
                <?php the_post_thumbnail('thumbnail', ['width'=>'52','height'=>'52','style'=>'width:52px;height:52px;object-fit:cover;border-radius:6px;','alt'=>'','loading'=>'lazy']); ?>
              </a>
              <?php endif; ?>
              <div style="flex:1;min-width:0;">
                <a href="<?php the_permalink(); ?>" style="font-size:.85rem;font-weight:600;color:var(--clr-text);line-height:1.4;display:block;transition:var(--transition);" onmouseover="this.style.color='var(--clr-primary)'" onmouseout="this.style.color='var(--clr-text)'">
                  <?php the_title(); ?>
                </a>
                <time style="font-size:.75rem;color:var(--clr-text-muted);" datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
              </div>
            </li>
            <?php endwhile; wp_reset_postdata(); ?>
          </ul>
          <?php endif; ?>
        </div>

        <!-- CTA Widget -->
        <div class="sidebar-widget" style="background:var(--clr-primary);border:none;">
          <h3 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;color:white;margin-bottom:.5rem;">Free Consultation</h3>
          <p style="font-size:.85rem;color:rgba(255,255,255,.75);margin-bottom:1rem;line-height:1.6;">Speak to our financial advisors — no commitment required.</p>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="width:100%;justify-content:center;">Book Now →</a>
        </div>
      </aside>

    </div>
  </div>
</section>

<?php get_footer(); ?>
