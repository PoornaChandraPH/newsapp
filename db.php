<?php
$conn = mysqli_connect("localhost", "root", "", "newsapp_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>