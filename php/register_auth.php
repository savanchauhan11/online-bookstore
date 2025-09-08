<?php
session_start();

if (
    isset($_POST['name']) &&
    isset($_POST['email']) &&
    isset($_POST['password']) &&
    isset($_POST['cpassword'])
) {
    include "../db_conn.php";
    include "func-validation.php";

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    is_empty($name, "Name", "../register.php", "error", "");
    is_empty($email, "Email", "../register.php", "error", "");
    is_empty($password, "Password", "../register.php", "error", "");
    is_empty($cpassword, "Confirm Password", "../register.php", "error", "");

    if ($password !== $cpassword) {
        $em = "Passwords do not match!";
        header("Location: ../register.php?error=$em");
        exit;
    }

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $em = "Email is already registered!";
        header("Location: ../register.php?error=$em");
        exit;
    }

    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt->execute([$name, $email, $hashed_pass])) {
        $sm = "Registration successful! Please login.";
        header("Location: ../login.php?success=$sm");
        exit;
    } else {
        $em = "Something went wrong!";
        header("Location: ../register.php?error=$em");
        exit;
    }
} else {
    header("Location: ../register.php");
    exit;
}
