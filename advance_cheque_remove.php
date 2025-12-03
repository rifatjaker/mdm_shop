<?php
require_once('auth.php');
include("db.php");
include("clean.php");

// form validation
if(!empty($_GET['chart_id'])){
	
	// query
	$sql = $conn->prepare("DELETE FROM `advance_cheque_receive` WHERE id='".clean($_GET['chart_id'])."' ");
	$sql->execute();
	
	// query success
	if($sql){

		// send sms API
		$customer_info = clean($_GET['customer_info']);
		$bank_info = clean($_GET['bank_info']);
		$cheque_number = clean($_GET['cheque_number']);
		$cheque_amount = clean($_GET['cheque_amount']);
		$msg = "জনাব, মা ডাল মিলের পক্ষে, ক্রেতা: $customer_info এর চেকটি ডিলিট করা হয়েছে। ব্যাংক: $bank_info, চেক নম্বর:  $cheque_number, চেকের পরিমান: $cheque_amount টাকা";
		$receiver = array("01711435502", "01710267491", "01718005607", "01673351072", "01849943477", "01877774371"); 
		foreach ($receiver as $otp_mobile_no) {
			include("bs4/sms_api.php");
		}
		// end

		print '<script>alert("Advance cheque receive Data Delete is Success !!"); location.replace("advance_cheque_receive.php");</script>';

	}else{
		echo "Query Failed"; 
	}
	// end
	
}else{		
	echo "Query Failed"; 		
}
?>			