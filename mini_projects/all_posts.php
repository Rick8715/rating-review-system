<?php

include 'components/connect.php';

$search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
$posts_per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $posts_per_page;

$count_posts = $conn->prepare("SELECT COUNT(*) FROM `posts` WHERE title LIKE ?");
$count_posts->execute(['%'.$search.'%']);
$total_posts = $count_posts->fetchColumn();
$total_pages = ceil($total_posts / $posts_per_page);

if($user_id == ''){
   header('location:login.php');
   exit();
}

if(isset($_POST['submit'])){

   $id = create_unique_id();
   $title = htmlspecialchars(strip_tags($_POST['title']));

   $image = $_FILES['image']['name'];
   $image = htmlspecialchars(strip_tags($image));
   $ext = pathinfo($image, PATHINFO_EXTENSION);
   $rename = create_unique_id().'.'.$ext;
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_files/'.$rename;

   if(empty($title)){
      $warning_msg[] = 'Please enter a title!';
   }elseif(empty($image)){
      $warning_msg[] = 'Please upload an image!';
   }elseif($image_size > 2000000){
      $warning_msg[] = 'Image size is too large!';
   }else{
      move_uploaded_file($image_tmp_name, $image_folder);
      $add_post = $conn->prepare("INSERT INTO `posts`(id, title, image) VALUES(?,?,?)");
      $add_post->execute([$id, $title, $rename]);
      $success_msg[] = 'Post added successfully!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>all posts</title>

   <script>
      if(localStorage.getItem('theme') == 'dark'){
         document.documentElement.style.background = 'linear-gradient(135deg, #0a0f2e, #0d2137, #0a0f2e)';
         document.documentElement.classList.add('dark-mode');
      }
   </script>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- header section starts  -->
<?php include 'components/header.php'; ?>
<!-- header section ends -->

<!-- view all posts section starts  -->

<section class="account-form">

   <form action="" method="post" enctype="multipart/form-data">
      <h3>add new post</h3>
      <p class="placeholder">post title <span>*</span></p>
      <input type="text" name="title" required maxlength="50" placeholder="enter post title" class="box">
      <p class="placeholder">post image <span>*</span></p>
      <input type="file" name="image" required class="box" accept="image/*">
      <input type="submit" value="add post" name="submit" class="btn">
      <a href="all_posts.php" class="option-btn">Leave it</a>
   </form>

</section>

<section class="all-posts">

   <div class="heading">
      <h1>all posts</h1>
      <form action="" method="GET" class="search-form">
         <input type="text" name="search" placeholder="search posts..." class="box" value="<?= $search; ?>">
         <button type="submit" class="inline-btn"><i class="fas fa-search"></i></button>
      </form>
   </div>

   <div class="box-container">

   <?php
      $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE title LIKE ? LIMIT ? OFFSET ?");
      $select_posts->bindValue(1, '%'.$search.'%', PDO::PARAM_STR);
      $select_posts->bindValue(2, $posts_per_page, PDO::PARAM_INT);
      $select_posts->bindValue(3, $offset, PDO::PARAM_INT);
      $select_posts->execute();
      if($select_posts->rowCount() > 0){
         while($fetch_post = $select_posts->fetch(PDO::FETCH_ASSOC)){

         $post_id = $fetch_post['id'];

         $get_ratings = $conn->prepare("SELECT * FROM `reviews` WHERE post_id = ?");
         $get_ratings->execute([$post_id]);
         $total_reviews = $get_ratings->rowCount();
         $total_ratings = 0;
         while($fetch_rating = $get_ratings->fetch(PDO::FETCH_ASSOC)){
            $total_ratings += $fetch_rating['rating'];
         }
         if($total_reviews != 0){
            $average = round($total_ratings / $total_reviews, 1);
         }else{
            $average = 0;
         }
   ?>
   <div class="box">
      <img src="uploaded_files/<?= $fetch_post['image']; ?>" alt="" class="image">
      <h3 class="title"><?= $fetch_post['title']; ?></h3>
      <p class="total-reviews">
         <?= $average; ?>
         <?php for($i = 1; $i <= 5; $i++){ ?>
            <?php if($i <= floor($average)){ ?>
               <i class="fas fa-star" style="color:#f4d03f;"></i>
            <?php }elseif($average - floor($average) >= 0.5 && $i == ceil($average)){ ?>
               <i class="fas fa-star-half-alt" style="color:#f4d03f;"></i>
            <?php }else{ ?>
               <i class="far fa-star" style="color:#f4d03f;"></i>
            <?php } ?>
         <?php } ?>
         <span>(<?= $total_reviews; ?>)</span>
      </p>
      <a href="view_post.php?get_id=<?= $post_id; ?>" class="inline-btn">view post</a>
   </div>
   <?php
      }
   }else{
      echo '<p class="empty">no posts found!</p>';
   }
   ?>

   </div>

   <!-- pagination starts -->
   <?php if($total_pages > 1){ ?>
   <div class="pagination">
      <?php if($page > 1){ ?>
         <a href="?page=<?= $page - 1; ?>&search=<?= $search; ?>" class="inline-option-btn">previous</a>
      <?php } ?>
      <?php for($i = 1; $i <= $total_pages; $i++){ ?>
         <a href="?page=<?= $i; ?>&search=<?= $search; ?>" class="<?= $i == $page ? 'inline-btn' : 'inline-option-btn'; ?>"><?= $i; ?></a>
      <?php } ?>
      <?php if($page < $total_pages){ ?>
         <a href="?page=<?= $page + 1; ?>&search=<?= $search; ?>" class="inline-option-btn">next</a>
      <?php } ?>
   </div>
   <?php } ?>
   <!-- pagination ends -->

</section>

<!-- view all posts section ends -->
<?php include 'components/footer.php'; ?>

<!-- sweetalert cdn link  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<?php include 'components/alerts.php'; ?>

</body>
</html>