<?php
require_once('auth.php');
include("db.php");
?>

<html>
<head>

<style type="text/css">
a{
text-decoration:none;
}
#cart_data tr td { border:1px solid #CCCCCC; !important; }
#cart_data tr th { border:1px solid #CCCCCC; !important; }
</style>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<title></title>
</head>

<body>

<table id="cart_data" class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<td colspan="9" style="font-size:14px; text-align:center; color:red;"> Today's Supplier Payment </td>
</tr>	

<tr>
	<th> Inv </th>
	<th> Date </th>
	<th> User </th>
	<th> Pay Mode </th>
    <th> Cheque No </th>
	<th> Sup.Name</th>
	<th> Via </th>
	<th> Amount </th>
	<th> Action </th>
</tr>

<?php 
$sql = $conn->prepare("SELECT 

	A.*, 
	date_format(A.pay_date,'%d-%m-%Y') AS `date`,
	B.`username` AS `operator`,
	C.`name`,
	D.`s_b_id`,
	D.`withdraw_check`,
	RIGHT(E.`account_no`,4) AS `account_no`,
	E.`accounter_name`
	
FROM `k_s_payment` A 
LEFT JOIN `admins` B ON (A.`mem` = B.`id`) 
LEFT JOIN `supplier_setup` C ON (A.`k_s_id` = C.`id`) 
LEFT JOIN `bank_joma` D ON (A.`bank_pk_id` = D.`bank_id`) 
LEFT JOIN `bank_setup` E ON (D.`s_b_id` = E.`bank_id`) 
 
WHERE A.`pay_date` = '".date("Y-m-d")."' AND A.`on_way` = 'active' AND A.`mem` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' ORDER BY `id` ASC "); 
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);
	
if($sql->rowCount()==0){
	echo "<td colspan=\"9\" style=\"border-bottom:1px solid #cccccc;\"> Sorry ! Data Not Available About This Query. </td>";
}else{	

foreach($select_item AS $fetch){

echo "<tr>
		<td> $fetch[id] </td>

		<td title=\"Time: $fetch[pay_time]\"> $fetch[date] </td>

		<td> $fetch[operator] </td>";

		if($fetch['bank_pk_id']=='0' && $fetch['acc_name']==''){
			
			echo "<td> Cash </td>";
			echo "<td>00</td>";
			
		}else if($fetch['bank_pk_id']=='0' && $fetch['acc_name'] <> ''){
			
			echo "<td> Challan Sales </td>";
			echo "<td>00</td>";
			
		}else{
			
			echo "<td> $fetch[accounter_name] - $fetch[account_no] </td>";	
			echo "<td> $fetch[withdraw_check] </td>";
		}
			

		echo "<td> $fetch[name] </td>";
		
		if(!empty($fetch['acc_name'])){
			print "<td><a target=\"blink\" href=\"challan_sales.php?inv=$fetch[acc_name]\"> $fetch[marfot] - $fetch[acc_name] </a></td>";
		}else{
			print "<td><a target=\"blink\" href=\"challan_summary.php?challan_no=$fetch[marfot]\"> $fetch[marfot]</td>";
		}	

		print "<td style=\"text-align:right;\">"; print number_format($fetch['total_pay'],2,'.',''); print "</td>

		<td style=\"text-align:center;\"><a class=\"btn btn-danger btn-xs\" href=\"javascript:confirm_remove('$fetch[id]&cat=psp&bank_id=$fetch[bank_pk_id]&order_challan=$fetch[acc_name]');\" title=\"Invoice : $fetch[id]\"> <i class=\"fa fa-trash-o\"></i> </a></td>
</tr>";

	}//close while brace

	} //close else brace
?>

</table>

</body>
</html>