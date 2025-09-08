<?php

session_start();

if (isset($_SESSION['user_id']) && ($_SESSION['user_email'])) {
    include "../db_conn.php";
    if (isset($_POST['author_name']) && isset($_POST['author_id'])) {
        $name = $_POST['author_name'];
        $id = $_POST['author_id'];
        if (empty($name)) {
            $em = "The Author name is required";
            header("location: ../edit-author.php?error=$em&id=$id");
            exit;
        } else {
            $sql = "UPDATE authors SET name=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$name, $id]);
            if ($res) {
                $sm = "Updated successfully!";
                header("location: ../edit-author.php?success=$sm&id=$id");
                exit;
            } else {
                $em = "An unknown error occured!";
                header("location: ../edit-author.php?error=$em&id=$id");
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
