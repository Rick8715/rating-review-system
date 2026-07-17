<script>
   if(localStorage.getItem('theme') == 'dark'){
      document.documentElement.style.background = 'linear-gradient(135deg, #0a0f2e, #0d2137, #0a0f2e)';
      document.documentElement.classList.add('dark-mode');
   }
</script>

<header class="header">

   <section class="flex">

      <a href="all_posts.php" class="logo">Logo.</a>

      <nav class="navbar">
         <div class="social-wrapper">
            <div class="far fa-eye social-toggle"></div>
            <div class="social-icons">
               <a href="https://www.threads.com/?hl=en" target="_blank" class="fab fa-threads"></a>
               <a href="https://www.instagram.com/" target="_blank" class="fab fa-instagram"></a>
               <a href="https://x.com/" target="_blank" class="fab fa-x-twitter"></a>
               <a href="https://www.youtube.com/" target="_blank" class="fab fa-youtube"></a>
            </div>
         </div>
         <a href="login.php" class="fas fa-arrow-right-to-bracket"></a>
         <a href="register.php" class="far fa-registered"></a>
         <div id="theme-btn" class="fas fa-moon"></div>
         <?php if($user_id != ''){ ?>
            <div id="user-btn" class="far fa-user"></div>
         <?php } ?>
      </nav>

      <?php if($user_id != ''){ ?>
      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ? LIMIT 1");
            $select_profile->execute([$user_id]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            if($fetch_profile){
         ?>
            <?php if(!empty($fetch_profile['image'])){ ?>
               <img src="uploaded_files/<?= htmlspecialchars($fetch_profile['image']); ?>" alt="profile image" class="image">
            <?php } ?>
            <p><?= htmlspecialchars($fetch_profile['name']); ?></p>
            <a href="update.php" class="btn">update profile</a>
            <a href="components/logout.php" class="delete-btn" onclick="return confirm('logout from this website?');">logout</a>
         <?php }else{ ?>
            <div class="flex-btn">
               <p>please login or register!</p>
               <a href="login.php" class="inline-option-btn">login</a>
               <a href="register.php" class="inline-option-btn">register</a>
            </div>
         <?php } ?>
      </div>
      <?php } ?>

   </section>

</header>