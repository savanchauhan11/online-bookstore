<?php

function get_all_categories($con)
{
    $sql = "SELECT * FROM categories";
    $stmt = $con->prepare($sql);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $categories = $stmt->fetchAll();
    } else {
        $categories = 0;
    }
    return $categories;
}

function get_category($con, $id)
{
    $sql = "SELECT * FROM categories WHERE id=?";
    $stmt = $con->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $category = $stmt->fetch();
    } else {
        $category = 0;
    }
    return $category;
}

function search_categories($con, $key){
    $key = "%{$key}%";

    $sql = "SELECT * FROM categories WHERE name LIKE ?";
    $stmt = $con->prepare($sql);
    $stmt->execute([$key]);

    if ($stmt->rowCount() > 0) {
        $book = $stmt->fetchAll();
    } else {
        $book = 0;
    }
    return $book;

}