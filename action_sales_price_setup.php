<?php 
include("auth.php");
include("db.php");
include("clean.php");

## NEW PRODUCT SETUP
if(!empty($_POST['product_id']) && !empty($_POST["price"])){
	
## VARIABLE DEFINE
$product_id = clean($_POST['product_id']);
$price = clean($_POST['price']);
	
## INSERT DATA
if(empty($_POST['order_id'])){
  
	## check ##
	$qry = $conn->prepare("SELECT * FROM `sales_price_setup` WHERE `product_id` = '".$product_id."' ");
	$qry->execute();
	if($qry->rowCount() > 0){
		print 3;
	exit();}
	## end
	
	## ready to insert
	$query = $conn->exec("INSERT INTO `sales_price_setup` 
	( 
		`id`, 
		`product_id`, 
		`price`, 
		`date`, 
		`time`, 
		`operator`
	) 
	VALUES
	(
		'0',
		'".$product_id."',
		'".$price."',
		'".date("Y-m-d")."',
		'".date("h:i:s a")."',
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	) ");

	if($query){
		print 1;	
	}else{
		print "Error !! Save Failed";
	}

// UPDATE DATA	
}else{	
	
	## check ##
	$qry = $conn->prepare("SELECT * FROM `sales_price_setup` WHERE `id` <> '".$_POST['order_id']."' AND `product_id` = '".$product_id."' ");
	$qry->execute();
	if($qry->rowCount() > 0){
		print 3;
	exit();}
	## end
	
	## ready to update
	$query = $conn->prepare("UPDATE `sales_price_setup` SET `product_id` = '".$product_id."', `price` = '".$price."'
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
	
$qry = $conn->prepare("DELETE FROM `sales_price_setup` WHERE `id` = '".$_POST['delete_id']."' ");
$qry->execute();

if($qry){
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART
?>