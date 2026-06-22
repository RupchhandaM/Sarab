 <!-- FOOTER -->
      <footer>
         <div class="container">
            <div class="row g-5">
               <div class="col-lg-4">
                  <div class="fnm"><?php bloginfo('name'); ?></div>
                  <p class="fdesc">We bring the world's finest flavors together in a fast, friendly, and affordable experience. Every meal crafted with love.</p>
                  <div class="fsoc">
                     <a href="<?php echo esc_url(get_option('sarab_facebook', '#')); ?>" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                     <a href="<?php echo esc_url(get_option('sarab_instagram', '#')); ?>" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                     <a href="<?php echo esc_url(get_option('sarab_twitter', '#')); ?>" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                     <a href="<?php echo esc_url(get_option('sarab_youtube', '#')); ?>" target="_blank" rel="noopener"><i class="fab fa-youtube"></i></a>
                     <a href="<?php echo esc_url(get_option('sarab_tiktok', '#')); ?>" target="_blank" rel="noopener"><i class="fab fa-tiktok"></i></a>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-2">
                  <div class="ftit">Quick Links</div>
                  <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary-menu',
                        'container'      => false,
                        'menu_class'     => 'flinks ps-0',
                    ));
                    ?>
               </div>
               <div class="col-sm-6 col-lg-2">
                  <div class="ftit">Our Menu</div>
                  <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer-menu',
                        'container'      => false,
                        'menu_class'     => 'flinks ps-0',
                    ));
                    ?>
               </div>
               <div class="col-lg-4">
                  <div class="ftit">Get In Touch</div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-map-marker-alt"></i></div>
                     <div class="fciinfo"><strong>Address</strong><?php echo esc_html(get_option('sarab_address', '42 Flavor Street, NY')); ?></div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-phone-alt"></i></div>
                     <div class="fciinfo"><strong>Phone</strong><?php echo esc_html(get_option('sarab_phone', '+1 (800) 123-4567')); ?></div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-envelope"></i></div>
                     <div class="fciinfo"><strong>Email</strong><?php echo esc_html(get_option('sarab_email', 'hello@sarabfood.com')); ?></div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-clock"></i></div>
                     <div class="fciinfo"><strong>Hours</strong>Wed - Sun: 09 AM - 11 PM</div>
                  </div>
               </div>
            </div>
         </div>
         <div class="fbot">
            <div class="container">
               <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                  <p>&copy; <?php echo date('Y'); ?> <span><?php bloginfo('name'); ?></span>. All Rights Reserved.</p>
                  <div><a href="#">Privacy Policy</a><a href="#">Terms</a><a href="#">Cookies</a></div>
               </div>
            </div>
         </div>
      </footer>
      <!-- Floating cart -->
      <!-- <div class="cartfl"><i class="fas fa-shopping-cart"></i><span>My Cart</span><div class="ccount" id="cartCount">0</div></div> -->
      <!-- Back to top -->
      <button id="btt" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-chevron-up"></i></button>
    
	
      <?php wp_footer(); ?>
   </body>
</html>