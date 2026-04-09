<?php
$title = "Blog Page";
require 'includes/header.php';
require 'database.php';

$id = $_GET['id'] ?? null;

$statment = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$statment->execute(['id' => $id]);
$post = $statment->fetch();


?>

<div class="container py-5 mt-5">
    <h5><?= $post['Id'] ?></h5>
 <h1 class="text-body-emphasis">
    
 <?= htmlspecialchars($post['Title']) ?></h1>
      <p class="fs-5 col-md-8">
       <?= $post['Body'] ?>
      </p>
      <p><?= $post['Created_at'] ?></p>
      <hr class="col-3 col-md-2 mb-5" />
    
     
</div>
<?php require 'includes/footer.php'; ?>