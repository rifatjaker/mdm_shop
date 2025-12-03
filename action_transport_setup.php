<?php 
include("auth.php");
include("db.php");
include("clean.php");

## NEW PRODUCT SETUP
if(!empty($_POST['company_name']) && !empty($_POST["proprietor_name"])&& !empty($_POST["address"])&& !empty($_POST["mobile_no"])&& !empty($_POST["balance"])){
	
## VARIABLE DEFINE
$company_name = clean($_POST['company_name']);
$proprietor_name = clean($_POST['proprietor_name']);
$address = clean($_POST['address']);
$mobile_no = clean($_POST['mobile_no']);
$balance = clean($_POST['balance']);
	
## INSERT DATA
if(empty($_POST['order_id'])){
	
	## check ##
	$qry = $conn->prepare("SELECT `company_name`,`proprietor_name` FROM `transport_setup` WHERE `company_name` = '".$company_name."' AND `proprietor_name` = '".$proprietor_name."' ");
	$qry->execute();
	if($qry->rowCount() > 0){
		print 3;
	exit();}
	## end
	
	## ready to insert
	$query = $conn->exec("INSERT INTO `transport_setup` 
	( 
	`id`, 
	`company_name`, 
	`proprietor_name`, 
	`address`, 
	`mobile_no`, 
	`balance`, 
	`date`, 
	`time`, 
	`operator`
	) 
	VALUES
	(
		'',
		'".$company_name."',
		'".$proprietor_name."',
		'".$address."',
		'".$mobile_no."',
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
	
// UPDATE DATA	

}else{
	
	## check ##
	$qry = $conn->prepare("SELECT `company_name`,`proprietor_name` FROM `transport_setup` WHERE `id` <> '".$_POST['order_id']."' AND `company_name` = '".$company_name."' AND `proprietor_name` = '".$proprietor_name."' ");
	$qry->execute();
	if($qry->rowCount() > 0){
		print 3;
	exit();}
	## end
	
	## ready to update
	$query = $conn->prepare("UPDATE `transport_setup` 
	SET
		`company_name` = '".$company_name."', 
		`proprietor_name` = '".$proprietor_name."', 
		`address` = '".$address."', 
		`mobile_no` = '".$mobile_no."', 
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

exit(); }
## END NEW PRODUCT SETUP



## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
$qry = $conn->prepare("DELETE FROM `transport_setup` WHERE `id` = '".$_POST['delete_id']."' ");
$qry->execute();

if($qry){
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART
?>