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
            $sql2 = "SELECT * FROM books WHERE id=?";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->execute([$id]);
            $the_book = $stmt2->fetch();

            if ($stmt2->rowCount() > 0) {
                $sql = "DELETE FROM books WHERE id=?";
                $stmt = $conn->prepare($sql);
                $res = $stmt->execute([$id]);
                if ($res) {

                    $cover = $the_book['cover'];
                    $file = $the_book['file'];
                    $c_b_c = "../uploads/cover/$cover";
                    $c_f = "../uploads/files/$file";
                    unlink($c_b_c);
                    unlink($c_f);

                    $sm = "Removed successfully!";
                    header("location: ../admin.php?success=$sm");
                    exit;
                } else {
                    $em = "An unknown error occured!";
                    header("location: ../admin.php?error=$em");
                    exit;
                }
            } else {
                $em = "Error!";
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
