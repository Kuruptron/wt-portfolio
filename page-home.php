<?php
/**
 * Template Name: Home Page
 */
get_header();
?>

<!-- ============================================================
   HERO SECTION
   ============================================================ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="container">
    <div class="hero-grid">

      <!-- Hero Content -->
      <div class="hero-content">
        <div class="hero-badge" role="img" aria-label="AMFI Registered">
          <span class="hero-badge-dot" aria-hidden="true"></span>
          AMFI-Registered Mutual Fund Distributor
        </div>

        <h1 class="hero-title" id="hero-title">
          Build Lasting Wealth<br>with <span>Expert Guidance</span>
        </h1>

        <p class="hero-subtitle">
          Personalised financial planning, goal-based investing, and comprehensive wealth management — crafted for every stage of your journey. Serving clients from MG Road, Bangalore.
        </p>

        <div class="hero-actions">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent btn-lg">
            Get Started
            <?php echo wt_icon('arrow-right', 16, '#fff'); ?>
          </a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-outline-white btn-lg">
            Book Consultation
          </a>
        </div>

        <div class="hero-stats" role="list" aria-label="Key statistics">
          <div role="listitem">
            <div class="hero-stat-value">20+</div>
            <div class="hero-stat-label">Years Experience</div>
          </div>
          <div role="listitem">
            <div class="hero-stat-value">150+</div>
            <div class="hero-stat-label">Happy Clients</div>
          </div>
          <div role="listitem">
            <div class="hero-stat-value">₹350Cr+</div>
            <div class="hero-stat-label">Assets Managed</div>
          </div>
        </div>
      </div>

      <!-- Hero Visual — fixed layout so cards don't overlap -->
      <div class="hero-visual" aria-hidden="true">
        <div class="hero-card-stack">

          <!-- Top badge pill -->
          <div class="hero-pill">
            <?php echo wt_icon('growth', 14, '#fff'); ?>
            Monthly SIP from <strong>₹500 / month</strong>
          </div>

          <!-- Main white portfolio card -->
          <div class="hero-card-main">
            <div class="card-title">PORTFOLIO GROWTH</div>
            <div class="card-value">₹2.4 Cr</div>
            <div class="card-sub">Projected in 20 years @ ₹10,000/mo SIP</div>
            <div style="margin-top:1.25rem;">
              <div style="display:flex;justify-content:space-between;font-size:.8rem;color:var(--clr-text-muted);margin-bottom:.5rem;">
                <span>Invested</span><span>Returns</span>
              </div>
              <div style="height:8px;border-radius:4px;background:var(--clr-bg);overflow:hidden;">
                <div style="height:100%;width:40%;background:var(--clr-primary);border-radius:4px;float:left;"></div>
                <div style="height:100%;width:60%;background:var(--clr-accent);border-radius:0 4px 4px 0;float:left;"></div>
              </div>
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.4rem;">
                <span>₹24L invested</span><span>₹2Cr returns</span>
              </div>
            </div>
          </div>

          <!-- Bottom-right float card -->
          <div class="hero-float-card">
            <div class="hero-float-icon">
              <?php echo wt_icon('trending-up', 20, '#5E142B'); ?>
            </div>
            <div class="hero-float-text">
              <div class="label">Avg. Annual Return</div>
              <div class="value" style="color:var(--clr-primary)">12–15%</div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================================
   TRUST STRIP
   ============================================================ -->
<div class="trust-strip" role="complementary" aria-label="Trust indicators">
  <div class="container">
    <div class="trust-strip-inner">
      <div class="trust-item">
        <div class="trust-icon"><?php echo wt_icon('check-badge', 18, '#5E142B'); ?></div>
        SEBI / AMFI Registered
      </div>
      <div class="trust-item">
        <div class="trust-icon"><?php echo wt_icon('lock', 18, '#5E142B'); ?></div>
        100% Client Confidentiality
      </div>
      <div class="trust-item">
        <div class="trust-icon"><?php echo wt_icon('eye', 18, '#5E142B'); ?></div>
        Transparent Fee Structure
      </div>
      <div class="trust-item">
        <div class="trust-icon"><?php echo wt_icon('building', 18, '#5E142B'); ?></div>
        40+ Fund Houses
      </div>
      <div class="trust-item">
        <div class="trust-icon"><?php echo wt_icon('handshake', 18, '#5E142B'); ?></div>
        Long-term Partnership
      </div>
    </div>
  </div>
