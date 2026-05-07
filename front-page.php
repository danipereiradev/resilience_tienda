<?php get_header(); ?>

<main>
    <section class="hero">
      <div class="container-flex">
        <div class="hero__content">
        <h1 class="hero__title">Diseñado para rendir. Hecho para destacar.</h1>
            <p class="hero__text">Equipación de ciclismo personalizada con materiales técnicos de alto rendimiento y diseño premium.
            </p>
            <a href="#" class="hero__button">Ir a tienda</a>
        </div>
        <div class="hero__image">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/resilience-modelo-image.png" alt="Ciclista Resilience">
        </div>
        </div>
    </section>
    <div class="spacer"></div>
        <div class="container">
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
  echo '<div class="spacer"></div>';
  echo '<a href="/tienda" class="button-seeall">Ver todas</a>';
  echo '</section>';

  wp_reset_postdata();
endif;
?> 
        </div>
        
    <div class="spacer"></div>
    <div class="container">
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
  echo '<div class="spacer"></div>';
  echo '<a href="/tienda" class="button-seeall">Ver todas</a>';
  echo '</section>';

  wp_reset_postdata();
endif;
?>
    </div>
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
   <div class="container">
   <?php
$reviews = [
  [
    'name' => 'Laura Martínez',
    'rating' => 5,
    'text' => 'Muy buena experiencia de compra. La web es fácil de usar, el pedido llegó rápido y la calidad del producto me sorprendió para bien.',
  ],
  [
    'name' => 'Carlos Hernández',
    'rating' => 5,
    'text' => 'Todo perfecto. Encontré justo lo que buscaba, el proceso de pago fue sencillo y recibí el paquete en pocos días.',
  ],
  [
    'name' => 'Marta Sánchez',
    'rating' => 5,
    'text' => 'Me encantó la atención al cliente. Resolviendo una duda fueron muy amables y el producto llegó en perfecto estado.',
  ],
  [
    'name' => 'Javier López',
    'rating' => 5,
    'text' => 'La calidad es muy buena y las fotos representan bien el producto. Sin duda volveré a comprar.',
  ],
  [
    'name' => 'Ana García',
    'rating' => 5,
    'text' => 'Compra rápida, cómoda y sin complicaciones. El envío fue puntual y el embalaje estaba muy cuidado.',
  ],
  [
    'name' => 'David Romero',
    'rating' => 5,
    'text' => 'Excelente servicio. Me gustó mucho la variedad de productos y la relación calidad-precio.',
  ],
];

$review_slides = array_chunk($reviews, 3);
?>

<section class="reviews">
  <div class="reviews__title-container">
    <svg class="review-google-logo" width="28" height="28" viewBox="0 0 48 48" aria-label="Google" role="img" xmlns="http://www.w3.org/2000/svg">
      <path fill="#4285F4" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
      <path fill="#34A853" d="M46.98 24.55c0-1.57-.15-3.08-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
      <path fill="#FBBC05" d="M10.53 28.59A14.45 14.45 0 0 1 9.75 24c0-1.59.28-3.14.78-4.59l-7.98-6.19A23.91 23.91 0 0 0 0 24c0 3.85.92 7.48 2.56 10.78l7.97-6.19z"/>
      <path fill="#EA4335" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
    </svg>

    <h2 class="reviews__title">Nuestros clientes opinan</h2>
  </div>

  <div class="reviews-carousel">
    <button class="reviews-carousel__button reviews-carousel__button--prev" type="button" aria-label="Ver opiniones anteriores">
      ‹
    </button>

    <div class="reviews-carousel__viewport">
      <div class="reviews-carousel__track">
        <?php foreach ($review_slides as $slide) : ?>
          <div class="reviews-carousel__slide">
            <?php foreach ($slide as $review) : ?>
              <div class="reviews__grid-review">
                <div 
                  class="review-stars" 
                  aria-label="Valoración: <?php echo esc_attr($review['rating']); ?> de 5"
                >
                  <?php echo str_repeat('★', $review['rating']); ?>
                </div>

                <h4><?php echo esc_html($review['name']); ?></h4>

                <p>“<?php echo esc_html($review['text']); ?>”</p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <button class="reviews-carousel__button reviews-carousel__button--next" type="button" aria-label="Ver más opiniones">
      ›
    </button>
  </div>
</section>
   </div>
</main>

<?php get_footer(); ?>