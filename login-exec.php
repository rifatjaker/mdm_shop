<?php
//Start session
session_start();
date_default_timezone_set('Asia/Dhaka');

//Include database connection details
include("db.php");
include("clean.php");
$mdate=date("Y-m-d");
$mtime=date("h:i:s a");

//Array to store validation errors
$errmsg_arr = array();
//Validation error flag
$errflag = false;

//Sanitize the POST values
$login = clean($_POST['email']);
$password = clean($_POST['password']);

//Input Validations
if($login == '') {
	$errmsg_arr[] = '<font color=white> <b>Login ID missing</b> </font>';
	$errflag = true;
}

if($password == '') {
	$errmsg_arr[] = '<font color=white> <b>Password missing</b> </font>';
	$errflag = true;
}

//If there are input validations, redirect back to the login form
if($errflag) {
	$_SESSION['ERRMSG_ARR'] = $errmsg_arr;
	session_write_close();
	header("location:login.php");
	exit();
}

//Create query
$query = $conn->prepare("SELECT * FROM `admins` WHERE `username` = '$login' AND `password` = '".md5($password)."' AND `block` = '0'");
$query->execute();
if($query->rowCount() > 0){

	#Login Successful
	$userRow = $query->fetch(PDO::FETCH_ASSOC);
	session_regenerate_id();
	$_SESSION['MDMSHOP_MILLS_MANAGEMENT'] = $userRow['id'];
	session_write_close();
	header("location: $_POST[redirection]");

}else{
	//Login failed
	header("location:login.php?notify=lf");
}	
?>