<?php
/**
 * Template Name: Services Page
 */
get_header();
?>

<div class="page-hero">
  <div class="container">
    <div class="page-hero-inner">
      <h1 class="page-hero-title">Our Financial Services</h1>
      <p class="page-hero-subtitle">Comprehensive wealth management solutions crafted for every stage of your financial journey.</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page">Services</span>
      </nav>
    </div>
  </div>
</div>

<!-- Services Intro -->
<section class="section--sm" style="background:var(--clr-white);">
  <div class="container">
    <div style="max-width:720px;margin-inline:auto;text-align:center;">
      <span class="section-label">What We Offer</span>
      <h2 class="section-title">Tailored Solutions for <span>Every Goal</span></h2>
      <p style="color:var(--clr-text-muted);font-size:1.05rem;line-height:1.8;">
        Whether you're just starting out or managing a complex portfolio, our services are designed to meet you where you are and take you where you want to be. Every service is personalised — no cookie-cutter advice.
      </p>
    </div>
  </div>
</section>

<?php
$services = [
  [
    'id'      => 'tax-planning',
    'icon'    => 'tax',
    'title'   => 'Tax Planning',
    'desc'    => 'Smart, legal tax minimisation strategies that keep more money in your pocket and optimise your investment returns simultaneously.',
    'detail'  => 'Tax planning is not just about filing returns — it\'s about making intelligent financial decisions throughout the year that reduce your tax burden. We help you leverage every available exemption and deduction.',
    'features' => ['ELSS fund recommendations for Section 80C benefits','PPF, NPS, and Sukanya Samriddhi optimisation','HRA, home loan, and education loan deductions','Capital gains tax planning (LTCG/STCG)','Tax-efficient portfolio restructuring','Old vs New tax regime analysis','Business income tax planning for self-employed'],
    'bg' => 'var(--clr-bg)',
  ],
  [
    'id'      => 'financial-education',
    'icon'    => 'graduation',
    'title'   => 'Family Financial Education',
    'desc'    => 'Empower your entire family — from teenagers to grandparents — with financial literacy that lasts a lifetime.',
    'detail'  => 'Financial education is the best investment you can make. We conduct personalised workshops, one-on-one coaching, and family financial reviews that build a culture of smart money management across generations.',
    'features' => ['Personalised financial literacy workshops','Budgeting and savings coaching for young adults','Investment basics for beginners','Joint family financial planning','Educating children about money management','Women and financial independence programs','Elder care financial planning'],
    'bg' => 'var(--clr-white)',
  ],
  [
    'id'      => 'goal-planning',
    'icon'    => 'compass',
    'title'   => 'Goal-Based Financial Planning',
    'desc'    => 'Every financial goal — big or small — deserves a dedicated plan. We map each aspiration to the right investment vehicle.',
    'detail'  => 'Goal-based planning is the heart of what we do. Instead of selling you products, we start with your goals — retirement, home purchase, children\'s education, emergency fund — and work backwards to build the right investment strategy.',
    'features' => ['Home purchase planning and down payment savings','Children\'s higher education corpus building','Emergency fund creation (6–12 months expenses)','Retirement corpus planning','Dream vacation and lifestyle goals','Wealth accumulation milestones','Annual savings and investment targets'],
    'bg' => 'var(--clr-bg)',
  ],
  [
    'id'      => 'insurance',
    'icon'    => 'shield',
    'title'   => 'Insurance Planning',
    'desc'    => 'Comprehensive risk coverage that protects your family\'s financial future from life\'s uncertainties.',
    'detail'  => 'Insurance is the foundation of any sound financial plan. We conduct a thorough needs analysis and recommend pure protection products — not investment-cum-insurance plans that deliver poor returns on both fronts.',
    'features' => ['Pure term life insurance planning','Health insurance selection and optimisation','Critical illness and disability cover','Personal accident insurance','Home and property insurance','Business liability and key man insurance','Annual insurance portfolio review'],
    'bg' => 'var(--clr-white)',
  ],
  [
    'id'      => 'wealth-management',
    'icon'    => 'briefcase',
    'title'   => 'Wealth Management',
    'desc'    => 'Sophisticated portfolio management for building and preserving significant wealth across asset classes.',
    'detail'  => 'For clients with larger portfolios, we offer a comprehensive wealth management service that spans equity mutual funds, debt funds, ETFs, gold, and other asset classes — with continuous monitoring and rebalancing.',
    'features' => ['Customised asset allocation strategy','Equity, debt, and hybrid fund selection','Portfolio risk assessment and rebalancing','Consolidated portfolio reporting','Tax harvesting and loss booking','Alternative investment guidance','Regular performance benchmarking'],
    'bg' => 'var(--clr-bg)',
  ],
  [
    'id'      => 'investment-planning',
    'icon'    => 'trending-up',
    'title'   => 'Investment Planning',
    'desc'    => 'Disciplined, diversified investment strategies that match your risk profile, timeline, and return expectations.',
    'detail'  => 'We create investment plans grounded in evidence-based research and your personal risk tolerance. Whether you prefer aggressive equity exposure or conservative debt instruments, we find the right balance for your situation.',
    'features' => ['Risk profiling and tolerance assessment','SIP strategy and fund selection','Lumpsum investment planning','Debt vs equity allocation optimisation','Sector and thematic fund guidance','Index fund and ETF portfolio building','Regular portfolio review and rebalancing'],
    'bg' => 'var(--clr-white)',
  ],
  [
    'id'      => 'retirement',
    'icon'    => 'umbrella',
    'title'   => 'Retirement Planning',
    'desc'    => 'Build the corpus you need to retire on your own terms — with income security for the rest of your life.',
    'detail'  => 'Retirement planning requires a dual focus: accumulating a sufficient corpus during your working years and then managing that corpus for income during retirement. We help with both phases comprehensively.',
    'features' => ['Retirement corpus calculation with inflation adjustment','NPS, EPF, and PPF optimisation','Systematic Withdrawal Plan (SWP) for retirement income','Annuity and pension product selection','Early retirement planning (FIRE strategy)','Post-retirement investment management','Healthcare cost provisioning'],
    'bg' => 'var(--clr-bg)',
  ],
  [
    'id'      => 'estate-planning',
    'icon'    => 'building',
    'title'   => 'Estate Planning',
    'desc'    => 'Ensure your wealth reaches the right people at the right time — with minimal friction and maximum clarity.',
    'detail'  => 'Estate planning is often overlooked but is critical to protecting your legacy. We help you establish a clear will, identify nominees correctly, and structure your assets to minimise legal complications for your heirs.',
    'features' => ['Will creation and review guidance','Nominee designation review across all investments','Joint account and succession planning','Trust formation guidance for HNI clients','Cross-generation wealth transfer strategy','Minimising estate settlement complications','Regular estate plan review and updates'],
    'bg' => 'var(--clr-white)',
  ],
];
?>

