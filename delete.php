<?php

$conn = new mysqli("localhost", "root", "", "bookmaker_db");

$id = $_GET['id'];

$sql = "DELETE FROM bets WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: view.php");
} else {
    echo "Помилка видалення";
}

?>