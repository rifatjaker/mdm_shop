<?php
require_once('auth.php');
include("db.php");

## FORM CHECKER
if(!empty($_GET['chart_id']) && !empty($_GET['cat'])){

## JOMA
if($_GET['cat']=='joma'){
	
$delete = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id` = '$_GET[chart_id]' ");
$delete->execute();

if($delete){ 

## delete from by bank
$delete2 = $conn->prepare("DELETE FROM `bank_joma` WHERE `lc_id` = '$_GET[chart_id]' ");
$delete2->execute();
?>
<script>
	alert("Bank deposit data delete is success"); 
	window.location = "bank_debit_credit.php?menu=5";
</script>

<?php 
}else{
	echo "Query Failed"; 
}//close else brace

}
## END


## COST
if($_GET['cat']=='uttolon'){
	
$delete = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id` = '$_GET[chart_id]' ");
$delete->execute();

if($delete){ 

## delete from by bank
$delete2 = $conn->prepare("DELETE FROM `bank_joma` WHERE `lc_id` = '$_GET[chart_id]' ");
$delete2->execute();
?>

<script>
	alert("Bank withdraw data delete is success"); window.location = "bank_debit_credit2.php?menu=5";
</script>

<?php
}else{
	echo "Query Failed"; 
}//close else brace

}

# END

	} //close if brace
else{		
echo "Query Failed"; 		
	}//close else brace
?>		