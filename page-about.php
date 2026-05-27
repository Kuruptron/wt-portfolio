<?php
/**
 * Template Name: About Page
 */
get_header();
?>

<div class="page-hero">
  <div class="container">
    <div class="page-hero-inner">
      <h1 class="page-hero-title">About Wealth Tree Investments</h1>
      <p class="page-hero-subtitle">A trusted partner in your financial journey — built on expertise, guided by integrity.</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page">About Us</span>
      </nav>
    </div>
  </div>
</div>

<!-- Company Story + Founder -->
<section class="section" style="background:var(--clr-white);" aria-labelledby="story-title">
  <div class="container">
    <div class="about-story">

      <!-- Founder Photo Column -->
      <div class="about-photo-col">

        <!-- Photo with decorative maroon offset accent -->
        <div class="about-image-frame">
          <div class="about-image-wrap">
            <?php
            $photo_file = get_stylesheet_directory() . '/assets/images/bindu-kumar.jpg';
            $photo_url  = get_stylesheet_directory_uri() . '/assets/images/bindu-kumar.jpg';
            if (file_exists($photo_file)):
            ?>
            <img src="<?php echo esc_url($photo_url); ?>"
                 alt="Bindu N Kumar – Founder, Wealth Tree Investments"
                 loading="eager">
            <?php else: ?>
            <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--clr-primary) 0%,#7D1D3B 100%);display:flex;align-items:center;justify-content:center;">
              <div style="text-align:center;color:white;padding:2rem;">
                <div style="margin-bottom:1rem;" aria-hidden="true"><?php echo wt_icon('leaf', 80, 'rgba(255,255,255,0.6)'); ?></div>
                <div style="font-family:var(--font-heading);font-size:1.4rem;font-weight:800;">Bindu N Kumar</div>
                <div style="font-size:.85rem;opacity:.7;margin-top:.4rem;">Founder, Wealth Tree Investments</div>
              </div>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Name / credentials card below photo -->
        <div class="about-image-caption">
          <div class="about-caption-header">
            <div>
              <div class="about-image-caption-name">Bindu N Kumar</div>
              <div class="about-image-caption-role">Founder &amp; Principal Advisor</div>
            </div>
            <div class="about-caption-years" aria-label="20+ years of experience">
              <div class="about-caption-years-num">20+</div>
              <div class="about-caption-years-lbl">Years</div>
            </div>
          </div>
          <div class="about-cred-tags">
            <span class="about-cred-tag"><?php echo wt_icon('check-badge', 13, '#5E142B'); ?> AMFI Registered</span>
            <span class="about-cred-tag"><?php echo wt_icon('graduation', 13, '#5E142B'); ?> MBA Finance</span>
            <span class="about-cred-tag"><?php echo wt_icon('briefcase', 13, '#5E142B'); ?> Bangalore</span>
          </div>
        </div>

      </div>

      <!-- Story & Founder Bio -->
      <div>
        <span class="section-label">Our Story</span>
        <h2 class="section-title" id="story-title">Rooted in Trust, <span>Growing with You</span></h2>

        <p style="color:var(--clr-text-muted);line-height:1.8;margin-bottom:1.25rem;">
          Wealth Tree Investments was founded by <strong style="color:var(--clr-text);">Bindu N Kumar</strong> — an AMFI-registered mutual fund distributor with over 20 years of experience in the financial industry. A BCom and MBA graduate with a career spanning ICICI Prudential AMC, Franklin Templeton, and SPA Capital Services Ltd., Bindu established Wealth Tree in 2018 with one mission: to make quality financial advice accessible to every Indian family, not just the privileged few.
        </p>
        <p style="color:var(--clr-text-muted);line-height:1.8;margin-bottom:1.25rem;">
          Based at the heart of Bangalore's business district on MG Road, Wealth Tree offers deeply personalised guidance — from SIP planning and tax optimisation to retirement and estate planning — always grounded in transparency, integrity, and a genuine commitment to each client's long-term wellbeing.
        </p>
        <p style="color:var(--clr-text-muted);line-height:1.8;margin-bottom:2rem;">
          We have guided hundreds of clients — from young professionals starting their first SIP to families planning multi-generational wealth transfer — through every market cycle with calm, evidence-based advice.
        </p>

        <div style="display:flex;gap:2rem;flex-wrap:wrap;margin-bottom:2rem;">
          <?php
          $stats = [
            ['value'=>'150+', 'label'=>'Happy Clients'],
            ['value'=>'₹350Cr+','label'=>'AUM Managed'],
            ['value'=>'40+',  'label'=>'Fund Houses'],
            ['value'=>'20+',  'label'=>'Years Experience'],
          ];
          foreach($stats as $s):
          ?>
          <div style="text-align:center;min-width:80px;">
            <div style="font-family:var(--font-heading);font-size:1.75rem;font-weight:800;color:var(--clr-primary);line-height:1;"><?php echo esc_html($s['value']); ?></div>
            <div style="font-size:.78rem;color:var(--clr-text-muted);margin-top:.25rem;"><?php echo esc_html($s['label']); ?></div>
          </div>
          <?php endforeach; ?>
        </div>

        <a href="https://www.linkedin.com/in/bindu-n-kumar-01882229b/"
           target="_blank" rel="noopener noreferrer"
           class="btn btn-primary"
           style="display:inline-flex;align-items:center;gap:.5rem;">
          <?php echo wt_icon('linkedin', 18, '#fff'); ?>
          Connect with Bindu on LinkedIn
        </a>
      </div>

    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="section" style="background:var(--clr-bg);" aria-labelledby="mission-title">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">Our Purpose</span>
      <h2 class="section-title" id="mission-title">Mission & <span>Vision</span></h2>
    </div>
    <div class="grid-2" style="gap:2rem;">
      <div style="background:var(--clr-white);border-radius:var(--radius-xl);padding:2.5rem;border:1px solid var(--clr-border);box-shadow:var(--shadow-sm);">
        <div style="width:56px;height:56px;background:var(--clr-primary);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;" aria-hidden="true"><?php echo wt_icon('target', 26, '#fff'); ?></div>
        <h3 style="font-family:var(--font-heading);font-size:1.3rem;font-weight:700;color:var(--clr-text);margin-bottom:.75rem;">Our Mission</h3>
        <p style="color:var(--clr-text-muted);line-height:1.8;">
          To empower every client with transparent, personalised financial guidance that transforms their relationship with money — from anxiety to confidence, from chaos to clarity, from uncertainty to security.
        </p>
      </div>
      <div style="background:var(--clr-primary);border-radius:var(--radius-xl);padding:2.5rem;">
        <div style="width:56px;height:56px;background:rgba(255,255,255,.15);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;" aria-hidden="true"><?php echo wt_icon('star', 26, '#fff'); ?></div>
        <h3 style="font-family:var(--font-heading);font-size:1.3rem;font-weight:700;color:var(--clr-white);margin-bottom:.75rem;">Our Vision</h3>
        <p style="color:rgba(255,255,255,.8);line-height:1.8;">
          To be the most trusted financial partner for 10,000 Indian families — helping them achieve financial freedom, leave meaningful legacies, and live life on their own terms.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="section" id="why-us" style="background:var(--clr-white);" aria-labelledby="why-title">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">The Wealth Tree Difference</span>
      <h2 class="section-title" id="why-title">Why Clients <span>Choose Us</span></h2>
      <p class="section-desc">What sets us apart is not just what we know — it's how we care about your outcomes.</p>
    </div>

    <div class="why-grid" role="list" aria-label="Reasons to choose us">
      <?php
      $reasons = [
        ['icon'=>'check-badge','title'=>'AMFI Registered','desc'=>'We are a registered mutual fund distributor under AMFI — operating within the full regulatory framework to protect your interests.'],
        ['icon'=>'eye','title'=>'100% Transparent','desc'=>'Full disclosure of all fees, commissions, and product terms. No hidden charges. No conflicts of interest. What you see is what you get.'],
        ['icon'=>'target','title'=>'Goal-First Approach','desc'=>'Every recommendation starts with your goals — not with products we want to sell. Your success is the only metric that matters to us.'],
        ['icon'=>'chart-pie','title'=>'Holistic Planning','desc'=>'We look at your complete financial picture — income, expenses, taxes, insurance, investments, and estate — not just one piece.'],
        ['icon'=>'refresh','title'=>'Regular Reviews','desc'=>'Quarterly portfolio reviews and annual financial health checks ensure your plan stays on track as life evolves.'],
        ['icon'=>'handshake','title'=>'Long-term Relationship','desc'=>'We are not transaction-oriented. We build relationships that span decades — through market cycles, life milestones, and beyond.'],
      ];
      foreach($reasons as $r):
      ?>
      <article class="why-card" role="listitem">
        <div class="why-icon" aria-hidden="true"><?php echo wt_icon($r['icon'], 22, '#5E142B'); ?></div>
        <h3 class="why-title"><?php echo esc_html($r['title']); ?></h3>
        <p class="why-desc"><?php echo esc_html($r['desc']); ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Associated With -->
