    <?php
    $title = "Blog Page";
    require 'includes/header.php';
    require 'database.php';

    $statment = $pdo->prepare("SELECT * FROM posts ORDER BY created_at DESC");
    $statment->execute();
    $posts = $statment->fetchAll();

  

    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];


    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['DELETE'])) {
        $id = $_POST['id'];

        $statment = $pdo->prepare("DELETE FROM posts WHERE id = :id");
        $statment->execute(['id' => $id]);

        $_SESSION['message1'] = "Post muvaffaqiyatli o'chirildi!";
        header("Location: blog.php");
        exit;
    }

    

    ?>


    <section class="py-5 text-center container">
        <div class="row py-lg-5">
            <div class="col-lg-6 col-md-8 mx-auto">
                <h1 class="fw-light">Bizining blog</h1>
                <p class="lead text-body-secondary">
                    Something short and leading about the collection below—its
                    contents, the creator, etc. Make it short and sweet, but not too
                    short so folks don’t simply skip over it entirely.
                </p>
                <p>
                    <a href="post-create.php" class="btn btn-primary my-2">Post yaratish</a>
                    <a href="index.php" class="btn btn-secondary my-2">Bosh sahifa </a>
                </p>
            </div>
        </div>
    </section>
    <div class="album py-5 bg-body-tertiary">
        <div class="container">



            <?php if (isset($_SESSION['message'])) : ?>
                <div class="alert alert-success" role="alert">
                    <?= $_SESSION['message']; ?>
                    <?php unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['message1'])) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= $_SESSION['message1']; ?>
                    <?php unset($_SESSION['message1']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['message2'])) : ?>
                <div class="alert alert-info" role="alert">
                    <?= $_SESSION['message2']; ?>
                    <?php unset($_SESSION['message2']); ?>
                </div>
            <?php endif; ?>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

                <?php foreach ($posts as $post) : ?>
                    <div class="col">
                        <div class="card shadow-sm">
                            <svg
                                aria-label="Placeholder: Thumbnail"
                                class="bd-placeholder-img card-img-top"
                                height="225"
                                preserveAspectRatio="xMidYMid slice"
                                role="img"
                                width="100%"
                                xmlns="http://www.w3.org/2000/svg">
                                <title>Placeholder</title>
                                <rect width="100%" height="100%" fill="#55595c"></rect>
                                <text x="50%" y="50%" fill="#eceeef" dy=".3em">
                                    Thumbnail
                                </text>
                            </svg>
                            <div class="card-body">
                                <a href="posts.php?id=<?= $post['Id'] ?>">
                               <h5><?= htmlspecialchars($post['Title']) ?></h5></a>
                                <p class="card-text">
                                    <?= $post['Body'] ?>
                                </p>
                                <div
                                    class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <form method="post" action="" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            <input type="hidden" name="id" value="<?= $post['Id'] ?>">
                                            <input type="hidden" name="DELETE">
                                        <button

                                            type="submit"
                                            class="btn btn-sm btn-outline-secondary">
                                            Delete
                                        </button>
                                        </form>
                                      
                                           <a href="post-edit.php?id=<?= $post['Id'] ?>"
                                            class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>
                                        
                                    </div>
                                    <small class="text-body-secondary"><?= $post['Created_at'] ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>



    <?php require 'includes/footer.php'
    ?>