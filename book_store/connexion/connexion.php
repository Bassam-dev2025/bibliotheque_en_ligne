<?php
$conn = new mysqli("localhost", "root", "", "books_store");
if (!$conn) {
    die ("erreur de connexion".mysqli_error($conn));
}