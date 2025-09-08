<?php

session_start();

if (isset($_SESSION['user_id']) && ($_SESSION['user_email'])) {
    include "../db_conn.php";
    if (isset($_POST['author_name'])) {
        $name = $_POST['author_name'];
        if (empty($name)) {
            $em = "The Author name is required";
            header("location: ../add-author.php?error=$em");
            exit;
        } else {
            $sql = "INSERT INTO authors (name)
                    VALUES (?)";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$name]);
            if ($res) {
                $sm = "Created successfully!";
                header("location: ../add-author.php?success=$sm");
                exit;
            } else {
                $em = "An unknown error occured!";
                header("location: ../add-author.php?error=$em");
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
