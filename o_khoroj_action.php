<?php
require_once('auth.php');
include('db.php');
include("clean.php");

## FC
if(!empty($_POST['p_id_cost']) && !empty($_POST['ocp_id_name']) && !empty($_POST['prodan']) && !empty($_POST['d_re'])){

## VD
$p_id = clean($_POST['ocp_id_name']);

if(!empty($_POST['account_name'])){ 
	$bank_id = trim($_POST['account_name']); 
}else{
	$bank_id = 0;
}

if(!empty($_POST['cheque_no'])){ 
	$cheque_no = trim($_POST['cheque_no']); 
}else{ 
	$cheque_no = 0; 
}

$purber_joma = clean($_POST['credit']);
$prodan = clean($_POST['prodan']);
$present_joma = clean($_POST['bortoman_joma']);
$marfot = clean($_POST['cost_marfot']);
$reason = clean($_POST['d_re']);

$poster = $_SESSION['MDMSHOP_MILLS_MANAGEMENT']; 
$date = date_create("$_POST[mdate]");
$mdate = date_format($date,"Y-m-d");
$mtime = date("h:i:s a");

## CREDIT
$qry = $conn->prepare("SELECT `credit` FROM `other_co_in_setup` WHERE `id` = '$p_id' ");
$qry->execute();
$fetch_climit = $qry->fetch(PDO::FETCH_ASSOC);

if($fetch_climit['credit'] <> '0'){

if(clean($_POST['receive']) < clean($_POST['prodan'])){
	echo "credit_over";
	exit(); }
}

## BY BANK
if($_POST['pay_mode']=='By Bank'){

if($prodan > $_POST['bjoma2']){
	echo "amount_cross";
	exit();	
}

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
	'Other Credit',
	'$prodan',
	'$p_id',
	'$mdate',
	'$mtime',
	'$poster',
	'uttolon',
	'active',
	'outer',
	'$cheque_no',
	'".$fetch_operator['panel']."'
)");

$ins_id = $conn->lastInsertId();

## QUERY SUCCESS
if($qry_bank){

$query = $conn->exec("INSERT INTO `o_joma` 
(
	`id`,
	`sub_id`,
	`ot_khoroj`,
	`bojoma`,
	`balance`,
	`marfot`,
	`reason`,
	`poster`,
	`o_status`,
	`eng_date`,
	`o_time`,
	`on_way`,
	`bank_pk_id`,
	`godown`
) 
VALUES
(
	'0',
	'$p_id',
	'$prodan',
	'$purber_joma',
	'$present_joma',
	'$marfot',
	'$reason',
	'$poster',
	'prodan',
	'$mdate',
	'$mtime',
	'active',
	'$ins_id',
	'".$fetch_operator['panel']."'
)");

$id = $conn->lastInsertId();
	
	## SMS GATEWAY
	## END SMS GATEWAY
	
	echo "$id";
}else{
	echo "save_failed";		
}
	
	
	}else if($_POST['pay_mode']=='By Cash'){
	
$query = $conn->exec("INSERT INTO `o_joma` 
(
	`id`,
	`sub_id`,
	`ot_khoroj`,
	`bojoma`,
	`balance`,
	`marfot`,
	`reason`,
	`poster`,
	`o_status`,
	`eng_date`,
	`o_time`,
	`on_way`,
	`godown`
) 
VALUES
(
	'0',
	'$p_id',
	'$prodan',
	'$purber_joma',
	'$present_joma',
	'$marfot',
	'$reason',
	'$poster',
	'prodan',
	'$mdate',
	'$mtime',
	'active',
	'".$fetch_operator['panel']."'
)");

$id = $conn->lastInsertId();

## QUERY :: SUCCESS
if($query){
	
	## SMS GATEWAY
	## END SMS GATEWAY
	
	echo "$id";
}else{
	echo "save_failed";
}//close if brace
	
} // CASH

## END	

	}//clsoe 1st if brace
else{
echo "save_failed";
	}
?>