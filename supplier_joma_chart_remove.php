<?php
require_once('auth.php');
include("db.php");

## FC
if(!empty($_GET['chart_id'])){

$delete = $conn->prepare("DELETE FROM `info_primery_delivery` WHERE `id` = '".$_GET['chart_id']."' ");
$delete->execute();

if($delete){
$sql = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id` = '$_GET[bank_id]' ");
$sql->execute();
?>

<script> 
	alert("Supplier Receive Data Delete is Success !!"); 
	location.replace('supplier_receive.php?menu=3');
</script>

<?php
}else{
	echo "Query Failed"; 
}//close else brace
	
## END			
		
}else{		
	echo "Query Failed"; 		
}//close else brace
?>			