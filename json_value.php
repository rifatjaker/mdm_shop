<?php
include("auth.php");
include("db.php");
include("clean.php");
header('Content-Type: application/json');

##################
## PRESENT STOCK
##################
if(!empty($_POST['product_id']) && !empty($_POST['godown'])){

	$qry = $conn->prepare("SELECT A.*, B.`prodcuction_qty`, C.`primary_delivery`, E.`transport_qty`, F.`crashing_qty`  
	
	FROM `product_setup` A 

	/* READY PRODUCT STOCK */
	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `prodcuction_qty` FROM `crashing_out` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) B ON (A.`id` = B.`product_id`)

	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `primary_delivery` FROM `info_primery_delivery` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) C ON (A.`id` = C.`product_id`) 
	/* END */

	/* RAW GOODS STOCK */
	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `transport_qty` FROM `transport_challan` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) E ON (A.`id` = E.`product_id`)

	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `crashing_qty` FROM `crashing_in` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) F ON (A.`id` = F.`product_id`) 
	/* END */

	WHERE A.`id` = '".$_POST['product_id']."' GROUP BY A.`id` ");
	$qry->execute();	
	$fetch_ps = $qry->fetch(PDO::FETCH_ASSOC);

	$data['ps_stock'] = number_format(($fetch_ps['prodcuction_qty'] + $fetch_ps['transport_qty']) - ($fetch_ps['primary_delivery'] + $fetch_ps['crashing_qty']),2,'.','');
	echo json_encode ($data);
exit(); 
}

## END

##################
## LOAD AUTO INV 
##################
if(!empty($_POST['inv_for'])){

if($_POST['inv_for']=='supplier_challan'){
	
	$qry = $conn->prepare("SELECT `challan_no` FROM `supplier_challan` ORDER BY `challan_no` DESC ");
	$qry->execute();	
	$fetch = $qry->fetch(PDO::FETCH_ASSOC);
	$challan_no = $fetch['challan_no'] + 1;

}else if($_POST['inv_for']=='transport_challan'){
	
	$qry = $conn->prepare("SELECT `challan_no` FROM `transport_challan` ORDER BY `challan_no` DESC ");
	$qry->execute();	
	$fetch = $qry->fetch(PDO::FETCH_ASSOC);
	$challan_no = $fetch['challan_no'] + 1;
	
}else if($_POST['inv_for']=='primary_delivery_form'){
	
	$qry = $conn->prepare("SELECT `challan_no` FROM `info_primery_delivery` ORDER BY `challan_no` DESC ");
	$qry->execute();	
	$fetch = $qry->fetch(PDO::FETCH_ASSOC);
	$challan_no = (!empty($_POST['edit_challan_no'])) ? clean($_POST['edit_challan_no']) : $fetch['challan_no'] + 1;
	
}else if($_POST['inv_for']=='primary_order_form'){
	
	$qry = $conn->prepare("SELECT `challan_no` FROM `info_customer_order` ORDER BY `challan_no` DESC ");
	$qry->execute();	
	$fetch = $qry->fetch(PDO::FETCH_ASSOC);
	$challan_no = $fetch['challan_no'] + 1;
}
	
	$data['inv'] = $challan_no;
	echo json_encode ($data);
exit(); 
}


