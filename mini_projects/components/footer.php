<footer class="footer">
   <div class="footer-container">
      <div class="footer-box">
         <a href="all_posts.php" class="logo">Logo.</a>
         <p>A review website where you can share your thoughts and ratings on your favorite posts.</p>
         <div class="footer-socials">
            <a href="https://www.threads.com/?hl=en" class="fab fa-threads" target="_blank"></a>
            <a href="https://www.instagram.com/" class="fab fa-instagram" target="_blank"></a>
            <a href="https://x.com/" class="fab fa-x-twitter" target="_blank"></a>
            <a href="https://www.youtube.com/" class="fab fa-youtube" target="_blank"></a>
         </div>
      </div>
      <div class="footer-box">
         <h3>quick links</h3>
         <a href="all_posts.php"><i class="fas fa-chevron-right"></i> home</a>
         <a href="login.php"><i class="fas fa-chevron-right"></i> login</a>
         <a href="register.php"><i class="fas fa-chevron-right"></i> register</a>
         <?php if($user_id != ''){ ?>
            <a href="update.php"><i class="fas fa-chevron-right"></i> update profile</a>
         <?php } ?>
      </div>
      <div class="footer-box">
         <h3>contact us</h3>
         <p><i class="fas fa-envelope"></i> email@gmail.com</p>
         <p><i class="fas fa-phone"></i> +91 12345 67890</p>
         <p><i class="fas fa-map-marker-alt"></i> Kolkata, India</p>
      </div>
   </div>
   <div class="footer-bottom">
      <p>© <?= date('Y'); ?> Logo. All rights reserved.</p>
   </div>
</footer>