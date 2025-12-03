<?php
require_once('auth.php');
include('db.php');

// variable define
$date = (!empty($_GET['date'])) ? trim($_GET['date']) : date("Y-m-d");
$to = (!empty($_GET['to'])) ? trim($_GET['to']) : date("Y-m-d");
$product_id = (!empty($_GET['product_id'])) ? trim($_GET['product_id']) : '';
$supplier_id = (!empty($_GET['supplier_id'])) ? trim($_GET['supplier_id']) : '';
$product_clause = (!empty($_GET['product_id'])) ? "product_id = '".$_GET['product_id']."'" : "product_id != '' ";
$supplier_clause = (!empty($_GET['supplier_id'])) ? "supplier_id = '".$_GET['supplier_id']."'" : "supplier_id != '' ";

// info
$sql = $conn->prepare("SELECT * FROM `supplier_setup` WHERE id='".$supplier_id."' ");
$sql->execute();
$fetch_supplier = $sql->fetch(PDO::FETCH_ASSOC);

$sql = $conn->prepare("SELECT * FROM `product_setup` WHERE id='".$product_id."' ");
$sql->execute();
$fetch_product = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<head>
<title> <?php print $company; ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="icon" type="image/png" href="favicon.ico"/>
<style type="text/css">
#customers
{
border-collapse:collapse;
font-family:verdana;
font-size:12px;
}

#customers td, #customers th 
{
	border:1px solid #000000;
	padding:3px 3px 2px 3px;
	font-family:verdana;
	font-size:12px;
}
#customers th 
{
	padding-top:2px;
	padding-bottom:2px;
	background-color:#f6f6f6;
	color: #2A0000;
	font-family:verdana;
	font-size:12px;
}
#customers tr.alt td 
{
	color:#2A0000;
}
a{
	text-decoration:none;
}
</style>
</head>

<body>

<table align="center" id="customers" style="margin-top:5px; width:100%; white-space:nowrap;">
<tr>
	<th colspan="2" style="font-size:16px;"> <?php print $company; ?></th>
</tr>
<tr>
	<td style="font-family:courier; font-size:14px;"><b> মহাজনের বার্ষিক ক্রয় রিপোর্ট </b> <br />
	<?php 
		print (!empty($fetch_supplier['name'])) ? 'মহাজনের নাম: '. $fetch_supplier['name'] . ', ' . $fetch_supplier['address'] : 'সকল মহাজন'; 
	?>
	<br />
	<?php 
		print (!empty($fetch_product['product_name'])) ? 'পণ্যের নাম: '. $fetch_product['product_name'] : 'সকল পণ্য'; 
	?>
	</td>
	<td style="text-align:right; font-family:courier; font-size:16px;">Date: <?php print date("d-m-Y",strtotime($date)); ?> <br /> Upto: <?php print date("d-m-Y",strtotime($to)); ?></td>
</tr>
</table>
	
<table align="center" id="customers" style="margin-top:5px; width:100%; white-space:nowrap;">	
<tr>
	<th align="center"> SL </th>
	<th align="center"> তারিখ </th>
	<th align="center"> চালান নং  </th>	
    <th align="center"> পণ্যের নাম  </th>
	<th align="center"> মার্কা  </th>
	<th align="center"> অর্ডার কেজি  </th>
	<th align="center"> রিসিভ কেজি  </th>
	<th align="center"> ব্যালেন্স কেজি </th>
</tr>

<?php
$tt_order_kg = 0;
$tt_receive_kg = 0;
$tt_balance_kg = 0;

