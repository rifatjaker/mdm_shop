<?php
include('auth.php');
include('db.php'); 
include("clean.php");

if(!empty($_POST["supplier_id"]) && !empty($_POST["transport_id"]) && !empty($_POST["product_id"]) && !empty($_POST["quantity"])){

$order_challan = clean($_POST['order_challan']);
$supplier_id = clean($_POST['supplier_id']);
$transport_id = clean($_POST['transport_id']);
$product_id = clean($_POST['product_id']);
$previous_quantity = clean($_POST['previous_quantity']);
$previous_weight = clean($_POST['previous_weight']);
$quantity = clean($_POST['quantity']);
$weight = clean($_POST['weight']);
$challan_date = clean($_POST['challan_date']);
$challan_rate = clean($_POST['challan_rate']);
$total_rate = clean($_POST['challan_rate']) * $weight;

## duplicate supplier in a Challan
if(!empty($_POST['duplicate_supplier']) && strcmp($supplier_id, $_POST['duplicate_supplier'])){
	print 3; 
	exit();	
}
## end

if(empty($_POST['pre_id'])){
			
	$sql = $conn->exec("INSERT INTO `transport_challan` 
	(
		`id`,
		`order_challan`,
		`supplier_id`,
		`transport_id`, 
		`product_id`,
		`previous_quantity`,
		`previous_weight`,
		`quantity`, 
		`weight`,
		`challan_rate`,
		`total_rate`,
		`date`, 
		`time`, 
		`operator`
	)
	VALUES
	(
		'0',
		'".$order_challan."',
		'$supplier_id',
		'$transport_id', 
		'$product_id',
		'".$previous_quantity."',
		'".$previous_weight."',
		'$quantity',
		'$weight',
		'".$challan_rate."',
		'".$total_rate."',
		'".$challan_date."', 
		'".date("h:i:s a")."', 
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	)");
	
	if($sql){
		
		## Challan done
		if($previous_weight == $weight){
			$update = $conn->prepare("UPDATE `supplier_challan` SET `challan_status` = 'done' WHERE `challan_no` = '".$order_challan."' ");
			$update->execute();
		}
		## end
		
		print 1;
	}else{
		echo "Save Failed";
	}  

}else{
	
	$sql = $conn->prepare("UPDATE `transport_challan` 
	SET 
		`supplier_id` = '$supplier_id',
		`order_challan` = '".$order_challan."',	
		`transport_id` = '$transport_id', 
		`product_id` = '$product_id',
		`previous_quantity` = '$previous_quantity',
		`previous_weight` = '".$previous_weight."',
		`quantity` = '$quantity', 
		`weight` = '$weight',
		`challan_rate` = '".$challan_rate."',
		`total_rate` = '".$total_rate."',
		`date` = '".$challan_date."' 
		
	WHERE `id` = '".$_POST['pre_id']."' ");
	$sql->execute();
	
	if($sql){
		
		## Challan done
		if($previous_weight == $weight){
			$update = $conn->prepare("UPDATE `supplier_challan` SET `challan_status` = 'done' WHERE `challan_no` = '".$order_challan."' ");
			$update->execute();
		}
		## end
	
		print 2;
	}else{
		echo "Update is Failed";
	}
	
} // else	

} // END


## FINAL PRIMARY DELIVERY
if(!empty($_POST['Final']) && !empty($_POST['challan_no'])){

// challan clause
$challan_clause = (!empty($_POST['previous_challan'])) ? "`challan_no` = '".$_POST['challan_no']."' " : "`operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND `challan_no` = '0' ";

$qry = $conn->prepare("SELECT * FROM `transport_challan` WHERE $challan_clause ORDER BY `id` ASC ");
$qry->execute();

if($qry->rowCount()== 0){
	print 6;
}else{	
	$query = $conn->prepare("UPDATE `transport_challan` 
		SET 
			`challan_no` = '".clean($_POST['challan_no'])."',		
			`truck_no` = '".clean($_POST['truck_no'])."',		
			`driver` = '".clean($_POST['driver'])."',		
			`delivery` = '".clean($_POST['delivery'])."',		
			`scale` = '".clean($_POST['scale'])."',		
			`rent` = '".clean($_POST['rent'])."',
			`godown` = '".clean($_POST['godown'])."',	
			`scale_weight` = '".clean($_POST['scale_weight'])."'	
			
	WHERE $challan_clause ");
	$query->execute();
	
	if($query){
		print 4;
	}else{
		print "Error !! Save Failed";
	}
}
// end

exit(); 
}	
## END FINAL ORDER



## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
$qry = $conn->prepare("DELETE FROM `transport_challan` WHERE `id` = '".$_POST['delete_id']."' ");
$qry->execute();
//Unset the variables stored in session
unset($_SESSION['supplier_id']);

if($qry){
	
	## challan active
	$update = $conn->prepare("UPDATE `supplier_challan` SET `challan_status` = 'active' WHERE `challan_no` = '".$_POST['order_challan']."' ");
	$update->execute();
	## end
	
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART


## DELETE FULL CHALLAN
if(!empty($_POST['challan_no'])){
	
$qry = $conn->prepare("DELETE FROM `transport_challan` WHERE `challan_no` = '".$_POST['challan_no']."' ");
$qry->execute();

if($qry){
	
	## challan active
	$update = $conn->prepare("UPDATE `supplier_challan` SET `challan_status` = 'active' WHERE `challan_no` = '".$_POST['order_challan']."' ");
	$update->execute();
	## end
	
	print 5;	
}else{
	print "Error !! Save Failed";
}

exit(); }	
## END DELETE CART
?> 	 
