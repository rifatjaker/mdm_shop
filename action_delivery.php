<?php
include('auth.php');
include('db.php'); 
include("clean.php");

// form validation
if(!empty($_POST["godown"]) && !empty($_POST["product_id"]) && !empty($_POST["qty"])){
	
	// html value
	$challan_no = clean($_POST['edit_challan_no']);
	$godown = clean($_POST['godown']);
	$product_id = clean($_POST['product_id']);
	$weight = clean($_POST['weight']);
	$qty = clean($_POST['qty']);
	$price = clean($_POST['price']);
	$total_value = $weight * $price;
	$present_stock = clean($_POST['present_stock']);
	$operator = $_SESSION['MDMSHOP_MILLS_MANAGEMENT'];
	
	// insert data
	$sql = $conn->exec("INSERT INTO `info_primery_delivery` (`id`, `product_id`, `weight`, `quantity`, `price`, `total_value`, `present_stock`, `date`, `time`, `operator`, `godown`, `challan_no`) VALUES
	('0', '".$product_id."', '".$weight."', '".$qty."', '".$price."', '".$total_value."', '".$present_stock."', '".date("Y-m-d")."', '".date("h:i:s a")."', '".$operator."', '".$godown."', '".$challan_no."')");

	// qry success
	if($sql){
		print 1;
	}else{
		echo "Save Failed";
	}
	
exit();	
}

// DELETE CRAT
if(!empty($_POST['delete_id'])){
	
	// html value
	$delete_id = clean($_POST['delete_id']);
	
	// delete query
	$qry = $conn->prepare("DELETE FROM `info_primery_delivery` WHERE id='".$delete_id."' ");
	$qry->execute();
	
	// qry success
	if($qry){
		print 5;	
	}else{
		print "Error !! Save Failed";
	}

exit(); 
}

// FINAL SALES
if(!empty($_POST['challan_no']) && !empty($_POST['buyer_type']) && !empty($_POST['customer_id'])){
	
	// html value
	$edit_challan_no = clean($_POST['edit_challan_no']);
	$order_challan_no = clean($_POST['order_challan_no']);
	$buyer_type = clean($_POST['buyer_type']);
	$customer_id = clean($_POST['customer_id']);
	$previous_balance = clean($_POST['previous_balance']);
	$invoice_amount = clean($_POST['invoice_amount']);
	$sub_total = clean($_POST['sub_total']);
	$labour = clean($_POST['labour']);
	$fare = clean($_POST['fare']);
	$net_total = clean($_POST['net_total']);
	$receive = clean($_POST['receive']);
	$due = clean($_POST['due']);
	$driver_name = clean($_POST['driver_name']);
	$truck_no = clean($_POST['truck_no']);
	$particular2 = clean($_POST['particular2']);
	$delivery_man = clean($_POST['delivery_man']);
	$sales_date = date_create("$_POST[sales_date]");
	$date = date_format($sales_date,"Y-m-d");
	$operator = $_SESSION['MDMSHOP_MILLS_MANAGEMENT'];
	
	// challan no clause
	if(!empty($edit_challan_no)){
		
		$challan_no = $edit_challan_no;
		$challan_clause = "challan_no='".$challan_no."' ";
		
	}else{
		
		// INVOICE GENERATE
		$sql = $conn->prepare("SELECT `challan_no` FROM `info_primery_delivery` ORDER BY `challan_no` DESC ");
		$sql->execute();
		$fetch_inv = $sql->fetch(PDO::FETCH_ASSOC);
		$challan_no = $fetch_inv['challan_no'] + 1;
		$challan_clause = "operator='".$operator."' AND challan_no='0' ";
	}
	
	// check cart data
	$qry = $conn->prepare("SELECT * FROM `info_primery_delivery` WHERE $challan_clause ");
	$qry->execute();
	if($qry->rowCount()== 0){
		print 6;
	}else{
	
		// update data
		$sql = $conn->prepare("UPDATE `info_primery_delivery` SET challan_no='".$challan_no."', order_challan_no='".$order_challan_no."', buyer_type='".$buyer_type."', customer_id='".$customer_id."', previous_balance='".$previous_balance."', invoice_amount='".$invoice_amount."', sub_total='".$sub_total."', labour='".$labour."', fare='".$fare."', net_total='".$net_total."', receive='".$receive."', due='".$due."', particular='$driver_name@$truck_no', particular2='".$particular2."', delivery_man='".$delivery_man."', date='".$date."' WHERE $challan_clause ");
		$sql->execute();
		
		// success query
		if($sql){
			
			// customer details
			$sql = $conn->prepare("SELECT * FROM `customer_setup` WHERE id='".$customer_id."' ");
			$sql->execute();
			$fetch_cd = $sql->fetch(PDO::FETCH_ASSOC);

			// send sms API
			$otp_mobile_no = $fetch_cd['mobile_no'];
			$msg = "প্রিয় গ্রাহক! আপনার আজকের ক্রয় চালান নং: $challan_no, পণ্যের দাম: $invoice_amount টাকা। এখন আপনার ব্যালেন্স $due টাকা। ধন্যবাদ - মা ডাল মিল , ফেনী";
			include("bs4/sms_api.php");
			// end
			
			print 4;
		}else{
			print "Error !! Save Failed";
		}
	}

exit(); 
}
?> 	 