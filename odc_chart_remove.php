<?php
require_once('auth.php');
include("db.php");

## FORM CHECKER
if(!empty($_GET['chart_id']) && !empty($_GET['cat'])){



## JOMA

if($_GET['cat']=='joma'){
	
$delete = $conn->prepare("DELETE FROM `o_joma` WHERE `id`='$_GET[chart_id]' ");
$delete->execute();

if($delete){
	
$delete_bank = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id`='$_GET[bank_id]' ");
$delete_bank->execute();
?>
<script>
	alert("Receive voucher data delete is success"); window.location = "other_income_cost.php?menu=7";
</script>

<?php 
}else{
	echo "Query Failed"; 
}//close else brace

}
	
## END




## COST

if($_GET['cat']=='prodan'){
	
$delete = $conn->prepare("DELETE FROM `o_joma` WHERE `id`='$_GET[chart_id]' ");
$delete->execute();

if($delete){
	
$delete_bank = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id`='$_GET[bank_id]' ");
$delete_bank->execute();
?>

<script>
	alert("Payment voucher data delete is success"); window.location = "other_cost_form.php?menu=7";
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