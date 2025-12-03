<?php
require_once("auth.php");
include("db.php");
include("clean.php");

## FORM CHECKER
if(!empty($_POST['kb_p_id']) && !empty($_POST['pay_mode']) && !empty($_POST['marfot']) && !empty($_POST['total_pay'])){	

## VD
$sup_name = clean($_POST['kb_p_id']);

if(!empty($_POST['account_name'])){ 
	$bank_id = clean($_POST['account_name']); 
}else{ 
	$bank_id = 0; 
}

if(!empty($_POST['cheque_no'])){ 
	$cheque_no = clean($_POST['cheque_no']); 
}else{ 
	$cheque_no = 0; 
}

$marfot = clean($_POST['marfot']);
$total_pay = clean($_POST['total_pay']);
$balance = clean($_POST['balance'] - $total_pay);
$mem = $_SESSION['MDMSHOP_MILLS_MANAGEMENT']; 
$date = date_create("$_POST[mdate]");
$mdate = date_format($date,"Y-m-d");
$mtime = date("h:i:s a");

## CREDIT LIMIT CHECK
/* 
$sql = $conn->prepare("SELECT `credit_limit` FROM `suppliers` WHERE `id` = '".clean($sup_name)."' ");
$sql->execute();
$fecth_scl = $sql->fetch(PDO::FETCH_ASSOC);

$sql = $conn->prepare("SELECT sum(`total_pay`) AS `payment` FROM `k_s_payment` WHERE `k_s_id` = '".clean($sup_name)."' 
AND month(`pay_date`) = '".date("m")."' AND year(`pay_date`) = '".date("Y")."' ");
$sql->execute();
$fecth_payment = $sql->fetch(PDO::FETCH_ASSOC);

if($fecth_scl['credit_limit'] <> '0.00' && $fecth_scl['credit_limit'] < ($fecth_payment['payment'] + $total_pay)){
	print "scl_over";
exit(); }

*/
## END

################
## BY BANK
################

if($_POST['pay_mode']=='By Bank'){

## LIMIT CHECK
if($total_pay > $_POST['bjoma2']){
	echo "amount_cross";
exit();	
}

## INSERT DATA
$qry_bank = $conn->exec("INSERT INTO `bank_joma` 
(
	`bank_id`,
	`s_b_id`,
	`byer`,
	`u_total_taka`,
	`prodan`,
	`joma_date`,
	`joma_time`,
	`poster`,
	`bank_status`,
	`on_way`,
	`which_form`,
	`withdraw_check`,
	`godown`
) 
VALUES
(
	'0',
	'$bank_id',
	'Supplier Payment',
	'$total_pay',
	'$sup_name',
	'$mdate',
	'$mtime',
	'$mem',
	'uttolon',
	'active',
	'outer',
	'$cheque_no',
	'".$fetch_operator['id']."'
)");

$ins_id = $conn->lastInsertId();

## QUERY SUCCESS
if($qry_bank){

	$query = $conn->exec("INSERT INTO `k_s_payment` 
	(
		`id`,
		`k_s_id`,
		`marfot`,
		`pona`,
		`total_pay`,
		`balance`,
		`mem`,
		`pay_date`,
		`pay_time`,
		`on_way`,
		`bank_pk_id`,
		`godown`
	) 
	VALUES
	(
		'0',
		'$sup_name',
		'$marfot',
		'0.00',
		'$total_pay',
		'$balance',
		'$mem',
		'$mdate',
		'$mtime',
		'active',
		'$ins_id',
		'".$fetch_operator['id']."'
	)");

	$invoice = $conn->lastInsertId();
		
		## SMS GATEWAY
		## END SMS API
		
		echo "$invoice";
	}else{
		echo "save_failed";		
	}
	
## end by bank	
	
#################	
## BY CASH	
#################
	
}else if($_POST['pay_mode']=='By Cash'){
	
$query = $conn->exec("INSERT INTO `k_s_payment` 
(
	`id`,
	`k_s_id`,
	`marfot`,
	`pona`,
	`total_pay`,
	`balance`,
	`mem`,
	`pay_date`,
	`pay_time`,
	`on_way`,
	`godown`
) 
VALUES
(
	'0',
	'$sup_name',
	'$marfot',
	'0.00',
	'$total_pay',
	'$balance',
	'$mem',
	'$mdate',
	'$mtime',
	'active',
	'".$fetch_operator['id']."'
)");

$ins_id = $conn->lastInsertId();

## QUERY :: SUCCESS
if($query){
	
	## SMS GATEWAY
	## END SMS API
	
	echo "$ins_id";
}else{
	echo "save_failed";		
}	

# END BY CASH


#################	
## BY By Challan Sales	
#################


}else if($_POST['pay_mode']=='By Challan Sales'){
	
	$query = $conn->exec("INSERT INTO `k_s_payment` 
	(
		`id`,
		`k_s_id`,
		`marfot`,
		`pona`,
		`total_pay`,
		`balance`,
		`mem`,
		`pay_date`,
		`pay_time`,
		`on_way`,
		`godown`,
		`p_from`,
		`acc_name`,
		`qty`,
		`weight`,
		`challan_rate`,
		`mohajon_id`
	) 
	VALUES
	(
		'0',
		'$sup_name',
		'$marfot',
		'0.00',
		'$total_pay',
		'$balance',
		'$mem',
		'$mdate',
		'$mtime',
		'active',
		'".$fetch_operator['id']."',
		'Challan Sales',
		'".$_POST['order_challan']."',
		'".$_POST['quantity']."',
		'".$_POST['weight']."',
		'".$_POST['challan_rate']."',
		'".$_POST['supplier_id']."'
	)");

$ins_id = $conn->lastInsertId();

## QUERY :: SUCCESS
if($query){
	
	## Challan done
	if($_POST['previous_weight'] == $_POST['weight']){
		$update = $conn->prepare("UPDATE `supplier_challan` SET `challan_status` = 'done' WHERE `challan_no` = '".$_POST['order_challan']."' ");
		$update->execute();
	}	
	## end
	
	## SMS GATEWAY
	## END SMS API
	
	echo "$ins_id";
}else{
	echo "save_failed";		
}	
	
} // By Challan Sales
	
# END BY CHALLAN SALE


}else{
	echo "save_failed";		
} //close else brace
?>