<section class="partners-section" aria-label="Fund houses we are associated with">
  <div class="container">
    <p class="partners-label">Associated With</p>
    <div class="partners-grid" role="list" aria-label="Associated fund houses">
      <?php
      $partners = [
        ['file' => 'partner-1.jpg',  'name' => 'PGIM India Mutual Fund'],
        ['file' => 'partner-2.jpg',  'name' => 'Canara Robeco Mutual Fund'],
        ['file' => 'partner-3.jpg',  'name' => 'DSP Mutual Fund'],
        ['file' => 'partner-4.jpg',  'name' => 'Edelweiss Mutual Fund'],
        ['file' => 'partner-5.jpg',  'name' => 'Franklin Templeton Investments'],
        ['file' => 'partner-6.jpg',  'name' => 'HDFC Mutual Fund'],
        ['file' => 'partner-7.jpg',  'name' => 'HSBC Global Asset Management'],
        ['file' => 'partner-8.jpg',  'name' => 'UTI Mutual Fund'],
        ['file' => 'partner-9.jpg',  'name' => 'Mirae Asset Mutual Fund'],
        ['file' => 'partner-10.jpg', 'name' => 'IDFC Mutual Fund'],
        ['file' => 'partner-11.jpg', 'name' => 'Invesco Mutual Fund'],
        ['file' => 'partner-12.jpg', 'name' => 'ICICI Prudential Mutual Fund'],
        ['file' => 'partner-13.jpg', 'name' => 'Bandhan Mutual Fund'],
      ];
      $base = get_stylesheet_directory_uri() . '/assets/images/partners/';
      foreach ($partners as $p):
      ?>
      <div class="partner-logo" role="listitem" title="<?php echo esc_attr($p['name']); ?>">
        <img src="<?php echo esc_url($base . $p['file']); ?>"
             alt="<?php echo esc_attr($p['name']); ?>"
             loading="lazy"
             width="130" height="44">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-banner section--sm">
  <div class="container">
    <div class="cta-inner">
      <div class="cta-text">
        <h2 class="cta-title">Ready to Meet Your Advisor?</h2>
        <p class="cta-subtitle">Schedule a free consultation with our team today.</p>
      </div>
      <div class="cta-actions">
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent btn-lg">Book Free Consultation</a>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>" class="btn btn-outline-white btn-lg">View Services</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
