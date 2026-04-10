<?php
/**
 * page.php - Generic page template fallback
 * Used for any WordPress page that doesn't have a dedicated page-{slug}.php template.
 */
get_header(); ?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo;
      <span><?php the_title(); ?></span>
    </nav>
    <h1><?php the_title(); ?></h1>
    <?php if ( has_excerpt() ) : ?>
      <p><?php the_excerpt(); ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:860px;">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <div class="content-block entry-content">
        <?php the_content(); ?>
      </div>
    <?php endwhile; endif; ?>
  </div>
</section>

<div class="cta-section">
  <div class="container">
    <h2>Ready for a Free Estimate?</h2>
    <p>Call Damian or fill out our contact form — we respond fast.</p>
    <div class="cta-btns">
      <a href="<?php echo esc_url( home_url( '/newroofcontact/' ) ); ?>" class="btn btn-primary">Get Free Estimate</a>
      <a href="tel:2016388556" class="btn btn-outline">Call 201-638-8556</a>
    </div>
  </div>
</div>

<?php get_footer(); ?>
