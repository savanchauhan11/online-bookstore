<?php

session_start();

if (isset($_SESSION['user_id']) && ($_SESSION['user_email'])) {
    include "../db_conn.php";
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        if (empty($id)) {
            $em = "Error!";
            header("location: ../admin.php?error=$em");
            exit;
        } else {
                $sql = "DELETE FROM categories WHERE id=?";
                $stmt = $conn->prepare($sql);
                $res = $stmt->execute([$id]);
                if ($res) {
                    
                    $sm = "Removed successfully!";
                    header("location: ../admin.php?success=$sm");
                    exit;
                } else {
                    $em = "An unknown error occured!";
                    header("location: ../admin.php?error=$em");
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
