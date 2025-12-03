<?php
require_once('auth.php');
include('db.php');
?>

<html>
<head>
<title> <?php print $company; ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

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

<body style="margin-top:0px;">

<?php
$sql = $conn->prepare("SELECT * FROM `supplier_setup` WHERE `id` = '".$_GET['id']."' ");
$sql->execute();
$kb_fetch = $sql->fetch(PDO::FETCH_ASSOC);
?>

<table id="customers" align="center" style="width:100%;">

<tr>
	<th align="center" style="font-size:14px;"> <?php print $company; ?> </th>
</tr>

<?php
$sexplode = explode("-",$_GET['startd']);
$sday = $sexplode[2];
$smonth = $sexplode[1];
$syear = $sexplode[0];

$eexplode = explode("-",$_GET['endd']);
$eday = $eexplode[2];
$emonth = $eexplode[1];
$eyear = $eexplode[0];
?>

<tr>
	<td align="center" style="font-size:14px;"><b> :: মহাজন লেজার :: </b></td>
</tr>

<tr>
	<td colspan="0" align="center"> Print Date: <?php echo date("d-M-Y"); ?> / Print Time: <?php echo date("h:i:s a"); ?> / User: <?php echo $fetch_operator['username']; ?></td>
</tr>

<tr>
	<th align="center" style="font-size:13px;"> <?php echo "Statement From: $sday/$smonth/$syear &raquo; To: $eday/$emonth/$eyear"; ?> </th>
</tr>

<tr>
	<td align="left" style="font-size:13px;"> <b> Supplier: <?php echo "$kb_fetch[name], $kb_fetch[address], $kb_fetch[mobile_no]"; ?> </b></td>
</tr>
	
</table>
	
	
    
<table align="center" id="customers" style="margin-top:5px; width:100%; white-space:nowrap;">	
	
<tr>
	<th align="center"> তারিখ </th>
    <th align="center"> অপারেটর </th>
	<th align="center"> চালান নং  </th>	
    <th align="center"> পণ্যের নাম  </th>
	<th align="center"> মার্কা  </th>
	<th align="center"> পেমেন্ট সময় </th>
	<th align="center"> অর্ডার কেজি  </th>
	<th align="center"> রিসিভ কেজি  </th>
	<th align="center"> ব্যালেন্স কেজি </th>
	<th align="center"> চালান/<br>রিসিভ টাকা  </th>
    <th align="center"> পেমেন্ট টাকা </th>
    <th align="center"> ব্যালেন্স টাকা </th>
    <th align="center"> Remarks </th>
</tr>

<script>
function confirm_remove(remove_id){
var r=confirm("Are you sure to delete it ?");
if(r==true){
window.location="psp_chart_remove.php?chart_id="+remove_id;
}
else{
	// do nothing
}
}

function open_slip(data){
	window.open('supplier_payment_voucher.php?memo_id='+data,'Supplier Payment Voucher','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=800,height=500');
}
</script>


<?php
$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['startd'])));

