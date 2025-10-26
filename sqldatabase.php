<?php

//sql database connection:
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "rootroot";
    $db_name = "jobtrackersite";
    $conn = "";

    //use mysqli_connect (works!!!)
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);


?>