// supplier breakdown
$sql = $conn->prepare("SELECT supplier_setup.* FROM `supplier_setup` JOIN supplier_challan ON (supplier_setup.id = supplier_challan.supplier_id) WHERE supplier_challan.$product_clause AND supplier_challan.$supplier_clause AND supplier_challan.`date` BETWEEN '".$date."' AND '".$to."' GROUP BY supplier_setup.id ORDER BY supplier_setup.name ASC");
$sql->execute();
$result_supl = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result_supl AS $fetch_supplier){
?>

<tr>
	<th colspan="8" style="text-align:center; color:red;"><?php print $fetch_supplier['name']; ?>, <?php print $fetch_supplier['address']; ?></th>
</tr>

<?php
$t_order_kg = 0;
$t_receive_kg = 0;
$t_balance_kg = 0;

// product breakdown
$sql = $conn->prepare("SELECT product_setup.* FROM `product_setup` JOIN supplier_challan ON (product_setup.id = supplier_challan.product_id) WHERE supplier_challan.`supplier_id` = '".$fetch_supplier['id']."' AND supplier_challan.$product_clause AND supplier_challan.`date` BETWEEN '".$date."' AND '".$to."' GROUP BY product_setup.id ORDER BY product_setup.product_name ASC");
$sql->execute();
$result_product = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result_product AS $fetch_product){
	
$sl=1;
$order_kg = 0;
$receive_kg = 0;
$balance_kg = 0;

// query
$sql = $conn->prepare("SELECT 

	supplier_challan.`id`, 
    supplier_challan.`date`, 
    product_setup.`product_name`,
    supplier_challan.`brand`, 
    supplier_challan.`challan_no`, 
    supplier_challan.`supplier_id`, 
    supplier_challan.`product_id`, 
    sum(supplier_challan.`weight`) AS order_kg,
    IFNULL(transport_challan.receive_kg,0) AS receive_kg,
	(supplier_challan.`weight` - IFNULL(transport_challan.receive_kg,0)) AS balance_kg
    
FROM `supplier_challan` 
LEFT JOIN `product_setup` ON (supplier_challan.`product_id` = product_setup.`id`) 
LEFT JOIN (SELECT `order_challan`, sum(`weight`) AS `receive_kg` FROM `transport_challan` WHERE $product_clause AND `supplier_id` = '".$fetch_supplier['id']."' AND `product_id` = '".$fetch_product['id']."' GROUP BY `order_challan`) transport_challan ON (supplier_challan.`challan_no` = transport_challan.`order_challan`) 

WHERE supplier_challan.$product_clause AND supplier_challan.$supplier_clause AND supplier_challan.`supplier_id` = '".$fetch_supplier['id']."' AND supplier_challan.`product_id` = '".$fetch_product['id']."' AND supplier_challan.`date` BETWEEN '".$date."' AND '".$to."' AND NOT supplier_challan.`challan_no` = '0' 

GROUP BY supplier_challan.`challan_no` 

ORDER BY supplier_challan.`date` ASC");
$sql->execute();
$result_challan = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result_challan AS $fetch_challan){
?>

<tr>
	<td style="text-align:center;"><?php print $sl++; ?></td>
	<td style="text-align:center;"><?php print date("d-m-Y",strtotime($fetch_challan['date'])); ?></td>
	<td style="text-align:center;"><a target="blink" href="challan_summary.php?challan_no=<?php print $fetch_challan['challan_no']; ?>"> <?php print $fetch_challan['challan_no']; ?> </a></td>
	<td style="text-align:left;"><?php print $fetch_challan['product_name']; ?></td>
	<td style="text-align:left;"><?php print $fetch_challan['brand']; ?></td>
	<td style="text-align:right;"><?php print number_format($fetch_challan['order_kg'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($fetch_challan['receive_kg'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($fetch_challan['balance_kg'],2,'.',','); ?></td>
</tr>

<?php
$order_kg += $fetch_challan['order_kg'];
$receive_kg += $fetch_challan['receive_kg'];
$balance_kg += $fetch_challan['balance_kg'];

} // challan
?>

<tr>
	<th colspan="5" style="text-align:right; color:blue;"> Total of <?php print $fetch_product['product_name']; ?> : </th>
	<th style="text-align:right;"><?php print number_format($order_kg,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($receive_kg,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($balance_kg,2,'.',','); ?></th>
</tr>

<?php
$t_order_kg += $order_kg;
$t_receive_kg += $receive_kg;
$t_balance_kg += $balance_kg;

} // product
?>

<tr>
	<th colspan="8" style="text-align:right;"></th>
</tr>

<tr>
	<th colspan="5" style="text-align:right;"> Total of <?php print $fetch_supplier['name']; ?> : </th>
	<th style="text-align:right;"><?php print number_format($order_kg,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($receive_kg,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($balance_kg,2,'.',','); ?></th>
</tr>

<?php
$tt_order_kg += $t_order_kg;
$tt_receive_kg += $t_receive_kg;
$tt_balance_kg += $t_balance_kg;

} // supplier
?>

<tr>
	<th colspan="8" style="text-align:right;"></th>
</tr>

<tr>
	<th colspan="5" style="text-align:right;"> Net Total : </th>
	<th style="text-align:right;"><?php print number_format($tt_order_kg,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($tt_receive_kg,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($tt_balance_kg,2,'.',','); ?></th>
</tr>

</table>
</body>
</html>