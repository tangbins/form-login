<?php 
	include("connection.php");


	$username = $_POST['username'];
	$email = $_POST['email'];
	$password = $_POST['password'];

	$query = "INSERT INTO `tbl_users`(`username`, `email`, `password`) VALUES ('$username','$email','$password')";
	$conn->query($query);
header("Location: index.html");
	

	

?>