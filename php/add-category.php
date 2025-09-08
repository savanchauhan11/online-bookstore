<?php

session_start();

if (isset($_SESSION['user_id']) && ($_SESSION['user_email'])) {
    include "../db_conn.php";
    if (isset($_POST['category_name'])) {
        $name = $_POST['category_name'];
        if (empty($name)) {
            $em = "The Category name is required";
            header("location: ../add-category.php?error=$em");
            exit;
        } else {
            $sql = "INSERT INTO categories (name)
                    VALUES (?)";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$name]);
            if ($res) {
                $sm = "Created Successfully!";
                header("location: ../add-category.php?success=$sm");
                exit;
            } else {
                $em = "An unknown error occured!";
                header("location: ../add-category.php?error=$em");
                exit;
            }
        }
    } else {
        header("location: ../admin.php");
        exit;
    }
} else {
    header("location: ../login.php");
    exit;
}
