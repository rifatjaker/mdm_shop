<?php
require_once("auth.php");
include("db.php");
include("clean.php");

## FC
if(!empty($_POST['customer_id']) && !empty($_POST['joma'])){

/*
## PENDING INVOICE
$sql = $conn->prepare("SELECT * FROM `info_primery_delivery` WHERE `challan_no` = '0' ");
$sql->execute();
if($sql->rowCount() >=1){
	echo "memo_pending";
	exit(); 
}
// end
*/

// INVOICE GENERATE
$sql = $conn->prepare("SELECT `challan_no` FROM `info_primery_delivery` ORDER BY `challan_no` DESC ");
$sql->execute();
$fetch_inv = $sql->fetch(PDO::FETCH_ASSOC);
$fetch_inv['challan_no']++;

## VALIDATION
$customer_id = clean($_POST['customer_id']);
$shabek = clean($_POST['previous_balance']);
$joma = clean($_POST['joma']);
$balance = $shabek - $joma;
$mdate = date_create("$_POST[mdate]");
$date = date_format($mdate,"Y-m-d");
$time = date("h:i:s a");
$mem_id = $_SESSION['MDMSHOP_MILLS_MANAGEMENT'];

// customer details
$sql = $conn->prepare("SELECT * FROM `customer_setup` WHERE id='".$customer_id."' ");
$sql->execute();
$fetch_cd = $sql->fetch(PDO::FETCH_ASSOC);


## BY BANK
if($_POST['pay_mode']=='By Bank'){

	$bank_id = clean($_POST['account_name']);

	$qry_bank = $conn->exec("INSERT INTO `bank_joma` (`bank_id`, `s_b_id`, `byer`, `total_taka`, `prodan`, `joma_date`, `joma_time`, `poster`, `bank_status`, `on_way`, `which_form`, `godown`) 
	VALUES('0', '$bank_id', 'Customer Receive', '$joma', '$customer_id', '$date', '$time', '$mem_id', 'joma', 'active', 'outer', '".$fetch_operator['id']."')");
	$ins_id = $conn->lastInsertId();

	if($qry_bank){

		$qry = $conn->exec("INSERT INTO `info_primery_delivery` (`id`, `challan_no`, `customer_id`, `previous_balance`, `receive`, `due`, `date`, `time`, `operator`, `bank_pk_id`, `particular2`, `buyer_type`) VALUES('0', '".$fetch_inv['challan_no']."', '".$customer_id."', '".$shabek."', '".$joma."', '".$balance."', '".$date."', '".$time."', '".$mem_id."', '".$ins_id."', '".clean($_POST['particular'])."', 'Customer')");
		
		// send sms API
		$otp_mobile_no = preg_replace('/^88/','',$fetch_cd['mobile_no']);
		$msg = "প্রিয় গ্রাহক! আমরা আপনার কাছ থেকে $joma টাকা পেয়েছি। এখন আপনার ব্যালেন্স $balance টাকা। ধন্যবাদ - মা ডাল মিল, ফেনী";
		include("bs4/sms_api.php");
		// end
		
		echo $fetch_inv['challan_no'];
		
	}else{
		echo "save_failed";		
	}
	
	
}else if($_POST['pay_mode']=='By Cash'){


	$qry = $conn->exec("INSERT INTO `info_primery_delivery` (`id`, `challan_no`, `customer_id`, `previous_balance`, `receive`, `due`, `date`, `time`, `operator`, `bank_pk_id`, `particular2`, `buyer_type`) VALUES('0', '$fetch_inv[challan_no]', '$customer_id', '$shabek', '$joma', '$balance', '$date', '$time', '$mem_id', '0', '".clean($_POST['particular'])."', 'Customer')");

	// QUERY :: SUCCESS
	if($qry){
		
		// send sms API
		$otp_mobile_no = preg_replace('/^88/','',$fetch_cd['mobile_no']);
		$msg = "প্রিয় গ্রাহক! আমরা আপনার কাছ থেকে $joma টাকা পেয়েছি। এখন আপনার ব্যালেন্স $balance টাকা। ধন্যবাদ - মা ডাল মিল, ফেনী";
		include("bs4/sms_api.php");
		// end
		
		echo $fetch_inv['challan_no'];
	}else{
		echo "save_failed";
	}
	
}
// end of CASH	
	

}else{
	echo "save_failed";
}
?>	