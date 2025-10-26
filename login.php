<?php
//sql database connection:
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "rootroot";
    $db_name = "jobtrackersite";
    $conn = "";

    //use mysqli_connect (works!!!)
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);






//turn givin password into a hash
//$hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
$password = $_POST['password'];
$username = $_POST['username'];
//query with the givin values, if they both match then we set the session to
//give access to all the applications where the owner is the same userID as
//the username/password
$query1 = "SELECT * FROM users WHERE Username = '$username'
    AND HashedPassword = '$password'";
$sqlresult = mysqli_query($conn, $query1);
//put row below in ***/catch thing

 $userrow = mysqli_fetch_assoc($sqlresult);



if(mysqli_num_rows($sqlresult)==0)
echo"Incorrect username/password";
else
  header("Location: http://localhost/website/Job-Tracker-Dashboard.html");
  exit();




?>