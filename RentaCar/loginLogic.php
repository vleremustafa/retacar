<?php
session_start(); // Required to use $_SESSION
include_once('functions.php');

if (isset($_POST['submit'])) {
    $emri = $_POST['emri'];
    $fjalekalimi = $_POST['fjalekalimi'];

    if (empty($emri) || empty($fjalekalimi)) {
        echo "Please fill in all fields!";
        header("refresh:2; url=login.php");
        exit;
    } else {
        $sql = "SELECT * FROM perdoruesit WHERE emri = ?";
        $stmt = $dbconn->prepare($sql);
        $stmt->bind_param("s", $emri);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $user['fjalekalimi'] == $fjalekalimi) {  // simple password match (no hash)
            // ✅ Save user info in session
            $_SESSION['perdoruesiid'] = $user['perdoruesiid'];
            $_SESSION['emri'] = $user['emri']; // optional

            echo "Login successful!";
            header("refresh:1; url=index.php");
            exit;
        } else {
            echo "Incorrect username or password!";
            header("refresh:2; url=login.php");
            exit;
        }
    }
}
?>
