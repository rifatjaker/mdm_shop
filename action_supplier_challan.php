<?php
include('auth.php');
include('db.php'); 
include("clean.php");

if(!empty($_POST["supplier_id"]) && !empty($_POST["product_id"]) && !empty($_POST["bag"])){

$supplier_id = clean($_POST['supplier_id']);
$product_id = clean($_POST['product_id']);
$brand = clean($_POST['brand']);
$bag = clean($_POST['bag']);
$weight = clean($_POST['weight']);
$price = clean($_POST['price']);
$total_price = round($_POST['total_price']);
$bag_amount = round($_POST['bag_amount']);
$labour = round($_POST['labour']);
$transport_id = clean($_POST['transport_id']);

$date1 = date_create("$_POST[challan_date]");
$challan_date = date_format($date1,"Y-m-d");

$date2 = date_create("$_POST[particular]");
$particular = date_format($date2,"Y-m-d");

## duplicate supplier in a challan
if(!empty($_POST['duplicate_supplier']) && strcmp($supplier_id, $_POST['duplicate_supplier'])){
	print 3; exit();	
}
## end

if(empty($_POST['pre_id'])){
			
	$sql = $conn->exec("INSERT INTO `supplier_challan` 
	(
		`id`,
		`supplier_id`,
		`transport_id`,
		`product_id`,
		`brand`,
		`bag`,
		`weight`,
		`price`, 
		`total_price`,
		`bag_amount`,
		`labour`, 
		`particular`, 
		`date`, 
		`time`, 
		`operator`
	)
	VALUES
	(
		'0',
		'".$supplier_id."',
		'".$transport_id."',
		'".$product_id."',
		'".$brand."',
		'".$bag."',
		'".$weight."',
		'".$price."', 
		'".$total_price."', 
		'".$bag_amount."',
		'".$labour."', 
		'".$particular."', 
		'".$challan_date."', 
		'".date("h:i:s a")."', 
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	)");
	
	if($sql){
		print 1;
	}else{
		echo "Save Failed";
	}  

}else{
	
	$sql = $conn->prepare("UPDATE `supplier_challan` 
	SET 
		`supplier_id` = '".$supplier_id."',
		`transport_id` = '".$transport_id."',
		`product_id` = '".$product_id."',
		`brand` = '".$brand."',
		`bag` = '".$bag."',
		`weight` = '".$weight."',
		`price` = '".$price."', 
		`total_price` = '".$total_price."', 
		`bag_amount` = '".$bag_amount."',
		`labour` = '".$labour."', 
		`particular` = '".$particular."', 
		`date` = '".$challan_date."' 
		
	WHERE `id` = '".$_POST['pre_id']."' ");
	$sql->execute();
	
	if($sql){
		print 2;
	}else{
		echo "Update is Failed";
	}
	
} // else	

} // END


## FINAL PRIMARY DELIVERY
if(!empty($_POST['Final']) && !empty($_POST['challan_no'])) {

$qry = $conn->prepare("SELECT * FROM `supplier_challan` WHERE `operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND `challan_no` = '0' ORDER BY `id` ASC ");
$qry->execute();

if($qry->rowCount()== 0){
	print 6;
}else{	
	$query = $conn->prepare("UPDATE `supplier_challan` SET `challan_no` = '".clean($_POST['challan_no'])."' WHERE `operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND `challan_no` = '0' ");
	$query->execute();
	
	if($query){
		// supplier session reset
		$_SESSION['supplier_id'] = 0;
		// end
		print 4;
	}else{
		print "Error !! Save Failed";
	}
}

exit(); }	
## END FINAL ORDER



## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
$qry = $conn->prepare("DELETE FROM `supplier_challan` WHERE `id` = '".clean($_POST['delete_id'])."' ");
$qry->execute();

if($qry){
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART


## DELETE CHALLAN CRAT
if(!empty($_POST['del_order_invoice'])){
	
$qry = $conn->prepare("DELETE FROM `supplier_challan` WHERE `challan_no` = '".clean($_POST['del_order_invoice'])."' ");
$qry->execute();

if($qry){
	print 7;
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART
?> 	 