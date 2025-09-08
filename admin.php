<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
    include "db_conn.php";
    include "php/func-book.php";
    $books = get_all_books($conn);

    include "php/func-author.php";
    $authors = get_all_author($conn);

    include "php/func-category.php";
    $categories = get_all_categories($conn);
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ADMIN</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="css/index.css">
    </head>

    <body>
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded mt-2 sticky-top">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold" href="admin.php">Admin</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link fw-bold" href="index.php">Bookstore</a></li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    Add Options
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                                    <li><a class="dropdown-item" href="add-book.php">Add Book</a></li>
                                    <li><a class="dropdown-item" href="add-category.php">Add Category</a></li>
                                    <li><a class="dropdown-item" href="add-author.php">Add Author</a></li>
                                </ul>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                        </ul>
                        <form action="search.php" method="get" class="ms-auto d-flex" style="max-width:30rem;width:100%;">
                            <div class="input-group w-100">
                                <span class="input-group-text bg-dark border-secondary text-light"><i class="fa fa-search"></i></span>
                                <input name="key" type="text" class="form-control bg-dark text-light border-secondary" placeholder="Search books...">
                            </div>
                        </form>
                    </div>
                </div>
            </nav>

            <?php if (isset($_GET['error'])) { ?>
                <div class="alert alert-danger mt-3"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php } ?>
            <?php if (isset($_GET['success'])) { ?>
                <div class="alert alert-success mt-3"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php } ?>

            <?php if (empty($books)) { ?>
                <div class="alert alert-warning text-center mt-3 p-5">
                    <img src="assets/out-of-stock-1.png" width="70"><br>No books found.
                </div>
            <?php } else { ?>
                <h4 class="mt-5">All Books</h4>
                <table class="table table-dark table-hover table-bordered shadow">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0;
                        foreach ($books as $book) {
                            $i++; ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td>
                                    <img width="100" src="uploads/cover/<?= $book['cover'] ?>" class="img-fluid rounded mb-2">
                                    <a class="text-info d-block text-decoration-none" href="uploads/files/<?= $book['file'] ?>"><?= htmlspecialchars($book['title']) ?></a>
                                </td>
                                <td>
                                    <?php
                                    $authorName = "Undefined";
                                    foreach ($authors as $author) {
                                        if ($author['id'] == $book['author_id']) $authorName = $author['name'];
                                    }
                                    echo htmlspecialchars($authorName);
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($book['description']) ?></td>
                                <td>
                                    <?php
                                    $catName = "Undefined";
                                    foreach ($categories as $category) {
                                        if ($category['id'] == $book['category_id']) $catName = $category['name'];
                                    }
                                    echo htmlspecialchars($catName);
                                    ?>
                                </td>
                                <td>
                                    <a href="edit-book.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="php/delete-book.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>

            <?php if (empty($categories)) { ?>
                <div class="alert alert-warning text-center mt-3 p-5">
                    <img src="assets/out-of-stock-1.png" width="70"><br>No categories found.
                </div>
            <?php } else { ?>
                <h4 class="mt-5">All Categories</h4>
                <table class="table table-dark table-hover table-bordered shadow">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $j = 0;
                        foreach ($categories as $category) {
                            $j++; ?>
                            <tr>
                                <td><?= $j ?></td>
                                <td><?= htmlspecialchars($category['name']) ?></td>
                                <td>
                                    <a href="edit-category.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="php/delete-category.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>

            <?php if (empty($authors)) { ?>
                <div class="alert alert-warning text-center mt-3 p-5">
                    <img src="assets/out-of-stock-1.png" width="70"><br>No authors found.
                </div>
            <?php } else { ?>
                <h4 class="mt-5">All Authors</h4>
                <table class="table table-dark table-hover table-bordered shadow">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Author name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $k = 0;
                        foreach ($authors as $author) {
                            $k++; ?>
                            <tr>
                                <td><?= $k ?></td>
                                <td><?= htmlspecialchars($author['name']) ?></td>
                                <td>
                                    <a href="edit-author.php?id=<?= $author['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="php/delete-author.php?id=<?= $author['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </body>

    </html>
<?php
} else {
    header("location: login.php");
    exit;
}
?>