<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Online Bookstore</title>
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
                        <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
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

        <div class="container my-5">
            <div class="card bg-dark text-light border-0 shadow-lg p-4">
                <h2 class="text-center mb-4">About Our Bookstore</h2>
                <p class="lead">
                    Welcome to <strong>Bookstore</strong>, your digital haven for stories, knowledge, and inspiration.
                    Our mission is simple: to make books accessible to everyone, everywhere. Whether you’re a curious
                    learner, a casual reader, or a passionate bibliophile, we provide a space where words connect,
                    inspire, and empower.
                </p>
                <hr class="border-secondary">
                <h4><i class="fa-solid fa-book-open text-light fs-4"></i>   What We Offer</h4>
                <ul>
                    <li><strong>Wide Collection:</strong> From timeless classics to modern bestsellers, our library spans across multiple genres and categories.</li>
                    <li><strong>Author Highlights:</strong> Explore works from both well-known and emerging authors, giving you fresh perspectives and voices.</li>
                    <li><strong>Easy Access:</strong> Open or download books seamlessly, anytime you want to dive into a new story.</li>
                </ul>
                <hr class="border-secondary">
                <h4><i class="fa-solid fa-star text-warning fs-4"></i>   Our Vision</h4>
                <p>
                    We believe books are more than just pages — they are gateways to imagination, culture, and understanding.
                    Our vision is to create a community where readers can not only discover books but also share their
                    experiences, exchange ideas, and grow together through the love of literature.
                </p>
                <hr class="border-secondary">
                <h4><i class="fa-solid fa-handshake text-success fs-4"></i>   Why Choose Us?</h4>
                <p>
                    At <strong>Bookstore</strong>, we value accessibility, diversity, and quality. Our carefully curated collection ensures
                    that there’s something for everyone — from students searching for reference material, to readers looking for
                    their next favorite novel. With a simple, user-friendly platform, you can focus on what matters most: reading.
                </p>
                <hr class="border-secondary">
                <h4><i class="fas fa-globe text-primary fs-4"></i>   Join Our Journey</h4>
                <p>
                    This is more than just a bookstore. It’s a growing community of dreamers, learners, and storytellers.
                    We invite you to be part of our journey — explore, read, and share the joy of books with us.
                </p>
                <div class="text-center mt-4">
                    <a href="contact-us.php" class="btn btn-primary"><i class="fa fa-envelope me-2"></i>Contact Us</a>
                    <a href="index.php" class="btn btn-outline-light ms-2"><i class="fa fa-home me-2"></i>Back to Home</a>
                </div>
            </div>
        </div>
</body>

</html>