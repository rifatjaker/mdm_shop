<?php 
include("auth.php");
include("db.php");
include("clean.php");

## NEW CUSTOMER SETUP
if(!empty($_POST['name']) && !empty($_POST["address"])&& !empty($_POST["mobile_no"])&& !empty($_POST["balance"])){
	
## VARIABLE DEFINE
$name = clean($_POST['name']);
$address = clean($_POST['address']);
$mobile_no = clean($_POST['mobile_no']);
$area = clean($_POST['area']);
$balance = clean($_POST['balance']);
	
## INSERT DATA
if(empty($_POST['order_id'])){
	
	## ready to insert
	$query = $conn->exec("INSERT INTO `customer_setup` 
	( 
		`id`, 
		`name`, 
		`address`, 
		`mobile_no`,
		`area`,
		`balance`,
		`date`, 
		`time`, 
		`operator`
	) 
	VALUES
	(
		'0',
		'".$name."',
		'".$address."',
		'".$mobile_no."',
		'".$area."',
		'".$balance."',
		'".date("Y-m-d")."',
		'".date("h:i:s a")."',
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	) ");

	if($query){
		print 1;	
	}else{
		print "Error !! Save Failed";
	}

## ++++++++++++++	
## UPDATE DATA	
## ++++++++++++++

}else{
	
	## ready to update
	$query = $conn->prepare("UPDATE `customer_setup` 
	SET
		`name` = '".$name."', 
		`address` = '".$address."', 
		`mobile_no` = '".$mobile_no."',
		`area` = '".$area."',
		`balance` = '".$balance."',  
		`date` = '".date("Y-m-d")."', 
		`time` = '".date("h:i:s a")."', 
		`operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' 
		
	WHERE `id` = '".$_POST['order_id']."' ");
	$query->execute();	

	if($query){
		print 2;	
	}else{
		print "Error !! UPDATE Failed";
	}
	
} // END UPDATE

exit(); 
}
## END NEW CUSTOMER SETUP



## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
$qry = $conn->prepare("DELETE FROM `customer_setup` WHERE `id` = '".$_POST['delete_id']."' ");
$qry->execute();

if($qry){
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); 
}	
## END DELETE CART
?>