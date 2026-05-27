<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#5E142B">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Top Bar -->
<div class="top-bar" role="banner" aria-label="Contact information">
  <div class="container">
    <div class="top-bar-inner">
      <div class="top-bar-links">
        <span class="top-bar-item">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
          MG Road, Bangalore – 560001
        </span>
      </div>
      <div class="top-bar-contact">
        <a href="tel:+919880293753" class="top-bar-item">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
          +91 98802 93753
        </a>
        <a href="mailto:wealthtreeinvest@gmail.com" class="top-bar-item">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          wealthtreeinvest@gmail.com
        </a>
        <span class="top-bar-item">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
          Mon–Fri: 9AM–5:30PM
        </span>
      </div>
    </div>
  </div>
</div>
<!-- / Top Bar -->

<!-- Site Header -->
<header class="site-header" id="site-header" role="banner">
  <div class="container">
    <div class="header-inner">

      <!-- Logo -->
      <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" aria-label="Wealth Tree Investments – Home">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/wealthtree-logo.jpg"
             alt="Wealth Tree Investments – Dream, Strategize, Earn"
             width="180" height="50"
             loading="eager"
             style="height:46px;width:auto;display:block;">
      </a>

      <!-- Primary Navigation -->
      <nav class="main-nav" id="main-nav" role="navigation" aria-label="Primary navigation">
        <div class="nav-item">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>">Home</a>
        </div>
        <div class="nav-item">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('about'))); ?>" class="nav-link <?php echo is_page('about') ? 'active' : ''; ?>">About Us</a>
        </div>
        <div class="nav-item">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>" class="nav-link <?php echo is_page('services') ? 'active' : ''; ?>">
            Services
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 10l5 5 5-5z"/></svg>
          </a>
          <div class="dropdown" role="menu">
            <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#tax-planning" role="menuitem">Tax Planning</a>
            <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#financial-education" role="menuitem">Financial Education</a>
            <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#goal-planning" role="menuitem">Goal-Based Planning</a>
            <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#insurance" role="menuitem">Insurance Planning</a>
            <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#wealth-management" role="menuitem">Wealth Management</a>
            <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#retirement" role="menuitem">Retirement Planning</a>
          </div>
        </div>
        <div class="nav-item">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('calculators'))); ?>" class="nav-link <?php echo is_page('calculators') ? 'active' : ''; ?>">Calculators</a>
        </div>
        <div class="nav-item">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('resources'))); ?>" class="nav-link <?php echo is_page('resources') ? 'active' : ''; ?>">Resources</a>
        </div>
        <div class="nav-item">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="nav-link <?php echo is_page('contact') ? 'active' : ''; ?>">Contact</a>
        </div>
      </nav>

      <!-- Header CTA -->
      <div class="header-cta">
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>" class="btn btn-outline" style="padding:.5rem 1.25rem;font-size:.85rem;">Book Consultation</a>
        <a href="tel:+919880293753" class="btn btn-primary btn-sm">Call Now</a>
      </div>

      <!-- Mobile Menu Toggle -->
      <button class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Toggle navigation menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

    </div>
  </div>
</header>
<!-- / Site Header -->
