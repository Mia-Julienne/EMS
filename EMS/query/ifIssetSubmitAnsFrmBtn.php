<?php 

// Extract all POST variables into individual PHP variables
// For example, $_POST['submit'] becomes $submit
extract($_POST);

// Check if the form was submitted using a button named 'submit'
if(isset($_POST['submit']))
{
	// If the 'submit' field is set, return a JSON response indicating that it is set
	$res = array("res" => "yesIsset");
}
else
{
	// If the 'submit' field is not set, return a JSON response indicating it's not set
	// Also return the value of $exam_id (if it was posted)
	$res = array("res" => "noIsset", "msg" => $exam_id);
}

// Output the response as JSON (used for AJAX or frontend JS to process the result)
echo json_encode($res);
?>
