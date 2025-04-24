<?php 
// Start the session
session_start();

// If the user is NOT logged in, redirect to the login page
if(!isset($_SESSION['examineeSession']['examineenakalogin']) == true) 
    header("location:index.php");
?>

<!-- Include database connection file -->
<?php include("conn.php"); ?>

<!-- Include header section (e.g., top navigation, logo) -->
<?php include("includes/header.php"); ?>      

<!-- Include UI theme styling -->
<?php include("includes/ui-theme.php"); ?>

<div class="app-main">

<!-- Include sidebar navigation -->
<?php include("includes/sidebar.php"); ?>

<?php 
   // Get the 'page' parameter from the URL (e.g., ?page=exam)
   @$page = $_GET['page'];

   // If a page is set in the URL
   if($page != '')
   {
     // Load the exam page
     if($page == "exam")
     {
       include("pages/exam.php");
     }
     // Load the result page
     else if($page == "result")
     {
       include("pages/result.php");
     }
     // Load the user's scores page
     else if($page == "myscores")
     {
       include("pages/myscores.php");
     }
     
   }
   // If no page is set in the URL, display the home page by default
   else
   {
     include("pages/home.php"); 
   }
?> 

<!-- This is the footer section -->
<?php include("includes/footer.php"); ?>

<!-- Include modal windows (pop-up dialogs for confirmation, alerts, etc.) -->
<?php include("includes/modals.php"); ?>
