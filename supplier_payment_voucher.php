<?php
include("auth.php");
include("db.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title><?php print $company; ?></title>
</head>

<body onLoad="window.print();">
<div style="width:650px; height:auto; position:absolute; border:0px solid;">

<?php

if(!empty($_GET['memo_id'])){

$sql = $conn->prepare("SELECT A.*, B.`name`, B.`address`, B.`mobile_no`, C.`username` AS `user`, CONCAT(A.`marfot`,' / ',IFNULL(A.`p_from`,0),' / Challan: ',IFNULL(A.`acc_name`,0)) AS `details` 
FROM `k_s_payment` A 
LEFT JOIN `supplier_setup` B ON (A.`k_s_id` = B.`id`)
LEFT JOIN `admins` C ON (A.`mem` = C.`id`) 
WHERE A.`id` = '".$_GET['memo_id']."' ");
$sql->execute();
$fetch_sp = $sql->fetch(PDO::FETCH_ASSOC);
?>

<table align="center" style="width:auto; font-family:verdana; width:100%; font-size:14px;">

	<tr>
		<th style="font-size:20px;" colspan="4"> <?php print $company; ?> </th>
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>
	
	<tr>
		<th style="font-size:16px;" colspan="8"> মহাজন পেমেন্ট ভাউচার </th>
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>

	<tr>
		<th align="right"> INVOICE :</th>
		<td><?php echo $_GET['memo_id']; ?></td>
		
		<th align="right">Date :</th>
		<td><?php echo date("d-m-Y",strtotime($fetch_sp['pay_date'])); ?></td>
	</tr>
	
	<tr>	
		<th align="right">Time : </th>
		<td><?php echo $fetch_sp['pay_time']; ?></td>
		
		<th align="right">User :</th>
		<td><?php echo $fetch_sp['user']; ?> </td>
	</tr>
	
	<tr>
		<td colspan="4"><p style="border-bottom:1px solid #CCCCCC;"></p></td>
	</tr>
	
	<tr>
	
		<th align="right">Name:</th>
		<td colspan=3><?php echo $fetch_sp['name']; ?></td>
	</tr>

	<tr>	
		<th align="right">Address:</th>
		<td colspan=3><?php echo $fetch_sp['address']; ?></td>
	</tr>
	
	<tr>
		<th align="right">Contact:</th>
		<td colspan=3><?php echo $fetch_sp['mobile_no']; ?></td>
	</tr>

	<tr>
		<th align="right">Via:</th>
		<td colspan=3><?php echo $fetch_sp['details']; ?></td>	
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>
	
	<tr>
		<th align="right">Previous TK.:</th>
		<td align="right" colspan="3"><font color="red"> <?php echo number_format($fetch_sp['balance'] + $fetch_sp['total_pay'],2,'.',''); ?> </font></td>
	</tr>
	
	<tr>
		<th align="right">Payment TK.:</th>
		<td align="right" colspan="3"><font color="#007F00"> <?php echo number_format($fetch_sp['total_pay'],2,'.',''); ?> </font></td>
	</tr>
	
	<tr>
		<th align="right">Balance TK.:</th>
		<td align="right" colspan="3"><font color="red"> <?php echo number_format($fetch_sp['balance'],2,'.',''); ?> </font></td>
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>
	
	<tr>
		<td colspan="4"></td>
	</tr>
	
	<tr>
		<td colspan="4"></td>
	</tr>
	
	<tr class="sign">

		<td align="left"><u> Receiver </u> </td>
	
		<td colspan="2" align="center"><u> Director </u></td>	
	
		<td align="right"> <u> Cashier </u></td>
	</tr>
	
</table>

<?php			
}else{
	echo "Sorry Invoice number not valid ";
}				
?>
	
</div>	
</body>
</html>			