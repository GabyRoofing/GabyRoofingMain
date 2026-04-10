<?php
/**
 * Template for: /newroofcontact/
 * Slug must be set to: newroofcontact
 */
get_header();

$sent = isset( $_GET['sent'] ) && $_GET['sent'] === '1';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a> &rsaquo; <span>Contact</span>
    </nav>
    <h1>Get in Touch with Gaby Roofing</h1>
    <p>Located in Union City, NJ. Serving all of North Jersey. Free estimates — call or fill out the form below.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2" style="gap:56px; align-items:start;">

      <!-- CONTACT FORM -->
      <div>
        <h2 style="margin-bottom:8px;">Request a Free Quote</h2>
        <p style="color:#666; margin-bottom:32px;">Fill out the form and Damian will reach out promptly to schedule your free estimate.</p>

        <?php if ( $sent ) : ?>
          <div style="background:#d5f5e3; border-left:5px solid #27ae60; padding:24px 28px; border-radius:4px; margin-bottom:32px;">
            <h3 style="color:#1e8449; margin-bottom:8px;">✅ Message Sent Successfully!</h3>
            <p style="color:#1e8449; margin:0;">Thank you for reaching out! Damian will contact you within 1 business day to schedule your free estimate.</p>
          </div>
        <?php endif; ?>

        <form class="contact-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
          <?php wp_nonce_field( 'gaby_contact_form', 'gaby_contact_nonce' ); ?>
          <input type="hidden" name="gaby_contact" value="1">

          <div class="form-row">
            <div class="form-group">
              <label for="contact_name">Full Name *</label>
              <input type="text" id="contact_name" name="contact_name" required placeholder="Your full name">
            </div>
            <div class="form-group">
              <label for="contact_phone">Phone Number *</label>
              <input type="tel" id="contact_phone" name="contact_phone" required placeholder="(201) 000-0000">
            </div>
          </div>

          <div class="form-group">
            <label for="contact_email">Email Address</label>
            <input type="email" id="contact_email" name="contact_email" placeholder="your@email.com">
          </div>

          <div class="form-group">
            <label for="contact_address">Property Address</label>
            <input type="text" id="contact_address" name="contact_address" placeholder="Street address, City, NJ">
          </div>

          <div class="form-group">
            <label for="contact_service">Service Needed</label>
            <select id="contact_service" name="contact_service">
              <option value="">Select a service...</option>
              <option value="Flat Roof Installation">Flat Roof Installation</option>
              <option value="Flat Roof Repair">Flat Roof Repair</option>
              <option value="Shingle Roof Installation">Shingle Roof Installation</option>
              <option value="Shingle Roof Repair">Shingle Roof Repair</option>
              <option value="Commercial Roofing">Commercial Roofing</option>
              <option value="Exterior Siding">Exterior Siding</option>
              <option value="Emergency Repair">Emergency Repair</option>
              <option value="Other / Not Sure">Other / Not Sure</option>
            </select>
          </div>

          <div class="form-group">
            <label for="contact_message">Project Details</label>
            <textarea id="contact_message" name="contact_message" placeholder="Describe your roofing needs, any issues you're experiencing, or questions you have..."></textarea>
          </div>

          <button type="submit" class="btn btn-primary form-submit">Send My Request →</button>
        </form>
      </div>

      <!-- CONTACT INFO -->
      <div>
        <h2 style="margin-bottom:24px;">Contact Information</h2>

        <div class="contact-info-grid">
          <div class="contact-info-card">
            <h4>📞 Phone (Call or Text)</h4>
            <a href="tel:2016388556">201-638-8556</a>
            <p style="font-size:0.85rem; color:#666; margin-top:4px;">Ask for Damian — Mon–Sat, 7AM–7PM</p>
          </div>
          <div class="contact-info-card">
            <h4>📧 Email</h4>
            <a href="mailto:Damian@gabyroofing.com">Damian@gabyroofing.com</a>
          </div>
          <div class="contact-info-card">
            <h4>📍 Location</h4>
            <p>4404 Kennedy Blvd<br>Union City, NJ 07087</p>
          </div>
          <div class="contact-info-card">
            <h4>🗺️ Service Area</h4>
            <p style="font-size:0.9rem; color:#555;">Union City · Jersey City · Hoboken · West New York · North Bergen · Weehawken · Secaucus · Kearny · All of Hudson &amp; Bergen County</p>
          </div>
        </div>

        <div style="margin-top:32px; padding:28px; background:#1c1c1c; border-radius:4px;">
          <h3 style="color:#fff; margin-bottom:16px;">Why Choose Gaby Roofing?</h3>
          <ul style="display:grid; gap:10px;">
            <li style="color:rgba(255,255,255,0.8); display:flex; gap:10px; align-items:flex-start; font-size:0.92rem;"><span style="color:#c0392b; flex-shrink:0;">✔</span> 25+ Years of Roofing Experience</li>
            <li style="color:rgba(255,255,255,0.8); display:flex; gap:10px; align-items:flex-start; font-size:0.92rem;"><span style="color:#c0392b; flex-shrink:0;">✔</span> 5-Star Google Rating (Verified Reviews)</li>
            <li style="color:rgba(255,255,255,0.8); display:flex; gap:10px; align-items:flex-start; font-size:0.92rem;"><span style="color:#c0392b; flex-shrink:0;">✔</span> NJHIC Licensed #13VH11705800</li>
            <li style="color:rgba(255,255,255,0.8); display:flex; gap:10px; align-items:flex-start; font-size:0.92rem;"><span style="color:#c0392b; flex-shrink:0;">✔</span> Worry-Free Guarantee on All Work</li>
            <li style="color:rgba(255,255,255,0.8); display:flex; gap:10px; align-items:flex-start; font-size:0.92rem;"><span style="color:#c0392b; flex-shrink:0;">✔</span> 10-Year Flat / Lifetime Shingle Warranty</li>
            <li style="color:rgba(255,255,255,0.8); display:flex; gap:10px; align-items:flex-start; font-size:0.92rem;"><span style="color:#c0392b; flex-shrink:0;">✔</span> Free Estimates — No Obligation</li>
            <li style="color:rgba(255,255,255,0.8); display:flex; gap:10px; align-items:flex-start; font-size:0.92rem;"><span style="color:#c0392b; flex-shrink:0;">✔</span> Emergency Roof Repair Available</li>
          </ul>
        </div>

        <div style="margin-top:24px; text-align:center;">
          <a href="https://g.co/kgs/QF5nN1n" target="_blank" rel="noopener" class="btn btn-dark" style="width:100%;">Read Our Google Reviews ⭐</a>
        </div>

      </div>

    </div>
  </div>
</section>

<?php get_footer(); ?>
