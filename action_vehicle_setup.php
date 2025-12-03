<?php 
include("auth.php");
include("db.php");
include("clean.php");

// truck info
if(!empty($_POST['vehicle_name'])){
	
	// VARIABLE DEFINE
	$order_id = clean($_POST['order_id']);
	$vehicle_name = clean($_POST['vehicle_name']);
	$driver_name = clean($_POST['driver_name']);
	
	// INSERT DATA
	if(empty($_POST['order_id'])){

		// duplicate check
		$qry = $conn->prepare("SELECT * FROM `truck_list` WHERE name='".$vehicle_name."' ");
		$qry->execute();
		if($qry->rowCount() > 0){
			print 3;
			exit();
		}
		
		// ready to insert
		$query = $conn->exec("INSERT INTO `truck_list` (`id`, `name`, `driver_name`, `date`, `time`, `operator`) VALUES('0', '".$vehicle_name."', '".$driver_name."', '".date("Y-m-d")."', '".date("h:i:s a")."', '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."')");
		
		if($query){
			print 1;	
		}else{
			print "Error !! Save Failed";
		}

	}else{
	
		// check duplicate data
		$qry = $conn->prepare("SELECT * FROM `truck_list` WHERE NOT id='".$order_id."' AND name='".$vehicle_name."' ");
		$qry->execute();
		if($qry->rowCount() > 0){
			print 3;
			exit();
		}
	
		## ready to update
		$query = $conn->prepare("UPDATE `truck_list` SET name='".$vehicle_name."', driver_name='".$driver_name."', date='".date("Y-m-d")."', time='".date("h:i:s a")."', operator='".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' WHERE id='".$order_id."' ");
		$query->execute();	

		if($query){
			print 2;	
		}else{
			print "Error !! UPDATE Failed";
		}
	}

exit(); 
}


## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
	$qry = $conn->prepare("DELETE FROM `truck_list` WHERE id='".clean($_POST['delete_id'])."' ");
	$qry->execute();

	if($qry){
		print 5;	
	}else{
		print "Error !! Save Failed";
	}

exit();
}
?>