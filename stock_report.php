<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<html>
<head>
<meta charset="UTF-8">
<title> স্টক রিপোর্ট </title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="icon" type="image/png" href="favicon.ico"/>

<style>
body{ margin:5px; }
.table{
	font-family:verdana;
	font-size:12px;
}
#table{
	border-color:black;
}
#table tr td{
	border-color:black;
	vertical-align: middle;
}
#table tr th{
	border-color:black;
	vertical-align: middle;
}
@media print {
thead {display: table-header-group;}
.no-print{display: none !important; height: 0;}
a[href]:after {
    content: none !important;
  }
}

#table tbody tr:hover td {
  background-color: #E9967A;
}
</style>

</head>

<body>

<?php 
if(!empty($_GET['godown']) && !empty($_GET['product_type']) && !empty($_GET['date']) && !empty($_GET['to'])){ 
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $_GET['product_type']; ?> স্টক রিপোর্ট  </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> তারিখ: <?php print date("d-M-Y, D",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
   <th align="center" style="font-size:14px;"> গোডাউনে নাম : <?php print $_GET['godown']; ?></th>
</tr>
</table>


<?php 
if($_GET['product_type']=='কাঁচামাল পণ্য'){ 
?>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<thead>
<tr>
	<th rowspan=2 style="text-align:center;">SL</th>
	<th rowspan=2 style="text-align:center;">পণ্যের নাম</th>
	<th rowspan=2 style="text-align:center;">প্রতি কেজি বস্তা</th>
	<th colspan=2 style="text-align:center; color:red;">সাবেক (<?php print date('d-m-Y', strtotime('-1 day', strtotime($_GET['to']))); ?>)</th>
	<th colspan=2 style="text-align:center; color:green;">আজকের আমদানি/গোডাউন ইন</th>
	<th colspan=2 style="text-align:center; color:blue;">আজকের ক্রাশিং ইন / গোডাউন আউট</th>
	<th colspan=2 style="text-align:center; color:black;">আজকের বিক্রয় </th>
	<th colspan=2 style="text-align:center; color:magenta;">ব্যালান্স</th>
</tr>

<tr>
	<th style="text-align:center; color:red;">কেজি</th>
	<th style="text-align:center; color:red;">বস্তা</th>
	
	<th style="text-align:center; color:green;">কেজি</th>
	<th style="text-align:center; color:green;">বস্তা</th>
	
	<th style="text-align:center; color:blue;">কেজি</th>
	<th style="text-align:center; color:blue;">বস্তা</th>
	
	<th style="text-align:center; color:black;">কেজি</th>
	<th style="text-align:center; color:black;">বস্তা</th>
	
	<th style="text-align:center; color:magenta;">কেজি</th>
	<th style="text-align:center; color:magenta;">বস্তা</th>
</tr>
</thead>

<tbody>

<?php 
## PREVIOUS DATE
$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['to'])));
$count =1;

$total_pb_kg2 =0;
$total_pb_qty2 =0;

$total_tim_kg2 =0;
$total_tim_qty2 =0;

$total_tcr_kg2 =0;
$total_tcr_qty2 =0;

$total_tc_kg2 =0;
$total_tc_qty2 =0;

$total_balance_kg2 =0;
$total_balance_qty2 =0;

// For all godown
if($_GET['godown'] == 'all'){
	$gc = "`godown` <> ''";
	$gc2 = "`godown2` <> ''";
}else{
	$gc = "`godown` = '".$_GET['godown']."'";
	$gc2 = "`godown2` = '".$_GET['godown']."'";
}	

## qry execute
$qry = $conn->prepare("SELECT 

	A.`product_name`,
	A.`per_bag`,
	
	B.`prv_challan_qty`,
	B.`today_challan_qty`,
	B.`challan_qty`,
	
	C.prv_crashing_qty,
	(IFNULL(C.today_crashing_qty,0) + IFNULL(gout.today_gout_qty,0)) AS today_crashing_qty,
	C.crashing_qty,
	
	D.prv_import_qty,
	(IFNULL(D.today_import_qty,0) + (IFNULL(gin.today_gin_qty,0))) AS today_import_qty,
	D.import_qty,
	
	((IFNULL(D.prv_import_qty,0) + IFNULL(E.opening_kgs,0) + IFNULL(gin.prv_gin_qty,0)) - (IFNULL(C.prv_crashing_qty,0) + IFNULL(B.prv_challan_qty,0) + IFNULL(gout.prv_gout_qty,0))) AS prv_balance,
	
	((IFNULL(D.import_qty,0) + IFNULL(E.opening_kgs,0) + IFNULL(gin.gin_qty,0)) - (IFNULL(C.crashing_qty,0) + IFNULL(B.challan_qty,0) + IFNULL(gout.gout_qty,0))) AS balance

FROM `product_setup` A 

/* ++++ DELIVERY ++++ */
LEFT JOIN (SELECT `product_id`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' then `weight` end) AS `prv_challan_qty`, sum(case when `date` = '".$_GET['to']."' then `weight` end) AS `today_challan_qty`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$_GET['to']."' then `weight` end) AS `challan_qty` FROM `info_primery_delivery` WHERE $gc GROUP BY `product_id`) B ON (A.`id` = B.`product_id`) 

