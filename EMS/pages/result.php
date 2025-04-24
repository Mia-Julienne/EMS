<?php 
    // Get the exam ID from the URL (passed as a GET parameter)
    $examId = $_GET['id'];

    // Query to fetch the exam details based on the exam ID
    $selExam = $conn->query("SELECT * FROM exam_tbl WHERE ex_id='$examId' ")->fetch(PDO::FETCH_ASSOC);
?>

<div class="app-main__outer">
    <div class="app-main__inner">
        <div id="refreshData">
            
            <div class="col-md-12">
                <!-- Exam Title and Description Section -->
                <div class="app-page-title">
                    <div class="page-title-wrapper">
                        <div class="page-title-heading">
                            <div>
                                <!-- Display the exam title -->
                                <?php echo $selExam['ex_title']; ?>
                                <div class="page-title-subheading">
                                    <!-- Display the exam description -->
                                    <?php echo $selExam['ex_description']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Header for Result Section -->
                <div class="row col-md-12">
                    <h1 class="text-primary">RESULT'S</h1>
                </div>

                <!-- Student's Answer Section -->
                <div class="row col-md-6 float-left">
                    <div class="main-card mb-3 card">
                        <div class="card-body">
                            <h5 class="card-title">Your Answer's</h5>
                            <!-- Display the student's answers to the questions -->
                            <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
                                <?php 
                                    // Query to fetch the questions and the student's answers for this exam
                                    $selQuest = $conn->query("SELECT * FROM exam_question_tbl eqt 
                                                              INNER JOIN exam_answers ea 
                                                              ON eqt.eqt_id = ea.quest_id 
                                                              WHERE eqt.exam_id='$examId' 
                                                              AND ea.axmne_id='$exmneId' 
                                                              AND ea.exans_status='new' ");
                                    $i = 1;
                                    // Loop through each question and display it with the student's answer
                                    while ($selQuestRow = $selQuest->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <tr>
                                            <td>
                                                <b><p><?php echo $i++; ?> .) <?php echo $selQuestRow['exam_question']; ?></p></b>
                                                <label class="pl-4 text-success">
                                                    Answer : 
                                                    <?php 
                                                        // Check if the student's answer matches the correct answer
                                                        if($selQuestRow['exam_answer'] != $selQuestRow['exans_answer']) {
                                                            // Display incorrect answer in red
                                                            echo "<span style='color:red'>" . $selQuestRow['exans_answer'] . "</span>";
                                                        } else {
                                                            // Display correct answer in green
                                                            echo "<span class='text-success'>" . $selQuestRow['exans_answer'] . "</span>";
                                                        }
                                                    ?>
                                                </label>
                                            </td>
                                        </tr>
                                    <?php }
                                 ?>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Score and Percentage Section -->
                <div class="col-md-6 float-left">
                    <!-- Score Widget -->
                    <div class="card mb-3 widget-content bg-night-fade">
                        <div class="widget-content-wrapper text-white">
                            <div class="widget-content-left">
                                <div class="widget-heading"><h5>Score</h5></div>
                                <div class="widget-subheading" style="color: transparent;">/</div>
                            </div>
                            <div class="widget-content-right">
                                <div class="widget-numbers text-white">
                                    <?php 
                                        // Query to count the number of correct answers given by the student
                                        $selScore = $conn->query("SELECT * FROM exam_question_tbl eqt 
                                                                  INNER JOIN exam_answers ea 
                                                                  ON eqt.eqt_id = ea.quest_id 
                                                                  AND eqt.exam_answer = ea.exans_answer  
                                                                  WHERE ea.axmne_id='$exmneId' 
                                                                  AND ea.exam_id='$examId' 
                                                                  AND ea.exans_status='new' ");
                                    ?>
                                    <span>
                                        <?php echo $selScore->rowCount(); ?>
                                        <?php 
                                            // Get the total number of questions displayed in the exam
                                            $over  = $selExam['ex_questlimit_display'];
                                         ?>
                                    </span> / <?php echo $over; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Percentage Widget -->
                    <div class="card mb-3 widget-content bg-happy-green">
                        <div class="widget-content-wrapper text-white">
                            <div class="widget-content-left">
                                <div class="widget-heading"><h5>Percentage</h5></div>
                                <div class="widget-subheading" style="color: transparent;">/</div>
                            </div>
                            <div class="widget-content-right">
                                <div class="widget-numbers text-white">
                                    <?php 
                                        // Calculate the percentage score
                                        $score = $selScore->rowCount(); // Number of correct answers
                                        $ans = $score / $over * 100; // Calculate percentage
                                        echo number_format($ans,2); // Format the percentage to 2 decimal places
                                        echo "%";
                                     ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