// PRESENT STOCK
if(!empty($_POST['pv_customer_id']) && !empty($_POST['buyer_type'])){
	
	if($_POST['buyer_type'] == 'Customer'){
		
		$qry = $conn->prepare("SELECT A.`balance`, B.`net_total`, B.`receive` 
		
		FROM `customer_setup` A 
		
		LEFT JOIN (SELECT `id`, sum(`net_total`) AS `net_total`, sum(`receive`) AS `receive` FROM `due_memo_views` WHERE `id` = '".$_POST['pv_customer_id']."' AND `buyer_type` = '".$_POST['buyer_type']."' GROUP BY `id`) B ON (A.`id` = B.`id`) 
		
		WHERE A.`id` = '".$_POST['pv_customer_id']."' GROUP BY A.`id` ");
		$qry->execute();	
		$fetch_pv = $qry->fetch(PDO::FETCH_ASSOC);

		$data['previous_balance'] = number_format(($fetch_pv['balance'] + $fetch_pv['net_total']) - $fetch_pv['receive'],2,'.','');
	
	}else{
		
		$qry = $conn->prepare("SELECT A.`balance`, B.`net_total`, B.`receive`, C.`amount`, D.`total_pay` 
		
		FROM `supplier_setup` A 
		
		/* Supplier Sales */
		LEFT JOIN (SELECT `id`, sum(`net_total`) AS `net_total`, sum(`receive`) AS `receive` FROM `due_memo_views2` WHERE `id` = '".$_POST['pv_customer_id']."' AND `buyer_type` = '".$_POST['buyer_type']."' GROUP BY `id`) B ON (A.`id` = B.`id`) 
		/* END */
		
		/* SUPPLIER CHALLAN AND PAYMENT */
		LEFT JOIN (SELECT sum(`total_price`) AS `amount`, `supplier_id` FROM `supplier_challan` WHERE `supplier_id` = '".$_POST['pv_customer_id']."' GROUP BY `supplier_id`) C ON (A.`id` = C.`supplier_id`) 

		LEFT JOIN (SELECT sum(`total_pay`) AS `total_pay`, `k_s_id` FROM `k_s_payment` WHERE `k_s_id` = '".$_POST['pv_customer_id']."' GROUP BY `k_s_id`) D ON (A.`id` = D.`k_s_id`)
		/* END */
		
		WHERE A.`id` = '".$_POST['pv_customer_id']."' GROUP BY A.`id` ");
		$qry->execute();	
		$fetch_pv = $qry->fetch(PDO::FETCH_ASSOC);
		
		$supplier_balance = number_format(($fetch_pv['balance'] + $fetch_pv['amount'] + $fetch_pv['receive']) - ($fetch_pv['net_total'] + $fetch_pv['total_pay']),2,'.','');
		
		$data['previous_balance'] = $supplier_balance;
		
	}	
	
	echo json_encode ($data);
exit(); }


// Order Challan 
if(!empty($_POST['order_challan'])){
	
	// supplier load
	$supplier_load="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"supplier_id\" name=\"supplier_id\">";

	$qry_supplier = $conn->prepare("SELECT A.* FROM `supplier_setup` A JOIN `supplier_challan` B ON (A.`id` = B.`supplier_id`) WHERE B.`challan_no` = '".$_POST['order_challan']."' ORDER BY A.`name` ASC");
	$qry_supplier->execute();
	$fetch_supplier_list = $qry_supplier->fetchAll(PDO::FETCH_ASSOC);
	foreach($fetch_supplier_list AS $result_supplier){  
		$supplier_load.="<option value=\"$result_supplier[id]\"> $result_supplier[name] - $result_supplier[mobile_no]</option>";
	}	
	$supplier_load.="</select>";
	
	// transport load
	$transport_load="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"transport_id\" name=\"transport_id\">";

		$qry_transport = $conn->prepare("SELECT A.* FROM `transport_setup` A JOIN `supplier_challan` B ON (A.`id` = B.`transport_id`) WHERE B.`challan_no` = '".$_POST['order_challan']."' ORDER BY A.`company_name` ASC");
		$qry_transport->execute();
		$fetch_transport_list = $qry_transport->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_transport_list AS $result_transport){  
			$transport_load.="<option value=\"$result_transport[id]\"> $result_transport[company_name] - $result_transport[mobile_no]</option>";
		} 	
		
	$transport_load.="</select>";
	
	
	// product load
	$product_load="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"product_id\" name=\"product_id\">";

		$qry_product = $conn->prepare("SELECT A.* FROM `product_setup` A JOIN `supplier_challan` B ON (A.`id` = B.`product_id`) WHERE B.`challan_no` = '".$_POST['order_challan']."' ORDER BY A.`product_name` ASC");
		$qry_product->execute();
		$fetch_product_list = $qry_product->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_product_list AS $result_product){  
			$product_load.="<option value=\"$result_product[id]\"> $result_product[product_name] </option>";
		} 	
		
	$product_load.="</select>";
	
	// previous qty / weight
	$qry = $conn->prepare("SELECT sum(A.`bag`) AS `order_qty`, sum(A.`weight`) AS `order_weight`, AVG(A.`price`) AS `challan_rate`, B.`receive_qty`, B.`receive_weight`, C.`cs_qty`, C.`cs_weight`,  round((A.weight / A.bag)) AS per_bag_weight 
	
	FROM `supplier_challan` A 
	
	LEFT JOIN (SELECT `order_challan`, sum(`quantity`) AS `receive_qty`, sum(`weight`) AS `receive_weight` FROM `transport_challan` WHERE `order_challan` = '".$_POST['order_challan']."' GROUP BY `order_challan`) B ON (A.`challan_no` = B.`order_challan`) 
	
	LEFT JOIN (SELECT `acc_name`, sum(`qty`) AS `cs_qty`, sum(`weight`) AS `cs_weight` FROM `k_s_payment` WHERE `acc_name` = '".$_POST['order_challan']."' GROUP BY `acc_name`) C ON (A.`challan_no` = C.`acc_name`) 
	
	WHERE A.`challan_no` = '".$_POST['order_challan']."' GROUP BY A.`challan_no` ");
	$qry->execute();	
	$fetch_pv = $qry->fetch(PDO::FETCH_ASSOC);

	$previous_quantity = number_format($fetch_pv['order_qty'] - ($fetch_pv['receive_qty'] + $fetch_pv['cs_qty']),2,'.','');
	$previous_weight = number_format($fetch_pv['order_weight'] - ($fetch_pv['receive_weight'] + $fetch_pv['cs_weight']),2,'.','');
	$per_bag_weight = $fetch_pv['per_bag_weight'];
	
	// load own truck no
	$qry_tn = $conn->prepare("SELECT `transport_id` FROM `supplier_challan` WHERE `challan_no` = '".$_POST['order_challan']."' ");
	$qry_tn->execute();
	$fetch_t_id = $qry_tn->fetch(PDO::FETCH_ASSOC);
	
	// transport
	if($fetch_t_id['transport_id']=='15'){
		
		$own_truck_no="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"truck_no\" name=\"truck_no\">";
		$own_truck_no.="<option value=\"\"> - সিলেক্ট ট্রাক নং -</option>";
		
		$qry_tl = $conn->prepare("SELECT * FROM `truck_list` ORDER BY `name` ASC");
		$qry_tl->execute();
		$fetch_t_list = $qry_tl->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_t_list AS $result_tl){
		$own_truck_no.="<option value=\"$result_tl[name]\"> $result_tl[name] </option>";	
		}	
		$own_truck_no.="</select>";
		
	}else{
		
		$own_truck_no="<input type=\"text\" name=\"truck_no\" id=\"truck_no\" value=\"\" class=\"form-control input-sm\">";
	}	
	// end
	
	$data['supplier_load'] = $supplier_load;
	$data['transport_load'] = $transport_load;
	$data['product_load'] = $product_load;
	$data['order_quantity'] = $fetch_pv['order_qty'];
	$data['receive_quantity'] = number_format($fetch_pv['receive_qty'] + $fetch_pv['cs_qty'],2,'.','');
	$data['order_weight'] = number_format($fetch_pv['order_weight'],2,'.','');
	$data['receive_weight'] = number_format($fetch_pv['receive_weight'] + $fetch_pv['cs_weight'],2,'.','');
	$data['previous_quantity'] = $previous_quantity;
	$data['previous_weight'] = $previous_weight;
	$data['challan_rate'] = number_format($fetch_pv['challan_rate'],2,'.','');
	$data['own_truck_no'] = $own_truck_no;
	$data['per_bag_weight'] = $per_bag_weight;
	
	// adjust status
	if($previous_weight==0){
		
		$sql = $conn->prepare("UPDATE `supplier_challan` SET challan_status='done' WHERE challan_no='".$_POST['order_challan']."' ");
		$sql->execute();
	}
	// end
	
	echo json_encode ($data);
	exit(); 
}