<div style="padding-bottom:4rem;">
  <?php foreach($services as $svc): ?>
  <section id="<?php echo esc_attr($svc['id']); ?>" style="background:<?php echo $svc['bg']; ?>;padding-block:clamp(3rem,8vw,5rem);" aria-labelledby="<?php echo esc_attr($svc['id']); ?>-title">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;" class="service-detail-grid">
        <div>
          <div style="width:72px;height:72px;background:var(--clr-primary);border-radius:var(--radius-lg);display:flex;align-items:center;justify-content:center;margin-bottom:1.5rem;" aria-hidden="true"><?php echo wt_icon($svc['icon'], 32, '#fff'); ?></div>
          <h2 id="<?php echo esc_attr($svc['id']); ?>-title" style="font-family:var(--font-heading);font-size:clamp(1.5rem,3vw,2rem);font-weight:800;color:var(--clr-text);margin-bottom:.875rem;"><?php echo esc_html($svc['title']); ?></h2>
          <p style="font-size:1.1rem;color:var(--clr-text-muted);line-height:1.7;margin-bottom:1rem;font-weight:500;"><?php echo esc_html($svc['desc']); ?></p>
          <p style="color:var(--clr-text-muted);line-height:1.8;margin-bottom:2rem;"><?php echo esc_html($svc['detail']); ?></p>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-primary">
            Enquire About This Service →
          </a>
        </div>
        <div style="background:var(--clr-white);border-radius:var(--radius-xl);padding:2rem;box-shadow:var(--shadow-md);border:1px solid var(--clr-border);">
          <h3 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;color:var(--clr-text);margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:2px solid var(--clr-primary);">What's Included</h3>
          <ul class="service-features" aria-label="Service features">
            <?php foreach($svc['features'] as $feat): ?>
            <li class="service-feature-item"><?php echo esc_html($feat); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <?php endforeach; ?>
</div>

<style>
@media (max-width: 768px) {
  .service-detail-grid { grid-template-columns: 1fr !important; gap: 2rem !important; }
}
</style>

<!-- CTA -->
<section class="cta-banner section--sm">
  <div class="container">
    <div class="cta-inner">
      <div class="cta-text">
        <h2 class="cta-title">Not Sure Which Service You Need?</h2>
        <p class="cta-subtitle">Book a free consultation and we'll help you figure out the right starting point.</p>
      </div>
      <div class="cta-actions">
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent btn-lg">Book Free Consultation</a>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('calculators'))); ?>" class="btn btn-outline-white btn-lg">Try Our Calculators</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
