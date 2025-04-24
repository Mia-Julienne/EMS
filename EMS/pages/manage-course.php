<link rel="stylesheet" type="text/css" href="css/mycss.css">

<div class="app-main__outer">
    
    <div class="app-main__inner">
        
        <div class="app-page-title">

            <div class="page-title-wrapper">

                <div class="page-title-heading">
                    <div>MANAGE COURSE</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <!-- Section for the main content, a full-width column -->
            
            <div class="main-card mb-3 card">
                <!-- Card layout for the course management section -->
                
                <div class="card-header">Course List</div>
                <!-- The header of the card, showing "Course List" -->

                <div class="table-responsive">
                    <!-- Container for making the table scrollable and responsive -->
                    
                    <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
                        <!-- The table for displaying course data -->
                        
                        <thead>
                            <tr>
                                <th class="text-left pl-4">Course Name</th>
                                <th class="text-center" width="20%">Status</th>
                            </tr>
                        </thead>
                        <!-- Table headers for the course name and status columns -->
                        
                        <tbody>
                            <?php 
                                // PHP code to fetch and display the course data
                                $selCourse = $conn->query("SELECT * FROM course_tbl ORDER BY cou_id DESC ");
                                if($selCourse->rowCount() > 0) {
                                    while ($selCourseRow = $selCourse->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                                        <tr>
                                            <td class="pl-4">
                                                <?php echo $selCourseRow['cou_name']; ?>
                                                <!-- Displaying course name -->
                                            </td>
                                            
                                            <td class="text-center">
                                                <!-- Action buttons for each course -->
                                                <button type="button" data-toggle="modal" data-target="#updateCourse-<?php echo $selCourseRow['cou_id']; ?>"  class="btn btn-primary btn-sm">Update</button>
                                                <!-- Update button for editing course details -->
                                                
                                                <button type="button" id="deleteCourse" data-id='<?php echo $selCourseRow['cou_id']; ?>'  class="btn btn-danger btn-sm">Delete</button>
                                                <!-- Delete button for deleting the course -->
                                            </td>
                                        </tr>
                            <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="2">
                                            <h3 class="p-3">No Course Found</h3>
                                            <!-- Message displayed when no courses are found in the database -->
                                        </td>
                                    </tr>
                            <?php }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
