<?php 
include("auth.php");
include("db.php");
include("clean.php");

## NEW PRODUCT SETUP
if(!empty($_POST['product_name']) && !empty($_POST['per_bag']) && !empty($_POST['product_type'])){
	
## VARIABLE DEFINE
$product_name = clean($_POST['product_name']);
$per_bag = clean($_POST['per_bag']);
$product_type = clean($_POST['product_type']);
$other_ledger_id = clean($_POST['other_ledger_id']);
	
## INSERT DATA
if(empty($_POST['order_id'])){
	
	## check ##
	$qry = $conn->prepare("SELECT * FROM `product_setup` WHERE `product_name` = '".$product_name."' AND `product_type` = '".$product_type."' ");
	$qry->execute();
	if($qry->rowCount() > 0){
		print 3;
	exit();
	}
	## end
	
	## ready to insert
	$query = $conn->exec("INSERT INTO `product_setup` 
	( 
		`id`, 
		`product_name`,
		`per_bag`,
		`product_type`, 
		`date`, 
		`time`, 
		`operator`,
		`other_ledger_id`
	) 
	VALUES
	(
		'',
		'".$product_name."',
		'".$per_bag."',
		'".$product_type."',
		'".date("Y-m-d")."',
		'".date("h:i:s a")."',
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
		'".$other_ledger_id."'
	) ");

	if($query){
		print 1;	
	}else{
		print "Error !! Save Failed";
	}
	
// UPDATE DATA	

}else{
	
	## check ##
	$qry = $conn->prepare("SELECT * FROM `product_setup` WHERE `id` <> '".$_POST['order_id']."' AND `product_name` = '".$product_name."' AND `product_type` = '".$product_type."' ");
	$qry->execute();
	if($qry->rowCount() > 0){
		print 3;
	exit();
	}
	## end
	
	## ready to update
	$query = $conn->prepare("UPDATE `product_setup` 
	SET
		`product_name` = '".$product_name."',
		`per_bag` = '".$per_bag."',		
		`product_type` = '".$product_type."', 
		`date` = '".date("Y-m-d")."', 
		`time` = '".date("h:i:s a")."', 
		`operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
		`other_ledger_id` = '".$other_ledger_id."'
		
	WHERE `id` = '".$_POST['order_id']."' ");
	$query->execute();	

	if($query){
		print 2;	
	}else{
		print "Error !! UPDATE Failed";
	}
	
} // END UPDATE

exit(); }
## END NEW PRODUCT SETUP



## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
$qry = $conn->prepare("DELETE FROM `product_setup` WHERE `id` = '".$_POST['delete_id']."' ");
$qry->execute();

if($qry){
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART
?>