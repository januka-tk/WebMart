<?php session_start();
if(isset($_POST["btnSubmit"])){
	$name = $_POST["txtName"];
	$email= $_POST["txt@gmail.com"];
	$contactNumber= $_POST["txtNumber"];
	$password= $_POST["txtPassword"];
	
	$con = mysqli_connect("localhost:3308","root","","webmart2.0");
	
	if(! $con) 
	{
		die ("Sorry, We are facing a technical issue");
	}
	$sql= "INSERT INTO `user` (`email` ,`userName`,`password`,`contactNumber`) VALUES ('".$email."','".userName."','".password."','".contactNumber."');";
	mysqli_query($con,$sql);
	mysqli_close($con);
	header('Location:login.html');
	
}
?>