</div>

<!-- ============================================================
   ASSOCIATED WITH — Fund House Partners
   ============================================================ -->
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

<!-- ============================================================
   CORE VALUES
   ============================================================ -->
<section class="values-section section" aria-labelledby="values-title">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">Our Principles</span>
      <h2 class="section-title" id="values-title">Built on a Foundation of <span>Trust</span></h2>
      <p class="section-desc">Every recommendation we make is guided by four core principles that define how we serve our clients.</p>
    </div>

    <div class="grid-4" role="list" aria-label="Core values">
      <article class="value-card" role="listitem">
        <div class="value-icon"><?php echo wt_icon('eye', 28, '#5E142B'); ?></div>
        <h3 class="value-title">Transparency</h3>
        <p class="value-desc">No hidden charges or conflicts of interest. We disclose all fees, commissions, and product details upfront so you can make informed decisions.</p>
      </article>
      <article class="value-card" role="listitem">
        <div class="value-icon"><?php echo wt_icon('scale', 28, '#5E142B'); ?></div>
        <h3 class="value-title">Integrity</h3>
        <p class="value-desc">We recommend only what's genuinely best for your financial goals — not products that maximise our commissions.</p>
      </article>
      <article class="value-card" role="listitem">
        <div class="value-icon"><?php echo wt_icon('target', 28, '#5E142B'); ?></div>
        <h3 class="value-title">Accountability</h3>
        <p class="value-desc">We take ownership of every recommendation, track outcomes, and course-correct when market conditions change.</p>
      </article>
      <article class="value-card" role="listitem">
        <div class="value-icon"><?php echo wt_icon('leaf', 28, '#5E142B'); ?></div>
        <h3 class="value-title">Long-term Partnership</h3>
        <p class="value-desc">Wealth building is a journey, not a transaction. We're with you through every life stage — from first job to retirement.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============================================================
   SERVICES PREVIEW
   ============================================================ -->
<section class="services-section section" aria-labelledby="services-title">
  <div class="container">
    <div class="section-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;">
      <div>
        <span class="section-label">What We Offer</span>
        <h2 class="section-title" id="services-title">Our Financial <span>Services</span></h2>
        <p class="section-desc">Comprehensive wealth management solutions tailored to your unique life goals.</p>
      </div>
      <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>" class="btn btn-outline">View All Services</a>
    </div>

    <div class="grid-4" role="list" aria-label="Services">
      <article class="service-card" role="listitem">
        <div class="service-icon"><?php echo wt_icon('tax', 26, '#fff'); ?></div>
        <div>
          <h3 class="service-title">Tax Planning</h3>
          <p class="service-desc">Maximise savings through smart tax-efficient investment strategies, ELSS, PPF, and NPS planning.</p>
        </div>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#tax-planning" class="service-link">
          Learn more <?php echo wt_icon('arrow-right', 14, '#5E142B'); ?>
        </a>
      </article>
      <article class="service-card" role="listitem">
        <div class="service-icon"><?php echo wt_icon('graduation', 26, '#fff'); ?></div>
        <div>
          <h3 class="service-title">Family Financial Education</h3>
          <p class="service-desc">Empower your family with financial literacy — from budgeting basics to investment principles for every generation.</p>
        </div>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#financial-education" class="service-link">
          Learn more <?php echo wt_icon('arrow-right', 14, '#5E142B'); ?>
        </a>
      </article>
      <article class="service-card" role="listitem">
        <div class="service-icon"><?php echo wt_icon('compass', 26, '#fff'); ?></div>
        <div>
          <h3 class="service-title">Goal-Based Planning</h3>
          <p class="service-desc">Whether it's your child's education, home purchase, or dream vacation — we map every goal to the right investment.</p>
        </div>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#goal-planning" class="service-link">
          Learn more <?php echo wt_icon('arrow-right', 14, '#5E142B'); ?>
        </a>
      </article>
      <article class="service-card" role="listitem">
        <div class="service-icon"><?php echo wt_icon('shield', 26, '#fff'); ?></div>
        <div>
          <h3 class="service-title">Insurance Planning</h3>
          <p class="service-desc">Protect what matters most with comprehensive life, health, and income protection coverage solutions.</p>
        </div>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#insurance" class="service-link">
          Learn more <?php echo wt_icon('arrow-right', 14, '#5E142B'); ?>
        </a>
      </article>
    </div>
  </div>
