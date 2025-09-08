<?php

session_start();

if (isset($_SESSION['user_id']) && ($_SESSION['user_email'])) {
    include "../db_conn.php";
    if (isset($_POST['category_name']) && isset($_POST['category_id'])) {
        $name = $_POST['category_name'];
        $id = $_POST['category_id'];
        if (empty($name)) {
            $em = "The category name is required";
            header("location: ../edit-category.php?error=$em&id=$id");
            exit;
        } else {
            $sql = "UPDATE categories SET name=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$name, $id]);
            if ($res) {
                $sm = "Successfully updated!";
                header("location: ../edit-category.php?success=$sm&id=$id");
                exit;
            } else {
                $em = "Unknown error occured!";
                header("location: ../edit-category.php?error=$em&id=$id");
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
