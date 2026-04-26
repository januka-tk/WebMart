<?php session_start();

if (isset($_POST["btnSubmit"])){
    $username = $_POST["txtName"];
    $password = $_POST["txtPassword"];

    $con = mysqli_connect("localhost:3308", "root", "", "webmart2.0");

    if(!$con){
        die("sorry, we are facing a technical issue");
    }

    $sql = "select * from 'user' WHERE 'email'='".$username."' AND password='".$password."';";
    $results = mysqli_query($con, $sql) ;

    if (mysqli_num_rows($results) >0) 
    {
        $_SESSION["username"] = $username;
        header('Location:dashboard.html');
    }

    else
    {
        header('Location:login.html');
    }
   
    
}

?>