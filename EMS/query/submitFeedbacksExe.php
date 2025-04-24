<?php 

session_start();

include("../conn.php");

extract($_POST);
$exmneSess = $_SESSION['examineeSession']['exmne_id'];

// Query to check how many feedbacks the user has already submitted
$selMyFeedbacks = $conn->query("SELECT * FROM feedbacks_tbl WHERE exmne_id='$exmneSess'");

// Check if the user has already submitted 3 or more feedbacks
if($selMyFeedbacks->rowCount() >= 3)
{
    // If the user has reached the feedback limit, send a response indicating the limit has been reached
    $res = array("res" => "limit");
}
else
{
    // If the user hasn't reached the feedback limit, proceed with inserting the new feedback
    $date = date("F d, Y"); // Get the current date in a readable format (e.g., 'April 11, 2025')

    // Insert the new feedback into the database
    $insFedd = $conn->query("INSERT INTO feedbacks_tbl(exmne_id, fb_exmne_as, fb_feedbacks, fb_date) 
                             VALUES('$exmneSess', '$asMe', '$myFeedbacks', '$date')");

    // Check if the feedback was successfully inserted
    if($insFedd)
    {
        // If successful, return a success response
        $res = array("res" => "success");
    }
    else
    {
        // If insertion failed, return a failure response
        $res = array("res" => "failed");
    }
}

// Encode the response as JSON and send it back to the frontend
echo json_encode($res);
?>
