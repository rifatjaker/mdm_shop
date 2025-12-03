<?php
include("auth.php");
include("db.php");
header('Content-Type: application/json');

if(!empty($_GET['kpaiker_area']) and $_GET['kpaiker_area']=='cash'){
	include('cash_paiker_form.php');
}

if(!empty($_GET['kpaiker_area']) and ($_GET['kpaiker_area']=='Wholesaler' || $_GET['kpaiker_area']=='Retailer')){
	include('kpaiker_area_load.php');
}

if(!empty($_GET['kpaiker_address'])){
	include('kpaiker_address_load.php');
}

if(!empty($_GET['kpaiker_name_mobile'])){
	include('kpaiker_name_mobile_load.php');
}

if(!empty($_GET['ksabek_paiker_id'])){
	include('kpaiker_sabek_load.php');
}

## PORT CUSTOMER JOMA
if(!empty($_GET['kpaiker_joma_area_name'])){
	include('kpaiker_joma_address.php');
}

if(!empty($_GET['kp_joma_address_name'])){
	include('kpaiker_joma_name.php');
}

## KHORID CUSTOMER LEDGER
if(!empty($_GET['kp_l_area_name'])){
	include('kpaiker_ledger_address.php');
}

if(!empty($_GET['kp_l_name_date'])){
	include("kp_l_name_mobile_date.php");
}

## KHORID CUSTOMER DUE
if(!empty($_GET['ksabek_paiker_address'])){
	include('ksabek_paiker_address.php');
}

if(!empty($_GET['ksabek_paiker_name_mobile_id'])){
	include('ksabek_paiker_name_mobile.php');
}

## BANK DEBIT AND CREDIT
if(!empty($_GET['bank_name_id'])){
	include("bank_info.php");
}

if(!empty($_GET['branch_id'])){
include("bank_info.php");
	}

if(!empty($_GET['account_name_id'])){
include("bank_info.php");
	}

## BANK UTTOLON
if(!empty($_GET['uttolon_bank_name_id'])){
include("uttolon_bank_info.php");
	}

if(!empty($_GET['uttolon_branch_id'])){
include("uttolon_bank_info.php");
	}

if(!empty($_GET['uttolon_account_name_id'])){
include("uttolon_bank_info.php");
	}

## AMANOT
if(!empty($_GET['amanot_joma_id'])){
include("amanot_joma_info.php");
	}

if(!empty($_GET['amanot_cost_id'])){
include("amanot_khoroj_info.php");
	}

## LOAN
if(!empty($_GET['loan_joma_id'])){
include("loan_joma_info.php");
	}

if(!empty($_GET['loan_cost_id'])){
include("loan_khoroj_info.php");
	}


## OTHER INCOME - COST
if(!empty($_GET['o_joma_id'])){
include("other_joma_c_name.php");
	}

if(!empty($_GET['o_joma_name_id'])){
include("other_joma_info.php");
	}

if(!empty($_GET['o_cost_id'])){
include("other_cost_c_name.php");
	}

if(!empty($_GET['o_khoroj_name_id'])){
include("other_khoroj_info.php");
	}

## ODC LEDGER
if(!empty($_GET['o_cost_ledger_id'])){
include("other_c_i_ledger_name.php");
	}


## PREVIOUS CASH
if(!empty($_GET['shabek_cash_amount'])){
	include("shabek_cash_action.php");
}


## PAY MODE		
if(!empty($_GET['pay_mode_q'])){ 

	$exp = explode("@",$_GET['pay_mode_q']);
	if($exp[0]=='By Bank'){
		include("load/pay_by_bank.php");
	}else if($exp[0]=='By Cash'){
		echo "<center><font color=red> Now It Is Cash Transaction </font></center>";
	}	
	
} // close if


# LOAD AUTO INV 
if(!empty($_POST['inv_for'])){

if($_POST['inv_for']=='po_form'){
	
	$sql = $conn->prepare("SELECT `or_number` FROM `po_invoice` ORDER BY `or_number` DESC ");
	$sql->execute();
	$fetch = $sql->fetch(PDO::FETCH_ASSOC);
	$count = $fetch['or_number']++;
	
}
	$data['inv'] = $fetch['or_number'];
	echo json_encode ($data);
	
exit();
}


