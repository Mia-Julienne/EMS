<?php 
// Get the logged-in examinee's ID from the session
$exmneId = $_SESSION['examineeSession']['exmne_id'];

// Select the data of the currently logged-in examinee
$selExmneeData = $conn->query("SELECT * FROM examinee_tbl WHERE exmne_id='$exmneId' ")->fetch(PDO::FETCH_ASSOC);

// Get the course ID of the logged-in examinee
$exmneCourse =  $selExmneeData['exmne_course'];

// Select all exams that belong to the examinee's course
$selExam = $conn->query("SELECT * FROM exam_tbl WHERE cou_id='$exmneCourse' ORDER BY ex_id DESC");



?>
