<?php
require_once('auth.php');
include("db.php");
?>

<html>
<head>
<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<td colspan="10" style="color:#FF0000; text-align:center; font-size:14px;"> আজকের ব্যাংক উত্তোলন </td>
</tr>	

<tr>
	<th style="text-align:center;"> INV </th>

	<th style="text-align:center;"> Date </th>

	<th style="text-align:center;"> Time </th>

	<th style="text-align:center;"> Operator </th>

	<th style="text-align:center;"> Bank </th>
    
    <th style="text-align:center;"> Cheque No </th>
	
	<th style="text-align:center;"> Particular </th>
	
	<th style="text-align:center;"> Via </th>

	<th style="text-align:center;"> Withdraw TK </th>

	<th style="text-align:center;"> Delete </th>
</tr>

<?php 
$qry = $conn->prepare("SELECT A.*, date_format(A.`joma_date`,'%d-%m-%Y') AS `date`, B.`username` AS `user`, C.`bank_name`, RIGHT(C.`account_no`,4) AS `account_no`, D.`withdraw_check` 

FROM `bank_joma` A 
LEFT JOIN `admins` B ON (A.`poster` = B.`id`) 
LEFT JOIN `bank_setup` C ON (A.`s_b_id` = C.`bank_id`) 
LEFT JOIN `bank_joma` D ON (A.`bank_id` = D.`lc_id`)

WHERE A.`joma_date` = '".date("Y-m-d")."' AND A.`bank_status` = 'uttolon' AND A.`on_way` = 'active' AND A.`poster` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' ORDER BY A.`bank_id` ASC ");
$qry->execute();

if($qry->rowCount() == '0' ){
	echo "<td colspan=\"10\"> Sorry ! Data Not Available About This Query </td>";
}else{	

$qry2 = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($qry2 AS $fetch){
	
echo "<tr>

		<td> $fetch[bank_id]</td>

		<td> $fetch[date]</td>

		<td> $fetch[joma_time]</td>

		<td> $fetch[user] </td>

		<td> $fetch[bank_name], $fetch[account_no] </td>
		
		<td> $fetch[withdraw_check] </td>
		
		<td> $fetch[which_form] </td>
		
		<td> $fetch[byer] </td>

		<td align=\"right\"> $fetch[u_total_taka] </td>

		<td align=\"center\"><a class=\"btn btn-danger btn-xs\" href=\"javascript:confirm_remove('$fetch[bank_id]&cat=uttolon');\" title=\"Invoice: $fetch[bank_id]\"> <i class=\"fa fa-trash-o\"></i></a></td>

</tr>";

	}//close while brace

//............................................	

	} //close else brace

?>
		
</table>	