## crashing in - stock load
if(!empty($_POST['getting_stock']) && !empty($_POST['godown']) && !empty($_POST['product_id'])){

	if($_POST['getting_stock'] == 'raw_stock'){
		
		$sql = $conn->prepare("SELECT 
		
		((IFNULL(sum(D.import_qty),0) + IFNULL(E.opening_kgs,0)) - (IFNULL(C.crashing_qty,0) + IFNULL(B.sale_qty,0))) AS `balance`, F.`price_ratio`, 
		A.`per_bag` 
		
		FROM `product_setup` A 
		
		LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `sale_qty` FROM `info_primery_delivery` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) B ON (A.`id` = B.`product_id`) 
		
		LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `crashing_qty` FROM `crashing_in` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) C ON (A.`id` = C.`product_id`) 
		
		LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `import_qty` FROM `transport_challan` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) D ON (A.`id` = D.`product_id`) 
		
		LEFT JOIN (SELECT `product_id`, sum(`opening_kgs`) AS `opening_kgs` FROM `stock_opening` WHERE `godown` = '".$_POST['godown']."'  GROUP BY `product_id`) E ON (A.`id` = E.`product_id`) 
		
		/* last six month price ratio */
		LEFT JOIN (SELECT `product_id`, ((sum(`total_rate`) + sum(`rent`) + sum(`delivery`) + sum(`scale`)) / sum(`weight`)) AS `price_ratio` FROM `transport_challan` WHERE `godown` = '".$_POST['godown']."' AND `date` BETWEEN CURDATE() - INTERVAL 6 MONTH AND CURDATE() GROUP BY `product_id`) F ON (A.`id` = F.`product_id`) 
		
		WHERE A.`id` = '".$_POST['product_id']."' GROUP BY A.`id` ");
		$sql->execute();
		$fetch = $sql->fetch(PDO::FETCH_ASSOC);
		
	}
	
	$data['balance'] = number_format($fetch['balance'],2,'.','');
	$data['price_ratio'] = number_format($fetch['price_ratio'],2,'.','');
	$data['per_bag'] = $fetch['per_bag'];

	echo json_encode ($data);
	exit();
}


## crashing in - stock load
if(!empty($_POST['per_bag_p_id'])){

	$sql = $conn->prepare("SELECT `per_bag` FROM `product_setup` WHERE `id` = '".$_POST['per_bag_p_id']."' ");
	$sql->execute();
	$fetch = $sql->fetch(PDO::FETCH_ASSOC);
		
	$data['per_bag'] = $fetch['per_bag'];
	echo json_encode ($data);
	
exit();
}


## Crashing in -  product load 	
if(!empty($_POST['getting_cinp'])){ 

	$pn_list = "<select required class=\"form-control input-sm select2\" name=\"product_id\" id=\"product_id\" onChange=\"fn_stock_load();\" style=\"width:100%\">

		<option value=\"\">--- Select One ---</option>";
  
		$sql = $conn->prepare("SELECT 

		B.`id`, 
		B.`product_name`, 
		((IFNULL(sum(A.`weight`),0) + IFNULL(E.opening_kgs,0)) - (IFNULL(C.`crashing_qty`,0) + IFNULL(D.`challan_qty`,0))) AS `balance`
		
		FROM `transport_challan` A 
		JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
		
		LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `crashing_qty` FROM `crashing_in` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) C ON (A.`product_id` = C.`product_id`) 
		
		LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `challan_qty` FROM `info_primery_delivery` WHERE `godown` = '".$_POST['godown']."' GROUP BY `product_id`) D ON (A.`product_id` = D.`product_id`) 
		
		LEFT JOIN (SELECT `product_id`, sum(`opening_kgs`) AS `opening_kgs` FROM `stock_opening` WHERE `godown` = '".$_POST['godown']."'  GROUP BY `product_id`) E ON (A.`product_id` = E.`product_id`) 
		
		WHERE A.godown='".$_POST['godown']."' GROUP BY B.`id` HAVING(balance > 0) ORDER BY B.`product_name` ASC");
		$sql->execute();
		$fetch = $sql->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch as $fetch_data){
			$pn_list.= "<option value=\"$fetch_data[id]\"> $fetch_data[product_name]</option>"; 
		}
		
	$pn_list.= "</select>";
	
	$data['pn_list'] = $pn_list;
	echo json_encode ($data);

exit();
}

## scale weight
if(!empty($_POST['scale_weight_challan_no']) && !empty($_POST['scale_weight'])){

	$sql = $conn->prepare("UPDATE info_primery_delivery SET scale_weight = '".trim($_POST['scale_weight'])."' WHERE `challan_no` = '".$_POST['scale_weight_challan_no']."' ");
	$sql->execute();
	
	$data['msg'] = '1';
	echo json_encode ($data);
	
exit();
}
// end
?>