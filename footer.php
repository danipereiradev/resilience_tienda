<div class="newsletter">
  <h3 class="newsletter__text">
    No te pierdas ninguna de nuestras promociones
  </h3>

  <div class="newsletter__input">
    <form class="newsletter-form">
      <label class="newsletter-label" for="newsletter-email">
        <span class="newsletter-icon">✉</span>
        <input
          id="newsletter-email"
          type="email"
          placeholder="AÑADIR CORREO ELECTRÓNICO"
        >
      </label>

      <button type="submit" class="newsletter-button">
        SUSCRIBIRSE AL NEWSLETTER
      </button>
    </form>
  </div>
</div>

<footer class="footer">
  <div class="container footer__content">
    <div class="footer__brand">
      <div class="footer__logo">
        <img
          width="150"
          src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/logo-resilience-gray.webp"
          alt="Logotipo Resilience"
        >
      </div>

      <div class="footer__icons">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 20 20">
          <path fill="#000" d="M13 10a3 3 0 1 1-6 0q.001-.257.049-.5H6v3.997c0 .278.225.503.503.503h6.995a.503.503 0 0 0 .502-.503V9.5h-1.049q.048.243.049.5m-3 2a2 2 0 1 0-.001-4.001A2 2 0 0 0 10 12m2.4-4.1h1.199a.3.3 0 0 0 .301-.3V6.401a.3.3 0 0 0-.301-.301H12.4a.3.3 0 0 0-.301.301V7.6c.001.165.136.3.301.3M10 .4A9.6 9.6 0 0 0 .4 10a9.6 9.6 0 0 0 9.6 9.6a9.6 9.6 0 0 0 9.6-9.6A9.6 9.6 0 0 0 10 .4m5 13.489C15 14.5 14.5 15 13.889 15H6.111C5.5 15 5 14.5 5 13.889V6.111C5 5.5 5.5 5 6.111 5h7.778C14.5 5 15 5.5 15 6.111z"/>
        </svg>

        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24"><path fill="#000" d="M12 2.06c-5.5 0-10 4.5-10 10c0 4.94 3.61 9.06 8.33 9.89l.06-.05h-.06v-7.06h-2.5v-2.78h2.5V9.84c0-2.5 1.61-3.89 3.89-3.89c.72 0 1.5.11 2.22.22v2.56h-1.28c-1.22 0-1.5.61-1.5 1.39v1.94h2.67l-.44 2.78h-2.22v7.06h-.06l.06.05c4.72-.83 8.33-4.94 8.33-9.89c0-5.5-4.5-10-10-10"/></svg>
      </div>
    </div>

    <div class="footer__links">
      <h3>Resilience</h3>
      <ul>
        <li><a href="#">Inicio</a></li>
        <li><a href="#">Tienda</a></li>
        <li><a href="#">Novedades</a></li>
        <li><a href="#">Sobre nosotros</a></li>
      </ul>
    </div>

    <div class="footer__links">
      <h3>Información</h3>
      <ul>
        <li><a href="#">Atención al cliente</a></li>
        <li><a href="#">Detalles de envío</a></li>
        <li><a href="#">Términos y condiciones</a></li>
        <li><a href="#">Política de privacidad</a></li>
      </ul>
    </div>

    <div class="footer__links">
      <h3>Cuenta</h3>
      <ul>
        <li><a href="#">Mi cuenta</a></li>
        <li><a href="#">Gestionar entregas</a></li>
        <li><a href="#">Pedidos</a></li>
        <li><a href="#">Pagos</a></li>
      </ul>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>