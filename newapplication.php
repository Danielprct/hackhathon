<?php
//include("sqldatabase.php");



//sanitize input
filter_input(INPUT_POST, "company_name", FILTER_SANITIZE_SPECIAL_CHARS);
filter_input(INPUT_POST, "job_title", FILTER_SANITIZE_SPECIAL_CHARS);
filter_input(INPUT_POST, "link", FILTER_SANITIZE_SPECIAL_CHARS);
filter_input(INPUT_POST, "status", FILTER_SANITIZE_SPECIAL_CHARS);
filter_input(INPUT_POST, "date_applied", FILTER_SANITIZE_SPECIAL_CHARS);


    $insert1 = "INSERT INTO application (CompanyName, JobTitle, Link, ApplicationStatus,
           DateApplied)
        VALUES ('$_POST[company_name]', '$_POST[job_title]', $_POST[link],
        '$_POST[status]', '$_POST[date_applied]'";
    mysqli_query($conn, $insert1);
    echo"Your entry has been created!";


?>