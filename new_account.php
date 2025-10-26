
<?php
include("sqldatabase.php");
//sanitize input
filter_input(INPUT_POST, "new_username", FILTER_SANITIZE_SPECIAL_CHARS);
filter_input(INPUT_POST, "new_password", FILTER_SANITIZE_SPECIAL_CHARS);
$new_username = $_POST['new_username'];
//check if username is equal to any other in the database, reject if it is.
$query1 = "SELECT username FROM users WHERE username = '$new_username'"; 
$sqlresult = mysqli_query($conn, $query1);

if (mysqli_num_rows($sqlresult)==0){
//hash the password
    $hashed_password = $_POST['new_password'];

    //insert the two variables into the users table
    $insert1 = "INSERT INTO users (Username, HashedPassword)
        VALUES ('$_POST[new_username]', '$hashed_password')";
    mysqli_query($conn, $insert1);

    echo"Your account has been created!";
    header('Location: http://localhost/website/Login-Page.html'); 
    die();    
}
else
    echo"Sorry, that username is taken, please choose a new username";


?>