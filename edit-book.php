<?php
session_start();

if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
    if (!isset($_GET['id'])) {
        header("Location: admin.php");
        exit;
    }

    $id = $_GET['id'];
    include "db_conn.php";
    include "php/func-book.php";
    $book = get_book($conn, $id);

    include "php/func-author.php";
    $authors = get_all_author($conn);

    if ($book == 0) {
        header("Location: admin.php");
        exit;
    }

    include "php/func-category.php";
    $categories = get_all_categories($conn);
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Book</title>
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

            <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
                <form action="php/edit-book.php" method="POST" enctype="multipart/form-data"
                    class="bg-dark border border-secondary rounded p-5 shadow-lg"
                    style="width: 100%; max-width: 40rem;">
                    <h1 class="text-center mb-4">Edit Book</h1>

                    <?php if (isset($_GET['error'])) { ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']); ?></div>
                    <?php } ?>
                    <?php if (isset($_GET['success'])) { ?>
                        <div class="alert alert-success"><?= htmlspecialchars($_GET['success']); ?></div>
                    <?php } ?>

                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Book Title</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" name="book_title" value="<?= htmlspecialchars($book['title']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Book Description</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" name="book_description" value="<?= htmlspecialchars($book['description']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Book Author</label>
                        <select class="form-control bg-dark text-light border-secondary" name="book_author">
                            <option value="0">Select author</option>
                            <?php if ($authors != 0) {
                                foreach ($authors as $author) { ?>
                                    <option value="<?= $author['id'] ?>" <?= ($book['author_id'] == $author['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($author['name']) ?>
                                    </option>
                            <?php }
                            } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Book Category</label>
                        <select class="form-control bg-dark text-light border-secondary" name="book_category">
                            <option value="0">Select category</option>
                            <?php if ($categories != 0) {
                                foreach ($categories as $category) { ?>
                                    <option value="<?= $category['id'] ?>" <?= ($book['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                            <?php }
                            } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Book Cover</label>
                        <input type="file" class="form-control bg-dark text-light border-secondary" name="book_cover">
                        <input type="hidden" name="current_cover" value="<?= $book['cover'] ?>">
                        <a href="uploads/cover/<?= htmlspecialchars($book['cover']) ?>" class="link-light">View Current Cover</a>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Book File</label>
                        <input type="file" class="form-control bg-dark text-light border-secondary" name="file">
                        <input type="hidden" name="current_file" value="<?= $book['file'] ?>">
                        <a href="uploads/files/<?= htmlspecialchars($book['file']) ?>" class="link-light">View Current File</a>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Update Book</button>
                    </div>
                </form>
            </div>
        </div>
    </body>

    </html>
<?php
} else {
    header("location: login.php");
    exit;
}
?>