## TRUCK LIST
if(!empty($_POST['transport_list_id'])){
	
	if($_POST['transport_list_id']=='68'){
		
		$own_truck_no="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"d_re\" name=\"d_re\">";
		$own_truck_no.="<option value=\"\"> - সিলেক্ট ট্রাক নং -</option>";
		
		$qry_tl = $conn->prepare("SELECT * FROM `truck_list` ORDER BY `name` ASC");
		$qry_tl->execute();
		$fetch_t_list = $qry_tl->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_t_list AS $result_tl){
		$own_truck_no.="<option value=\"$result_tl[name]\"> $result_tl[name] </option>";	
		}	
		$own_truck_no.="</select>";
		
	}else{
		
		$own_truck_no="<textarea  name=\"d_re\" id=\"d_re\" class=\"form-control input-sm\"></textarea>";
	}	
	
	$data['own_truck_no'] = $own_truck_no;
	echo json_encode ($data);
	
exit(); }
## END


## TRUCK LIST
if(!empty($_POST['transport_list_id2'])){
	
	if($_POST['transport_list_id2']=='68'){
		
		$own_truck_no="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"c_re\" name=\"c_re\">";
		$own_truck_no.="<option value=\"\"> - সিলেক্ট ট্রাক নং -</option>";
		
		$qry_tl = $conn->prepare("SELECT * FROM `truck_list` ORDER BY `name` ASC");
		$qry_tl->execute();
		$fetch_t_list = $qry_tl->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_t_list AS $result_tl){
		$own_truck_no.="<option value=\"$result_tl[name]\"> $result_tl[name] </option>";	
		}	
		$own_truck_no.="</select>";
		
	}else{
		
		$own_truck_no="<input type=\"text\" name=\"c_re\" id=\"c_re\" value=\"\" class=\"form-control input-sm\">";
	}	
	
	$data['own_truck_no'] = $own_truck_no;
	echo json_encode ($data);
	
