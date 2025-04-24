<script type="text/javascript" >
   // Prevent browser back navigation to ensure the user cannot navigate back during the exam
   function preventBack() {
       window.history.forward();
   }
   setTimeout("preventBack()", 0); // Call the preventBack function immediately
   window.onunload = function() { null }; // Prevent the page from being unloaded
</script>

<?php 
// Get the exam ID from the URL parameter
$examId = $_GET['id'];

// Query the database to retrieve exam details based on the provided exam ID
$selExam = $conn->query("SELECT * FROM exam_tbl WHERE ex_id='$examId' ")->fetch(PDO::FETCH_ASSOC);

// Get the exam's time limit and the number of questions to display
$selExamTimeLimit = $selExam['ex_time_limit'];
$exDisplayLimit = $selExam['ex_questlimit_display'];
?>

<div class="app-main__outer">
    <div class="app-main__inner">
        <div class="col-md-12">
            <div class="app-page-title">
                <div class="page-title-wrapper">
                    <div class="page-title-heading">
                        <div>
                            <!-- Display exam title -->
                            <?php echo $selExam['ex_title']; ?>
                            <div class="page-title-subheading">
                                <!-- Display exam description -->
                                <?php echo $selExam['ex_description']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="page-title-actions mr-5" style="font-size: 20px;">
                        <form name="cd">
                            <!-- Hidden input field to store the exam time limit -->
                            <input type="hidden" name="" id="timeExamLimit" value="<?php echo $selExamTimeLimit; ?>">
                            <!-- Display remaining time for the exam -->
                            <label>Remaining Time : </label>
                            <input style="border:none;background-color: transparent;color:blue;font-size: 25px;" name="disp" type="text" class="clock" id="txt" value="00:00" size="5" readonly="true" />
                        </form> 
                    </div>   
                </div>
            </div>  
        </div>

        <div class="col-md-12 p-0 mb-4">
            <form method="post" id="submitAnswerFrm">
                <!-- Hidden inputs for exam ID and action -->
                <input type="hidden" name="exam_id" id="exam_id" value="<?php echo $examId; ?>">
                <input type="hidden" name="examAction" id="examAction">
                
                <!-- Table to display the exam questions and options -->
                <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
                    <?php 
                    // Query the database to fetch exam questions, limit results based on display limit
                    $selQuest = $conn->query("SELECT * FROM exam_question_tbl WHERE exam_id='$examId' ORDER BY rand() LIMIT $exDisplayLimit ");
                    if($selQuest->rowCount() > 0) {
                        $i = 1;
                        // Loop through each question and display it with options
                        while ($selQuestRow = $selQuest->fetch(PDO::FETCH_ASSOC)) { 
                            $questId = $selQuestRow['eqt_id']; 
                            ?>
                            <tr>
                                <td>
                                    <!-- Display question number and the actual question -->
                                    <p><b><?php echo $i++ ; ?> .) <?php echo $selQuestRow['exam_question']; ?></b></p>
                                    
                                    <div class="col-md-4 float-left">
                                        <!-- Option 1 -->
                                        <div class="form-group pl-4 ">
                                            <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch1']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                                            <label class="form-check-label" for="invalidCheck">
                                                <?php echo $selQuestRow['exam_ch1']; ?>
                                            </label>
                                        </div>  

                                        <!-- Option 2 -->
                                        <div class="form-group pl-4">
                                            <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch2']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                                            <label class="form-check-label" for="invalidCheck">
                                                <?php echo $selQuestRow['exam_ch2']; ?>
                                            </label>
                                        </div>   
                                    </div>
                                    <div class="col-md-8 float-left">
                                        <!-- Option 3 -->
                                        <div class="form-group pl-4">
                                            <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch3']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                                            <label class="form-check-label" for="invalidCheck">
                                                <?php echo $selQuestRow['exam_ch3']; ?>
                                            </label>
                                        </div>  

                                        <!-- Option 4 -->
                                        <div class="form-group pl-4">
                                            <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch4']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                                            <label class="form-check-label" for="invalidCheck">
                                                <?php echo $selQuestRow['exam_ch4']; ?>
                                            </label>
                                        </div>   
                                    </div>
                                </td>
                            </tr>
                        <?php }
                    } else { ?>
                        <b>No question at this moment</b>
                    <?php }
                    ?>   
                    <!-- Submit and Reset buttons -->
                    <tr>
                        <td style="padding: 20px;">
                            <!-- Reset the exam form -->
                            <button type="button" class="btn btn-xlg btn-warning p-3 pl-4 pr-4" id="resetExamFrm">Reset</button>
                            <!-- Submit the exam answers -->
                            <input name="submit" type="submit" value="Submit" class="btn btn-xlg btn-primary p-3 pl-4 pr-4 float-right" id="submitAnswerFrmBtn">
                        </td>
                    </tr>

                </table>
            </form>
        </div>
    </div>
</div>
