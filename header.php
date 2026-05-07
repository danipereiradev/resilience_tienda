<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="header">

  <div class="header__top-banner">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
  <path fill="currentColor" d="M18 18.5a1.5 1.5 0 0 1-1.5-1.5a1.5 1.5 0 0 1 1.5-1.5a1.5 1.5 0 0 1 1.5 1.5a1.5 1.5 0 0 1-1.5 1.5m1.5-9l1.96 2.5H17V9.5m-11 9A1.5 1.5 0 0 1 4.5 17A1.5 1.5 0 0 1 6 15.5A1.5 1.5 0 0 1 7.5 17A1.5 1.5 0 0 1 6 18.5M20 8h-3V4H3c-1.11 0-2 .89-2 2v11h2a3 3 0 0 0 3 3a3 3 0 0 0 3-3h6a3 3 0 0 0 3 3a3 3 0 0 0 3-3h2v-5z"/></svg>
   <p class="header__top-banner-text">
   Todos los envíos gratuitos en pedidos superiores a 50,00€ <a href="#" class="header__cart">
  
</a>
   </p>
   
  </div>
<div class="container">
  <div class="header__nav">

  <div class="header__logo">
  <img width=150 src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/logo-resilience.png" alt="Logo de la marca resilience">
   </div>

   <?php
$menu_items = wp_get_nav_menu_items('Menú principal');

if ($menu_items) : ?>
  <nav class="header__menu">
    <ul class="header__menu-list">

      <?php foreach ($menu_items as $menu_item) : ?>
        <li class="header__menu-item">
          <a class="header__menu-link" href="<?php echo esc_url($menu_item->url); ?>">
            <?php echo esc_html($menu_item->title); ?>
          </a>
        </li>
      <?php endforeach; ?>

    </ul>
  </nav>
<?php endif; ?>

    <div class="header__search">
    <input type="search" class="header__search-input" placeholder="Buscar productos..." >
</div>

    <div class="header__icons">
    <a href="/carrito" class="header__icons-cart"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="#000" d="M17 18a2 2 0 0 1 2 2a2 2 0 0 1-2 2a2 2 0 0 1-2-2c0-1.11.89-2 2-2M1 2h3.27l.94 2H20a1 1 0 0 1 1 1c0 .17-.05.34-.12.5l-3.58 6.47c-.34.61-1 1.03-1.75 1.03H8.1l-.9 1.63l-.03.12a.25.25 0 0 0 .25.25H19v2H7a2 2 0 0 1-2-2c0-.35.09-.68.24-.96l1.36-2.45L3 4H1zm6 16a2 2 0 0 1 2 2a2 2 0 0 1-2 2a2 2 0 0 1-2-2c0-1.11.89-2 2-2m9-7l2.78-5H6.14l2.36 5z"/></svg></a>
    <a href="/mi-cuenta" class="header__icons-account"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 16 16"><path fill="#1a1a1a" d="M6 5a2 2 0 1 1 4 0a2 2 0 0 1-4 0m-.5 3h5A1.5 1.5 0 0 1 12 9.5c0 1.116-.459 2.01-1.212 2.615C10.047 12.71 9.053 13 8 13s-2.047-.29-2.788-.885C4.46 11.51 4 10.616 4 9.5A1.5 1.5 0 0 1 5.5 8M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0M1 8a7 7 0 1 1 14 0A7 7 0 0 1 1 8"/></svg></a>
    </div>

  </div>
  </div>
</header>