exit(); }
## END


## DELETE SALES CHALLAN CART
if(!empty($_POST['del_order_invoice'])){
	
	$qry = $conn->prepare("DELETE FROM `info_primery_delivery` WHERE `challan_no` = '".$_POST['del_order_invoice']."' ");
	$qry->execute();

	if($qry){
		print 7;
	}else{
		print "Error !! Save Failed";
	}

exit(); }
## END DELETE CART


## GET BUYER LIST
if(!empty($_POST['buyer_type'])){
	
	if($_POST['buyer_type']=='Customer'){
		
		$buyer_list="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"customer_id\" name=\"customer_id\" onchange=\"get_customer_bl()\">";
		
		$buyer_list.="<option value=\"\"> - সিলেক্ট করুন -</option>";
		
		$qry_customer = $conn->prepare("SELECT * FROM `customer_setup` ORDER BY `name` ASC");
		$qry_customer->execute();
		$fach_customer_list = $qry_customer->fetchAll(PDO::FETCH_ASSOC);
		foreach($fach_customer_list AS $result_customer){
			
			$buyer_list.="<option value=\"$result_customer[id]\"> $result_customer[name] - $result_customer[address] </option>";	
		
		}	
		
		$buyer_list.="</select>";
		
	}else{
		
		$buyer_list="<select required class=\"form-control input-sm\" style=\"width:100%\" id=\"customer_id\" name=\"customer_id\" onchange=\"get_customer_bl()\">";
		
		$buyer_list.="<option value=\"\"> - সিলেক্ট করুন -</option>";
		
		$qry_customer = $conn->prepare("SELECT * FROM `supplier_setup` ORDER BY `name` ASC");
		$qry_customer->execute();
		$fach_customer_list = $qry_customer->fetchAll(PDO::FETCH_ASSOC);
		foreach($fach_customer_list AS $result_customer){
			
			$buyer_list.="<option value=\"$result_customer[id]\"> $result_customer[name] - $result_customer[address] </option>";	
		
		}	
		
		$buyer_list.="</select>";
	}	
	
	$data['buyer_list'] = $buyer_list;
	echo json_encode ($data);
	
exit(); }
## END

## DELETE ORDER CHALLAN CART
if(!empty($_POST['del_order_invoice2'])){
	
	$qry = $conn->prepare("DELETE FROM `info_customer_order` WHERE `challan_no` = '".$_POST['del_order_invoice2']."' ");
	$qry->execute();

	if($qry){
		print 7;
	}else{
		print "Error !! Save Failed";
	}

exit(); 
}
## END DELETE CART

## customer type update
if(!empty($_POST['customer_type']) && !empty($_POST['customer_id'])){
	
	$qry = $conn->prepare("UPDATE `customer_setup` SET area='".$_POST['customer_type']."' WHERE `id` = '".$_POST['customer_id']."' ");
	$qry->execute();

	if($qry){
		print 1;
	}else{
		print "Error !! Save Failed";
	}

exit(); 
}
## END
?>