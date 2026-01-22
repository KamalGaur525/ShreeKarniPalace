<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header id="navbar">
  <div class="container">
    <nav class="nav-bar">

      <button class="menu-toggle" aria-label="Open Menu">
        <span></span><span></span><span></span>
      </button>

      <div class="logo-container">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" class="logo-img">
        <span class="logo-text">Shree Karni Palace</span>
      </div>

      <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#rooms">Suites</a>
        <a href="#dining">Dining</a>
        <a href="#wellness">Wellness</a>
        <a href="#events">Events</a>
      </div>

      <a href="#book" class="btn-luxury2">Reserve</a>

    </nav>
  </div>
</header>
<aside class="mobile-sidebar" id="mobileSidebar">
  <button class="close-menu" aria-label="Close Menu">✕</button>
  <a href="#home">Home</a>
  <a href="#rooms">Suites</a>
  <a href="#dining">Dining</a>
  <a href="#wellness">Wellness</a>
  <a href="#events">Events</a>
   <a href="#book ">Reserve</a>
</aside>
