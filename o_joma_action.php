<?php
require_once('auth.php');
include('db.php');
include("clean.php");

## FC
if(!empty($_POST['p_id']) && !empty($_POST['p_id_name']) && !empty($_POST['joma']) && !empty($_POST['marfot']) && !empty($_POST['c_re'])){

## VARIABLE DEFINE
$p_id = clean($_POST['p_id_name']);

if(!empty($_POST['account_name'])){
	$bank_id = clean($_POST['account_name']);
}else{
	$bank_id = 0;
}

$joma = clean($_POST['joma']);
$marfot = clean($_POST['marfot']);
$bajoma = clean($_POST['bajoma']);
$reason = clean($_POST['c_re']);
$balance = $joma + $bajoma;

$poster = $_SESSION['MDMSHOP_MILLS_MANAGEMENT']; 
$date = date_create("$_POST[mdate]");
$mdate = date_format($date,"Y-m-d");
$mtime = date("h:i:s a");

## PAYMENT GATEWAY
if($_POST['pay_mode']=='By Bank'){

	$qry_bank = $conn->exec("INSERT INTO `bank_joma` 
	(
		`bank_id`,
		`s_b_id`,
		`byer`,
		`total_taka`,
		`prodan`,
		`joma_date`,
		`joma_time`,
		`poster`,
		`bank_status`,
		`on_way`,
		`which_form`,
		`godown`
	) 
	VALUES
	(
		'0',
		'$bank_id',
		'Other Debit',
		'$joma',
		'$p_id',
		'$mdate',
		'$mtime',
		'$poster',
		'joma',
		'active',
		'outer',
		'".$fetch_operator['branch']."'
	)");

	$ins_id = $conn->lastInsertId();

## QUERY SUCCESS
if($qry_bank){

	$query = $conn->exec("INSERT INTO `o_joma` 
	(
		`id`,
		`sub_id`,
		`ot_joma`,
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
		'$joma',
		'$bajoma',
		'$balance',
		'$marfot',
		'$reason',
		'$poster',
		'joma',
		'$mdate',
		'$mtime',
		'active',
		'$ins_id',
		'".$fetch_operator['branch']."'
	)");

	$id = $conn->lastInsertId();
	
	## SMS GATEWAY
	## END SMS
	
	echo "$id";
}else{
	echo "save_failed";		
}
	
	
}else if($_POST['pay_mode']=='By Cash'){
	
	$query = $conn->exec("INSERT INTO `o_joma` 
	(
		`id`,
		`sub_id`,
		`ot_joma`,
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
		'$joma',
		'$bajoma',
		'$balance',
		'$marfot',
		'$reason',
		'$poster',
		'joma',
		'$mdate',
		'$mtime',
		'active',
		'".$fetch_operator['branch']."'
	)");

	$id = $conn->lastInsertId();

## QUERY :: SUCCESS
if($query){
	
	## SMS GATEWAY
	## END SMS
	
	echo "$id";
}else{
	echo "save_failed";
}//close if brace
	
	} // CASH
	
## END	

}else{
	echo "save_failed";
}
?>