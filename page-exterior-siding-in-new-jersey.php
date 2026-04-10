<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- TOP BAR -->
<div class="top-bar">
  <div class="container">
    <div class="top-bar-left">
      <span>📍 Union City, NJ | Serving All of North Jersey</span>
      <span>NJHIC License #: 13VH11705800</span>
    </div>
    <div class="top-bar-right">
      <a href="https://www.facebook.com/Damianborges1961/" target="_blank" rel="noopener" aria-label="Facebook">FB</a>
      <a href="https://www.instagram.com/gabyroofingandsiding" target="_blank" rel="noopener" aria-label="Instagram">IG</a>
      <a href="https://www.twitter.com/gabyroofing" target="_blank" rel="noopener" aria-label="Twitter">TW</a>
    </div>
  </div>
</div>

<!-- HEADER -->
<header class="site-header" id="site-header">
  <div class="header-inner">

    <!-- LOGO -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="Gaby Roofing Home">
      <span class="logo-main">GABY <span>ROOFING</span></span>
      <span class="logo-tagline">The Flat Roof Specialist · North Jersey</span>
    </a>

    <!-- PRIMARY NAV -->
    <nav class="desktop-nav" aria-label="Primary navigation">
      <ul class="main-nav">
        <li <?php if ( is_front_page() ) echo 'class="current-menu-item"'; ?>>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        </li>
        <li class="has-dropdown <?php if ( is_page( array( 'roofing-services-in-nj','flat-roof-installation-in-newjersey','shingle-roofing-installation-in-new-jersey','exterior-siding-in-new-jersey','commercial-roofing-in-jersey-city' ) ) ) echo 'current-menu-ancestor'; ?>">
          <a href="<?php echo esc_url( home_url( '/roofing-services-in-nj/' ) ); ?>">Services</a>
          <ul class="sub-menu">
            <li><a href="<?php echo esc_url( home_url( '/flat-roof-installation-in-newjersey/' ) ); ?>">Flat Roofing</a></li>
            <li><a href="<?php echo esc_url( home_url( '/shingle-roofing-installation-in-new-jersey/' ) ); ?>">Shingle Roofing</a></li>
            <li><a href="<?php echo esc_url( home_url( '/exterior-siding-in-new-jersey/' ) ); ?>">Exterior Siding</a></li>
            <li><a href="<?php echo esc_url( home_url( '/commercial-roofing-in-jersey-city/' ) ); ?>">Commercial Roofing</a></li>
          </ul>
        </li>
        <li <?php if ( is_page( 'why-a-new-roof' ) ) echo 'class="current-menu-item"'; ?>>
          <a href="<?php echo esc_url( home_url( '/why-a-new-roof/' ) ); ?>">Project Gallery</a>
        </li>
        <li <?php if ( is_page( 'roofreplacement' ) ) echo 'class="current-menu-item"'; ?>>
          <a href="<?php echo esc_url( home_url( '/roofreplacement/' ) ); ?>">Roofing FAQ</a>
        </li>
        <li <?php if ( is_page( 'newroofcontact' ) ) echo 'class="current-menu-item"'; ?>>
          <a href="<?php echo esc_url( home_url( '/newroofcontact/' ) ); ?>">Contact</a>
        </li>
      </ul>
    </nav>

    <!-- CTA + PHONE -->
    <div class="header-cta">
      <div class="header-phone">
        <span class="header-phone-label">Free Estimate</span>
        <a href="tel:2016388556" class="header-phone-number">201-638-8556</a>
      </div>
      <a href="<?php echo esc_url( home_url( '/newroofcontact/' ) ); ?>" class="btn btn-primary" style="display:none;" id="header-contact-btn">Get Quote</a>
      <button class="hamburger" id="hamburger-btn" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>

  </div>

  <!-- MOBILE NAV -->
  <nav class="mobile-nav" id="mobile-nav" aria-label="Mobile navigation">
    <ul>
      <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
      <li><a href="<?php echo esc_url( home_url( '/roofing-services-in-nj/' ) ); ?>">Services</a>
        <ul class="sub-menu">
          <li><a href="<?php echo esc_url( home_url( '/flat-roof-installation-in-newjersey/' ) ); ?>">↳ Flat Roofing</a></li>
          <li><a href="<?php echo esc_url( home_url( '/shingle-roofing-installation-in-new-jersey/' ) ); ?>">↳ Shingle Roofing</a></li>
          <li><a href="<?php echo esc_url( home_url( '/exterior-siding-in-new-jersey/' ) ); ?>">↳ Exterior Siding</a></li>
          <li><a href="<?php echo esc_url( home_url( '/commercial-roofing-in-jersey-city/' ) ); ?>">↳ Commercial Roofing</a></li>
        </ul>
      </li>
      <li><a href="<?php echo esc_url( home_url( '/why-a-new-roof/' ) ); ?>">Project Gallery</a></li>
      <li><a href="<?php echo esc_url( home_url( '/roofreplacement/' ) ); ?>">Roofing FAQ</a></li>
      <li><a href="<?php echo esc_url( home_url( '/newroofcontact/' ) ); ?>">Contact</a></li>
      <li><a href="tel:2016388556" style="color:#c0392b;">📞 201-638-8556</a></li>
    </ul>
  </nav>
</header>
<!-- /HEADER -->
