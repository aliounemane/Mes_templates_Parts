<footer class="site-footer">

  <div class="footer-container">

    <!-- Colonne 1 -->
    <div class="footer-col">
      <h3><?php bloginfo('name'); ?></h3>
      <p>Sablage & peinture industrielle haut de gamme. Qualité, durabilité et précision.</p>
    </div>

    <!-- Colonne 2 -->
    <div class="footer-col">
      <h3>Navigation</h3>
      <?php
        wp_nav_menu([
          'theme_location' => 'footer',
          'container' => false,
          'menu_class' => 'footer-menu'
        ]);
      ?>
    </div>

    <!-- Colonne 3 -->
    <div class="footer-col">
      <h3>Contact</h3>
      <p>📞 +221 XX XXX XX XX</p>
      <p>📍 Dakar, Sénégal</p>
      <p>✉ contact@tonsite.com</p>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?> — Tous droits réservés</p>
  </div>


  <div class="footer-socials">

  <a href="#" class="social">
    <!-- Facebook -->
    <svg viewBox="0 0 24 24">
      <path d="M13 22v-8h3l1-4h-4V7c0-1.2.3-2 2-2h2V1h-3c-3 0-5 2-5 5v4H6v4h3v8z"/>
    </svg>
  </a>

  <a href="#" class="social">
    <!-- Instagram -->
    <svg viewBox="0 0 24 24">
      <path d="M7 2C4 2 2 4 2 7v10c0 3 2 5 5 5h10c3 0 5-2 5-5V7c0-3-2-5-5-5H7zm5 5a5 5 0 110 10 5 5 0 010-10zm6-1a1 1 0 110 2 1 1 0 010-2z"/>
    </svg>
  </a>

  <a href="#" class="social">
    <!-- LinkedIn -->
    <svg viewBox="0 0 24 24">
      <path d="M4 3a2 2 0 100 4 2 2 0 000-4zM3 8h2v13H3zM8 8h2v2h.1c.3-.6 1.1-1.2 2.3-1.2 2.5 0 3 1.7 3 4v7h-2v-6c0-1.5-.1-3-2-3-2 0-2.3 1.6-2.3 3v6H8z"/>
    </svg>
  </a>

</div>

</footer>


</body>
</html>

