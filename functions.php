<?php
/**
 * Template for: /why-a-new-roof/
 * Slug must be set to: why-a-new-roof
 */
get_header(); ?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a> &rsaquo; <span>Project Gallery</span>
    </nav>
    <h1>Roofing Project Gallery</h1>
    <p>Browse our completed roofing and siding projects across Union City, Jersey City, Hoboken, and North Jersey.</p>
  </div>
</section>

<section class="section">
  <div class="container">

    <div class="text-center mb-40">
      <p style="max-width:680px; margin:0 auto; color:#666;">Every project below was completed by our team of expert roofers. We take pride in our workmanship and every job is not considered complete until the client is 100% satisfied.</p>
    </div>

    <!-- Gallery Filter Tabs -->
    <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center; margin-bottom:40px;" id="gallery-tabs">
      <button class="btn btn-primary gallery-filter active" data-filter="all">All Projects</button>
      <button class="btn btn-dark gallery-filter" data-filter="flat">Flat Roofing</button>
      <button class="btn btn-dark gallery-filter" data-filter="shingle">Shingle Roofing</button>
      <button class="btn btn-dark gallery-filter" data-filter="commercial">Commercial</button>
    </div>

    <!-- Gallery Grid -->
    <!-- 
      INSTRUCTIONS FOR ADDING IMAGES:
      Upload your project photos to /wp-content/uploads/gallery/ 
      Then replace the placeholder divs below with <img> tags.
      Example:
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/flat-roof-1.jpg" alt="Flat roof installation in Jersey City">
    -->
    <div class="gallery-grid" id="gallery-grid">

      <div class="gallery-item" data-category="flat">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#2d2d2d,#1c1c1c);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;flex-direction:column;gap:8px;">
          <span style="font-size:2rem;">🏠</span>Flat Roof — Union City
        </div>
        <div class="gallery-item-caption">Flat Roof Installation · Union City, NJ</div>
      </div>

      <div class="gallery-item" data-category="commercial">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a2a3a,#2d2d2d);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;flex-direction:column;gap:8px;">
          <span style="font-size:2rem;">🏢</span>Commercial — Jersey City
        </div>
        <div class="gallery-item-caption">Commercial Flat Roof · Jersey City, NJ</div>
      </div>

      <div class="gallery-item" data-category="shingle">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#2a1a1a,#3d2d2d);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;flex-direction:column;gap:8px;">
          <span style="font-size:2rem;">🏘️</span>Shingle Roof — Bergen County
        </div>
        <div class="gallery-item-caption">Shingle Roof Installation · Bergen County, NJ</div>
      </div>

      <div class="gallery-item" data-category="flat">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#1c2c1c,#2d3d2d);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;flex-direction:column;gap:8px;">
          <span style="font-size:2rem;">🔧</span>Flat Roof — Hoboken
        </div>
        <div class="gallery-item-caption">Flat Roof Repair · Hoboken, NJ</div>
      </div>

      <div class="gallery-item" data-category="commercial">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#2d2d1a,#3d3d2a);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;flex-direction:column;gap:8px;">
          <span style="font-size:2rem;">🏗️</span>Commercial — North Bergen
        </div>
        <div class="gallery-item-caption">Commercial Roofing · North Bergen, NJ</div>
      </div>

      <div class="gallery-item" data-category="flat">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a1a2d,#2a2a3d);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;flex-direction:column;gap:8px;">
          <span style="font-size:2rem;">⚡</span>Torch-Down — West New York
        </div>
        <div class="gallery-item-caption">Torch-Down Flat Roof · West New York, NJ</div>
      </div>

    </div><!-- /gallery-grid -->

    <div class="text-center mt-40">
      <p style="color:#666; margin-bottom:20px;">See more of our work and read verified client reviews on our Google Business listing.</p>
      <a href="https://g.co/kgs/QF5nN1n" target="_blank" rel="noopener" class="btn btn-primary">View Google Reviews ⭐</a>
    </div>

  </div>
</section>

<div class="cta-section">
  <div class="container">
    <h2>Ready to Start Your Roofing Project?</h2>
    <p>Call Damian for a free estimate. Every project backed by our worry-free guarantee.</p>
    <div class="cta-btns">
      <a href="/newroofcontact/" class="btn btn-primary">Get Free Estimate</a>
      <a href="tel:2016388556" class="btn btn-outline">Call 201-638-8556</a>
    </div>
  </div>
</div>

<script>
// Gallery filter
document.querySelectorAll('.gallery-filter').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.gallery-filter').forEach(b => {
      b.classList.remove('btn-primary');
      b.classList.add('btn-dark');
    });
    this.classList.add('btn-primary');
    this.classList.remove('btn-dark');
    const filter = this.dataset.filter;
    document.querySelectorAll('.gallery-item').forEach(item => {
      item.style.display = (filter === 'all' || item.dataset.category === filter) ? 'block' : 'none';
    });
  });
});
</script>

<?php get_footer(); ?>
