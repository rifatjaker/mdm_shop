<?php
include('auth.php');
include('db.php'); 
include("clean.php");

// form validation
if(!empty($_POST["add_to_cart"]) && $_POST["add_to_cart"]=='yes'){
	
	// html data
	$pre_id = clean($_POST['pre_id']);
	$godown = clean($_POST['godown']);
	$godown2 = clean($_POST['godown2']);
	$product_id = clean($_POST['product_id']);
	$stock_quantity = clean($_POST['stock_quantity']);
	$per_bag = clean($_POST['per_bag']);
	$price_ratio = clean($_POST['price_ratio']);
	$quantity = clean($_POST['quantity']);
	$weight = clean($_POST['weight']);
	$total_tk = $price_ratio * $weight;
	$date = date_create("$_POST[crashing_date]");
	$crashing_date = date_format($date,"Y-m-d");
	$operator = $_SESSION['MDMSHOP_MILLS_MANAGEMENT'];
	
	// insert and update data
	if(empty($pre_id)){
		
		// insert data
		$sql = $conn->exec("INSERT INTO `godown_to_godown_transfer` (`id`, `godown`, `godown2`, `product_id`, `stock_quantity`, `per_bag`, `price_ratio`, `quantity`, `weight`, `total_tk`, `date`, `time`, `operator`) VALUES
		('0', '".$godown."', '".$godown2."', '".$product_id."', '".$stock_quantity."', '".$per_bag."', '".$price_ratio."', '".$quantity."', '".$weight."', '".$total_tk."', '".$crashing_date."', '".date("h:i:s a")."', '".$operator."')");
		
		// query success
		if($sql){
			print 1;
		}else{
			echo "Save Failed";
		}

	}else{
		
		// update data
		$sql = $conn->prepare("UPDATE `godown_to_godown_transfer` SET godown='".$godown."', godown2='".$godown2."', product_id='".$product_id."', quantity='".$quantity."', weight='".$weight."', total_tk='".$total_tk."', date='".$crashing_date."' WHERE id='".$pre_id."' ");
		$sql->execute();
		
		// query success
		if($sql){
			print 2;
		}else{
			echo "Save Failed";
		}
	}

exit(); 
}

// DELETE CRAT
if(!empty($_POST['delete_id'])){
	
	// html data
	$delete_id = clean($_POST['delete_id']);
	
	// delete query
	$sql = $conn->prepare("DELETE FROM `godown_to_godown_transfer` WHERE id='".$delete_id."' ");
	$sql->execute();
	
	// query success
	if($sql){
		print 5;
	}else{
		print "Error !! Save Failed";
	}

exit(); 
}
?>