<?php
include_once "../includes/db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM drinks WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: manage_drinks.php?message=success_delete");
    } else {
        header("Location: manage_drinks.php?message=error_delete");
    }
} else {
    header("Location: manage_drinks.php");
}
