<?php
session_start(); // ✅ Start the session before checking $_SESSION
include_once('functions.php');  // Include your functions file
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rent a Car</title>
    <link href="style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
</head>
<body>
<header>
<div class="container">
    <div class="header-content">
    <div class="logo">
        <a href="index.html">
            <h3>Rent a Car</h3>
        </a>
    </div>
    <div class="navbar">
        <ul class="nav-items">
            <li><a class="active" href="index.php">Home</a></li>

            <?php if (isset($_SESSION['perdoruesiid'])): ?>
                <!-- Show if user is logged in -->
                <li><a href="automjetet.php">Automjetet</a></li>
                <li><a href="kategorit.php">Kategorite</a></li>
                <li><a href="perdoruesi.php">Perdoruesit</a></li>
                <li><a href="rezervimet.php">Rezervimet</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <!-- Show if user is not logged in -->
                <li><a href="login.php">Login</a></li>
				<li><a href="signup.php">SignUp</a></li>
            <?php endif; ?>
        </ul>
    </div>
    </div>
</div>
</header>
</body>
</html>
