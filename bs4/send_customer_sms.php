<?php
include("../auth.php");
include("../db.php");
include("../clean.php");
header('Content-Type: application/json');

## ready to insert new data
if(!empty($_POST['customer_id']) && !empty($_POST['customer_mobile']) && !empty($_POST['customer_sms'])){
	
	## insert data
	$sql = $conn->exec("INSERT INTO `customer_sms_remainder` 
	(
		`id`, 
		`customer_id`,
		`message`, 
		`operator`, 
		`datetime`
	) 
	VALUES 
	(
		'0', 
		'".clean($_POST['customer_id'])."', 
		'".clean($_POST['customer_sms'])."', 
		'".clean($_SESSION['MDMSHOP_MILLS_MANAGEMENT'])."', 
		now()
	) ");
	// end insert
	
	// send sms API
	$otp_mobile_no = preg_replace('/^88/','',$_POST['customer_mobile']);
	$customer_sms = clean($_POST['customer_sms']);
	$msg = $customer_sms;
	include("sms_api.php");
	// end

	$data['msg'] = 1;
	echo json_encode($data);
	exit();
}
?>