/* ++++ CRASHING IN ++++ */
LEFT JOIN (SELECT `product_id`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' then `weight` end) AS `prv_crashing_qty`, sum(case when `date` = '".$_GET['to']."' then `weight` end) AS `today_crashing_qty`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$_GET['to']."' then `weight` end) AS `crashing_qty` FROM `crashing_in` WHERE $gc GROUP BY `product_id`) C ON (A.`id` = C.`product_id`) 

/* ++++ GODOWN IN ++++ */
LEFT JOIN (SELECT `product_id`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' then `weight` end) AS `prv_gin_qty`, sum(case when `date` = '".$_GET['to']."' then `weight` end) AS `today_gin_qty`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$_GET['to']."' then `weight` end) AS `gin_qty` FROM `godown_to_godown_transfer` WHERE $gc2 GROUP BY `product_id`) gin ON (A.`id` = gin.`product_id`) 

/* ++++ GODOWN OUT ++++ */
LEFT JOIN (SELECT `product_id`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' then `weight` end) AS `prv_gout_qty`, sum(case when `date` = '".$_GET['to']."' then `weight` end) AS `today_gout_qty`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$_GET['to']."' then `weight` end) AS `gout_qty` FROM `godown_to_godown_transfer` WHERE $gc GROUP BY `product_id`) gout ON (A.`id` = gout.`product_id`) 

/* ++++ TRANSPORT CHALLAN ++++ */
LEFT JOIN (SELECT `product_id`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' then `weight` end) AS `prv_import_qty`, sum(case when `date` = '".$_GET['to']."' then `weight` end) AS `today_import_qty`, sum(case when `date` BETWEEN '".$mws_define_date."' AND '".$_GET['to']."' then `weight` end) AS `import_qty` FROM `transport_challan` WHERE $gc GROUP BY `product_id`) D ON (A.`id` = D.`product_id`) 

/* ++++ OPENING STOCK ++++ */
LEFT JOIN (SELECT `product_id`, sum(`opening_bag`) AS `opening_bag`, sum(`opening_kgs`) AS `opening_kgs` FROM `stock_opening` WHERE $gc AND date <='".$_GET['to']."' GROUP BY `product_id`) E ON (A.`id` = E.`product_id`) 

WHERE A.`product_type` = 'কাঁচামাল পণ্য'  GROUP BY A.`id` HAVING(NOT round(balance) = 0) ORDER BY A.`product_name` ASC ");
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=11> No matching records found. </td> </tr>";	
}

$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_customer){ 
?>

<tr>
	<td style="text-align:center;"><?php print $count++; ?></td>
	<td style="text-align:left;"> <?php print $result_customer['product_name']; ?> </td>
	<td style="text-align:left;"> <?php print number_format($result_customer['per_bag'],2,'.',''); ?> </td>
	
	
	<td style="text-align:right; color:red;"><?php print number_format($result_customer['prv_balance'],2,'.',''); ?></td>
	<td style="text-align:right; color:red;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $prv_balance_qty = number_format($result_customer['prv_balance'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $prv_balance_qty = 0;
		}
	?></td>
	
	
	<td style="text-align:right; color:green;"><?php print number_format($result_customer['today_import_qty'],2,'.',''); ?></td>
	<td style="text-align:right; color:green;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $today_import_qty = number_format($result_customer['today_import_qty'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $today_import_qty = 0;
		}
	?></td>
	
	<td style="text-align:right; color:blue;"><?php print number_format($result_customer['today_crashing_qty'],2,'.',''); ?></td>
	<td style="text-align:right; color:blue;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $today_crashing_qty = number_format($result_customer['today_crashing_qty'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $today_crashing_qty = 0;
		}
	?></td>
	
	
	<td style="text-align:right; color:black;"><?php print number_format($result_customer['today_challan_qty'],2,'.',''); ?></td>
	<td style="text-align:right; color:black;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $sales_qty = number_format($result_customer['today_challan_qty'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $sales_qty = 0;
		}
	?></td>
	
	
	<td style="text-align:right; color:magenta;"><?php print number_format($result_customer['balance'],2,'.',''); ?></td>
	<td style="text-align:right; color:magenta;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $balance_qty = number_format($result_customer['balance'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $balance_qty = 0;
		}
	?>
	</td>	
