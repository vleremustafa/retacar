<?php
session_start(); // Start the session
include_once('functions.php'); // Include the functions file

// Check if the user ID (perdoruesiid) is passed through the URL
if (isset($_GET['pid'])) {
    $perdoruesiid = $_GET['pid'];  // Get the user ID from the URL

    // Call the function to delete the user
    fshiPerdoruesin($perdoruesiid);
} else {
    // If no ID is provided, redirect with a message
    $_SESSION['message'] = "ID e përdoruesit mungon!";
    header("Location: perdoruesi.php");
    exit();
}
