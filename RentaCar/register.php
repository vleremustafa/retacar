<?php
include_once('functions.php');	

if (isset($_POST['submit'])) {
    $emri = $_POST['emri'];          // Name
    $mbiemri = $_POST['mbiemri'];    // Surname
    $email = $_POST['email'];        // Email
    $password = $_POST['fjalekalimi']; // Store plain text password directly (NOT SECURE)
    $telefoni = $_POST['telefoni'];  // Phone number
    $nrpersonal = $_POST['nrpersonal']; // Personal number
    $komuna = $_POST['komuna'];      // Municipality
    $role = $_POST['role'];          // User role (admin/user)

    // Check if any field is empty
    if (empty($emri) || empty($mbiemri) || empty($email) || empty($password) || empty($telefoni) || empty($nrpersonal) || empty($komuna) || empty($role)) {
        echo "You need to fill all the fields.";
    } else {
        // Check if the user with the same name already exists
        $sql = "SELECT emri FROM perdoruesit WHERE emri = ?";
        $tempSQL = $dbconn->prepare($sql);
        $tempSQL->bind_param("s", $emri);
        $tempSQL->execute();
        $tempSQL->store_result();

        if ($tempSQL->num_rows > 0) {
            echo "Username already exists!";
            header("refresh:2; url=signup.php");
        } else {
            // Insert the new user into the database
            $sql = "INSERT INTO perdoruesit (emri, mbiemri, email, fjalekalimi, telefoni, nrpersonal, komuna, role) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $insertSql = $dbconn->prepare($sql);
            $insertSql->bind_param("ssssssss", $emri, $mbiemri, $email, $password, $telefoni, $nrpersonal, $komuna, $role);

            if ($insertSql->execute()) {
                echo "User registered successfully!";
                header("refresh:2; url=login.php");
            } else {
                echo "Error saving data. Please try again.";
            }
        }
    }
}
?>
