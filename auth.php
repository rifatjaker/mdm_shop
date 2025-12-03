<?php
if(!ISSET($_SESSION)){
	//Start session
	session_start();
}
date_default_timezone_set('Asia/Dhaka');

//Check whether the session variable SESS_MEMBER_ID is present or not
if(!isset($_SESSION['MDMSHOP_MILLS_MANAGEMENT']) || (trim($_SESSION['MDMSHOP_MILLS_MANAGEMENT']) == '')) {	
	header("location:login.php?notify=ad");		
	exit();
}
?>