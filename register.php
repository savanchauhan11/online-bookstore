<?php
session_start();

if (!isset($_SESSION['user_id']) && !isset($_SESSION['user_email'])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-dark text-light d-flex justify-content-center align-items-center vh-100">
        <div class="card bg-dark text-light shadow-lg border-primary" style="max-width: 400px; width:100%;">
            <div class="card-body p-5">
                <h2 class="text-center mb-4">Register</h2>

                <?php if (isset($_GET['error'])) { ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']); ?></div>
                <?php } ?>
                <?php if (isset($_GET['success'])) { ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']); ?></div>
                <?php } ?>

                <form method="POST" action="php/register_auth.php">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control bg-dark text-light border-secondary" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control bg-dark text-light border-secondary" id="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label for="cpassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control bg-dark text-light border-secondary" id="cpassword" name="cpassword" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>

                <div class="text-center mt-3">
                    Already have an account?
                    <a href="login.php" class="text-light">Login</a>
                </div>
            </div>
        </div>
    </body>

    </html>
<?php
} else {
    header("location: admin.php");
    exit;
}
?>