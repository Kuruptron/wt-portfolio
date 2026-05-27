<?php
/**
 * Template Name: Calculators Page
 */
get_header();
?>

<div class="page-hero" aria-labelledby="calc-page-title">
  <div class="container">
    <div class="page-hero-inner">
      <h1 class="page-hero-title" id="calc-page-title">Financial Calculators</h1>
      <p class="page-hero-subtitle">Plan smarter with our interactive tools. All calculations are illustrative and based on assumed rates.</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page">Calculators</span>
      </nav>
    </div>
  </div>
</div>

<section class="calculators-page section" aria-label="Financial calculators">
  <div class="container">

    <!-- Calculator Tabs -->
    <div class="calculator-tabs" role="tablist" aria-label="Calculator types">
      <button class="calc-tab active" role="tab" aria-selected="true"  aria-controls="panel-sip"       id="tab-sip"       data-tab="sip"><?php echo wt_icon('sip', 16, 'currentColor'); ?> SIP</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-lumpsum"    id="tab-lumpsum"   data-tab="lumpsum"><?php echo wt_icon('wallet', 16, 'currentColor'); ?> Lumpsum</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-inflation"  id="tab-inflation" data-tab="inflation"><?php echo wt_icon('chart-bar', 16, 'currentColor'); ?> Inflation</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-retirement" id="tab-retirement" data-tab="retirement"><?php echo wt_icon('umbrella', 16, 'currentColor'); ?> Retirement</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-education"  id="tab-education" data-tab="education"><?php echo wt_icon('graduation', 16, 'currentColor'); ?> Education</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-wedding"    id="tab-wedding"   data-tab="wedding"><?php echo wt_icon('heart', 16, 'currentColor'); ?> Wedding</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-vacation"   id="tab-vacation"  data-tab="vacation"><?php echo wt_icon('globe', 16, 'currentColor'); ?> Vacation</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-step-up"    id="tab-step-up"   data-tab="step-up"><?php echo wt_icon('trending-up', 16, 'currentColor'); ?> Step-Up SIP</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-lp-sip"     id="tab-lp-sip"    data-tab="lp-sip"><?php echo wt_icon('hourglass', 16, 'currentColor'); ?> Limited SIP</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-life-ins"   id="tab-life-ins"  data-tab="life-ins"><?php echo wt_icon('shield', 16, 'currentColor'); ?> Life Cover</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-loan-sip"   id="tab-loan-sip"  data-tab="loan-sip"><?php echo wt_icon('building', 16, 'currentColor'); ?> Loan vs SIP</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-emi"        id="tab-emi"       data-tab="emi"><?php echo wt_icon('calculator', 16, 'currentColor'); ?> EMI</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-dream-car"  id="tab-dream-car" data-tab="dream-car"><?php echo wt_icon('car', 16, 'currentColor'); ?> Dream Car</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-delay"      id="tab-delay"     data-tab="delay"><?php echo wt_icon('coins', 16, 'currentColor'); ?> Cost of Delay</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-bday"       id="tab-bday"      data-tab="bday"><?php echo wt_icon('award', 16, 'currentColor'); ?> Birthday SIP</button>
      <button class="calc-tab"        role="tab" aria-selected="false" aria-controls="panel-swp"        id="tab-swp"       data-tab="swp"><?php echo wt_icon('chart-pie', 16, 'currentColor'); ?> SWP</button>
    </div>

    <!-- ── SIP Calculator ── -->
    <div class="calculator-panel active" id="panel-sip" role="tabpanel" aria-labelledby="tab-sip">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">SIP Calculator</h2>
            <p class="calc-subtitle">Calculate the future value of your monthly SIP investments.</p>

            <div class="form-group">
              <label class="form-label" for="sip-amount">
                Monthly Investment
                <span class="form-label-value" id="sip-amount-display">₹5,000</span>
              </label>
              <input type="range" class="range-slider" id="sip-amount" min="500" max="100000" step="500" value="5000"
                     aria-valuemin="500" aria-valuemax="100000" aria-valuenow="5000" aria-valuetext="₹5,000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;">
                <span>₹500</span><span>₹1,00,000</span>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="sip-rate">
                Expected Annual Return
                <span class="form-label-value" id="sip-rate-display">12%</span>
              </label>
              <input type="range" class="range-slider" id="sip-rate" min="4" max="30" step="0.5" value="12"
                     aria-valuemin="4" aria-valuemax="30" aria-valuenow="12">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;">
                <span>4%</span><span>30%</span>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="sip-years">
                Investment Period
                <span class="form-label-value" id="sip-years-display">10 years</span>
              </label>
              <input type="range" class="range-slider" id="sip-years" min="1" max="40" step="1" value="10"
                     aria-valuemin="1" aria-valuemax="40" aria-valuenow="10">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;">
                <span>1 yr</span><span>40 yrs</span>
              </div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * This is an illustrative calculation. Actual returns may vary. Mutual Fund investments are subject to market risks.
            </p>
          </div>

          <div class="calc-results" aria-live="polite" aria-label="SIP calculation results">
            <div class="result-label">TOTAL CORPUS</div>
            <div class="result-value" id="sip-total">₹11.6L</div>
            <div class="result-sub">Future value at maturity</div>

            <div class="donut-chart-wrap" aria-hidden="true">
              <svg class="donut-chart" viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="18"/>
                <circle id="sip-donut-returns" cx="60" cy="60" r="50" fill="none" stroke="#CF791B" stroke-width="18"
                        stroke-dasharray="0 314.16" stroke-linecap="round"/>
                <circle id="sip-donut-invested" cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="18"
                        stroke-dasharray="0 314.16" stroke-linecap="round" stroke-dashoffset="0"/>
              </svg>
              <div class="donut-center">
                <span class="donut-center-label">Growth</span>
                <span class="donut-center-value" id="sip-growth-pct">–</span>
              </div>
            </div>

            <div class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:rgba(255,255,255,.6);margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Amount Invested
                </span>
                <span class="result-row-value" id="sip-invested">₹6.0L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#CF791B;margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Estimated Returns
                </span>
                <span class="result-row-value" id="sip-returns">₹5.6L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row" style="font-size:.95rem;">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Value</span>
                <span class="result-row-value" id="sip-total-2" style="font-size:1.1rem;">₹11.6L</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Your SIP Today →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Lumpsum Calculator ── -->
    <div class="calculator-panel" id="panel-lumpsum" role="tabpanel" aria-labelledby="tab-lumpsum">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Lumpsum Calculator</h2>
            <p class="calc-subtitle">Calculate growth of a one-time lump sum investment.</p>

            <div class="form-group">
              <label class="form-label" for="ls-amount">
                Investment Amount
                <span class="form-label-value" id="ls-amount-display">₹1,00,000</span>
              </label>
              <input type="range" class="range-slider" id="ls-amount" min="10000" max="10000000" step="10000" value="100000">
            </div>

            <div class="form-group">
              <label class="form-label" for="ls-rate">
                Expected Annual Return
                <span class="form-label-value" id="ls-rate-display">12%</span>
              </label>
              <input type="range" class="range-slider" id="ls-rate" min="4" max="30" step="0.5" value="12">
            </div>

            <div class="form-group">
              <label class="form-label" for="ls-years">
                Investment Period
                <span class="form-label-value" id="ls-years-display">10 years</span>
              </label>
              <input type="range" class="range-slider" id="ls-years" min="1" max="40" step="1" value="10">
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * Illustrative only. Actual returns depend on fund performance and market conditions.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">MATURITY VALUE</div>
            <div class="result-value" id="ls-total">₹3.1L</div>
            <div class="result-sub">Future value at maturity</div>

            <div class="donut-chart-wrap" aria-hidden="true">
              <svg class="donut-chart" viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="18"/>
                <circle id="ls-donut-returns" cx="60" cy="60" r="50" fill="none" stroke="#CF791B" stroke-width="18"
                        stroke-dasharray="0 314.16" stroke-linecap="round"/>
                <circle id="ls-donut-invested" cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="18"
                        stroke-dasharray="0 314.16" stroke-linecap="round"/>
              </svg>
              <div class="donut-center">
                <span class="donut-center-label">Growth</span>
                <span class="donut-center-value" id="ls-growth-pct">–</span>
              </div>
            </div>

            <div class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Amount Invested</span>
                <span class="result-row-value" id="ls-invested">₹1.0L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Estimated Returns</span>
                <span class="result-row-value" id="ls-returns">₹2.1L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Value</span>
                <span class="result-row-value" id="ls-total-2" style="font-size:1.1rem;">₹3.1L</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Invest a Lumpsum Today →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Inflation Calculator ── -->
    <div class="calculator-panel" id="panel-inflation" role="tabpanel" aria-labelledby="tab-inflation">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Inflation Calculator</h2>
            <p class="calc-subtitle">Understand how inflation erodes the purchasing power of your money over time.</p>

            <div class="form-group">
              <label class="form-label" for="inf-amount">
                Current Amount / Expense
                <span class="form-label-value" id="inf-amount-display">₹50,000</span>
              </label>
              <input type="range" class="range-slider" id="inf-amount" min="1000" max="5000000" step="1000" value="50000">
            </div>

            <div class="form-group">
              <label class="form-label" for="inf-rate">
                Expected Inflation Rate
                <span class="form-label-value" id="inf-rate-display">6%</span>
              </label>
              <input type="range" class="range-slider" id="inf-rate" min="2" max="15" step="0.5" value="6">
            </div>

            <div class="form-group">
              <label class="form-label" for="inf-years">
                Years in Future
                <span class="form-label-value" id="inf-years-display">10 years</span>
              </label>
              <input type="range" class="range-slider" id="inf-years" min="1" max="40" step="1" value="10">
            </div>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">FUTURE COST</div>
            <div class="result-value" id="inf-future">₹89,542</div>
            <div class="result-sub" id="inf-desc">What ₹50,000 today will cost in 10 years</div>

            <div style="margin:1.5rem 0;padding:1.5rem;background:rgba(255,255,255,.08);border-radius:var(--radius-lg);">
              <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
                <div style="flex:1;text-align:center;">
                  <div style="font-size:.7rem;color:rgba(255,255,255,.55);margin-bottom:.25rem;">TODAY</div>
                  <div style="font-family:var(--font-heading);font-size:1.2rem;font-weight:700;" id="inf-now-val">₹50,000</div>
                </div>
                <div style="font-size:1.5rem;" aria-hidden="true">→</div>
                <div style="flex:1;text-align:center;">
                  <div style="font-size:.7rem;color:rgba(255,255,255,.55);margin-bottom:.25rem;">IN FUTURE</div>
                  <div style="font-family:var(--font-heading);font-size:1.2rem;font-weight:700;color:var(--clr-accent);" id="inf-future-val">₹89,542</div>
                </div>
              </div>
              <div style="height:6px;background:rgba(255,255,255,.15);border-radius:3px;overflow:hidden;">
                <div id="inf-bar" style="height:100%;background:var(--clr-accent);border-radius:3px;transition:width 0.5s ease;width:56%;"></div>
              </div>
              <div style="font-size:.75rem;color:rgba(255,255,255,.5);margin-top:.5rem;text-align:center;" id="inf-pct-text">Purchasing power reduced by 44%</div>
            </div>

            <div class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Current Value</span>
                <span class="result-row-value" id="inf-current-row">₹50,000</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Inflation Erosion</span>
                <span class="result-row-value" id="inf-erosion" style="color:var(--clr-accent);">₹39,542</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Required in Future</span>
                <span class="result-row-value" id="inf-required" style="font-size:1.1rem;">₹89,542</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Beat Inflation – Invest Now →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Retirement Calculator ── -->
    <div class="calculator-panel" id="panel-retirement" role="tabpanel" aria-labelledby="tab-retirement">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Retirement Calculator</h2>
            <p class="calc-subtitle">Find out how much you need to save monthly to retire comfortably.</p>

            <div class="form-group">
              <label class="form-label" for="ret-age">
                Current Age
                <span class="form-label-value" id="ret-age-display">30 years</span>
              </label>
              <input type="range" class="range-slider" id="ret-age" min="20" max="60" step="1" value="30">
            </div>

            <div class="form-group">
              <label class="form-label" for="ret-retire-age">
                Retirement Age
                <span class="form-label-value" id="ret-retire-age-display">60 years</span>
              </label>
              <input type="range" class="range-slider" id="ret-retire-age" min="45" max="70" step="1" value="60">
            </div>

            <div class="form-group">
              <label class="form-label" for="ret-monthly">
                Monthly Expenses Today
                <span class="form-label-value" id="ret-monthly-display">₹50,000</span>
              </label>
              <input type="range" class="range-slider" id="ret-monthly" min="10000" max="500000" step="5000" value="50000">
            </div>

            <div class="form-group">
              <label class="form-label" for="ret-inflation">
                Expected Inflation Rate
                <span class="form-label-value" id="ret-inflation-display">6%</span>
              </label>
              <input type="range" class="range-slider" id="ret-inflation" min="3" max="12" step="0.5" value="6">
            </div>

            <div class="form-group">
              <label class="form-label" for="ret-return">
                Expected Return on Investments
                <span class="form-label-value" id="ret-return-display">12%</span>
              </label>
              <input type="range" class="range-slider" id="ret-return" min="6" max="20" step="0.5" value="12">
            </div>

            <div class="form-group">
              <label class="form-label" for="ret-life">
                Life Expectancy
                <span class="form-label-value" id="ret-life-display">85 years</span>
              </label>
              <input type="range" class="range-slider" id="ret-life" min="70" max="100" step="1" value="85">
            </div>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">REQUIRED CORPUS</div>
            <div class="result-value" id="ret-corpus">₹8.5 Cr</div>
            <div class="result-sub">Total retirement fund needed</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Years to Retirement</span>
                <span class="result-row-value" id="ret-years-to">30 yrs</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Monthly Expense at Retirement</span>
                <span class="result-row-value" id="ret-monthly-at">₹2.87L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Monthly SIP Required</span>
                <span class="result-row-value" id="ret-sip-needed" style="color:var(--clr-accent);font-size:1.1rem;">₹12,500</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Required Corpus</span>
                <span class="result-row-value" id="ret-corpus-2" style="font-size:1.1rem;">₹8.5 Cr</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Plan Your Retirement →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Education Calculator ── -->
    <div class="calculator-panel" id="panel-education" role="tabpanel" aria-labelledby="tab-education">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Education Planning Calculator</h2>
            <p class="calc-subtitle">Calculate how much to save for your child's higher education.</p>

            <div class="form-group">
              <label class="form-label" for="edu-cost">
                Current Education Cost
                <span class="form-label-value" id="edu-cost-display">₹10,00,000</span>
              </label>
              <input type="range" class="range-slider" id="edu-cost" min="100000" max="20000000" step="100000" value="1000000">
            </div>

            <div class="form-group">
              <label class="form-label" for="edu-years">
                Years Until Education
                <span class="form-label-value" id="edu-years-display">15 years</span>
              </label>
              <input type="range" class="range-slider" id="edu-years" min="1" max="20" step="1" value="15">
            </div>

            <div class="form-group">
              <label class="form-label" for="edu-inflation">
                Education Inflation Rate
                <span class="form-label-value" id="edu-inflation-display">8%</span>
              </label>
              <input type="range" class="range-slider" id="edu-inflation" min="4" max="15" step="0.5" value="8">
            </div>

            <div class="form-group">
              <label class="form-label" for="edu-return">
                Expected Return on SIP
                <span class="form-label-value" id="edu-return-display">12%</span>
              </label>
              <input type="range" class="range-slider" id="edu-return" min="6" max="20" step="0.5" value="12">
            </div>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">EDUCATION CORPUS NEEDED</div>
            <div class="result-value" id="edu-corpus">₹31.7L</div>
            <div class="result-sub">Future cost of education</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Current Cost</span>
                <span class="result-row-value" id="edu-current-cost">₹10L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Inflation Impact</span>
                <span class="result-row-value" id="edu-inflation-impact" style="color:var(--clr-accent);">₹21.7L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Monthly SIP Required</span>
                <span class="result-row-value" id="edu-sip" style="color:var(--clr-accent);font-size:1.1rem;">₹6,800</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Corpus</span>
                <span class="result-row-value" id="edu-total" style="font-size:1.1rem;">₹31.7L</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Education Plan →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Wedding Calculator ── -->
    <div class="calculator-panel" id="panel-wedding" role="tabpanel" aria-labelledby="tab-wedding">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Wedding Planning Calculator</h2>
            <p class="calc-subtitle">Plan and save for the perfect wedding without financial stress.</p>

            <div class="form-group">
              <label class="form-label" for="wed-cost">
                Estimated Wedding Budget (Today)
                <span class="form-label-value" id="wed-cost-display">₹20,00,000</span>
              </label>
              <input type="range" class="range-slider" id="wed-cost" min="500000" max="50000000" step="100000" value="2000000">
            </div>

            <div class="form-group">
              <label class="form-label" for="wed-years">
                Years Until Wedding
                <span class="form-label-value" id="wed-years-display">5 years</span>
              </label>
              <input type="range" class="range-slider" id="wed-years" min="1" max="20" step="1" value="5">
            </div>

            <div class="form-group">
              <label class="form-label" for="wed-inflation">
                Expected Cost Inflation
                <span class="form-label-value" id="wed-inflation-display">7%</span>
              </label>
              <input type="range" class="range-slider" id="wed-inflation" min="3" max="15" step="0.5" value="7">
            </div>

            <div class="form-group">
              <label class="form-label" for="wed-return">
                Expected Return on Savings
                <span class="form-label-value" id="wed-return-display">10%</span>
              </label>
              <input type="range" class="range-slider" id="wed-return" min="5" max="18" step="0.5" value="10">
            </div>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">WEDDING CORPUS NEEDED</div>
            <div class="result-value" id="wed-corpus">₹28.1L</div>
            <div class="result-sub">Inflation-adjusted wedding cost</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Current Budget</span>
                <span class="result-row-value" id="wed-current">₹20L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Inflation Impact</span>
                <span class="result-row-value" id="wed-inf-impact" style="color:var(--clr-accent);">₹8.1L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Monthly Savings Needed</span>
                <span class="result-row-value" id="wed-monthly" style="color:var(--clr-accent);font-size:1.1rem;">₹38,500</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Needed</span>
                <span class="result-row-value" id="wed-total" style="font-size:1.1rem;">₹28.1L</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Wedding Fund →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Vacation Calculator ── -->
    <div class="calculator-panel" id="panel-vacation" role="tabpanel" aria-labelledby="tab-vacation">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Vacation Planning Calculator</h2>
            <p class="calc-subtitle">Save systematically for your dream holiday without dipping into savings.</p>

            <div class="form-group">
              <label class="form-label" for="vac-cost">
                Estimated Trip Cost (Today)
                <span class="form-label-value" id="vac-cost-display">₹3,00,000</span>
              </label>
              <input type="range" class="range-slider" id="vac-cost" min="10000" max="5000000" step="10000" value="300000">
            </div>

            <div class="form-group">
              <label class="form-label" for="vac-years">
                Years Until Trip
                <span class="form-label-value" id="vac-years-display">2 years</span>
              </label>
              <input type="range" class="range-slider" id="vac-years" min="1" max="10" step="1" value="2">
            </div>

            <div class="form-group">
              <label class="form-label" for="vac-inflation">
                Expected Cost Inflation
                <span class="form-label-value" id="vac-inflation-display">6%</span>
              </label>
              <input type="range" class="range-slider" id="vac-inflation" min="3" max="12" step="0.5" value="6">
            </div>

            <div class="form-group">
              <label class="form-label" for="vac-return">
                Expected Return on Savings
                <span class="form-label-value" id="vac-return-display">8%</span>
              </label>
              <input type="range" class="range-slider" id="vac-return" min="4" max="15" step="0.5" value="8">
            </div>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">VACATION FUND NEEDED</div>
            <div class="result-value" id="vac-corpus">₹3.37L</div>
            <div class="result-sub">Inflation-adjusted trip cost</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Current Budget</span>
                <span class="result-row-value" id="vac-current">₹3.0L</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Inflation Impact</span>
                <span class="result-row-value" id="vac-inf-impact" style="color:var(--clr-accent);">₹37,080</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Monthly Savings Needed</span>
                <span class="result-row-value" id="vac-monthly" style="color:var(--clr-accent);font-size:1.1rem;">₹13,400</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Needed</span>
                <span class="result-row-value" id="vac-total" style="font-size:1.1rem;">₹3.37L</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Vacation Fund →
            </a>
          </div>
        </div>
      </div>
    </div>


    <!-- ── Step-Up SIP Calculator ── -->
    <div class="calculator-panel" id="panel-step-up" role="tabpanel" aria-labelledby="tab-step-up">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Step-Up SIP Calculator</h2>
            <p class="calc-subtitle">See how increasing your SIP each year dramatically multiplies your corpus.</p>

            <div class="form-group">
              <label class="form-label" for="su-amount">Initial Monthly SIP <span class="form-label-value" id="su-amount-display">₹5,000</span></label>
              <input type="range" class="range-slider" id="su-amount" min="500" max="50000" step="500" value="5000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹500</span><span>₹50,000</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="su-stepup">Annual Step-Up Rate <span class="form-label-value" id="su-stepup-display">10%</span></label>
              <input type="range" class="range-slider" id="su-stepup" min="5" max="50" step="5" value="10">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>5%</span><span>50%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="su-rate">Expected Annual Return <span class="form-label-value" id="su-rate-display">12%</span></label>
              <input type="range" class="range-slider" id="su-rate" min="4" max="30" step="0.5" value="12">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>4%</span><span>30%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="su-years">Investment Period <span class="form-label-value" id="su-years-display">10 years</span></label>
              <input type="range" class="range-slider" id="su-years" min="1" max="40" step="1" value="10">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>1 yr</span><span>40 yrs</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * Each year your SIP increases by the step-up rate. Even a small annual increase creates a dramatically larger corpus.
            </p>
          </div>

          <div class="calc-results" aria-live="polite" aria-label="Step-Up SIP results">
            <div class="result-label">TOTAL CORPUS</div>
            <div class="result-value" id="su-total">–</div>
            <div class="result-sub">Future value with annual step-up</div>

            <div class="donut-chart-wrap" aria-hidden="true">
              <svg class="donut-chart" viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="18"/>
                <circle id="su-donut-returns" cx="60" cy="60" r="50" fill="none" stroke="#CF791B" stroke-width="18" stroke-dasharray="0 314.16" stroke-linecap="round"/>
                <circle id="su-donut-invested" cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="18" stroke-dasharray="0 314.16" stroke-linecap="round" stroke-dashoffset="0"/>
              </svg>
              <div class="donut-center">
                <span class="donut-center-label">Growth</span>
                <span class="donut-center-value" id="su-growth-pct">–</span>
              </div>
            </div>

            <div class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:rgba(255,255,255,.6);margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Amount Invested
                </span>
                <span class="result-row-value" id="su-invested">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#CF791B;margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Estimated Returns
                </span>
                <span class="result-row-value" id="su-returns">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row" style="font-size:.95rem;">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Value</span>
                <span class="result-row-value" id="su-total-2" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Step-Up SIP Today →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Limited Period SIP Calculator ── -->
    <div class="calculator-panel" id="panel-lp-sip" role="tabpanel" aria-labelledby="tab-lp-sip">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Limited Period SIP Calculator</h2>
            <p class="calc-subtitle">Invest for a fixed period, then let your money grow untouched.</p>

            <div class="form-group">
              <label class="form-label" for="lp-amount">Monthly SIP <span class="form-label-value" id="lp-amount-display">₹5,000</span></label>
              <input type="range" class="range-slider" id="lp-amount" min="500" max="50000" step="500" value="5000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹500</span><span>₹50,000</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="lp-sip-years">SIP Duration <span class="form-label-value" id="lp-sip-years-display">10 years</span></label>
              <input type="range" class="range-slider" id="lp-sip-years" min="1" max="30" step="1" value="10">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>1 yr</span><span>30 yrs</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="lp-stay-years">Stay Invested After <span class="form-label-value" id="lp-stay-years-display">10 years</span></label>
              <input type="range" class="range-slider" id="lp-stay-years" min="0" max="30" step="1" value="10">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>0 yrs</span><span>30 yrs</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="lp-rate">Expected Annual Return <span class="form-label-value" id="lp-rate-display">12%</span></label>
              <input type="range" class="range-slider" id="lp-rate" min="4" max="30" step="0.5" value="12">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>4%</span><span>30%</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * After the SIP period ends, the accumulated corpus continues to compound — often doubling or tripling without additional investment.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">TOTAL CORPUS</div>
            <div class="result-value" id="lp-total">–</div>
            <div class="result-sub">After SIP period + extension</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Amount Invested</span>
                <span class="result-row-value" id="lp-invested">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Corpus After SIP Period</span>
                <span class="result-row-value" id="lp-after-sip">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Growth During Extension</span>
                <span class="result-row-value" id="lp-extension-growth" style="color:var(--clr-accent);">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Corpus</span>
                <span class="result-row-value" id="lp-total-2" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Plan Your SIP →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Life Insurance Need Calculator ── -->
    <div class="calculator-panel" id="panel-life-ins" role="tabpanel" aria-labelledby="tab-life-ins">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Life Insurance Need Calculator</h2>
            <p class="calc-subtitle">Discover the right life cover amount to protect your family's financial future.</p>

            <div class="form-group">
              <label class="form-label" for="li-income">Annual Income <span class="form-label-value" id="li-income-display">₹10,00,000</span></label>
              <input type="range" class="range-slider" id="li-income" min="100000" max="10000000" step="100000" value="1000000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹1L</span><span>₹1 Cr</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="li-years">Years to Retirement <span class="form-label-value" id="li-years-display">25 years</span></label>
              <input type="range" class="range-slider" id="li-years" min="5" max="40" step="1" value="25">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>5 yrs</span><span>40 yrs</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="li-liabilities">Outstanding Liabilities <span class="form-label-value" id="li-liabilities-display">₹20,00,000</span></label>
              <input type="range" class="range-slider" id="li-liabilities" min="0" max="10000000" step="100000" value="2000000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹0</span><span>₹1 Cr</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="li-existing">Existing Life Cover <span class="form-label-value" id="li-existing-display">₹10,00,000</span></label>
              <input type="range" class="range-slider" id="li-existing" min="0" max="10000000" step="100000" value="1000000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹0</span><span>₹1 Cr</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * Based on the Human Life Value (HLV) method. Consult an advisor for a fully personalised recommendation.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">RECOMMENDED COVER</div>
            <div class="result-value" id="li-cover">–</div>
            <div class="result-sub">Minimum life insurance required</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Income Protection</span>
                <span class="result-row-value" id="li-income-protection">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Add: Outstanding Liabilities</span>
                <span class="result-row-value" id="li-liabilities-show">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Less: Existing Cover</span>
                <span class="result-row-value" id="li-existing-show" style="color:var(--clr-accent);">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Cover Required</span>
                <span class="result-row-value" id="li-cover-2" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Get Insurance Advice →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Home Loan vs SIP Calculator ── -->
    <div class="calculator-panel" id="panel-loan-sip" role="tabpanel" aria-labelledby="tab-loan-sip">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Home Loan vs SIP Calculator</h2>
            <p class="calc-subtitle">Compare your home loan interest cost against investing the same EMI in mutual funds.</p>

            <div class="form-group">
              <label class="form-label" for="hlv-amount">Loan Amount <span class="form-label-value" id="hlv-amount-display">₹50,00,000</span></label>
              <input type="range" class="range-slider" id="hlv-amount" min="500000" max="30000000" step="100000" value="5000000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹5L</span><span>₹3 Cr</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="hlv-tenure">Loan Tenure <span class="form-label-value" id="hlv-tenure-display">20 years</span></label>
              <input type="range" class="range-slider" id="hlv-tenure" min="5" max="30" step="1" value="20">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>5 yrs</span><span>30 yrs</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="hlv-loan-rate">Loan Interest Rate <span class="form-label-value" id="hlv-loan-rate-display">8.5%</span></label>
              <input type="range" class="range-slider" id="hlv-loan-rate" min="6" max="15" step="0.5" value="8.5">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>6%</span><span>15%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="hlv-sip-rate">SIP Expected Return <span class="form-label-value" id="hlv-sip-rate-display">12%</span></label>
              <input type="range" class="range-slider" id="hlv-sip-rate" min="6" max="20" step="0.5" value="12">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>6%</span><span>20%</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * Illustrative comparison only. Property value appreciation is not factored in.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">MONTHLY EMI</div>
            <div class="result-value" id="hlv-emi">–</div>
            <div class="result-sub">vs same amount invested as SIP</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Total Paid to Bank</span>
                <span class="result-row-value" id="hlv-total-paid">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Total Interest Cost</span>
                <span class="result-row-value" id="hlv-interest" style="color:var(--clr-accent);">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">SIP Corpus (same EMI)</span>
                <span class="result-row-value" id="hlv-sip-corpus">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">SIP Gain vs Loan Cost</span>
                <span class="result-row-value" id="hlv-net-gain" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Get Expert Advice →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── EMI Calculator ── -->
    <div class="calculator-panel" id="panel-emi" role="tabpanel" aria-labelledby="tab-emi">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">EMI Calculator</h2>
            <p class="calc-subtitle">Calculate monthly instalments on any loan — home, car, or personal.</p>

            <div class="form-group">
              <label class="form-label" for="emi-amount">Loan Amount <span class="form-label-value" id="emi-amount-display">₹10,00,000</span></label>
              <input type="range" class="range-slider" id="emi-amount" min="50000" max="10000000" step="50000" value="1000000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹50K</span><span>₹1 Cr</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="emi-rate">Annual Interest Rate <span class="form-label-value" id="emi-rate-display">10%</span></label>
              <input type="range" class="range-slider" id="emi-rate" min="5" max="25" step="0.5" value="10">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>5%</span><span>25%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="emi-tenure">Loan Tenure <span class="form-label-value" id="emi-tenure-display">5 years</span></label>
              <input type="range" class="range-slider" id="emi-tenure" min="1" max="30" step="1" value="5">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>1 yr</span><span>30 yrs</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * EMI = P × r × (1+r)ⁿ / ((1+r)ⁿ − 1). Processing fees and prepayment charges are not included.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">MONTHLY EMI</div>
            <div class="result-value" id="emi-monthly">–</div>
            <div class="result-sub">Per month for loan repayment</div>

            <div class="donut-chart-wrap" aria-hidden="true">
              <svg class="donut-chart" viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="18"/>
                <circle id="emi-donut-interest" cx="60" cy="60" r="50" fill="none" stroke="#CF791B" stroke-width="18" stroke-dasharray="0 314.16" stroke-linecap="round"/>
                <circle id="emi-donut-principal" cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="18" stroke-dasharray="0 314.16" stroke-linecap="round" stroke-dashoffset="0"/>
              </svg>
              <div class="donut-center">
                <span class="donut-center-label">Interest</span>
                <span class="donut-center-value" id="emi-interest-pct">–</span>
              </div>
            </div>

            <div class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:rgba(255,255,255,.6);margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Loan Amount (Principal)
                </span>
                <span class="result-row-value" id="emi-principal">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#CF791B;margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Total Interest
                </span>
                <span class="result-row-value" id="emi-total-interest">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row" style="font-size:.95rem;">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Amount Payable</span>
                <span class="result-row-value" id="emi-total-payable" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Plan Your Finances →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Dream Car Calculator ── -->
    <div class="calculator-panel" id="panel-dream-car" role="tabpanel" aria-labelledby="tab-dream-car">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Dream Car Calculator</h2>
            <p class="calc-subtitle">Save systematically and drive your dream car debt-free.</p>

            <div class="form-group">
              <label class="form-label" for="car-price">Car Price Today <span class="form-label-value" id="car-price-display">₹10,00,000</span></label>
              <input type="range" class="range-slider" id="car-price" min="300000" max="5000000" step="100000" value="1000000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹3L</span><span>₹50L</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="car-years">Years to Purchase <span class="form-label-value" id="car-years-display">3 years</span></label>
              <input type="range" class="range-slider" id="car-years" min="1" max="15" step="1" value="3">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>1 yr</span><span>15 yrs</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="car-inflation">Car Price Inflation <span class="form-label-value" id="car-inflation-display">5%</span></label>
              <input type="range" class="range-slider" id="car-inflation" min="2" max="12" step="0.5" value="5">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>2%</span><span>12%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="car-return">Return on Savings <span class="form-label-value" id="car-return-display">10%</span></label>
              <input type="range" class="range-slider" id="car-return" min="5" max="18" step="0.5" value="10">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>5%</span><span>18%</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * Start saving now and avoid paying interest on a car loan. Small monthly SIPs add up fast!
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">CORPUS NEEDED</div>
            <div class="result-value" id="car-corpus">–</div>
            <div class="result-sub">Inflation-adjusted car price</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Current Car Price</span>
                <span class="result-row-value" id="car-current">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Inflation Impact</span>
                <span class="result-row-value" id="car-inflation-impact" style="color:var(--clr-accent);">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Monthly SIP Required</span>
                <span class="result-row-value" id="car-sip" style="color:var(--clr-accent);font-size:1.1rem;">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Needed</span>
                <span class="result-row-value" id="car-total" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Your Car Fund →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Cost of Delay Calculator ── -->
    <div class="calculator-panel" id="panel-delay" role="tabpanel" aria-labelledby="tab-delay">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Cost of Delay Calculator</h2>
            <p class="calc-subtitle">See the real price of postponing your investments — every year you wait costs you more than you think.</p>

            <div class="form-group">
              <label class="form-label" for="delay-amount">Monthly SIP <span class="form-label-value" id="delay-amount-display">₹10,000</span></label>
              <input type="range" class="range-slider" id="delay-amount" min="500" max="100000" step="500" value="10000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹500</span><span>₹1L</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="delay-rate">Expected Annual Return <span class="form-label-value" id="delay-rate-display">12%</span></label>
              <input type="range" class="range-slider" id="delay-rate" min="4" max="30" step="0.5" value="12">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>4%</span><span>30%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="delay-years">Investment Period <span class="form-label-value" id="delay-years-display">20 years</span></label>
              <input type="range" class="range-slider" id="delay-years" min="5" max="40" step="1" value="20">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>5 yrs</span><span>40 yrs</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * The best time to invest is always today. Even a 1-year delay results in a significantly smaller corpus.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">START NOW CORPUS</div>
            <div class="result-value" id="delay-now">–</div>
            <div class="result-sub">Maximum potential wealth</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Start Now</span>
                <span class="result-row-value" id="delay-0yr">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Delay 1 Year</span>
                <span class="result-row-value" id="delay-1yr">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Delay 3 Years</span>
                <span class="result-row-value" id="delay-3yr">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Delay 5 Years</span>
                <span class="result-row-value" id="delay-5yr">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Cost of 5-Year Delay</span>
                <span class="result-row-value" id="delay-cost-5" style="font-size:1.1rem;color:var(--clr-accent);">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Investing Today →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Birthday SIP Calculator ── -->
    <div class="calculator-panel" id="panel-bday" role="tabpanel" aria-labelledby="tab-bday">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">Birthday SIP Calculator</h2>
            <p class="calc-subtitle">An annual lump sum investment on your birthday — turn celebrations into lasting wealth.</p>

            <div class="form-group">
              <label class="form-label" for="bday-amount">Annual Birthday Investment <span class="form-label-value" id="bday-amount-display">₹12,000</span></label>
              <input type="range" class="range-slider" id="bday-amount" min="1000" max="500000" step="1000" value="12000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹1K</span><span>₹5L</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="bday-rate">Expected Annual Return <span class="form-label-value" id="bday-rate-display">12%</span></label>
              <input type="range" class="range-slider" id="bday-rate" min="4" max="30" step="0.5" value="12">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>4%</span><span>30%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="bday-years">Investment Period <span class="form-label-value" id="bday-years-display">15 years</span></label>
              <input type="range" class="range-slider" id="bday-years" min="1" max="40" step="1" value="15">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>1 yr</span><span>40 yrs</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * One lump sum each year on your birthday, compounded annually. A meaningful gift to your future self — or your child's.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">TOTAL CORPUS</div>
            <div class="result-value" id="bday-total">–</div>
            <div class="result-sub">Annual birthday investment grows to</div>

            <div class="donut-chart-wrap" aria-hidden="true">
              <svg class="donut-chart" viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="18"/>
                <circle id="bday-donut-returns" cx="60" cy="60" r="50" fill="none" stroke="#CF791B" stroke-width="18" stroke-dasharray="0 314.16" stroke-linecap="round"/>
                <circle id="bday-donut-invested" cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="18" stroke-dasharray="0 314.16" stroke-linecap="round" stroke-dashoffset="0"/>
              </svg>
              <div class="donut-center">
                <span class="donut-center-label">Growth</span>
                <span class="donut-center-value" id="bday-growth-pct">–</span>
              </div>
            </div>

            <div class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:rgba(255,255,255,.6);margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Total Invested
                </span>
                <span class="result-row-value" id="bday-invested">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">
                  <span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#CF791B;margin-right:6px;vertical-align:middle;" aria-hidden="true"></span>
                  Estimated Returns
                </span>
                <span class="result-row-value" id="bday-returns">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row" style="font-size:.95rem;">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Total Value</span>
                <span class="result-row-value" id="bday-total-2" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Start Birthday SIP →
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ── SWP Calculator ── -->
    <div class="calculator-panel" id="panel-swp" role="tabpanel" aria-labelledby="tab-swp">
      <div class="calculator-card">
        <div class="calculator-layout">
          <div class="calc-inputs">
            <h2 class="calc-title">SWP Calculator</h2>
            <p class="calc-subtitle">Systematic Withdrawal Plan — generate a regular monthly income from your investments.</p>

            <div class="form-group">
              <label class="form-label" for="swp-corpus">Initial Corpus <span class="form-label-value" id="swp-corpus-display">₹50,00,000</span></label>
              <input type="range" class="range-slider" id="swp-corpus" min="500000" max="50000000" step="100000" value="5000000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹5L</span><span>₹5 Cr</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="swp-withdrawal">Monthly Withdrawal <span class="form-label-value" id="swp-withdrawal-display">₹30,000</span></label>
              <input type="range" class="range-slider" id="swp-withdrawal" min="1000" max="500000" step="1000" value="30000">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>₹1K</span><span>₹5L</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="swp-rate">Expected Annual Return <span class="form-label-value" id="swp-rate-display">8%</span></label>
              <input type="range" class="range-slider" id="swp-rate" min="4" max="15" step="0.5" value="8">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>4%</span><span>15%</span></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="swp-years">Withdrawal Period <span class="form-label-value" id="swp-years-display">20 years</span></label>
              <input type="range" class="range-slider" id="swp-years" min="1" max="40" step="1" value="20">
              <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--clr-text-muted);margin-top:.25rem;"><span>1 yr</span><span>40 yrs</span></div>
            </div>

            <p style="font-size:.78rem;color:var(--clr-text-muted);margin-top:1rem;line-height:1.5;">
              * Based on a constant rate of return. Ensure your withdrawal amount does not exceed monthly earnings on the corpus.
            </p>
          </div>

          <div class="calc-results" aria-live="polite">
            <div class="result-label">TOTAL WITHDRAWN</div>
            <div class="result-value" id="swp-total-withdrawn">–</div>
            <div class="result-sub">Over the selected period</div>

            <div style="margin:1.5rem 0;" class="result-breakdown">
              <div class="result-row">
                <span class="result-row-label">Initial Corpus</span>
                <span class="result-row-value" id="swp-initial">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Monthly Withdrawal</span>
                <span class="result-row-value" id="swp-monthly-show">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label">Corpus Duration</span>
                <span class="result-row-value" id="swp-duration" style="color:var(--clr-accent);">–</span>
              </div>
              <hr class="result-divider">
              <div class="result-row">
                <span class="result-row-label" style="font-weight:700;color:rgba(255,255,255,.9);">Remaining Corpus</span>
                <span class="result-row-value" id="swp-remaining" style="font-size:1.1rem;">–</span>
              </div>
            </div>

            <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent" style="margin-top:1.5rem;width:100%;justify-content:center;">
              Plan Your Retirement Income →
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Disclaimer -->
<div style="background:var(--clr-white);border-top:1px solid var(--clr-border);padding:1.5rem 0;">
  <div class="container">
    <p style="font-size:.8rem;color:var(--clr-text-muted);text-align:center;max-width:800px;margin-inline:auto;line-height:1.7;">
      <strong style="color:var(--clr-text);">Disclaimer:</strong> All calculations are for illustrative purposes only and are based on assumed constant rates of return. Actual returns will vary based on market conditions. Mutual Fund investments are subject to market risks. Please read all scheme related documents carefully before investing.
    </p>
  </div>
</div>

<!-- CTA Banner -->
<section class="cta-banner section--sm">
  <div class="container">
    <div class="cta-inner">
      <div class="cta-text">
        <h2 class="cta-title">Ready to Start Investing?</h2>
        <p class="cta-subtitle">Our experts will help you turn these numbers into a real investment plan.</p>
      </div>
      <div class="cta-actions">
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-accent btn-lg">Book Free Consultation</a>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>" class="btn btn-outline-white btn-lg">Explore Services</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
