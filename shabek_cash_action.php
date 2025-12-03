<?php
include("auth.php");
include("db.php");

## INSERT
$total_cash = $_GET['shabek_cash_amount'];
$ex = explode(',',$total_cash); // Total Cash, previous cash, date, branch
if(!empty($ex[1])){ $shabek = $ex[1]; }else{ $shabek = '0.00'; }
$mdate = date('Y-m-d', strtotime('+1 day', strtotime($ex[2])));

if($total_cash <> '0'){

$result_qry = $conn->prepare("SELECT `cash_id` FROM `shabek_cash` WHERE `cash_date` = '$mdate' AND `godown` = '0' ");
$result_qry->execute();
if($result_qry->rowCount()==0){

	$ins_query = $conn->exec("INSERT INTO `shabek_cash` (`cash_id`, `cash`, `shabek`, `cash_date`, `back_date`, `godown`) VALUES('0', '$ex[0]', '$ex[1]', '$mdate', '$ex[2]', '0') ");

	if($ins_query){
		echo "<font color=green> Cash transfer is success !! </font>";	
	}else{
		echo "<font color=red> Some error in insert syntax . Please contact us </font>";
	}	
	
}else{
	
	$qry = $conn->prepare("UPDATE `shabek_cash` SET `cash` = '$ex[0]', `shabek` = '$ex[1]' WHERE `cash_date` = '$mdate' AND `godown` = '0' ");
	$qry->execute();

	if($qry){	
		echo "<font color=blue> Cash transfer Update is success !! </font>";	
	}else{
		echo "<font color=red> Some error in update syntax . Please contact us </font>";
	}	
	
} //close num else brace

## END		

	}//close if brace	
else{
	echo "Not a value";
}
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
</html>