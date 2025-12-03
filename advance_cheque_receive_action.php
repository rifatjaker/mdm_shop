<?php
require_once("auth.php");
include("db.php");
include("clean.php");

// form validation
if(!empty($_POST['customer_id']) && !empty($_POST['cheque_amount'])){

	// validation
	$edit_id = clean($_POST['edit_id']);
	$customer_id = clean($_POST['customer_id']);
	$previous_balance = clean($_POST['previous_balance']);
	$bank_id = '0';
	$cheque_number = clean($_POST['cheque_number']);
	$cheque_amount = clean($_POST['cheque_amount']);
	$current_balance = $previous_balance - $cheque_amount;
	$cheque_date = date_create("$_POST[cheque_date]");
	$cheque_date = date_format($cheque_date,"Y-m-d");
	$particular = clean($_POST['particular']);
	$cheque_status = clean($_POST['cheque_status']);
	$user_id = $_SESSION['MDMSHOP_MILLS_MANAGEMENT'];
	
	// customer details
	$sql = $conn->prepare("SELECT * FROM `customer_setup` WHERE id='".$customer_id."' ");
	$sql->execute();
	$fetch_cd = $sql->fetch(PDO::FETCH_ASSOC);
	
	// update & insert data
	if(!empty($edit_id)){
		
		// query
		$sql = $conn->prepare("UPDATE `advance_cheque_receive` SET `customer_id`='".$customer_id."', `cheque_number`='".$cheque_number."', `cheque_amount`='".$cheque_amount."', `cheque_date`='".$cheque_date."', `particular`='".$particular."', `cheque_status`='".$cheque_status."' WHERE id='".$edit_id."' ");
		$sql->execute();
		
	}else{
		
		// query
		$sql = $conn->exec("INSERT INTO `advance_cheque_receive` (`id`, `customer_id`, `previous_balance`, `bank_id`, `cheque_number`, `cheque_amount`, `current_balance`, `cheque_date`, `particular`, `cheque_status`, `datetime`, `user_id`) VALUES 
		('0', '".$customer_id."', '".$previous_balance."', '".$bank_id."', '".$cheque_number."', '".$cheque_amount."', '".$current_balance."', '".$cheque_date."', '".$particular."', '".$cheque_status."', now(), '".$user_id."')");
	}
	
	// query success
	if($sql){
		
		// send sms API
		$customer_name = $fetch_cd['name'].', '.$fetch_cd['address'];
		if($cheque_status=='Pending'){
			$msg = "জনাব, মা ডাল মিলের পক্ষে, ক্রেতা: $customer_name থেকে $cheque_amount টাকার চেক পেয়েছি। ব্যাংক: $particular, চেক নম্বর:  $cheque_number ও তারিখ: $cheque_date";
		}else{
			$msg = "জনাব, মা ডাল মিলের পক্ষে, ক্রেতা: $customer_name থেকে $cheque_amount টাকার চেকটি $cheque_status হয়েছে। ব্যাংক: $particular, চেক নম্বর:  $cheque_number ও তারিখ: $cheque_date";
		}
		
		$receiver = array("01711435502", "01710267491", "01718005607", "01673351072", "01849943477", "01877774371"); 
		foreach ($receiver as $otp_mobile_no) {
			include("bs4/sms_api.php");
		}
		// end
		
	}else{
		echo "save_failed";		
	}
	
}else{
	echo "save_failed";
}
?>	