<?php

//start session
session_start();

//create constants to store non repeting values

define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'webmart-yt');


 //execute query and save data in database
       $conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD) or die(mysqli_error()); //connect database
       $db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error()); //selecting database

       

?>