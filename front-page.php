<?php get_header(); ?>

<main>
    <section class="hero">
        <div class="hero__content">
        <h1 class="hero__title">Diseñado para rendir. Hecho para destacar.</h1>
            <p class="hero__text">Equipación de ciclismo personalizada con materiales técnicos de alto rendimiento y diseño premium.
            </p>
            <a href="#" class="hero__button">Ir a tienda</a>
        </div>
        <div class="hero__image">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/resilience-modelo-hero.png" alt="Ciclista Resilience">
        </div>
    </section>
    <div class="spacer"></div>
        <?php
$args = [
  'post_type' => 'product',
  'posts_per_page' => 4,
];

$products = new WP_Query($args);

if ($products->have_posts()) :
  echo '<section class="new-products">';
  echo '<h2 class="new-products__title">Nuestras novedades</h2>';
  echo '<div class="spacer"></div>';
  echo '<div class="product-grid">';

  while ($products->have_posts()) : $products->the_post();
    global $product;
    ?>

    <article class="product-card">
      <a href="<?php the_permalink(); ?>">
      <div class="product-card__image">
  <?php echo woocommerce_get_product_thumbnail(); ?>
</div>
        <h3><?php the_title(); ?></h3>
        <span><?php echo $product->get_price_html(); ?></span>
      </a>
    </article>

    <?php
  endwhile;

  echo '</div>';
  echo '</section>';

  wp_reset_postdata();
endif;
?>

    <div class="spacer"></div>
    <!-- <section class="featured-products">
        <h2 class="featured-products__title">Nuestros destacados</h2>
    </section> -->
    <?php
$args = [
  'post_type' => 'product',
  'posts_per_page' => 4,
  'tax_query' => [
    [
      'taxonomy' => 'product_visibility',
      'field'    => 'name',
      'terms'    => 'featured',
    ],
  ]
];

$featured_products = new WP_Query($args);

if ($featured_products->have_posts()) :
  echo '<section class="featured-products">';
  echo '<h2 class="featured-products__title">Nuestros destacados</h2>';
  echo '<div class="spacer"></div>';
  echo '<div class="product-grid">';

  while ($featured_products->have_posts()) : $featured_products->the_post();
    global $product;
    ?>

    <article class="product-card">
      <a href="<?php the_permalink(); ?>">
      <div class="product-card__image">
  <?php echo woocommerce_get_product_thumbnail(); ?>
</div>
        <h3><?php the_title(); ?></h3>
        <span><?php echo $product->get_price_html(); ?></span>
      </a>
    </article>

    <?php
  endwhile;

  echo '</div>';
  echo '</section>';

  wp_reset_postdata();
endif;
?>
    <div class="spacer"></div>
    <section class="categories">
    <h2 class="categories__title">Buscar por categorias</h2>
    <div class="categories__grid">
        <div class="categories__grid__item item1">Categoria 1</div>
        <div class="categories__grid__item item2">Categoria 2</div>
        <div class="categories__grid__item item3">Categoria 3</div>
        <div class="categories__grid__item item4">Categoria 4</div>
    </div>
    </section>
    <div class="spacer"></div>
    <section class="reviews">CUSTOMER REVIEWS SECTION</section>
</main>

<?php get_footer(); ?>