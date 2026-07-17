<?php

include 'components/connect.php';

if($user_id == ''){
   header('location:login.php');
   exit();
}

if(isset($_GET['get_id'])){
   $get_id = $_GET['get_id'];
}else{
   $get_id = '';
   header('location:all_posts.php');
   exit();
}

if(isset($_POST['submit'])){

   $title = htmlspecialchars(strip_tags($_POST['title']));

   $image = $_FILES['image']['name'];
   $image = htmlspecialchars(strip_tags($image));
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];

   if(!empty($title)){
      $update_title = $conn->prepare("UPDATE `posts` SET title = ? WHERE id = ?");
      $update_title->execute([$title, $get_id]);
      $success_msg[] = 'Title updated!';
   }

   if(!empty($image)){
      if($image_size > 2000000){
         $warning_msg[] = 'Image size is too large!';
      }else{
         $select_old = $conn->prepare("SELECT * FROM `posts` WHERE id = ? LIMIT 1");
         $select_old->execute([$get_id]);
         $fetch_old = $select_old->fetch(PDO::FETCH_ASSOC);
         if($fetch_old['image'] != ''){
            unlink('uploaded_files/'.$fetch_old['image']);
         }
         $ext = pathinfo($image, PATHINFO_EXTENSION);
         $rename = create_unique_id().'.'.$ext;
         move_uploaded_file($image_tmp_name, 'uploaded_files/'.$rename);
         $update_image = $conn->prepare("UPDATE `posts` SET image = ? WHERE id = ?");
         $update_image->execute([$rename, $get_id]);
         $success_msg[] = 'Image updated!';
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>edit post</title>

   <script>
      if(localStorage.getItem('theme') == 'dark'){
         document.documentElement.classList.add('dark-mode');
      }
   </script>

   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/header.php'; ?>

<section class="account-form">

   <?php
      $select_post = $conn->prepare("SELECT * FROM `posts` WHERE id = ? LIMIT 1");
      $select_post->execute([$get_id]);
      $fetch_post = $select_post->fetch(PDO::FETCH_ASSOC);
   ?>

   <form action="" method="post" enctype="multipart/form-data">
      <h3>edit post</h3>
      <p class="placeholder">post title</p>
      <input type="text" name="title" maxlength="50" placeholder="<?= htmlspecialchars($fetch_post['title']); ?>" class="box">
      <p class="placeholder">post image</p>
      <?php if($fetch_post['image'] != ''){ ?>
         <img src="uploaded_files/<?= $fetch_post['image']; ?>" alt="" class="image">
      <?php } ?>
      <input type="file" name="image" class="box" accept="image/*">
      <input type="submit" value="update post" name="submit" class="btn">
      <a href="view_post.php?get_id=<?= $get_id; ?>" class="option-btn">go back</a>
   </form>

</section>

<?php include 'components/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alerts.php'; ?>

</body>
</html>