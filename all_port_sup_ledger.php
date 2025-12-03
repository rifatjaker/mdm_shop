<?php
require_once('auth.php');
include('db.php');
include('clean.php');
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
}

#customers td, #customers th 
{
font-family:Verdana;
border:1px solid #CCCCCC;
padding:3px 3px 2px 3px;
font-size:12px;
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

<script type="text/javascript" src="jquery.1.5.1.min.js"></script>
<script type="text/javascript">
$("document").ready(function() {
$("#customers tr").toggle(function(){
    $(this).css('background-color','cyan')
},function(){
    $(this).css('background-color','white')
});	
});
</script>

</head>

<body>

<?php 
if(!empty($_GET['date']) && !empty($_GET['address'])){

$date = clean($_GET['date']);
?>

<div style="width:900px; border:0px solid; float:left;">

<table id="customers" style="width:100%; float:left; font-size:14px; font-family:Verdana, Arial, Helvetica, sans-serif;">
<tr>
	<th align="center" colspan="3"> <?php print $company; ?> </th>
</tr>

<tr>
	<th align="center" colspan="3"> :: এক নজরে <font color=blue><?php if(!empty($_GET['address']) && $_GET['address'] <> 'All'){ print "<b>$_GET[address]</b>"; }else{ print "<b> সকল </b>"; } ?></font> মহাজনের ব্যালেন্স ::: </th>
</tr>

<tr>
	<th colspan="3" align="center" style="font-size:14px;"> Upto: <?php print date("d-M-Y",strtotime($date)); ?></th>
</tr>

<tr>
	<td align="center"><font color="#FF0000"> Print Time: <?php echo date("h:i:s a"); ?> </font></td>
	<td align="center"><font color="#FF0000"> Print Date: <?php echo date("d-m-Y"); ?> </font></td>
	<td align="center"><font color="#FF0000"> Operator: <?php echo $fetch_operator['username']; ?></font></td>
</tr>
</table>

<table align="center" id="customers" style="margin-top:5px; width:100%; float:left;">	
<tr>
	<th align="center"> S/L </th>
	<th align="center"> Supplier Name </th>
	<th align="center"> Address </th>
	<th align="center"> Mobile </th>
	<th align="center"> Debit Tk. </th>
	<th align="center"> Credit Tk. </th>
	<th align="center"> Payment Time </th>
	<th align="center"> Payment Tk. </th>
</tr>

<?php
$sl = 1;
$net_balance_dr = 0;
$net_balance_cr = 0;
$net_due = 0;

if(!empty($_GET['address']) && $_GET['address']=='All'){
	$area = "`area` <> ''";
}else{
	$area = "`area` = '".clean($_GET['address'])."'";
}	

// query
$sql = $conn->prepare("SELECT 

	A.*,
	((IFNULL(A.`balance`,0) + IFNULL(B.`challan_tk`,0) + IFNULL(D.`receive`,0)) - (IFNULL(D.`net_total`,0) + IFNULL(C.`total_pay`,0))) AS `supplier_balance`,
	IF(STR_TO_DATE(E.`particular`, '%Y-%m-%d') IS NOT NULL, date_format(E.`particular`,'%d-%M-%Y'), E.`particular`) AS `payment_date`,
	(E.`total_price` + E.`bag_amount` + E.`labour`) AS `payment_tk`

FROM `supplier_setup` A 

LEFT JOIN (SELECT (sum(`total_price`) + sum(`bag_amount`) + sum(`labour`)) AS `challan_tk`, `supplier_id`, MAX(`id`) AS `last_id` FROM `supplier_challan` WHERE `date` <= '".$date."' GROUP BY `supplier_id`) B ON (A.`id` = B.`supplier_id`)

LEFT JOIN (SELECT `k_s_id`, sum(`total_pay`) AS `total_pay` FROM `k_s_payment` WHERE `pay_date` <= '".$date."' GROUP BY `k_s_id`) C ON (A.`id` = C.`k_s_id`) 

LEFT JOIN (SELECT `customer_id`, sum(`net_sales`) AS `net_total`, sum(`receive`) AS `receive` FROM (SELECT `customer_id`, (`invoice_amount`  + `labour`) AS `net_sales`, `receive`, MAX(CASE WHEN NOT `receive` = '' then `id` END) AS `last_receive_id` FROM `info_primery_delivery` WHERE `date` <= '".$date."' AND `buyer_type` = 'Supplier' GROUP BY `challan_no`) T GROUP BY `customer_id`) D ON (A.id = D.customer_id)

LEFT JOIN `supplier_challan` E ON (B.`last_id` = E.`id`)

WHERE A.$area 

GROUP BY A.`id` HAVING(NOT supplier_balance = 0)
ORDER BY A.`address` ASC ");
$sql->execute();
$fetch_challan = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_challan AS $fetch_supplier){
	
	if($fetch_supplier['supplier_balance'] > 0){
		$total_supplier_dr = $fetch_supplier['supplier_balance'];
		$total_supplier_cr =0;
	}else{	
		$total_supplier_cr = $fetch_supplier['supplier_balance'];
		$total_supplier_dr =0;
	}

echo "<tr>
		<td align=\"center\">"; print $sl++; print "</td>
		<td align=\"left\"> $fetch_supplier[name] </td>
		<td align=\"left\"> $fetch_supplier[address] </td>
		<td align=\"left\"> $fetch_supplier[mobile_no] </td>";
		echo "<td align=\"right\">"; echo number_format($total_supplier_cr,2,'.',','); echo "</td>";
		echo "<td align=\"right\"><b>"; echo number_format($total_supplier_dr,2,'.',','); echo "</b></td>";
echo "<td align=\"center\"> $fetch_supplier[payment_date] </td>
		<td align=\"right\">"; print number_format($fetch_supplier['payment_tk'],2,'.',','); echo"</td>
</tr>";
	
$net_balance_dr +=$total_supplier_dr;
$net_balance_cr +=$total_supplier_cr;
$net_due += $fetch_supplier['payment_tk'];

} // WHILE

echo "<tr>
		<th colspan=\"4\"> TOTAL </th>";
		echo "<th align=\"right\">"; echo number_format(abs($net_balance_cr),2,'.',','); echo "</th>";
		echo "<th align=\"right\">"; echo number_format($net_balance_dr,2,'.',','); echo "</th>";
echo "<th></th>
	  <th align=\"right\">"; print number_format($net_due,2,'.',','); echo "</th>
</tr>";
?>
</table>

</div>

<?php 
}else{
	print "Invalid User Input Data.";
}
?>

</body>
</html>