<?php
/**
 * Template Name: Resources Page
 */
get_header();
?>

<div class="page-hero">
  <div class="container">
    <div class="page-hero-inner">
      <h1 class="page-hero-title">Resources & Knowledge Hub</h1>
      <p class="page-hero-subtitle">Educational content, downloadable guides, and multimedia resources to help you make informed financial decisions.</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page">Resources</span>
      </nav>
    </div>
  </div>
</div>

<section class="section" style="background:var(--clr-bg);">
  <div class="container">

    <!-- Resource Tabs -->
    <div class="resources-tabs" role="tablist" aria-label="Resource categories">
      <button class="resource-tab active" role="tab" aria-selected="true" aria-controls="panel-blog" id="rtab-blog" data-tab="blog"><?php echo wt_icon('newspaper', 16, 'currentColor'); ?> Blog Articles</button>
      <button class="resource-tab" role="tab" aria-selected="false" aria-controls="panel-videos" id="rtab-videos" data-tab="videos"><?php echo wt_icon('video', 16, 'currentColor'); ?> Videos</button>
      <button class="resource-tab" role="tab" aria-selected="false" aria-controls="panel-gallery" id="rtab-gallery" data-tab="gallery"><?php echo wt_icon('image', 16, 'currentColor'); ?> Gallery</button>
      <button class="resource-tab" role="tab" aria-selected="false" aria-controls="panel-downloads" id="rtab-downloads" data-tab="downloads"><?php echo wt_icon('pdf', 16, 'currentColor'); ?> Downloads</button>
    </div>

    <!-- Blog Articles Tab -->
    <div class="resource-panel active" id="panel-blog" role="tabpanel" aria-labelledby="rtab-blog">
      <?php
      $blog_posts = new WP_Query([
          'posts_per_page' => 9,
          'post_status'    => 'publish',
          'ignore_sticky_posts' => true,
      ]);
      if ($blog_posts->have_posts()):
      ?>
      <div class="blog-grid" role="list" aria-label="Blog articles">
        <?php while($blog_posts->have_posts()): $blog_posts->the_post(); ?>
        <article class="blog-card" role="listitem">
          <?php if(has_post_thumbnail()): ?>
          <div class="blog-thumb">
            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
              <?php the_post_thumbnail('medium_large', ['alt' => '', 'loading' => 'lazy']); ?>
            </a>
          </div>
          <?php endif; ?>
          <div class="blog-body">
            <div class="blog-meta">
              <?php $cats = get_the_category(); if($cats): ?>
              <span class="blog-cat"><?php echo esc_html($cats[0]->name); ?></span>
              <span aria-hidden="true">&bull;</span>
              <?php endif; ?>
              <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
            </div>
            <h3 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p class="blog-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 18, '…'); ?></p>
            <a href="<?php the_permalink(); ?>" class="blog-read-more" aria-label="Read more: <?php the_title_attribute(); ?>">
              Read article
              <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6z"/></svg>
            </a>
          </div>
        </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
      <?php the_posts_pagination(['mid_size' => 2]); ?>
      <?php else: ?>
      <div style="text-align:center;padding:4rem 2rem;background:var(--clr-white);border-radius:var(--radius-xl);border:1px solid var(--clr-border);">
        <div style="margin-bottom:1rem;" aria-hidden="true"><?php echo wt_icon('newspaper', 64, 'rgba(94,20,43,0.2)'); ?></div>
        <h3 style="font-family:var(--font-heading);font-size:1.25rem;font-weight:700;color:var(--clr-text);margin-bottom:.5rem;">Blog coming soon</h3>
        <p style="color:var(--clr-text-muted);">Our team is preparing insightful articles on personal finance, investing, and tax planning. Check back soon!</p>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-primary" style="margin-top:1.5rem;">Subscribe for Updates</a>
      </div>
      <?php endif; ?>
    </div>

    <!-- Videos Tab -->
    <div class="resource-panel" id="panel-videos" role="tabpanel" aria-labelledby="rtab-videos">
      <?php
      $videos = get_posts([
          'post_type'      => 'resource',
          'posts_per_page' => 12,
          'tax_query'      => [['taxonomy' => 'resource_type', 'field' => 'slug', 'terms' => 'video']],
      ]);
      if (!empty($videos)):
      ?>
      <div class="gallery-grid" role="list" aria-label="Video resources">
        <?php foreach($videos as $v):
          $url = get_post_meta($v->ID, '_resource_file_url', true);
        ?>
        <article role="listitem" style="background:var(--clr-white);border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-sm);border:1px solid var(--clr-border);">
          <?php if($url && strpos($url, 'youtube') !== false):
            preg_match('/[?&]v=([^&]+)/', $url, $m);
            $vid_id = $m[1] ?? '';
            if($vid_id):
          ?>
          <div style="aspect-ratio:16/9;">
            <iframe src="https://www.youtube.com/embed/<?php echo esc_attr($vid_id); ?>"
                    style="width:100%;height:100%;border:none;"
                    allowfullscreen
                    loading="lazy"
                    title="<?php echo esc_attr($v->post_title); ?>"></iframe>
          </div>
          <?php endif; ?>
          <?php endif; ?>
          <div style="padding:1rem;">
            <h3 style="font-family:var(--font-heading);font-size:.95rem;font-weight:700;color:var(--clr-text);"><?php echo esc_html($v->post_title); ?></h3>
            <?php if($v->post_content): ?>
            <p style="font-size:.85rem;color:var(--clr-text-muted);margin-top:.5rem;"><?php echo wp_kses_post(wp_trim_words($v->post_content, 15, '…')); ?></p>
            <?php endif; ?>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div style="text-align:center;padding:4rem 2rem;background:var(--clr-white);border-radius:var(--radius-xl);border:1px solid var(--clr-border);">
        <div style="margin-bottom:1rem;" aria-hidden="true"><?php echo wt_icon('video', 64, 'rgba(94,20,43,0.2)'); ?></div>
        <h3 style="font-family:var(--font-heading);font-size:1.25rem;font-weight:700;color:var(--clr-text);margin-bottom:.5rem;">Videos coming soon</h3>
        <p style="color:var(--clr-text-muted);">Educational videos on financial planning topics will be added here. Add videos via Admin → Resources → Add New.</p>
      </div>
      <?php endif; ?>
    </div>

    <!-- Gallery Tab -->
    <div class="resource-panel" id="panel-gallery" role="tabpanel" aria-labelledby="rtab-gallery">
      <?php
      $images = get_posts([
          'post_type'      => 'resource',
          'posts_per_page' => 20,
          'tax_query'      => [['taxonomy' => 'resource_type', 'field' => 'slug', 'terms' => 'image']],
      ]);
      if (!empty($images)):
      ?>
      <div class="gallery-grid" role="list" aria-label="Photo gallery">
        <?php foreach($images as $img): ?>
        <div class="gallery-item" role="listitem">
          <?php if(has_post_thumbnail($img->ID)):
            echo get_the_post_thumbnail($img->ID, 'large', ['alt' => esc_attr($img->post_title), 'loading' => 'lazy']);
          endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div style="text-align:center;padding:4rem 2rem;background:var(--clr-white);border-radius:var(--radius-xl);border:1px solid var(--clr-border);">
        <div style="margin-bottom:1rem;" aria-hidden="true"><?php echo wt_icon('image', 64, 'rgba(94,20,43,0.2)'); ?></div>
        <h3 style="font-family:var(--font-heading);font-size:1.25rem;font-weight:700;color:var(--clr-text);margin-bottom:.5rem;">Gallery coming soon</h3>
        <p style="color:var(--clr-text-muted);">Event photos, office photos, and client event highlights will appear here. Add images via Admin → Resources → Add New.</p>
      </div>
      <?php endif; ?>
    </div>

    <!-- Downloads Tab -->
    <div class="resource-panel" id="panel-downloads" role="tabpanel" aria-labelledby="rtab-downloads">
      <?php
      $pdfs = get_posts([
          'post_type'      => 'resource',
          'posts_per_page' => 20,
          'tax_query'      => [['taxonomy' => 'resource_type', 'field' => 'slug', 'terms' => 'pdf']],
      ]);
      ?>
      <div style="display:flex;flex-direction:column;gap:1.25rem;max-width:700px;">
        <?php if (!empty($pdfs)):
          foreach($pdfs as $pdf):
            $file_url  = get_post_meta($pdf->ID, '_resource_file_url', true);
            $file_size = get_post_meta($pdf->ID, '_resource_file_size', true);
          ?>
          <a href="<?php echo esc_url($file_url); ?>" class="pdf-download-card" target="_blank" rel="noopener noreferrer" aria-label="Download <?php echo esc_attr($pdf->post_title); ?>">
            <div class="pdf-icon" aria-hidden="true"><?php echo wt_icon('pdf', 24, '#5E142B'); ?></div>
            <div class="pdf-info">
              <div class="pdf-title"><?php echo esc_html($pdf->post_title); ?></div>
              <?php if($pdf->post_content): ?>
              <p class="pdf-desc"><?php echo wp_kses_post(wp_trim_words($pdf->post_content, 20, '…')); ?></p>
              <?php endif; ?>
              <div class="btn btn-outline btn-sm" style="display:inline-flex;align-items:center;gap:.4rem;">
                <?php echo wt_icon('download', 14, 'currentColor'); ?> Download PDF <?php if($file_size): ?>– <?php echo esc_html($file_size); ?><?php endif; ?>
              </div>
            </div>
          </a>
        <?php endforeach;
        else:
        // Placeholder download
        ?>
        <div class="pdf-download-card" style="cursor:default;">
          <div class="pdf-icon" aria-hidden="true"><?php echo wt_icon('pdf', 24, '#5E142B'); ?></div>
          <div class="pdf-info">
            <div class="pdf-title">Brokerage Structure – Wealth Tree Investments</div>
            <p class="pdf-desc">Complete breakdown of our fee structure, commission disclosures, and brokerage rates across all product categories. Full transparency as required by AMFI.</p>
            <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
              <span class="btn btn-outline btn-sm" style="opacity:.5;cursor:not-allowed;"><?php echo wt_icon('download', 14, 'currentColor'); ?> Upload via Admin Panel</span>
              <span style="font-size:.78rem;color:var(--clr-text-muted);">Go to Admin → Resources → Add New → File Type: PDF</span>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <p style="font-size:.85rem;color:var(--clr-text-muted);margin-top:1.5rem;">
        <?php echo wt_icon('file-text', 14, '#5E142B'); ?> <strong>Admin:</strong> Add downloadable PDFs by going to <a href="<?php echo esc_url(admin_url('post-new.php?post_type=resource')); ?>" style="color:var(--clr-primary);">Admin → Resources → Add New</a>, selecting file type "PDF", and pasting the file URL.
      </p>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="cta-banner section--sm">
  <div class="container">
    <div class="cta-inner">
      <div class="cta-text">
        <h2 class="cta-title">Have More Questions?</h2>
        <p class="cta-subtitle">Our advisors are happy to explain any financial concept or answer your questions.</p>
      </div>
      <div class="cta-actions">
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent btn-lg">Talk to an Advisor</a>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('calculators'))); ?>" class="btn btn-outline-white btn-lg">Try Calculators</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
