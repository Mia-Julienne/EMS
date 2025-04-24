<?php

session_start();

include("../conn.php");

extract($_POST);
$exmne_id = $_SESSION['examineeSession']['exmne_id'];

// Get the current timestamp to track when the exam attempt was made
$attempt_time = date("Y-m-d H:i:s");

// Insert a new record into the 'exam_attempt' table to track the examinee's attempt
$insAttempt = $conn->query("INSERT INTO exam_attempt(exmne_id, exam_id, attempt_time) 
                            VALUES('$exmne_id', '$exam_id', '$attempt_time')");

// Check if the attempt insertion was successful
if ($insAttempt) {
    // Get the ID of the last inserted attempt (this will be used to associate answers)
    $attempt_id = $conn->lastInsertId();

    // Insert answers for this specific attempt
    foreach ($_REQUEST['answer'] as $key => $value) {
        // Retrieve the 'correct' answer value from the request
        $answer_value = $value['correct'];

        // Insert each answer into the 'exam_answers' table
        $insAns = $conn->query("INSERT INTO exam_answers(attempt_id, axmne_id, exam_id, quest_id, exans_answer) 
                                VALUES('$attempt_id', '$exmne_id', '$exam_id', '$key', '$answer_value')");
    }

    // Check if the answers were successfully inserted into the database
    if ($insAns) {
        // If successful, send a success message as a response
        $res = array("res" => "success", "msg" => "Exam submitted successfully!");
    } else {
        // If inserting answers failed, send a failure message
        $res = array("res" => "failed", "msg" => "Failed to save answers!");
    }
} else {
    // If inserting the exam attempt failed, send a failure message
    $res = array("res" => "failed", "msg" => "Failed to start exam attempt!");
}

// Encode the response as JSON and send it back to the frontend
echo json_encode($res);
?>
