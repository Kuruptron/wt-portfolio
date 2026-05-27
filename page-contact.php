<?php
/**
 * Template Name: Contact Page
 */
get_header();
?>

<div class="page-hero">
  <div class="container">
    <div class="page-hero-inner">
      <h1 class="page-hero-title">Get in Touch</h1>
      <p class="page-hero-subtitle">We'd love to hear from you. Book a consultation or simply ask us anything.</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page">Contact</span>
      </nav>
    </div>
  </div>
</div>

<section class="section" style="background:var(--clr-bg);">
  <div class="container">
    <div class="contact-layout">

      <!-- Contact Info -->
      <div>
        <div class="contact-info-card">
          <h2 style="font-family:var(--font-heading);font-size:1.3rem;font-weight:700;color:var(--clr-text);margin-bottom:.5rem;">Contact Information</h2>
          <p style="color:var(--clr-text-muted);font-size:.9rem;margin-bottom:1.5rem;">Reach us through any of the channels below. Our team responds within 24 hours on working days.</p>

          <address style="font-style:normal;">
            <div class="contact-detail">
              <div class="contact-detail-icon" aria-hidden="true"><?php echo wt_icon('map-pin', 20, '#5E142B'); ?></div>
              <div>
                <div class="contact-detail-label">Office Address</div>
                <div class="contact-detail-value">
                  Rainmakers Workspace, 2nd Floor<br>
                  Ramanashree Arcade, 18, MG Road<br>
                  Bangalore – 560001, Karnataka, India
                </div>
              </div>
            </div>

            <div class="contact-detail">
              <div class="contact-detail-icon" aria-hidden="true"><?php echo wt_icon('phone', 20, '#5E142B'); ?></div>
              <div>
                <div class="contact-detail-label">Phone</div>
                <div class="contact-detail-value">
                  <a href="tel:+919880293753">+91 98802 93753</a>
                </div>
              </div>
            </div>

            <div class="contact-detail">
              <div class="contact-detail-icon" aria-hidden="true"><?php echo wt_icon('mail', 20, '#5E142B'); ?></div>
              <div>
                <div class="contact-detail-label">Email</div>
                <div class="contact-detail-value">
                  <a href="mailto:wealthtreeinvest@gmail.com">wealthtreeinvest@gmail.com</a><br>
                  <a href="mailto:support@wealthtreeinvest.in">support@wealthtreeinvest.in</a>
                </div>
              </div>
            </div>

            <div class="contact-detail">
              <div class="contact-detail-icon" aria-hidden="true"><?php echo wt_icon('clock', 20, '#5E142B'); ?></div>
              <div>
                <div class="contact-detail-label">Working Hours</div>
                <div class="contact-detail-value">
                  Monday – Friday: 9:00 AM – 5:30 PM<br>
                  Saturday: By appointment only<br>
                  <span style="color:var(--clr-text-muted);">Sunday: Closed</span>
                </div>
              </div>
            </div>
          </address>
        </div>

        <!-- Quick Actions -->
        <div style="margin-top:1.5rem;display:flex;flex-direction:column;gap:.75rem;">
          <a href="tel:+919880293753" class="btn btn-primary" style="justify-content:center;">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
            Call Us Now
          </a>
          <a href="https://wa.me/919880293753" target="_blank" rel="noopener noreferrer" class="btn" style="justify-content:center;background:#25D366;color:white;border:none;">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Chat on WhatsApp
          </a>
        </div>
      </div>

      <!-- Contact Form -->
      <div>
        <div class="contact-form-card">
          <h2 style="font-family:var(--font-heading);font-size:1.3rem;font-weight:700;color:var(--clr-text);margin-bottom:.5rem;">Send Us a Message</h2>
          <p style="color:var(--clr-text-muted);font-size:.9rem;margin-bottom:2rem;">Fill out the form and we'll get back to you within one business day.</p>

          <?php
          // Contact Form 7 shortcode — install CF7 plugin and create a form with this shortcode
          if (function_exists('wpcf7_contact_form')) {
              echo do_shortcode('[contact-form-7 id="contact-form" title="Contact Form"]');
          } else {
          // Fallback HTML form if CF7 is not installed
          ?>
          <form id="wt-contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate>
            <?php wp_nonce_field('wt_contact_form', 'wt_contact_nonce'); ?>
            <input type="hidden" name="action" value="wt_contact_submit">

            <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
              <div>
                <label for="wt-name" style="display:block;font-family:var(--font-heading);font-size:.875rem;font-weight:600;color:var(--clr-text);margin-bottom:.5rem;">
                  Full Name <span style="color:#c0392b;" aria-hidden="true">*</span>
                </label>
                <input type="text" id="wt-name" name="wt_name" class="form-input" required
                       placeholder="Your full name" autocomplete="name"
                       aria-required="true">
              </div>
              <div>
                <label for="wt-phone" style="display:block;font-family:var(--font-heading);font-size:.875rem;font-weight:600;color:var(--clr-text);margin-bottom:.5rem;">
                  Phone Number <span style="color:#c0392b;" aria-hidden="true">*</span>
                </label>
                <input type="tel" id="wt-phone" name="wt_phone" class="form-input" required
                       placeholder="+91 98765 43210" autocomplete="tel"
                       aria-required="true">
              </div>
            </div>

            <div style="margin-bottom:1rem;">
              <label for="wt-email" style="display:block;font-family:var(--font-heading);font-size:.875rem;font-weight:600;color:var(--clr-text);margin-bottom:.5rem;">
                Email Address <span style="color:#c0392b;" aria-hidden="true">*</span>
              </label>
              <input type="email" id="wt-email" name="wt_email" class="form-input" required
                     placeholder="your@email.com" autocomplete="email"
                     aria-required="true">
            </div>

            <div style="margin-bottom:1rem;">
              <label for="wt-service" style="display:block;font-family:var(--font-heading);font-size:.875rem;font-weight:600;color:var(--clr-text);margin-bottom:.5rem;">
                Service Interested In
              </label>
              <select id="wt-service" name="wt_service" class="form-input">
                <option value="">— Select a service —</option>
                <option value="tax-planning">Tax Planning</option>
                <option value="financial-education">Family Financial Education</option>
                <option value="goal-planning">Goal-Based Financial Planning</option>
                <option value="insurance">Insurance Planning</option>
                <option value="wealth-management">Wealth Management</option>
                <option value="investment-planning">Investment Planning</option>
                <option value="retirement">Retirement Planning</option>
                <option value="estate-planning">Estate Planning</option>
                <option value="general">General Enquiry</option>
              </select>
            </div>

            <div style="margin-bottom:1.5rem;">
              <label for="wt-message" style="display:block;font-family:var(--font-heading);font-size:.875rem;font-weight:600;color:var(--clr-text);margin-bottom:.5rem;">
                Message <span style="color:#c0392b;" aria-hidden="true">*</span>
              </label>
              <textarea id="wt-message" name="wt_message" class="form-input" required rows="5"
                        placeholder="Tell us about your financial goals or what you'd like to discuss…"
                        aria-required="true"></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:1rem;">
              Send Message
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
            </button>
          </form>
          <?php } ?>
        </div>
      </div>

    </div>

    <!-- Map -->
    <div class="map-wrap" style="margin-top:3rem;">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.0064516!2d77.6025!3d12.9747!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae167c03edd1b3%3A0x5ef92db7c44c1a55!2sRamanashree%20Arcade%2C%20MG%20Road%2C%20Bengaluru%2C%20Karnataka%20560001!5e0!3m2!1sen!2sin!4v1700000000000"
        width="100%" height="400"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Wealth Tree Investments Office Location – Ramanashree Arcade, MG Road, Bangalore"
        aria-label="Map showing Wealth Tree Investments office at MG Road, Bangalore">
      </iframe>
    </div>
  </div>
