<?php 
// Start the session to manage user login sessions
session_start();

// Include the database connection file
include("../conn.php");

// Extract all POST variables into individual PHP variables (e.g., $_POST['username'] becomes $username)
extract($_POST);

// Query the database to check if there's a matching email and password in the examinee table
$selAcc = $conn->query("SELECT * FROM examinee_tbl WHERE exmne_email='$username' AND exmne_password='$pass'");

// Fetch the matching row as an associative array (if found)
$selAccRow = $selAcc->fetch(PDO::FETCH_ASSOC);

// If one or more rows are returned, the login is successful
if($selAcc->rowCount() > 0)
{
  // Set session data to mark the user as logged in
  $_SESSION['examineeSession'] = array(
  	 'exmne_id' => $selAccRow['exmne_id'],  // Store user ID
  	 'examineenakalogin' => true           // Set login status
  );

  // Send a success response as JSON
  $res = array("res" => "success");
}
else
{
  // If no matching user is found, return an 'invalid' response
  $res = array("res" => "invalid");
}


echo json_encode($res);
?>