</section>

<!-- ============================================================
   HOW IT WORKS
   ============================================================ -->
<section class="section" style="background:var(--clr-white);" aria-labelledby="how-title">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">The Process</span>
      <h2 class="section-title" id="how-title">How We <span>Work Together</span></h2>
      <p class="section-desc">A simple, structured process to get you from where you are to where you want to be.</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem;position:relative;" role="list" aria-label="Process steps">
      <?php
      $steps = [
        ['num'=>'01','icon'=>'phone-call','title'=>'Discovery Call','desc'=>'A free 30-minute consultation to understand your financial situation, goals, and concerns.'],
        ['num'=>'02','icon'=>'clipboard','title'=>'Financial Review','desc'=>'We analyse your portfolio, income, expenses, tax situation, and risk tolerance in detail.'],
        ['num'=>'03','icon'=>'file-text','title'=>'Custom Plan','desc'=>'A personalised financial roadmap covering investments, insurance, tax, and estate planning.'],
        ['num'=>'04','icon'=>'refresh','title'=>'Ongoing Review','desc'=>'Quarterly reviews to track progress, rebalance your portfolio, and adapt to life changes.'],
      ];
      foreach($steps as $step):
      ?>
      <div style="text-align:center;padding:2rem 1.5rem;background:var(--clr-bg);border-radius:var(--radius-lg);border:1px solid var(--clr-border);position:relative;" role="listitem">
        <div style="position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:var(--clr-primary);color:white;font-family:var(--font-heading);font-size:.7rem;font-weight:700;padding:.25rem .75rem;border-radius:var(--radius-full);letter-spacing:.06em;"><?php echo esc_html($step['num']); ?></div>
        <div style="width:56px;height:56px;background:rgba(94,20,43,.08);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
          <?php echo wt_icon($step['icon'], 24, '#5E142B'); ?>
        </div>
        <h3 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;color:var(--clr-text);margin-bottom:.5rem;"><?php echo esc_html($step['title']); ?></h3>
        <p style="font-size:.875rem;color:var(--clr-text-muted);line-height:1.6;"><?php echo esc_html($step['desc']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================================================
   CALCULATORS PREVIEW
   ============================================================ -->
<section class="calculators-preview section" aria-labelledby="calc-title">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label" style="color:var(--clr-accent);">Plan Smarter</span>
      <h2 class="section-title" id="calc-title" style="color:var(--clr-white);">Financial <span style="color:var(--clr-accent);">Calculators</span></h2>
      <p class="section-desc">See the power of compound interest and plan your financial goals with our interactive tools.</p>
    </div>

    <div class="grid-3" role="list" aria-label="Financial calculators">
      <?php
      $calcs = [
        ['icon'=>'sip','title'=>'SIP Calculator','desc'=>'Calculate how your monthly SIP investments grow over time with compounding.','tab'=>''],
        ['icon'=>'chart-pie','title'=>'Inflation Calculator','desc'=>'Understand how inflation erodes purchasing power and how much you actually need.','tab'=>'?tab=inflation'],
        ['icon'=>'retirement','title'=>'Retirement Calculator','desc'=>'Find out how much corpus you need to retire comfortably at your target age.','tab'=>'?tab=retirement'],
      ];
      $calc_page = esc_url(get_page_link(get_page_by_path('calculators')));
      foreach($calcs as $calc):
      ?>
      <a href="<?php echo $calc_page . $calc['tab']; ?>" class="calc-card" role="listitem" aria-label="Open <?php echo esc_attr($calc['title']); ?>">
        <div class="calc-card-icon" style="display:flex;align-items:center;justify-content:center;width:56px;height:56px;background:rgba(255,255,255,.15);border-radius:var(--radius-md);margin:0 auto 1rem;">
          <?php echo wt_icon($calc['icon'], 26, '#fff'); ?>
        </div>
        <h3 class="calc-card-title"><?php echo esc_html($calc['title']); ?></h3>
        <p class="calc-card-desc"><?php echo esc_html($calc['desc']); ?></p>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
      <a href="<?php echo esc_url(get_page_link(get_page_by_path('calculators'))); ?>" class="btn btn-outline-white btn-lg">
        View All Calculators <?php echo wt_icon('arrow-right', 16, '#fff'); ?>
      </a>
    </div>
  </div>
</section>

<!-- BLOG PREVIEW — hidden until blog content is ready
   To re-enable: uncomment this section and add Blog back to nav in header.php / footer.php
<?php /* BLOG PREVIEW START
<section class="blog-preview section" aria-labelledby="blog-title">
  ...
</section>
BLOG PREVIEW END */ ?>
-->

<!-- ============================================================
   TESTIMONIALS — Real clients from wealthtreeinvest.in
   ============================================================ -->
<section class="testimonials section" aria-labelledby="testimonials-title">
  <div class="container">
    <div class="section-header text-center">
      <span class="section-label">Client Stories</span>
      <h2 class="section-title" id="testimonials-title">What Our Clients <span>Say</span></h2>
      <p class="section-desc">Real stories from real clients who achieved their financial goals with our guidance.</p>
    </div>

    <?php
    // Use real testimonials from wealthtreeinvest.in
    $real_testimonials = [
      [
        'name'    => 'Arun D Souza SJ',
        'role'    => 'Finance Officer',
        'company' => "St Joseph's University, Bengaluru",
        'photo'   => 'https://www.wealthtreeinvest.in/Content/wealthtreeinvest.in/UploadedImage/RealImage/833Arun.jpg',
        'text'    => 'I have known Ms. Bindu N. Kumar of Wealthtree for more than eight years, and her service has been consistently outstanding. Her expertise in investments, coupled with her deep knowledge of financial products, has always guided us in making well-informed decisions. What stands out most is her approachability — she is always available for any assistance or guidance, no matter the time.',
      ],
      [
        'name'    => 'Joy Rodrigues',
        'role'    => 'Secretary & Treasurer',
        'company' => 'The Bangalore Jesuit Educational Society',
        'photo'   => 'https://www.wealthtreeinvest.in/Content/wealthtreeinvest.in/UploadedImage/RealImage/193Joy.jpg',
        'text'    => 'We have been associated with Wealthtree Investments for over a decade and remain very happy with their services. Bindu N Kumar is a multi-talented, dedicated professional who never says no to any task and often goes the extra mile. Thank you, Bindu, for patiently guiding us through the best ways to invest in such a clear, friendly, and practical manner.',
      ],
      [
        'name'    => 'Kavita Anand',
        'role'    => 'Client',
        'company' => 'Bangalore',
        'photo'   => 'https://www.wealthtreeinvest.in/Content/wealthtreeinvest.in/UploadedImage/RealImage/67Kavita.jpg',
        'text'    => 'Working with Bindu and the WealthTree team has been a truly rewarding experience. Her thoughtful guidance has helped both my daughters since the beginning of their earning journey and brought clarity and confidence to their financial planning. She has also been instrumental in helping my family choose schemes best suited to their individual needs.',
      ],
      [
        'name'    => 'Oormi Fotedar',
        'role'    => 'Engagement Head – IT',
        'company' => 'Bangalore',
        'photo'   => 'https://www.wealthtreeinvest.in/Content/wealthtreeinvest.in/UploadedImage/RealImage/333Oormi.jpg',
        'text'    => 'Thanks a lot for taking the time to walk me through the best way to invest. You explained everything in such a simple, friendly, and practical way that it made the whole process feel so much easier to understand. I genuinely feel more confident now about where to put my money and how to plan things better.',
      ],
      [
        'name'    => 'Sidhant Dayal',
        'role'    => 'IT Professional',
        'company' => 'Australian MNC, Bangalore',
        'photo'   => 'https://www.wealthtreeinvest.in/Content/wealthtreeinvest.in/UploadedImage/RealImage/916SidhantDayal.jpg',
        'text'    => 'I\'m extremely happy to share my positive experience with Wealth Tree. Bindu took the time to clearly explain the entire investment framework and long-term advantages of SIPs. With her expert guidance, my investments were channeled into the right funds, resulting in over 23% growth since 2024.',
      ],
      [
        'name'    => 'Saritha',
        'role'    => 'Investor',
        'company' => 'Bangalore',
        'photo'   => 'https://www.wealthtreeinvest.in/Content/wealthtreeinvest.in/UploadedImage/RealImage/194Saritha.jpg',
        'text'    => 'I am highly satisfied with the mutual fund investment services provided by Bindu. The portfolio is performing exceptionally well. What sets her apart is her dedication — providing weekly reports and timely reviews that keep me well-informed about my investments at all times.',
      ],
    ];
    ?>

    <!-- Testimonials grid — 3 per row, 2 rows = 6 shown -->
    <div class="testimonials-grid" role="list" aria-label="Client testimonials">
      <?php foreach($real_testimonials as $t): ?>
      <article class="testimonial-card" role="listitem">
        <!-- Author first -->
        <div class="testimonial-author">
          <img
            src="<?php echo esc_url($t['photo']); ?>"
            alt="<?php echo esc_attr($t['name']); ?>"
            width="44" height="44"
            style="width:44px;height:44px;border-radius:50%;object-fit:cover;flex-shrink:0;"
            loading="lazy"
            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
          >
          <div class="testimonial-avatar" style="display:none;" aria-hidden="true"><?php echo strtoupper(substr($t['name'],0,1)); ?></div>
          <div>
            <div class="testimonial-name"><?php echo esc_html($t['name']); ?></div>
            <div class="testimonial-role"><?php echo esc_html($t['role'] . ', ' . $t['company']); ?></div>
          </div>
        </div>
        <!-- Stars -->
        <div class="star-rating" aria-label="5 out of 5 stars">
          <?php for($i=0;$i<5;$i++) echo wt_icon('star',14,'#CF791B'); ?>
        </div>
        <!-- Quote mark -->
        <div class="testimonial-quote" aria-hidden="true">"</div>
        <!-- Text -->
        <blockquote class="testimonial-text"><?php echo esc_html($t['text']); ?></blockquote>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- "See more" link -->
    <div class="text-center" style="margin-top:2.5rem;">
      <a href="<?php echo esc_url(get_page_link(get_page_by_path('about'))); ?>" class="btn btn-outline">
        Read More Client Stories <?php echo wt_icon('arrow-right',14,'#5E142B'); ?>
      </a>
    </div>
  </div>
</section>

<!-- ============================================================
   CTA BANNER
   ============================================================ -->
<section class="cta-banner section--sm" aria-labelledby="cta-title">
  <div class="container">
    <div class="cta-inner">
      <div class="cta-text">
        <h2 class="cta-title" id="cta-title">Ready to Build Your Wealth?</h2>
        <p class="cta-subtitle">Take the first step today. Book a free consultation with our expert advisors.</p>
      </div>
      <div class="cta-actions">
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent btn-lg">Book Free Consultation</a>
        <a href="tel:+919880293753" class="btn btn-outline-white btn-lg">
          <?php echo wt_icon('phone',16,'#fff'); ?>
          +91 98802 93753
        </a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
