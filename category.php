<?php
session_start();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

include "db_conn.php";
include "php/func-book.php";
$books = get_all_books_by_category($conn, $id);

include "php/func-author.php";
$authors = get_all_author($conn);

include "php/func-category.php";
$categories = get_all_categories($conn);
$current_category = get_category($conn, $id);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $current_category['name'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded mt-2 sticky-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php" style="font-family: Georgia, 'Times New Roman', Times, serif;">Bookstore</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="contact-us.php">Contact us</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                        <li class="nav-item dropdown user-logo">
                            <?php if (isset($_SESSION['user_id'])) { ?>
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <span class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width:18px; height:18px;">
                                        <b><?= strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></b>
                                    </span>
                                    <?= htmlspecialchars($_SESSION['user_name']); ?>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                                    <?php if ($_SESSION['user_role'] == 'admin') { ?>
                                        <li><a class="dropdown-item" href="admin.php"><i class="fa fa-cog me-2"></i>Dashboard</a></li>
                                    <?php } else { ?>
                                        <li><a class="dropdown-item" href="index.php"><i class="fa fa-home me-2"></i>Home</a></li>
                                    <?php } ?>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="logout.php"><i class="fa fa-sign-out-alt me-2"></i>Logout</a></li>
                                </ul>
                            <?php } else { ?>
                                <a class="nav-link" href="login.php"><i class="fa fa-sign-in-alt me-1"></i> Login</a>
                            <?php } ?>
                        </li>
                    </ul>
                    <form action="search.php" method="get" class="ms-auto d-flex" style="max-width: 30rem; width:100%;">
                        <div class="input-group w-100">
                            <span class="input-group-text bg-dark border-secondary text-light">
                                <i class="fa fa-search"></i>
                            </span>
                            <input name="key" type="text" class="form-control bg-dark text-light border-secondary" placeholder="Search books...">
                        </div>
                    </form>
                </div>
            </div>
        </nav>

        <h1 class="display-4 p-3 fs-3">
            <?= $current_category['name'] ?>
        </h1>
        <?php if ($books == 0) { ?>
            <div class="alert alert-warning text-center mt-3 p-5" role="alert">
                <img src="assets/out-of-stock-1.png" width="70"><br>
                No books found in the database.
            </div>
        <?php } else { ?>
            <div class="d-flex pt-3 align-items-start">
                <div class="pdf-list d-flex flex-wrap">
                    <?php foreach ($books as $book) { ?>
                        <a href="book-details.php?id=<?= $book['id'] ?>" class="text-decoration-none text-dark">
                            <div class="card m-3" style="width: 15rem;">
                                <img src="uploads/cover/<?= $book['cover'] ?>" class="card-img-top" alt="Book cover">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $book['title'] ?></h5>
                                    <p class="card-text small text-muted">
                                        <b>
                                            <?php foreach ($categories as $category) {
                                                if ($category['id'] == $book['category_id']) {
                                                    echo $category['name'];
                                                    break;
                                                }
                                            } ?>
                                        </b><br>
                                        <b>By
                                            <?php foreach ($authors as $author) {
                                                if ($author['id'] == $book['author_id']) {
                                                    echo $author['name'];
                                                    break;
                                                }
                                            } ?>
                                        </b>
                                    </p>
                                    <br>
                                    <a href="uploads/files/<?= $book['file'] ?>" class="btn btn-success btn-sm">Open</a>
                                    <a href="uploads/files/<?= $book['file'] ?>" class="btn btn-primary btn-sm" download="<?= $book['title'] ?>">Download</a>
                                </div>
                            </div>
                        </a>
                    <?php } ?>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <?php if ($categories == 0) {
                        //do nothing
                    } else { ?>
                        <div class="category">
                            <div class="list-group mt-2" style="width: 200px;">
                                <a href="" class="list-group-item list-group-item-action active">Category</a>
                                <?php foreach ($categories as $category) { ?>
                                    <a href="category.php?id=<?= $category['id'] ?>" class="list-group-item list-group-item-action"><?= $category['name'] ?></a>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <br>
                    <?php if ($authors == 0) {
                        //do nothing
                    } else { ?>
                        <div class="category">
                            <div class="list-group mt-2" style="width: 200px;">
                                <a href="" class="list-group-item list-group-item-action active">Author</a>
                                <?php foreach ($authors as $author) { ?>
                                    <a href="author.php?id=<?= $author['id'] ?>" class="list-group-item list-group-item-action"><?= $author['name'] ?></a>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</body>

</html>