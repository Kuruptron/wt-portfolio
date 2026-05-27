<?php
// Trust Strip (shown above footer on inner pages)
if (!is_front_page()):
?>
<div class="trust-strip" role="complementary" aria-label="Trust indicators">
  <div class="container">
    <div class="trust-strip-inner">
      <div class="trust-item">
        <div class="trust-icon" aria-hidden="true"><?php echo wt_icon('check-badge', 18, '#5E142B'); ?></div>
        AMFI-Registered Distributor
      </div>
      <div class="trust-item">
        <div class="trust-icon" aria-hidden="true"><?php echo wt_icon('lock', 18, '#5E142B'); ?></div>
        Client Confidentiality
      </div>
      <div class="trust-item">
        <div class="trust-icon" aria-hidden="true"><?php echo wt_icon('eye', 18, '#5E142B'); ?></div>
        Transparent Advisory
      </div>
      <div class="trust-item">
        <div class="trust-icon" aria-hidden="true"><?php echo wt_icon('handshake', 18, '#5E142B'); ?></div>
        Long-term Partnership
      </div>
      <div class="trust-item">
        <div class="trust-icon" aria-hidden="true"><?php echo wt_icon('building', 18, '#5E142B'); ?></div>
        All Major Fund Houses
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Site Footer -->
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="footer-main">

      <!-- Brand Column -->
      <div class="footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo" aria-label="Wealth Tree Investments – Home">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/wealthtree-logo.jpg"
               alt="Wealth Tree Investments"
               width="160" height="44"
               loading="lazy"
               style="height:44px;width:auto;filter:brightness(0) invert(1);opacity:.9;">
        </a>
        <p class="footer-desc">
          Expert financial guidance to help you build, protect, and grow lasting wealth. AMFI-registered and based in Bangalore.
        </p>
        <div class="footer-amfi" aria-label="AMFI Registration">
          <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
          AMFI-Registered Mutual Fund Distributor
        </div>
      </div>

      <!-- Company Links -->
      <div>
        <h3 class="footer-heading">Company</h3>
        <nav class="footer-links" aria-label="Company links">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('about'))); ?>">About Us</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('about'))); ?>#why-us">Why Choose Us</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('about'))); ?>#team">Our Team</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('contact'))); ?>">Contact</a>
        </nav>
      </div>

      <!-- Services Links -->
      <div>
        <h3 class="footer-heading">Services</h3>
        <nav class="footer-links" aria-label="Services links">
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#tax-planning">Tax Planning</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#financial-education">Financial Education</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#goal-planning">Goal-Based Planning</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#insurance">Insurance Planning</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#wealth-management">Wealth Management</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('services'))); ?>#retirement">Retirement Planning</a>
          <a href="<?php echo esc_url(get_page_link(get_page_by_path('calculators'))); ?>">Financial Calculators</a>
        </nav>
      </div>

      <!-- Contact Info -->
      <div>
        <h3 class="footer-heading">Get in Touch</h3>
        <address style="font-style:normal;">
          <div class="footer-contact-item">
            <div class="footer-contact-icon" aria-hidden="true"><?php echo wt_icon('map-pin', 16, 'rgba(255,255,255,0.7)'); ?></div>
            <div>
              Rainmakers Workspace, 2nd Floor<br>
              Ramanashree Arcade, 18, MG Road<br>
              Bangalore – 560001, Karnataka
            </div>
          </div>
          <div class="footer-contact-item">
            <div class="footer-contact-icon" aria-hidden="true"><?php echo wt_icon('phone', 16, 'rgba(255,255,255,0.7)'); ?></div>
            <div>
              <a href="tel:+919880293753">+91 98802 93753</a>
            </div>
          </div>
          <div class="footer-contact-item">
            <div class="footer-contact-icon" aria-hidden="true"><?php echo wt_icon('mail', 16, 'rgba(255,255,255,0.7)'); ?></div>
            <div>
              <a href="mailto:wealthtreeinvest@gmail.com">wealthtreeinvest@gmail.com</a><br>
              <a href="mailto:support@wealthtreeinvest.in">support@wealthtreeinvest.in</a>
            </div>
          </div>
          <div class="footer-contact-item">
            <div class="footer-contact-icon" aria-hidden="true"><?php echo wt_icon('clock', 16, 'rgba(255,255,255,0.7)'); ?></div>
            <div>Mon–Fri: 9:00 AM – 5:30 PM<br><span style="color:rgba(255,255,255,0.4)">Sunday: Closed</span></div>
          </div>
        </address>
      </div>

    </div><!-- / .footer-main -->

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div>
        &copy; <?php echo date('Y'); ?> Wealth Tree Investments. All rights reserved.
      </div>
      <nav aria-label="Footer legal links" style="display:flex;gap:1.5rem;">
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('privacy-policy'))); ?>">Privacy Policy</a>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('disclaimer'))); ?>">Disclaimer</a>
        <a href="<?php echo esc_url(get_page_link(get_page_by_path('sitemap'))); ?>">Sitemap</a>
      </nav>
      <div>
        Mutual Fund investments are subject to market risks. Read all scheme related documents carefully.
      </div>
    </div>

  </div>
</footer>
<!-- / Site Footer -->

<!-- Scroll to Top -->
<button class="scroll-top" id="scroll-top" aria-label="Scroll back to top" title="Back to top">
  <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
