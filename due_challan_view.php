<?php
require_once('auth.php');
include("db.php");

$balance_date = (!empty($_GET['to'])) ? trim($_GET['to']) : date("Y-m-d");
?>
<html>
<head>
<title> <?php print $company; ?> </title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="icon" type="image/png" href="favicon.ico"/>
<style type="text/css">
#customers
{
font-family:Verdana;
border-collapse:collapse;
width:100%;
}

#customers td, #customers th 
{
font-family:Verdana;
border:1px solid #CCCCCC;
padding:3px 3px 2px 3px;
font-size:14px;
}

#customers th 
{
font-family:Verdana;
padding-top:3px;
padding-bottom:2px;
background-color:#f6f6f6;
color: #2A0000;
font-size:12px;
}

#customers tr.alt td 
{
color:#2A0000;
}
</style>

</head>
<body>
<div style="width:850px; border:0px solid; float:left;">

<table id="customers">
<tr>
	<th align="center" colspan="3"> <?php print $company; ?> </th>
</tr>

<tr>
	<th align="center" colspan="3"> :: এক নজরে <font color="blue"><?php if(!empty($_GET['address']) && $_GET['address'] <> 'All'){ print "<b>$_GET[address]</b>"; }else{ print "<b> সকল </b>"; } ?></font> মহাজনের বকেয়া চালান :: </th>
</tr>

<tr>
    <th class="text-center" colspan="3">Upto: <?php print date("d-m-Y",strtotime($balance_date)); ?></th>
</tr>

<tr>
	<td align="center"><font color="#FF0000"> Print Time: <?php echo date("h:i:s a"); ?> </font></td>
	<td align="center"><font color="#FF0000"> Print Date: <?php echo date("d-m-Y"); ?> </font></td>
	<td align="center"><font color="#FF0000"> Operator: <?php echo $fetch_operator['username']; ?></font></td>
</tr>
</table>

<table id="customers">
<tr>
    <th>Sl</th>
    <th>মহাজনের নাম</th>
    <th>ঠিকানা</th>
    <th>মোবাইল নাম্বার</th>
	<th>পণ্যের নাম</th>
    <th>চালান নং</th>
    <th>চালান বস্তা</th>
    <th>চালান ওজন </th>
</tr>

<?php 
$sl = 1;
$tbag = 0;
$tweight = 0;
	
// run query
$qry = $conn->prepare("SELECT 
	
	D.`name`, 
	D.`address`, 
	D.`mobile_no`,
	E.`product_name`,
	A.`challan_no`,
	(SUM(A.`bag`) - (IFNULL(B.`receive_qty`,0) + IFNULL(C.`cs_qty`,0))) AS `balance_qty`, 
	(SUM(A.`weight`) - (IFNULL(B.`receive_weight`,0) + IFNULL(C.`cs_weight`,0))) AS `balance_weight`,
	AVG(A.`price`) AS `challan_rate`

FROM `supplier_challan` A 

LEFT JOIN (SELECT `order_challan`, sum(`quantity`) AS `receive_qty`, sum(`weight`) AS `receive_weight` FROM `transport_challan` WHERE date <= '".$balance_date."' GROUP BY `order_challan`) B ON (A.`challan_no` = B.`order_challan`) 

LEFT JOIN (SELECT `acc_name`, sum(`qty`) AS `cs_qty`, sum(`weight`) AS `cs_weight` FROM `k_s_payment` WHERE pay_date <= '".$balance_date."' GROUP BY `acc_name`) C ON (A.`challan_no` = C.`acc_name`) 

LEFT JOIN `supplier_setup` D ON (A.`supplier_id` = D.`id`) 
LEFT JOIN `product_setup` E ON (A.`product_id` = E.`id`) 

WHERE A.`challan_status` = 'active' AND A.date <= '".$balance_date."'

GROUP BY A.`challan_no` HAVING (`balance_weight` > 0 AND `name` IS NOT NULL) 
ORDER BY D.`name` ASC ");
$qry->execute();	
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch_due){
?>

<tr>
    <td align="center"><?php print $sl++ ?></td>
    <td><?php print $fetch_due['name']; ?></td>
    <td><?php print $fetch_due['address']; ?></td>
    <td><?php print $fetch_due['mobile_no']; ?></td>
	<td><?php print $fetch_due['product_name']; ?></td>
    <td align="center"><?php print $fetch_due['challan_no']; ?></td>
    <td align="right"><?php print round($fetch_due['balance_qty']); ?></td>
    <td align="right"><?php print number_format($fetch_due['balance_weight'],2,'.',''); ?></td>
</tr>

<?php 
	$tbag += $fetch_due['balance_qty'];
	$tweight += $fetch_due['balance_weight'];
	
} // foreach
?>

<tr>
    <th colspan="6"> Total </th>
    <th align="right"><?php print round($tbag); ?></th>
    <th align="right"><?php print number_format($tweight,2,'.',''); ?></th>
</tr>

</table>
</div>
</body>
</html>