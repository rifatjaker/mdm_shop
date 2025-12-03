<?php
include('auth.php');
include('db.php'); 
include("clean.php");

if(!empty($_POST["product_id"]) && !empty($_POST["quantity"]) && !empty($_POST["weight"]) && !empty($_POST["crashing_date"]))
{

$godown = clean($_POST['godown']);
$product_id = clean($_POST['product_id']);
$quantity = clean($_POST['quantity']);
$weight = clean($_POST['weight']);
$date = date_create("$_POST[crashing_date]");
$crashing_date = date_format($date,"Y-m-d");
$price_ratio = clean($_POST['price_ratio']);
$total_tk = clean($_POST['price_ratio']) * $weight;

if(empty($_POST["pre_id"])){
	
	$sql = $conn->exec("INSERT INTO `crashing_in` 
	(
		`id`,
		`godown`,
		`product_id`, 
		`quantity`, 
		`weight`, 
		`price_ratio`,
		`total_tk`,
		`date`, 
		`time`, 
		`operator`
	)
	VALUES
	(
		'0', 
		'$godown', 
		'$product_id', 
		'$quantity', 
		'$weight', 
		'".$price_ratio."', 
		'".$total_tk."', 
		'".$crashing_date."',  
		'".date("h:i:s a")."', 
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	)");
	
	if($sql){
		print 1;
	}else{
		echo "Save Failed";
	}  

}else{

	$qry = $conn->prepare("UPDATE `crashing_in` 
	SET 
		`godown` = '$godown', 
		`product_id` = '$product_id', 
		`quantity` = '$quantity', 
		`weight` = '$weight',
		`price_ratio` = '".$price_ratio."', 
		`total_tk` = '".$total_tk."', 
		`date` = '".$crashing_date."' 
		
	WHERE `id` = '".$_POST["pre_id"]."' ");
	$qry->execute();

	if($qry){
		print 2;
	}else{
		echo "Save Failed";
	} 
}

exit (); } // END


## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
$qry = $conn->prepare("DELETE FROM `crashing_in` WHERE `id` = '".$_POST['delete_id']."' ");
$qry->execute();

if($qry){
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART
?>