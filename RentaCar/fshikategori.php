<?php
session_start(); // Make sure sessions are enabled
include_once('functions.php'); // Include the file with your functions

// Check if category ID is passed through the URL
if (isset($_GET['kid'])) {
    $kategoriaid = $_GET['kid'];

    // Call the function to delete the category
    fshiKategorin($kategoriaid);
} else {
    // If no ID is provided, redirect with a message
    $_SESSION['message'] = "ID e kategorisë mungon!";
    header("Location: kategorit.php");
    exit();
}
