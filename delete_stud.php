<?php
include 'db.php';
session_start();

if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit("Access Denied");
}

// 1. Get image path to delete file 
$stmt = mysqli_prepare($conn, "SELECT image_path FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);

// 2. Remove physical file [cite: 79]
if (file_exists($row['image_path'])) {
    unlink($row['image_path']);
}

// 3. Delete database record [cite: 77]
$del_stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
mysqli_stmt_bind_param($del_stmt, "i", $id);
mysqli_stmt_execute($del_stmt);

header("Location: index.php");
?>