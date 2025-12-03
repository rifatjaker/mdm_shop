<?php
require_once('auth.php');
include("db.php");
?>

<style>
#cart_table tr td { border:1px solid #CCCCCC; !important; }
#cart_table tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<td colspan="10" style="font-size:16px; text-align:center; color:red;"> Today's Customer Receive </td>
</tr>	

<tr>
	<th style="text-align:center;"> Inv </th>
	<th style="text-align:center;"> Date </th>
	<th style="text-align:center;"> Time </th>
	<th style="text-align:center;"> User </th>
	<th style="text-align:center;"> Rec. Mode </th>
	<th style="text-align:center;"> Customer</th>
	<th style="text-align:center;"> Via </th>
	<th style="text-align:center;"> Amount </th>
	<th style="text-align:center;"> Action </th>
</tr>

<?php 
$sql = $conn->prepare("SELECT 

	A.*, 
	date_format(A.`date`,'%d-%m-%Y') AS `date`,
	B.`operator`,
	C.`customer`,
	D.`withdraw_check`,
	E.`bank_name`, 
	RIGHT(E.`account_no`,4) AS `account_no`
	
FROM `info_primery_delivery` A 
LEFT JOIN (SELECT `username` AS `operator`, `id` FROM `admins`) B ON (A.`operator` = B.`id`) 
LEFT JOIN (SELECT CONCAT(`name`,'-',`address`) AS `customer`, `id` FROM `customer_setup`) C ON (A.`customer_id` = C.`id`) 
LEFT JOIN `bank_joma` D ON (A.`bank_pk_id` = D.`bank_id`) 
LEFT JOIN `bank_setup` E ON (D.`s_b_id` = E.`bank_id`) 

WHERE A.`date` = '".date("Y-m-d")."' AND A.`quantity` = '0' AND A.`receive` > 0 AND A.`operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND A.`buyer_type` = 'Customer' ORDER BY A.`challan_no` ASC "); 
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);
	
if($sql->rowCount()==0){
	echo "<td colspan=\"12\" style=\"border-bottom:1px solid #cccccc;\"> Sorry ! Data Not Available About This Query. </td>";
}else{	

foreach($select_item AS $fetch){

echo "<tr>
		<td> $fetch[challan_no] </td>
		<td> $fetch[date] </td>
		<td> $fetch[time] </td>
		<td> $fetch[operator]</td>";

	if($fetch['bank_pk_id']=='0'){
		echo "<td> Cash </td>";
	}else{
		echo "<td> $fetch[bank_name],$fetch[account_no] </td>";		
	}
		
	echo "<td> $fetch[customer] </td>
	
		<td> $fetch[particular] </td>

		<td style=\"text-align:right;\">"; print number_format($fetch['receive'],2,'.',''); print "</td>

		<td style=\"text-align:center;\"><a class=\"btn btn-danger btn-xs\" href=\"javascript:confirm_remove('$fetch[id]&bank_id=$fetch[bank_pk_id]&customer_id=$fetch[customer_id]&receive_tk=$fetch[receive]');\" title=\"Invoice: $fetch[challan_no]\"> <i class=\"fa fa-trash-o\"></i> </a></td>
</tr>";

}//close while brace

} //close else brace
?>

</table>	