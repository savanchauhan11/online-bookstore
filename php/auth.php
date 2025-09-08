<?php
session_start();

if (isset($_POST['email']) && isset($_POST['password'])) {
    include "../db_conn.php";
    include "func-validation.php";

    $email = $_POST['email'];
    $password = $_POST['password'];

    is_empty($email, "Email", "../login.php", "error", "");
    is_empty($password, "Password", "../login.php", "error", "");

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch();

        $user_id = $user['id'];
        $user_email = $user['email'];
        $user_password = $user['password'];
        $user_role = $user['role'];

        $user_name = isset($user['name']) ? $user['name'] : $user['email'];

        if (password_verify($password, $user_password)) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $user_email;
            $_SESSION['user_role'] = $user_role;
            $_SESSION['user_name'] = $user_name;

            if ($user_role === 'admin') {
                header("Location: ../admin.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        }
    }

    $em = "Incorrect email or password";
    header("Location: ../login.php?error=$em");
    exit;
} else {
    header("Location: ../login.php");
    exit;
}