$sql = $conn->prepare("SELECT 

	A.`balance`, 
	B.`net_total`, 
	B.`receive`, 
	C.`challan_tk`, 
	D.`total_pay` 

FROM `supplier_setup` A 

/* Supplier Sales */
LEFT JOIN (SELECT `id`, sum(`net_total`) AS `net_total`, sum(`receive`) AS `receive` FROM `due_memo_views2` WHERE `id` = '".$_GET['id']."' AND `buyer_type` = 'Supplier' AND `date` <= '".$pdate."' GROUP BY `id`) B ON (A.`id` = B.`id`) 
/* END */

/* SUPPLIER CHALLAN AND PAYMENT */
LEFT JOIN (SELECT (sum(`total_price`) + sum(`bag_amount`) + sum(`labour`)) AS `challan_tk`, `supplier_id` FROM `supplier_challan` WHERE `supplier_id` = '".$_GET['id']."' AND `date` <= '".$pdate."' GROUP BY `supplier_id`) C ON (A.`id` = C.`supplier_id`) 

LEFT JOIN (SELECT sum(`total_pay`) AS `total_pay`, `k_s_id` FROM `k_s_payment` WHERE `k_s_id` = '".$_GET['id']."' AND `pay_date` <= '".$pdate."' GROUP BY `k_s_id`) D ON (A.`id` = D.`k_s_id`) 
/* END */

WHERE A.`id` = '".$_GET['id']."' ");
$sql->execute();
$kshabek_fetch = $sql->fetch(PDO::FETCH_ASSOC);

$previous_balance = ($kshabek_fetch['balance'] + $kshabek_fetch['challan_tk'] + $kshabek_fetch['receive']) - ($kshabek_fetch['net_total'] + $kshabek_fetch['total_pay']);


// previous qty
$qry2 = $conn->prepare("SELECT sum(`weight`) AS `order_qty` FROM `supplier_challan` WHERE `supplier_id` = '".$_GET['id']."' AND `date` <= '".$pdate."' ");
$qry2->execute();	
$fetch_order = $qry2->fetch(PDO::FETCH_ASSOC);

$qry3 = $conn->prepare("SELECT sum(`weight`) AS `receive_qty` FROM `transport_challan` WHERE `supplier_id` = '".$_GET['id']."' AND `date` <= '".$pdate."' ");
$qry3->execute();	
$fetch_receive = $qry3->fetch(PDO::FETCH_ASSOC);

$qry4 = $conn->prepare("SELECT sum(`weight`) AS `cs_qty` FROM `k_s_payment` WHERE `mohajon_id` = '".$_GET['id']."' AND `pay_date` <= '".$pdate."' ");
$qry4->execute();	
$fetch_cs = $qry4->fetch(PDO::FETCH_ASSOC);

$previous_quantity = number_format($fetch_order['order_qty'] - ($fetch_receive['receive_qty'] + $fetch_cs['cs_qty']),2,'.','');
?>	

<tr>
	<td colspan="7" style="text-align:center;"><b> Previous Due </b></td>
	<td align="right"> <b> <?php echo number_format($previous_quantity,2,'.',''); ?> </b></td>
	<td></td>
	<td></td>
	<td></td>
	<td align="right"> <b> <?php echo number_format($previous_balance,2,'.',','); ?> </b></td>
	<td></td>
</tr>

		
<?php
## DROP TABLE IF EXISTS
$sql = $conn->prepare("DROP TABLE IF EXISTS `sl_temp` ");
$sql->execute();

## CREATE TABLE FOR >> CHALLAN DATA
$conn->exec("CREATE TABLE `sl_temp` (
SELECT 'debit' as type, `id`, `date`, `challan_no`, `supplier_id`, `product_id`, `weight` AS `qty`, `weight`, `operator`, (`total_price` + `labour` + `bag_amount`) AS `challan_tk`, brand AS `via`, date_format(`particular`,'%d-%m-%Y') AS `particular`, `brand` FROM `supplier_challan` WHERE `supplier_id` = '".$_GET['id']."' AND `date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' AND `challan_no` <> '0');");

## PAYMENT DATA
$conn->exec("INSERT INTO `sl_temp` 
SELECT 'cradi' as type, `id`, `pay_date`, `id` AS `challan_no`, `k_s_id`, `bank_pk_id`, '00' AS `qty`, '00' AS `weight`, `mem`, `total_pay`, `marfot`, '0' AS `particular2`, '' AS `brand` FROM `k_s_payment` WHERE `k_s_id` = '".$_GET['id']."' AND `pay_date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' "); 

## SALES DATA
$conn->exec("INSERT INTO `sl_temp` 
SELECT 'sale' as type, `id`, `date`, `challan_no`, `customer_id`, `product_id`, `quantity`, `weight`, `operator`, (`invoice_amount` + `labour`) AS `total_value`, `particular`, '0' AS `particular2`, '' AS `brand` FROM `info_primery_delivery` WHERE `customer_id` = '".$_GET['id']."' AND `date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' AND `buyer_type` = 'Supplier' AND `total_value` <> '0' GROUP BY `challan_no` ");

## RECEIVE DATA
$conn->exec("INSERT INTO `sl_temp` 
SELECT 'Recev' as type, `id`, `date`, `challan_no`, `customer_id`, `product_id`, `quantity`, `weight`, `operator`, `receive`, `particular`, '0' AS `particular2`, '' AS `brand` FROM `info_primery_delivery` WHERE `customer_id` = '".$_GET['id']."' AND `date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' AND `buyer_type` = 'Supplier' AND `receive` <> '0' GROUP BY `challan_no` ");

## SELECT LEDGER
$total_im_qty = 0;
$total_receive_qty = 0;
$total_balance_qty = 0;
$total_import_tk = 0;
$total_pay_tk = 0;
$newtotal = 0;

$chart_query = $conn->prepare("SELECT 

	A.*,
	sum(A.`qty`) AS `order_qty`,
	sum(A.`challan_tk`) AS `challan_tk`,
	date_format(A.`date`,'%d-%m-%Y') AS `date`,
	B.`username`,
	C.`product_name`,
	D.`receive_qty`,
	E.`cs_qty` 
 
FROM `sl_temp` A 
LEFT JOIN `admins` B ON (A.`operator` = B.`id`) 
LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 

LEFT JOIN (SELECT `order_challan`, sum(`weight`) AS `receive_qty` FROM `transport_challan` WHERE `supplier_id` = '".$_GET['id']."' GROUP BY `order_challan`) D ON (A.`challan_no` = D.`order_challan`) 

LEFT JOIN (SELECT `acc_name`, sum(`weight`) AS `cs_qty` FROM `k_s_payment` WHERE `mohajon_id` = '".$_GET['id']."' GROUP BY `acc_name`) E ON (A.`challan_no` = E.`acc_name`) 

WHERE A.`supplier_id` = '".$_GET['id']."' AND A.`date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' 

GROUP BY A.`type`, A.`challan_no` 
ORDER BY A.`date` ASC, A.`challan_no` ASC ");
$chart_query->execute();
$fetch_challan = $chart_query->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_challan AS $backup_fetch){

echo "<tr>
		<td>"; 
		if($backup_fetch['type']=='cradi'){ 
			print "<a title=\"Click Here To Open Supplier Payment Voucher\" href=\"javascript:open_slip($backup_fetch[id]);\"> $backup_fetch[date] </a>"; 
		}else{ 
			print "$backup_fetch[date]"; 
		}
		print "</td>
		
		<td> $backup_fetch[username] </td>";
		
		if($backup_fetch['type']=='debit'){
			
			print "<td style=\"text-align:center;\"><a target=\"blink\" href=\"challan_summary.php?challan_no=$backup_fetch[challan_no]\"> $backup_fetch[challan_no] </a></td>";
			
		}else if($backup_fetch['type']=='sale'){
			
			print "<td style=\"text-align:center;\"><a target=\"blink\" href=\"primary_delivery_challan.php?inv=$backup_fetch[challan_no]\"> $backup_fetch[challan_no] </a></td>";
			
		}else if($backup_fetch['type']=='Recev'){
			
			print "<td style=\"text-align:center;\"><a target=\"blink\" href=\"supplier_receive_memo.php?pay_inv=$backup_fetch[challan_no]\"> $backup_fetch[challan_no] </a></td>";
			
		}else{
			print "<td>". nl2br($backup_fetch['via']). "</td>";
		}	

		print "<td style=\"text-align:left;\">"; 
		
		if($backup_fetch['type']=='debit'){ 
			print "<font color=\"blue\"> $backup_fetch[product_name]</font>"; 
			
		}else if($backup_fetch['type']=='sale'){ 
			print "<font color=\"red\"> $backup_fetch[product_name]</font>"; 
			
		}else if($backup_fetch['type']=='Recev'){ 
			print "<font color=\"green\"> $backup_fetch[via]</font>"; 
			
		}else{
			print "Supplier Payment"; 
		}
		print "</td>";
		
		print "<td> $backup_fetch[brand] </td>";
		
		print "<td style=\"text-align:left;\">"; 
		
		if($backup_fetch['type']=='debit'){ 
			print "<font color=\"blue\"> $backup_fetch[particular]</font>"; 
		}
		print "</td>";
		
		
		// balance qty
		print "<td style=\"text-align:right;\">"; 
		if($backup_fetch['type']=='debit'){ 
			print $qty = number_format($backup_fetch['order_qty'],2,'.',''); 
		}else{
			$qty = 0; 
		}
		print "</td>";
		
		print "<td style=\"text-align:right;\">"; 
		if($backup_fetch['type']=='debit'){ 
			print $receive_qty = number_format($backup_fetch['receive_qty'] + $backup_fetch['cs_qty'],2,'.',''); 
		}else{
			$receive_qty = 0; 
		}
		print "</td>";
		
		print "<td style=\"text-align:right;\">"; 
		if($backup_fetch['type']=='debit'){ 
			print $balance_qty = number_format($qty - $receive_qty,2,'.',''); 
		}else{
			$balance_qty = 0; 
		}
		print "</td>";
		// end qty
		
		
		if($backup_fetch['type']=='debit'){	
			
			$challan_tk  = $backup_fetch['challan_tk'];

			print "<td style=\"text-align:right;\">"; print number_format($challan_tk,2,'.',','); $payment_tk = 0; print "</td>";
			print "<td></td>";
		
		}else if($backup_fetch['type']=='Recev'){	

			$challan_tk  = $backup_fetch['challan_tk'];
			
			print "<td style=\"text-align:right;\">"; print number_format($challan_tk,2,'.',','); $payment_tk = 0; print "</td>";
			print "<td></td>";
		
		}else{
			
			$payment_tk = $backup_fetch['challan_tk'];

			print "<td></td>";
			print "<td style=\"text-align:right;\">"; print number_format($payment_tk,2,'.',','); $challan_tk = 0; print "</td>";

		}
		
		if ($challan_tk <> 0){ 
		  $dr = $challan_tk;
		  $newdeposit = $dr;
		  $newtotal += $dr;
		  }else{
		  $newdeposit = '';
		  }
	   if ($payment_tk <> 0){
		  $cr = $payment_tk;
		  $newwithdrawl = $cr;
		  $newtotal -= $cr;
		  }else{
		  $newwithdrawl = '';
		  }
		
		print "<td style=\"text-align:right;\">"; print number_format($newtotal + $previous_balance,2,'.',','); print "</td>";
		
		
		if($backup_fetch['type']=='debit'){
			print "<td align=\"center\"> মহাজন চালান </td>";
			
		}else if($backup_fetch['type']=='sale'){
			print "<td align=\"center\"> মহাজন বিক্রয় </td>";
			
		}else if($backup_fetch['type']=='Recev'){
			print "<td align=\"center\"><font color=green> মহাজন রিসিভ </font></td>";
			
		}else{
		
			print "<td align=\"center\">"; if($fetch_operator['can_delete'] == '1'){ print "<a class=\"delete\" href=\"javascript:confirm_remove('$backup_fetch[id]&cat=psp&bank_id=$backup_fetch[product_id]&id=$_GET[id]&startd=$_GET[startd]&endd=$_GET[endd]&redirect=ledger');\" title=\"Invoice : $backup_fetch[id]\"> <img alt=\"\" align=\"absmiddle\" border=\"0\" src=\"b_drop.png\"></a>"; }else{ print "N/A"; } print "</td>";
		}

print "</tr>";

	$total_im_qty +=$qty;
	$total_receive_qty +=$receive_qty;
	$total_balance_qty +=$balance_qty;
	$total_import_tk +=$challan_tk;
	$total_pay_tk +=$payment_tk;

} // WHILE

	
echo "<tr>
	<th  align=\"center\" colspan=\"6\"> TOTAL: </th>
	<th align=\"right\">"; /*echo number_format($total_im_qty,2,'.',''); */ echo "</th>
	<th align=\"right\">"; /*echo number_format($total_receive_qty,2,'.',''); */ echo "</th>
	<th align=\"right\">"; echo number_format($total_balance_qty + $previous_quantity,2,'.',''); echo "</th>
	<th align=\"right\">"; echo number_format($total_import_tk,2,'.',','); echo "</th>
	<th align=\"right\">"; echo number_format($total_pay_tk,2,'.',','); echo "</th>	
</tr>";
?>
	
</table>
</body>
</html>