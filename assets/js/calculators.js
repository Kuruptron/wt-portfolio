/**
 * Wealth Tree Investments – Financial Calculators
 * All formulas use standard financial mathematics.
 */
(function () {
  'use strict';

  /* ============================================================
     UTILITIES
     ============================================================ */
  const CIRC = 2 * Math.PI * 50; // circumference for r=50

  /** Format number as Indian Rupees (compact) */
  function formatINR(n) {
    if (n >= 1e7)  return '₹' + (n / 1e7).toFixed(2).replace(/\.?0+$/, '') + ' Cr';
    if (n >= 1e5)  return '₹' + (n / 1e5).toFixed(2).replace(/\.?0+$/, '') + 'L';
    if (n >= 1e3)  return '₹' + (n / 1e3).toFixed(1).replace(/\.?0+$/, '') + 'K';
    return '₹' + Math.round(n).toLocaleString('en-IN');
  }

  /** Format exact number with commas */
  function formatExact(n) {
    return '₹' + Math.round(n).toLocaleString('en-IN');
  }

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  }

  function setDonut(returnsDashId, investedDashId, returnsFrac) {
    const clampedFrac = Math.min(Math.max(returnsFrac, 0), 1);
    const investedFrac = 1 - clampedFrac;

    const returnsCirc  = clampedFrac * CIRC;
    const investedCirc = investedFrac * CIRC;

    const rEl = document.getElementById(returnsDashId);
    const iEl = document.getElementById(investedDashId);
    if (rEl) {
      rEl.setAttribute('stroke-dasharray', returnsCirc + ' ' + CIRC);
      rEl.setAttribute('stroke-dashoffset', '0');
    }
    if (iEl) {
      iEl.setAttribute('stroke-dasharray', investedCirc + ' ' + CIRC);
      iEl.setAttribute('stroke-dashoffset', -returnsCirc);
    }
  }

  function getVal(id) {
    return parseFloat(document.getElementById(id)?.value) || 0;
  }

  function bindRange(rangeId, displayId, formatter) {
    const range   = document.getElementById(rangeId);
    const display = document.getElementById(displayId);
    if (!range || !display) return;
    const update = () => { display.textContent = formatter(parseFloat(range.value)); };
    range.addEventListener('input', update);
    update();
  }

  /* ============================================================
     CALCULATOR TAB SWITCHING
     ============================================================ */
  const calcTabs = document.querySelectorAll('.calc-tab');
  calcTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const targetId = 'panel-' + tab.dataset.tab;
      calcTabs.forEach(t => {
        t.classList.remove('active');
        t.setAttribute('aria-selected', 'false');
      });
      document.querySelectorAll('.calculator-panel').forEach(p => p.classList.remove('active'));
      tab.classList.add('active');
      tab.setAttribute('aria-selected', 'true');
      const panel = document.getElementById(targetId);
      if (panel) {
        panel.classList.add('active');
        // Trigger calculation for the newly shown panel
        triggerCalc(tab.dataset.tab);
      }
    });
  });

  // Pre-select tab from URL param
  const urlParams = new URLSearchParams(window.location.search);
  const tabParam  = urlParams.get('tab');
  if (tabParam) {
    const target = document.querySelector('[data-tab="' + tabParam + '"]');
    if (target) target.click();
  }

  function triggerCalc(name) {
    switch(name) {
      case 'sip':         calcSIP(); break;
      case 'lumpsum':     calcLumpsum(); break;
      case 'inflation':   calcInflation(); break;
      case 'retirement':  calcRetirement(); break;
      case 'education':   calcEducation(); break;
      case 'wedding':     calcWedding(); break;
      case 'vacation':    calcVacation(); break;
      case 'step-up':     calcStepUp(); break;
      case 'lp-sip':      calcLPSIP(); break;
      case 'life-ins':    calcLifeIns(); break;
      case 'loan-sip':    calcLoanVsSIP(); break;
      case 'emi':         calcEMI(); break;
      case 'dream-car':   calcDreamCar(); break;
      case 'delay':       calcDelay(); break;
      case 'bday':        calcBirthdaySIP(); break;
      case 'swp':         calcSWP(); break;
    }
  }

  /* ============================================================
     SIP CALCULATOR
     FV = P × [((1 + r)^n – 1) / r] × (1 + r)
     where r = monthly rate, n = total months
     ============================================================ */
  function calcSIP() {
    const monthly = getVal('sip-amount');
    const rate    = getVal('sip-rate') / 100 / 12;
    const months  = getVal('sip-years') * 12;

    const fv       = monthly * ((Math.pow(1 + rate, months) - 1) / rate) * (1 + rate);
    const invested = monthly * months;
    const returns  = fv - invested;
    const returnsPct = returns / fv;
    const growthPct  = ((fv - invested) / invested * 100).toFixed(1);

    setText('sip-total',      formatINR(fv));
    setText('sip-total-2',    formatINR(fv));
    setText('sip-invested',   formatINR(invested));
    setText('sip-returns',    formatINR(returns));
    setText('sip-growth-pct', '+' + growthPct + '%');

    setDonut('sip-donut-returns', 'sip-donut-invested', returnsPct);
  }

  bindRange('sip-amount', 'sip-amount-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('sip-rate',   'sip-rate-display',   v => v + '%');
  bindRange('sip-years',  'sip-years-display',  v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-sip input').forEach(i => i.addEventListener('input', calcSIP));
  calcSIP();

  /* ============================================================
     LUMPSUM CALCULATOR
     FV = P × (1 + r)^n    (annual compounding)
     ============================================================ */
  function calcLumpsum() {
    const principal = getVal('ls-amount');
    const rate      = getVal('ls-rate') / 100;
    const years     = getVal('ls-years');

    const fv      = principal * Math.pow(1 + rate, years);
    const returns = fv - principal;
    const returnsPct = returns / fv;
    const growthPct  = ((fv - principal) / principal * 100).toFixed(1);

    setText('ls-total',      formatINR(fv));
    setText('ls-total-2',    formatINR(fv));
    setText('ls-invested',   formatINR(principal));
    setText('ls-returns',    formatINR(returns));
    setText('ls-growth-pct', '+' + growthPct + '%');

    setDonut('ls-donut-returns', 'ls-donut-invested', returnsPct);
  }

  bindRange('ls-amount', 'ls-amount-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('ls-rate',   'ls-rate-display',   v => v + '%');
  bindRange('ls-years',  'ls-years-display',  v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-lumpsum input').forEach(i => i.addEventListener('input', calcLumpsum));
  calcLumpsum();

  /* ============================================================
     INFLATION CALCULATOR
     Future = Present × (1 + r)^n
     ============================================================ */
  function calcInflation() {
    const present = getVal('inf-amount');
    const rate    = getVal('inf-rate') / 100;
    const years   = getVal('inf-years');

    const future  = present * Math.pow(1 + rate, years);
    const erosion = future - present;
    const powerLoss = (1 - present / future) * 100;
    const barWidth  = Math.min(100, ((future / present) * 50));

    setText('inf-future',      formatExact(Math.round(future)));
    setText('inf-desc',        `What ₹${Math.round(present).toLocaleString('en-IN')} today will cost in ${years} years`);
    setText('inf-now-val',     formatExact(present));
    setText('inf-future-val',  formatExact(Math.round(future)));
    setText('inf-current-row', formatExact(present));
    setText('inf-erosion',     formatINR(erosion));
    setText('inf-required',    formatExact(Math.round(future)));
    setText('inf-pct-text',    `Purchasing power reduced by ${powerLoss.toFixed(0)}%`);

    const bar = document.getElementById('inf-bar');
    if (bar) bar.style.width = Math.min(100, barWidth) + '%';
  }

  bindRange('inf-amount', 'inf-amount-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('inf-rate',   'inf-rate-display',   v => v + '%');
  bindRange('inf-years',  'inf-years-display',  v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-inflation input').forEach(i => i.addEventListener('input', calcInflation));
  calcInflation();

  /* ============================================================
     RETIREMENT CALCULATOR
     Step 1: Monthly expense at retirement = expense × (1 + inf)^years_to_retire
     Step 2: Required corpus = monthlyAtRetirement × 12 / (withdrawal_rate)
             Using safe withdrawal rate adjusted for post-retirement returns
     Step 3: SIP needed = corpus / [((1+r)^n – 1)/r × (1+r)]
             where r = monthly return, n = months to retirement
     ============================================================ */
  function calcRetirement() {
    const currentAge   = getVal('ret-age');
    const retireAge    = getVal('ret-retire-age');
    const monthlyNow   = getVal('ret-monthly');
    const inflation    = getVal('ret-inflation') / 100;
    const preRetReturn = getVal('ret-return') / 100;
    const lifeExp      = getVal('ret-life');

    const yearsToRetire    = Math.max(1, retireAge - currentAge);
    const yearsInRetirement= Math.max(1, lifeExp - retireAge);
    const monthsToRetire   = yearsToRetire * 12;

    // Monthly expense at retirement (inflation-adjusted)
    const monthlyAtRetire  = monthlyNow * Math.pow(1 + inflation, yearsToRetire);
    const annualAtRetire   = monthlyAtRetire * 12;

    // Corpus needed using present value of annuity formula
    // Post-retirement real return (assume return - inflation)
    const postReturnNominal = Math.max(0.06, preRetReturn * 0.6); // conservative post-retirement
    const postReturnMonthly = postReturnNominal / 12;

    let corpus;
    if (postReturnMonthly > 0) {
      corpus = monthlyAtRetire * (1 - Math.pow(1 + postReturnMonthly, -yearsInRetirement * 12)) / postReturnMonthly;
    } else {
      corpus = monthlyAtRetire * yearsInRetirement * 12;
    }

    // Monthly SIP to build corpus
    const rMonthly = preRetReturn / 12;
    let sipNeeded;
    if (rMonthly > 0 && monthsToRetire > 0) {
      sipNeeded = corpus / (((Math.pow(1 + rMonthly, monthsToRetire) - 1) / rMonthly) * (1 + rMonthly));
    } else {
      sipNeeded = corpus / monthsToRetire;
    }

    setText('ret-years-to',    yearsToRetire + ' yrs');
    setText('ret-monthly-at',  formatINR(monthlyAtRetire));
    setText('ret-sip-needed',  formatINR(sipNeeded) + '/mo');
    setText('ret-corpus',      formatINR(corpus));
    setText('ret-corpus-2',    formatINR(corpus));
  }

  bindRange('ret-age',        'ret-age-display',         v => v + ' years');
  bindRange('ret-retire-age', 'ret-retire-age-display',  v => v + ' years');
  bindRange('ret-monthly',    'ret-monthly-display',     v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('ret-inflation',  'ret-inflation-display',   v => v + '%');
  bindRange('ret-return',     'ret-return-display',      v => v + '%');
  bindRange('ret-life',       'ret-life-display',        v => v + ' years');

  document.querySelectorAll('#panel-retirement input').forEach(i => i.addEventListener('input', calcRetirement));
  calcRetirement();

  /* ============================================================
     EDUCATION CALCULATOR
     Future cost = current × (1 + edu_inflation)^years
     SIP needed  = future_cost / [((1+r)^n – 1)/r × (1+r)]
     ============================================================ */
  function calcEducation() {
    const currentCost = getVal('edu-cost');
    const years       = getVal('edu-years');
    const inflation   = getVal('edu-inflation') / 100;
    const sipReturn   = getVal('edu-return') / 100;

    const futureCost = currentCost * Math.pow(1 + inflation, years);
    const impact     = futureCost - currentCost;
    const months     = years * 12;
    const rMonthly   = sipReturn / 12;

    let sip = 0;
    if (rMonthly > 0 && months > 0) {
      sip = futureCost / (((Math.pow(1 + rMonthly, months) - 1) / rMonthly) * (1 + rMonthly));
    } else {
      sip = futureCost / months;
    }

    setText('edu-corpus',           formatINR(futureCost));
    setText('edu-current-cost',     formatINR(currentCost));
    setText('edu-inflation-impact', formatINR(impact));
    setText('edu-sip',              formatINR(sip) + '/mo');
    setText('edu-total',            formatINR(futureCost));
  }

  bindRange('edu-cost',      'edu-cost-display',      v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('edu-years',     'edu-years-display',     v => v + (v == 1 ? ' year' : ' years'));
  bindRange('edu-inflation', 'edu-inflation-display', v => v + '%');
  bindRange('edu-return',    'edu-return-display',    v => v + '%');

  document.querySelectorAll('#panel-education input').forEach(i => i.addEventListener('input', calcEducation));
  calcEducation();

  /* ============================================================
     WEDDING CALCULATOR
     ============================================================ */
  function calcWedding() {
    const currentBudget = getVal('wed-cost');
    const years         = getVal('wed-years');
    const inflation     = getVal('wed-inflation') / 100;
    const returnRate    = getVal('wed-return') / 100;

    const futureCost = currentBudget * Math.pow(1 + inflation, years);
    const impact     = futureCost - currentBudget;
    const months     = years * 12;
    const rMonthly   = returnRate / 12;

    let monthly = 0;
    if (rMonthly > 0 && months > 0) {
      monthly = futureCost / (((Math.pow(1 + rMonthly, months) - 1) / rMonthly) * (1 + rMonthly));
    } else {
      monthly = futureCost / months;
    }

    setText('wed-corpus',       formatINR(futureCost));
    setText('wed-current',      formatINR(currentBudget));
    setText('wed-inf-impact',   formatINR(impact));
    setText('wed-monthly',      formatINR(monthly) + '/mo');
    setText('wed-total',        formatINR(futureCost));
  }

  bindRange('wed-cost',      'wed-cost-display',      v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('wed-years',     'wed-years-display',     v => v + (v == 1 ? ' year' : ' years'));
  bindRange('wed-inflation', 'wed-inflation-display', v => v + '%');
  bindRange('wed-return',    'wed-return-display',    v => v + '%');

  document.querySelectorAll('#panel-wedding input').forEach(i => i.addEventListener('input', calcWedding));
  calcWedding();

  /* ============================================================
     VACATION CALCULATOR
     ============================================================ */
  function calcVacation() {
    const currentCost = getVal('vac-cost');
    const years       = getVal('vac-years');
    const inflation   = getVal('vac-inflation') / 100;
    const returnRate  = getVal('vac-return') / 100;

    const futureCost = currentCost * Math.pow(1 + inflation, years);
    const impact     = futureCost - currentCost;
    const months     = years * 12;
    const rMonthly   = returnRate / 12;

    let monthly = 0;
    if (rMonthly > 0 && months > 0) {
      monthly = futureCost / (((Math.pow(1 + rMonthly, months) - 1) / rMonthly) * (1 + rMonthly));
    } else {
      monthly = futureCost / months;
    }

    setText('vac-corpus',       formatINR(futureCost));
    setText('vac-current',      formatINR(currentCost));
    setText('vac-inf-impact',   formatINR(impact));
    setText('vac-monthly',      formatINR(monthly) + '/mo');
    setText('vac-total',        formatINR(futureCost));
  }

  bindRange('vac-cost',      'vac-cost-display',      v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('vac-years',     'vac-years-display',     v => v + (v == 1 ? ' year' : ' years'));
  bindRange('vac-inflation', 'vac-inflation-display', v => v + '%');
  bindRange('vac-return',    'vac-return-display',    v => v + '%');

  document.querySelectorAll('#panel-vacation input').forEach(i => i.addEventListener('input', calcVacation));
  calcVacation();

  /* ============================================================
     STEP-UP SIP CALCULATOR
     Year-by-year loop: each year's monthly SIP = initial × (1+g)^year_index
     Uses annuity-due: payment at month m grows for (n−m) more months
     ============================================================ */
  function calcStepUp() {
    const initial    = getVal('su-amount');
    const stepUp     = getVal('su-stepup') / 100;
    const annual     = getVal('su-rate') / 100;
    const years      = getVal('su-years');
    const rMonthly   = annual / 12;
    const n          = years * 12;

    let totalFV       = 0;
    let totalInvested = 0;

    for (let month = 0; month < n; month++) {
      const yr = Math.floor(month / 12);
      const p  = initial * Math.pow(1 + stepUp, yr);
      totalFV       += p * Math.pow(1 + rMonthly, n - month);
      totalInvested += p;
    }

    const returns    = totalFV - totalInvested;
    const returnsPct = totalFV > 0 ? returns / totalFV : 0;
    const growthPct  = totalInvested > 0 ? ((totalFV - totalInvested) / totalInvested * 100).toFixed(1) : '0';

    setText('su-total',      formatINR(totalFV));
    setText('su-total-2',    formatINR(totalFV));
    setText('su-invested',   formatINR(totalInvested));
    setText('su-returns',    formatINR(returns));
    setText('su-growth-pct', '+' + growthPct + '%');
    setDonut('su-donut-returns', 'su-donut-invested', returnsPct);
  }

  bindRange('su-amount', 'su-amount-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('su-stepup', 'su-stepup-display', v => v + '%');
  bindRange('su-rate',   'su-rate-display',   v => v + '%');
  bindRange('su-years',  'su-years-display',  v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-step-up input').forEach(i => i.addEventListener('input', calcStepUp));
  calcStepUp();

  /* ============================================================
     LIMITED PERIOD SIP CALCULATOR
     SIP for sipYears, corpus then grows untouched for stayYears
     ============================================================ */
  function calcLPSIP() {
    const monthly   = getVal('lp-amount');
    const sipYears  = getVal('lp-sip-years');
    const stayYears = getVal('lp-stay-years');
    const annual    = getVal('lp-rate') / 100;
    const rMonthly  = annual / 12;
    const n         = sipYears * 12;

    let fvAfterSIP = 0;
    if (rMonthly > 0 && n > 0) {
      fvAfterSIP = monthly * ((Math.pow(1 + rMonthly, n) - 1) / rMonthly) * (1 + rMonthly);
    } else {
      fvAfterSIP = monthly * n;
    }

    const finalCorpus     = fvAfterSIP * Math.pow(1 + rMonthly, stayYears * 12);
    const invested        = monthly * n;
    const extensionGrowth = finalCorpus - fvAfterSIP;

    setText('lp-total',            formatINR(finalCorpus));
    setText('lp-total-2',          formatINR(finalCorpus));
    setText('lp-invested',         formatINR(invested));
    setText('lp-after-sip',        formatINR(fvAfterSIP));
    setText('lp-extension-growth', formatINR(extensionGrowth));
  }

  bindRange('lp-amount',     'lp-amount-display',     v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('lp-sip-years',  'lp-sip-years-display',  v => v + (v == 1 ? ' year' : ' years'));
  bindRange('lp-stay-years', 'lp-stay-years-display', v => v + (v == 1 ? ' year' : ' years'));
  bindRange('lp-rate',       'lp-rate-display',       v => v + '%');

  document.querySelectorAll('#panel-lp-sip input').forEach(i => i.addEventListener('input', calcLPSIP));
  calcLPSIP();

  /* ============================================================
     LIFE INSURANCE NEED CALCULATOR
     Human Life Value method:
     Cover = (Annual Income × Years to Retirement) + Liabilities − Existing Cover
     ============================================================ */
  function calcLifeIns() {
    const income      = getVal('li-income');
    const years       = getVal('li-years');
    const liabilities = getVal('li-liabilities');
    const existing    = getVal('li-existing');

    const incomeProtection = income * years;
    const recommended      = Math.max(0, incomeProtection + liabilities - existing);

    setText('li-cover',             formatINR(recommended));
    setText('li-cover-2',           formatINR(recommended));
    setText('li-income-protection', formatINR(incomeProtection));
    setText('li-liabilities-show',  formatINR(liabilities));
    setText('li-existing-show',     '−' + formatINR(existing));
  }

  bindRange('li-income',      'li-income-display',      v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('li-years',       'li-years-display',       v => v + (v == 1 ? ' year' : ' years'));
  bindRange('li-liabilities', 'li-liabilities-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('li-existing',    'li-existing-display',    v => '₹' + Math.round(v).toLocaleString('en-IN'));

  document.querySelectorAll('#panel-life-ins input').forEach(i => i.addEventListener('input', calcLifeIns));
  calcLifeIns();

  /* ============================================================
     HOME LOAN vs SIP CALCULATOR
     EMI = P × r × (1+r)^n / ((1+r)^n − 1)
     SIP FV = EMI × [((1+r_sip)^n − 1)/r_sip] × (1+r_sip)
     ============================================================ */
  function calcLoanVsSIP() {
    const principal   = getVal('hlv-amount');
    const tenureYears = getVal('hlv-tenure');
    const loanRate    = getVal('hlv-loan-rate') / 100 / 12;
    const sipReturn   = getVal('hlv-sip-rate') / 100 / 12;
    const n           = tenureYears * 12;

    let emi = 0;
    if (loanRate > 0 && n > 0) {
      emi = principal * loanRate * Math.pow(1 + loanRate, n) / (Math.pow(1 + loanRate, n) - 1);
    } else {
      emi = n > 0 ? principal / n : 0;
    }

    const totalPaid     = emi * n;
    const totalInterest = totalPaid - principal;

    let sipCorpus = 0;
    if (sipReturn > 0 && n > 0) {
      sipCorpus = emi * ((Math.pow(1 + sipReturn, n) - 1) / sipReturn) * (1 + sipReturn);
    } else {
      sipCorpus = emi * n;
    }

    const netGain = sipCorpus - totalPaid;

    setText('hlv-emi',        formatINR(emi) + '/mo');
    setText('hlv-total-paid', formatINR(totalPaid));
    setText('hlv-interest',   formatINR(totalInterest));
    setText('hlv-sip-corpus', formatINR(sipCorpus));
    setText('hlv-net-gain',   (netGain >= 0 ? '+' : '') + formatINR(Math.abs(netGain)));
  }

  bindRange('hlv-amount',    'hlv-amount-display',    v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('hlv-tenure',    'hlv-tenure-display',    v => v + (v == 1 ? ' year' : ' years'));
  bindRange('hlv-loan-rate', 'hlv-loan-rate-display', v => v + '%');
  bindRange('hlv-sip-rate',  'hlv-sip-rate-display',  v => v + '%');

  document.querySelectorAll('#panel-loan-sip input').forEach(i => i.addEventListener('input', calcLoanVsSIP));
  calcLoanVsSIP();

  /* ============================================================
     EMI CALCULATOR
     EMI = P × r × (1+r)^n / ((1+r)^n − 1)
     Donut shows interest fraction vs principal fraction
     ============================================================ */
  function calcEMI() {
    const principal = getVal('emi-amount');
    const rMonthly  = getVal('emi-rate') / 100 / 12;
    const n         = getVal('emi-tenure') * 12;

    let emi = 0;
    if (rMonthly > 0 && n > 0) {
      emi = principal * rMonthly * Math.pow(1 + rMonthly, n) / (Math.pow(1 + rMonthly, n) - 1);
    } else {
      emi = n > 0 ? principal / n : 0;
    }

    const totalPayable   = emi * n;
    const totalInterest  = totalPayable - principal;
    const interestFrac   = totalPayable > 0 ? totalInterest / totalPayable : 0;
    const interestPct    = (interestFrac * 100).toFixed(1);

    setText('emi-monthly',        formatINR(emi));
    setText('emi-principal',      formatINR(principal));
    setText('emi-total-interest', formatINR(totalInterest));
    setText('emi-total-payable',  formatINR(totalPayable));
    setText('emi-interest-pct',   interestPct + '%');
    setDonut('emi-donut-interest', 'emi-donut-principal', interestFrac);
  }

  bindRange('emi-amount',  'emi-amount-display',  v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('emi-rate',    'emi-rate-display',    v => v + '%');
  bindRange('emi-tenure',  'emi-tenure-display',  v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-emi input').forEach(i => i.addEventListener('input', calcEMI));
  calcEMI();

  /* ============================================================
     DREAM CAR CALCULATOR
     Future price = today × (1 + inflation)^years
     SIP needed   = future / [((1+r)^n − 1)/r × (1+r)]
     ============================================================ */
  function calcDreamCar() {
    const price      = getVal('car-price');
    const years      = getVal('car-years');
    const inflation  = getVal('car-inflation') / 100;
    const returnRate = getVal('car-return') / 100;
    const futureCost = price * Math.pow(1 + inflation, years);
    const impact     = futureCost - price;
    const months     = years * 12;
    const rMonthly   = returnRate / 12;

    let sip = 0;
    if (rMonthly > 0 && months > 0) {
      sip = futureCost / (((Math.pow(1 + rMonthly, months) - 1) / rMonthly) * (1 + rMonthly));
    } else {
      sip = months > 0 ? futureCost / months : 0;
    }

    setText('car-corpus',           formatINR(futureCost));
    setText('car-current',          formatINR(price));
    setText('car-inflation-impact', formatINR(impact));
    setText('car-sip',              formatINR(sip) + '/mo');
    setText('car-total',            formatINR(futureCost));
  }

  bindRange('car-price',     'car-price-display',     v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('car-years',     'car-years-display',     v => v + (v == 1 ? ' year' : ' years'));
  bindRange('car-inflation', 'car-inflation-display', v => v + '%');
  bindRange('car-return',    'car-return-display',    v => v + '%');

  document.querySelectorAll('#panel-dream-car input').forEach(i => i.addEventListener('input', calcDreamCar));
  calcDreamCar();

  /* ============================================================
     COST OF DELAY CALCULATOR
     Compare SIP corpus starting now vs 1, 3, 5-year delays
     ============================================================ */
  function sipFV(monthly, annualRate, yrs) {
    if (yrs <= 0) return 0;
    const r = annualRate / 12;
    const n = yrs * 12;
    if (r === 0) return monthly * n;
    return monthly * ((Math.pow(1 + r, n) - 1) / r) * (1 + r);
  }

  function calcDelay() {
    const monthly = getVal('delay-amount');
    const rate    = getVal('delay-rate') / 100;
    const years   = getVal('delay-years');

    const fv0 = sipFV(monthly, rate, years);
    const fv1 = sipFV(monthly, rate, years - 1);
    const fv3 = sipFV(monthly, rate, years - 3);
    const fv5 = sipFV(monthly, rate, years - 5);

    setText('delay-now',    formatINR(fv0));
    setText('delay-0yr',    formatINR(fv0));
    setText('delay-1yr',    years > 1 ? formatINR(fv1) : '–');
    setText('delay-3yr',    years > 3 ? formatINR(fv3) : '–');
    setText('delay-5yr',    years > 5 ? formatINR(fv5) : '–');
    setText('delay-cost-5', years > 5 ? formatINR(fv0 - fv5) : 'N/A');
  }

  bindRange('delay-amount', 'delay-amount-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('delay-rate',   'delay-rate-display',   v => v + '%');
  bindRange('delay-years',  'delay-years-display',  v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-delay input').forEach(i => i.addEventListener('input', calcDelay));
  calcDelay();

  /* ============================================================
     BIRTHDAY SIP CALCULATOR
     Annual lump sum investment, compounded annually
     FV = P × [(1+r)^n − 1] / r × (1+r)
     ============================================================ */
  function calcBirthdaySIP() {
    const annual = getVal('bday-amount');
    const rate   = getVal('bday-rate') / 100;
    const years  = getVal('bday-years');

    let fv = 0;
    if (rate > 0 && years > 0) {
      fv = annual * ((Math.pow(1 + rate, years) - 1) / rate) * (1 + rate);
    } else {
      fv = annual * years;
    }

    const invested   = annual * years;
    const returns    = fv - invested;
    const returnsPct = fv > 0 ? returns / fv : 0;
    const growthPct  = invested > 0 ? ((fv - invested) / invested * 100).toFixed(1) : '0';

    setText('bday-total',      formatINR(fv));
    setText('bday-total-2',    formatINR(fv));
    setText('bday-invested',   formatINR(invested));
    setText('bday-returns',    formatINR(returns));
    setText('bday-growth-pct', '+' + growthPct + '%');
    setDonut('bday-donut-returns', 'bday-donut-invested', returnsPct);
  }

  bindRange('bday-amount', 'bday-amount-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('bday-rate',   'bday-rate-display',   v => v + '%');
  bindRange('bday-years',  'bday-years-display',  v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-bday input').forEach(i => i.addEventListener('input', calcBirthdaySIP));
  calcBirthdaySIP();

  /* ============================================================
     SWP CALCULATOR
     balance(n) = C×(1+r)^n − W×[(1+r)^n − 1]/r
     Duration until depletion: n = ln(W/(W−C×r)) / ln(1+r)
     (valid when W > C×r; otherwise corpus is self-sustaining)
     ============================================================ */
  function calcSWP() {
    const corpus     = getVal('swp-corpus');
    const withdrawal = getVal('swp-withdrawal');
    const annual     = getVal('swp-rate') / 100;
    const years      = getVal('swp-years');
    const rMonthly   = annual / 12;
    const n          = years * 12;

    // Remaining corpus after n months
    let remaining = 0;
    if (rMonthly > 0) {
      remaining = corpus * Math.pow(1 + rMonthly, n) - withdrawal * ((Math.pow(1 + rMonthly, n) - 1) / rMonthly);
    } else {
      remaining = corpus - withdrawal * n;
    }
    remaining = Math.max(0, remaining);

    // Duration corpus lasts
    let durationText = 'Indefinite ∞';
    if (rMonthly > 0 && withdrawal > corpus * rMonthly) {
      const months    = Math.log(withdrawal / (withdrawal - corpus * rMonthly)) / Math.log(1 + rMonthly);
      const durYears  = Math.floor(months / 12);
      const durMonths = Math.round(months % 12);
      durationText    = durYears + 'y ' + durMonths + 'm';
    } else if (rMonthly === 0 && withdrawal > 0) {
      const months    = Math.floor(corpus / withdrawal);
      durationText    = Math.floor(months / 12) + 'y ' + (months % 12) + 'm';
    }

    setText('swp-total-withdrawn', formatINR(withdrawal * n));
    setText('swp-initial',         formatINR(corpus));
    setText('swp-monthly-show',    formatINR(withdrawal) + '/mo');
    setText('swp-duration',        durationText);
    setText('swp-remaining',       remaining > 0 ? formatINR(remaining) : '₹0 (Depleted)');
  }

  bindRange('swp-corpus',     'swp-corpus-display',     v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('swp-withdrawal', 'swp-withdrawal-display', v => '₹' + Math.round(v).toLocaleString('en-IN'));
  bindRange('swp-rate',       'swp-rate-display',       v => v + '%');
  bindRange('swp-years',      'swp-years-display',      v => v + (v == 1 ? ' year' : ' years'));

  document.querySelectorAll('#panel-swp input').forEach(i => i.addEventListener('input', calcSWP));
  calcSWP();

})();