</tr>

<?php 
$total_pb_kg2 += $result_customer['prv_balance'];
$total_pb_qty2 += $prv_balance_qty;
	
$total_tim_kg2 += $result_customer['today_import_qty'];
$total_tim_qty2 += $today_import_qty;

$total_tcr_kg2 += $result_customer['today_crashing_qty'];
$total_tcr_qty2 += $today_crashing_qty;
	
$total_tc_kg2 += $result_customer['today_challan_qty'];
$total_tc_qty2 += $sales_qty;
	
$total_balance_kg2 += $result_customer['balance'];
$total_balance_qty2 += $balance_qty;

} // end ledger
?>

<tr>
	<th colspan="3">NET TOTAL</th>				
	<th style="text-align:right;"><?php print number_format($total_pb_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_pb_qty2,2,'.',''); ?> </th>
	
	<th style="text-align:right;"><?php print number_format($total_tim_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_tim_qty2,2,'.',''); ?> </th>
	
	<th style="text-align:right;"><?php print number_format($total_tcr_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_tcr_qty2,2,'.',''); ?> </th>
	
	<th style="text-align:right;"><?php print number_format($total_tc_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_tc_qty2,2,'.',''); ?> </th>
	
	<th style="text-align:right;"><?php print number_format($total_balance_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_balance_qty2,2,'.',''); ?> </th>
</tr>
  
</tbody>
</table>  

<?php 
}else if($_GET['product_type']=='তৈরিকৃত পণ্য'){ 
?>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<thead>
<tr>
	<th rowspan=2 style="text-align:center;">SL</th>
	<th rowspan=2 style="text-align:center;">পণ্যের নাম</th>
	<th rowspan=2 style="text-align:center;">প্রতি কেজি বস্তা</th>
	<th colspan=2 style="text-align:center; color:red;">সাবেক (<?php print date('d-m-Y', strtotime('-1 day', strtotime($_GET['to']))); ?>)</th>
	<th colspan=2 style="text-align:center; color:green;">আজকের ক্রাশিং আউট </th>
	<th colspan=2 style="text-align:center; color:blue;">আজকের বিক্রয় </th>
	<th colspan=2 style="text-align:center; color:magenta;">ব্যালান্স</th>
</tr>

<tr>
	<th style="text-align:center; color:red;">কেজি</th>
	<th style="text-align:center; color:red;">বস্তা</th>
	
	<th style="text-align:center; color:green;">কেজি</th>
	<th style="text-align:center; color:green;">বস্তা</th>
	
	<th style="text-align:center; color:blue;">কেজি</th>
	<th style="text-align:center; color:blue;">বস্তা</th>
	
	<th style="text-align:center; color:magenta;">কেজি</th>
	<th style="text-align:center; color:magenta;">বস্তা</th>
</tr>
</thead>

<tbody>

<?php 
## PREVIOUS DATE
$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['to'])));
$count =1;

$total_pb_kg2 =0;
$total_pb_qty2 =0;

$total_tcr_kg2 =0;
$total_tcr_qty2 =0;

$total_tc_kg2 =0;
$total_tc_qty2 =0;

$total_balance_kg2 =0;
$total_balance_qty2 =0;

// For all godown
if($_GET['godown'] == 'all'){
	$gc = "`godown` <> ''";
}else{
	$gc = "`godown` = '".$_GET['godown']."'";
}	

