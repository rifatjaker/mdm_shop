<?php
require_once('auth.php');
include("db.php");

## FC
if(!empty($_GET['chart_id'])){

	$delete = $conn->prepare("DELETE FROM `info_primery_delivery` WHERE `id` = '$_GET[chart_id]' ");
	$delete->execute();

	if($delete){
	
		$sql = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id` = '$_GET[bank_id]' ");
		$sql->execute();
		
		// customer details
		$sql = $conn->prepare("SELECT * FROM `customer_setup` WHERE id='".$_GET['customer_id']."' ");
		$sql->execute();
		$fetch_cd = $sql->fetch(PDO::FETCH_ASSOC);

		// send sms API
		$otp_mobile_no = $fetch_cd['mobile_no'];
		$joma = $_GET['receive_tk'];
		$msg = "প্রিয় গ্রাহক! আপনার জমা $joma টাকা বাতিল করা হয়েছে। ধন্যবাদ - মা ডাল মিল , ফেনী";
		include("bs4/sms_api.php");
		// end
?>

<script> 
	alert("Customer Receive Data Delete is Success !!"); 
	location.replace('customer_receive.php?menu=3');
</script>

<?php
}else{
	echo "Query Failed"; 
}//close else brace
	
## END			
		
}else{		
	echo "Query Failed"; 		
}//close else brace
?>			