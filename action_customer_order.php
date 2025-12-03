<?php
include('auth.php');
include('db.php'); 
include("clean.php");

if(!empty($_POST["godown"]) && !empty($_POST["product_id"]) && !empty($_POST["qty"])){

	$godown = clean($_POST['godown']);
	$product_id = clean($_POST['product_id']);
	$weight = clean($_POST['weight']);
	$qty = clean($_POST['qty']);
	$price = clean($_POST['price']);
	$total_value = $weight * $price;
	$present_stock = clean($_POST['present_stock']);
	
	## insert
	$sql = $conn->exec("INSERT INTO `info_customer_order` 
	(
		`product_id`,
		`weight`,
		`quantity`,
		`price`,
		`total_value`,
		`present_stock`,		
		`date`, 
		`time`, 
		`operator`,
		`godown`
	)
	VALUES
	(
		'".$product_id."',
		'".$weight."',
		'".$qty."',
		'".$price."',
		'".$total_value."',
		'".$present_stock."',		
		'".date("Y-m-d")."', 
		'".date("h:i:s a")."', 
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
		'".$godown."'
	)");

	## qry success	
	if($sql){
		print 1;
	}else{
		echo "Save Failed";
	}  

} // END


## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
$qry = $conn->prepare("DELETE FROM `info_customer_order` WHERE `id` = '".$_POST['delete_id']."' ");
$qry->execute();

if($qry){
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART


## FINAL SALES
if(!empty($_POST['challan_no']) && !empty($_POST['buyer_type']) && !empty($_POST['customer_id'])){

// VD
$od = date_create("$_POST[order_date]");
$order_date = date_format($od,"Y-m-d");

$dd = date_create("$_POST[delivery_date]");
$delivery_date = date_format($dd,"Y-m-d");

// INVOICE GENERATE
$sql = $conn->prepare("SELECT `challan_no` FROM `info_customer_order` ORDER BY `challan_no` DESC ");
$sql->execute();
$fetch_inv = $sql->fetch(PDO::FETCH_ASSOC);
$challan_no = $fetch_inv['challan_no']+1;

// check cart data
$qry = $conn->prepare("SELECT * FROM `info_customer_order` WHERE `operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND `challan_no` = '0' ORDER BY `id` ASC ");
$qry->execute();
if($qry->rowCount()== 0){
	print 6;
}else{	
	
	// update
	$sql = $conn->prepare("UPDATE `info_customer_order` 
	SET 
		`challan_no` = '".clean($challan_no)."',
		`buyer_type` = '".clean($_POST['buyer_type'])."',
		`customer_id` = '".clean($_POST['customer_id'])."',
		`previous_balance` = '".clean($_POST['previous_balance'])."',
		`invoice_amount` = '".clean($_POST['invoice_amount'])."',
		`sub_total` = '".clean($_POST['sub_total'])."',
		`labour` = '".clean($_POST['labour'])."',
		`fare` = '".clean($_POST['fare'])."',
		`net_total` = '".clean($_POST['net_total'])."',
		`receive` = '".clean($_POST['receive'])."',
		`due` = '".clean($_POST['due'])."',
		`particular` = '$_POST[driver_name]@$_POST[truck_no]',
		`particular2` = '".clean($_POST['particular2'])."',
		`delivery_man` = '".clean($_POST['delivery_man'])."',
		`date` = '".clean($order_date)."',
		`delivery_date` = '".clean($delivery_date)."'

	WHERE `operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND `challan_no` = '0' ");
	$sql->execute();
	
	if($sql){
		print 4;
	}else{
		print "Error !! Save Failed";
	}
	
} // number else

exit(); 
}	
## END FINAL SALES
?> 	 