## qry execute
$qry = $conn->prepare("SELECT 

	A.`product_name`,
	A.`per_bag`,
	
	B.`prv_challan_qty`,
	B.`today_challan_qty`,
	B.`challan_qty`,
	
	C.`prv_crashing_qty`,
	C.`today_crashing_qty`,
	C.`crashing_qty`,
	
	((IFNULL(C.`prv_crashing_qty`,0) + IFNULL(E.`opening_kgs`,0)) - IFNULL(B.`prv_challan_qty`,0)) AS `prv_balance`, 
	((IFNULL(C.`crashing_qty`,0) + IFNULL(E.`opening_kgs`,0)) - IFNULL(B.`challan_qty`,0)) AS `balance` 

FROM `product_setup` A 

LEFT JOIN (SELECT `product_id`, sum(case when `date` <= '".$pdate."' then `weight` end) AS `prv_challan_qty`, sum(case when `date` = '".$_GET['to']."' then `weight` end) AS `today_challan_qty`, sum(case when `date` <= '".$_GET['to']."' then `weight` end) AS `challan_qty` FROM `info_primery_delivery` WHERE $gc GROUP BY `product_id`) B ON (A.`id` = B.`product_id`) 

LEFT JOIN (SELECT `product_id`, sum(case when `date` <= '".$pdate."' then `weight` end) AS `prv_crashing_qty`, sum(case when `date` = '".$_GET['to']."' then `weight` end) AS `today_crashing_qty`, sum(case when `date` <= '".$_GET['to']."' then `weight` end) AS `crashing_qty` FROM `crashing_out` WHERE $gc GROUP BY `product_id`) C ON (A.`id` = C.`product_id`) 

LEFT JOIN (SELECT `product_id`, sum(`opening_bag`) AS `opening_bag`, sum(`opening_kgs`) AS `opening_kgs` FROM `stock_opening` WHERE $gc AND date <='".$_GET['to']."' GROUP BY `product_id`) E ON (A.`id` = E.`product_id`)

WHERE A.`product_type` = 'তৈরিকৃত পণ্য'  GROUP BY A.`id` HAVING(NOT round(balance) = 0) ORDER BY A.`product_name` ASC ");
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=11> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_customer){ 	
?>

<tr>
	<td style="text-align:center;"><?php print $count++; ?></td>
	<td style="text-align:left;"> <?php print $result_customer['product_name']; ?></td>
	<td style="text-align:left;"> <?php print number_format($result_customer['per_bag'],2,'.',''); ?> </td>
	
	
	<td style="text-align:right; color:red;"><?php print number_format($result_customer['prv_balance'],2,'.',''); ?></td>
	<td style="text-align:right; color:red;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $prv_balance_qty = number_format($result_customer['prv_balance'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $prv_balance_qty = 0;
		}
	?></td>
	
	
	<td style="text-align:right; color:green;"><?php print number_format($result_customer['today_crashing_qty'],2,'.',''); ?></td>
	<td style="text-align:right; color:green;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $today_crashing_qty = number_format($result_customer['today_crashing_qty'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $today_crashing_qty = 0;
		}
	?></td>
	
	
	<td style="text-align:right; color:blue;"><?php print number_format($result_customer['today_challan_qty'],2,'.',''); ?></td>
	<td style="text-align:right; color:blue;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $sales_qty = number_format($result_customer['today_challan_qty'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $sales_qty = 0;
		}
	?></td>
	
	
	<td style="text-align:right; color:magenta;"><?php print number_format($result_customer['balance'],2,'.',''); ?></td>
	<td style="text-align:right; color:magenta;">
	<?php 
		if(!empty($result_customer['per_bag'])){
			print $balance_qty = number_format($result_customer['balance'] / $result_customer['per_bag'],2,'.',''); 
		}else{
			print $balance_qty = 0;
		}
	?>
	</td>	
</tr>

<?php 
$total_pb_kg2 += $result_customer['prv_balance'];
$total_pb_qty2 += $prv_balance_qty;

$total_tcr_kg2 += $result_customer['today_crashing_qty'];
$total_tcr_qty2 += $today_crashing_qty;

$total_tc_kg2 += $result_customer['today_challan_qty'];
$total_tc_qty2 += $sales_qty;

$total_balance_kg2 += $result_customer['balance'];
$total_balance_qty2 += $balance_qty;

} // end ledger
?>

<tr>
	<th colspan="3">NET TOTAL</th>				
	<th style="text-align:right;"><?php print number_format($total_pb_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_pb_qty2,2,'.',''); ?> </th>
	
	<th style="text-align:right;"><?php print number_format($total_tcr_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_tcr_qty2,2,'.',''); ?> </th>
	
	<th style="text-align:right;"><?php print number_format($total_tc_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_tc_qty2,2,'.',''); ?> </th>
	
	<th style="text-align:right;"><?php print number_format($total_balance_kg2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_balance_qty2,2,'.',''); ?> </th>
</tr>
  
</tbody>
</table> 

<?php 
} // end FG stock 

}else{
	print "No matching records found.";
}
?>

</body>
</html>