<?php 

session_start();

include("../conn.php");

// Get the ID of the currently logged-in examinee from the session
$exmneId = $_SESSION['examineeSession']['exmne_id'];

// Extract all values from the POST request into PHP variables
extract($_POST);

// Set the response indicating that the user can now take the exam
$res = array("res" => "takeNow");

// Convert the response to JSON format and return it
echo json_encode($res);
?>
