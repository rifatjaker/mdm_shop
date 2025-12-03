<?php
include("../auth.php");
include("../db.php");
include("clean.php");
header('Content-Type: application/json');

// set OTP receiver number
$otp_mobile_no = '01771636662'; //01537378883
$vcode = rand(1000 , 9999);
// end

## ready to insert new data
if(!empty($_POST['customer_id']) && (!empty($_POST['comments']) || !empty($_POST['remainder_date']))){
	
	/*
	## UPDATE
	$sql = $conn->prepare("SELECT * FROM `customer_payment_remainder` WHERE customer_id = '".clean($_POST['customer_id'])."' AND date_format(`datetime`,'%Y-%m-%d') = '".date("Y-m-d")."' ");
	$sql->execute();
	if($sql->rowCount() > 0){
		
		$sql = $conn->prepare("UPDATE `customer_payment_remainder` 
			SET 
			
				`remarks` = '".clean($_POST['comments'])."', 
				`remainder_date` = '".clean($_POST['remainder_date'])."', 
				`operator` = '".clean($_SESSION['FLOUR_MILLS_MANAGEMENT'])."', 
				`datetime` = now() 
			
		WHERE customer_id = '".clean($_POST['customer_id'])."' AND date_format(`datetime`,'%Y-%m-%d') = '".date("Y-m-d")."' ");
		$sql->execute();

		$data['msg'] = 1;
		echo json_encode($data);
		
	}else{	
	*/	
		// insert data
		$sql = $conn->exec("INSERT INTO `customer_payment_remainder` 
		(
			`id`, 
			`customer_id`,
			`remarks`, 
			`remainder_date`, 
			`operator`, 
			`datetime`
		) 
		VALUES 
		(
			'0', 
			'".clean($_POST['customer_id'])."', 
			'".clean($_POST['comments'])."', 
			'".clean($_POST['remainder_date'])."', 
			'".clean($_SESSION['FLOUR_MILLS_MANAGEMENT'])."', 
			now()
		) ");
		// end insert
		
		$data['msg'] = 1;
		echo json_encode($data);
		
	//} // else
	
exit();
}	

/*
## update notify
if(!empty($_POST['notify_customer_id'])){

	$sql = $conn->prepare("UPDATE `sales_product` SET `notify` = 'yes' WHERE due_paiker_id = '".clean($_POST['notify_customer_id'])."' ");
	$sql->execute();
	exit();
}
*/


## save ot black list
if(!empty($_POST['black_customer_id'])){
	
	$customer_id = clean($_POST['black_customer_id']);
	$customer_type = clean($_POST['customer_type']);
	
	// query
	if($customer_type=='Black'){
		$sql = $conn->prepare("UPDATE `customer_setup` SET black_list=NULL WHERE `id` IN ($customer_id) ");
	}else{
		$sql = $conn->prepare("UPDATE `customer_setup` SET black_list='yes' WHERE `id` IN ($customer_id) ");
	}	
	
	$sql->execute();
	if($sql){
		print 1;
	}else{
		// do nothing
	}	
	
exit();
}


## send to emergency list
if(!empty($_POST['emergency_customer_id'])){
	
	$customer_id = clean($_POST['emergency_customer_id']);
	$login_auth_id = md5(SHA1(2));
	
	// query
	$sql = $conn->prepare("UPDATE `customer_setup` SET `emergency_call_date` = '".date("Y-m-d")."' WHERE `id` IN ($customer_id) ");
	$sql->execute();
	if($sql){
		
		// variable define
		$operator = $fetch_operator['username'];
		$url_link = "http://118.179.72.70:8081/maadalmill/bs4/emergency_call_list.php?login_auth_id=$login_auth_id";
		$msg = "হেলোও অ্যাডমিন! ম্যানেজার $operator জরুরী ভিত্তিতে এই গ্রাহকদের কল করার জন্য অনুরোধ করছে. Please visit: $url_link to details - maadalmill.com";
		include("sms_api.php");
		## SMS END
	
		print 1;
	}else{
		// do nothing
	}	
	
exit();
}
?>