<?php
require_once('auth.php');
include("db.php");

## FC
if(!empty($_GET['chart_id'])){

	$delete = $conn->prepare("DELETE FROM `k_s_payment` WHERE `id` = '".$_GET['chart_id']."' ");
	$delete->execute();

if($delete){
	
	## bank delete
	$delete_bank = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id` = '".$_GET['bank_id']."' ");
	$delete->execute();
	## end
	
	## Challan done
	$update = $conn->prepare("UPDATE `supplier_challan` SET `challan_status` = 'active' WHERE `challan_no` = '".$_GET['order_challan']."' ");
	$update->execute();
	## end
	
if(!empty($_GET['redirect']) && $_GET['redirect']=='ledger'){
?>

<script> 
	alert("Supplier Payment Cart Data Delete is Success !!"); 
	location.replace('k_suplier_ledger_info1.php?id=<?php print $_GET['id']; ?>&startd=<?php print $_GET['startd']; ?>&endd=<?php print $_GET['endd']; ?>');
</script>

<?php }else{ ?>

<script> 
	alert("Supplier Payment Cart Data Delete is Success !!"); 
	location.replace('supplier_payment.php?menu=3');
</script>

<?php }
	
## END	
	
}else{
	echo "Query Failed"; 
} //close else brace

## END

}else{	
	echo "Query Failed"; 		
} //close else brace
	
	?>