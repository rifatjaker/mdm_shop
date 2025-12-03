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
	<td colspan="10" style="font-size:16px; text-align:center; color:red;"> Today's Cheque Receive List </td>
</tr>	

<tr>
	<th style="text-align:center;">Inv</th>
	<th style="text-align:center;">Issue Date</th>
	<th style="text-align:center;">Cheque Date</th>
	<th style="text-align:center;">Operator</th>
	<th style="text-align:center;">Customer Name</th>
	<th style="text-align:center;">Particular</th>
	<th style="text-align:center;">Cheque No.</th>
	<th style="text-align:center;">Cheque Amount</th>
	<th style="text-align:center;">Action</th>
</tr>

<?php 
$sql = $conn->prepare("SELECT 

	advance_cheque_receive.id,
	date_format(advance_cheque_receive.datetime,'%d-%m-%Y') AS issue_date,
	date_format(advance_cheque_receive.cheque_date,'%d-%m-%Y') AS cheque_date,
	admins.username AS operator,
	CONCAT(customer_setup.name,', ',customer_setup.address) AS customer_info,
	advance_cheque_receive.particular,
	advance_cheque_receive.cheque_number,
	advance_cheque_receive.cheque_amount
	
FROM advance_cheque_receive 
LEFT JOIN admins ON (advance_cheque_receive.user_id = admins.id) 
LEFT JOIN customer_setup ON (advance_cheque_receive.customer_id = customer_setup.id) 

WHERE date_format(advance_cheque_receive.datetime,'%Y-%m-%d') = '".date("Y-m-d")."' AND advance_cheque_receive.user_id='".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND advance_cheque_receive.cheque_status='Pending' ORDER BY advance_cheque_receive.id ASC "); 
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);
	
if($sql->rowCount()==0){
	echo "<td colspan=\"10\" style=\"border-bottom:1px solid #cccccc;\"> Sorry ! Data Not Available About This Query. </td>";
}else{	

foreach($select_item AS $fetch){

echo "<tr>
		<td> $fetch[id] </td>
		<td> $fetch[issue_date] </td>
		<td> $fetch[cheque_date] </td>
		<td> $fetch[operator]</td>
		<td> $fetch[customer_info] </td>		
		<td> $fetch[particular] </td>
		<td> $fetch[cheque_number] </td>
		<td style=\"text-align:right;\">"; print number_format($fetch['cheque_amount'],2,'.',''); print "</td>

		<td style=\"text-align:center;\"><a class=\"btn btn-danger btn-xs\" href=\"javascript:confirm_remove('$fetch[id]&customer_info=$fetch[customer_info]&bank_info=$fetch[particular]&cheque_number=$fetch[cheque_number]&cheque_amount=$fetch[cheque_amount]');\" title=\"Invoice: $fetch[id]\"> <i class=\"fa fa-trash-o\"></i> </a></td>
</tr>";

}//close while brace

} //close else brace
?>
</table>	