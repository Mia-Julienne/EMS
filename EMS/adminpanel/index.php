<?php
// Start output buffering
ob_start();
header("location:./admin");
// Flush the output buffer and send the output to the browser
ob_flush();




/*
 <?php
// Start output buffering
ob_start(); 

// Start a session to check the login status of the user
session_start();

// Check if the user is logged in by verifying a session variable
// 'user_logged_in' is a session variable set upon successful login
if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true) {
    // If the user is logged in, redirect to the 'admin' page
    header("Location: ./admin"); 
} else {
    // If the user is not logged in, redirect them to the login page
    header("Location: ./login.php"); 
}

// Flush the output buffer and send the output to the browser
ob_flush(); 

// Terminate the script to ensure no further code is executed
exit();
?>