</section>

<?php
// Handle form submission (fallback form)
add_action('admin_post_wt_contact_submit', 'wealthtree_handle_contact');
add_action('admin_post_nopriv_wt_contact_submit', 'wealthtree_handle_contact');

function wealthtree_handle_contact() {
    if (!isset($_POST['wt_contact_nonce']) || !wp_verify_nonce($_POST['wt_contact_nonce'], 'wt_contact_form')) {
        wp_die('Security check failed.');
    }
    $name    = sanitize_text_field($_POST['wt_name'] ?? '');
    $email   = sanitize_email($_POST['wt_email'] ?? '');
    $phone   = sanitize_text_field($_POST['wt_phone'] ?? '');
    $service = sanitize_text_field($_POST['wt_service'] ?? '');
    $message = sanitize_textarea_field($_POST['wt_message'] ?? '');

    $to      = 'wealthtreeinvest@gmail.com';
    $subject = 'New Contact Form Submission – Wealth Tree Investments';
    $body    = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\n\nMessage:\n$message";
    $headers = ['Content-Type: text/plain; charset=UTF-8', "Reply-To: $email"];

    wp_mail($to, $subject, $body, $headers);
    wp_redirect(add_query_arg('sent', '1', wp_get_referer()));
    exit;
}
?>

<?php get_footer(); ?>
