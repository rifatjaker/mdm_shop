<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<html>
<meta charset="UTF-8">
<head>
<title>ট্রান্সপোর্ট লেজার  রিপোর্ট </title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

<style>
.table{
font-family:verdana;
font-size:12px;
}
#table{
	border-color:black;
}
#table tr td{
	border-color:black;
}
#table tr th{
	border-color:black;
}
@media print {
thead {display: table-header-group;}
.no-print{display: none !important; height: 0;}
a[href]:after {
    content: none !important;
  }
}
</style>

<script>
function cash_memo(data){
window.open('transport_challan_print.php?inv='+data,'Transport Challan Invoice Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}

function cash_memo2(data){
window.open('challan_sales.php?inv='+data,'Supplier Challan Invoice Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}	
</script>

</head>

<body>
<div class="container">

<?php if(!empty($_GET['date']) && !empty($_GET['to']) && !empty($_GET['transport_id'])){ 

$qry = $conn->prepare("SELECT CONCAT(`company_name`,', ',`proprietor_name`,' - ',`mobile_no`) AS `name` FROM `transport_setup` WHERE `id`= '".$_GET['transport_id']."' ");
$qry->execute();
$result_transport = $qry->fetch(PDO::FETCH_ASSOC);
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;"> ট্রান্সপোর্ট লেজার  রিপোর্ট </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($_GET['date'])); ?> To: <?php print date("d-M-Y",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
   <th align="center" style="font-size:14px;"> ট্রান্সপোর্টের নাম : <?php if(!empty($result_transport['name'])){ print $result_transport['name']; }else{ print "All Transport"; } ?></th>
</tr>
</table>


<table class="table table-hover table-condensed table-striped table-bordered">
		
<thead>
<tr>
  <th style="text-align:center;">SL</th>
  <th style="text-align:center;">তারিখ</th>
  <th style="text-align:center;">চালান নং</th>
  <th style="text-align:center;">ট্রাক নং</th>
  <th style="text-align:center;">খরচ সংখ্যা</th>
  <th style="text-align:center;">খরচ ওজন</th>
  <th style="text-align:center;">জমা সংখ্যা</th>
  <th style="text-align:center;">জমা ওজন</th>
  <th style="text-align:center;">ব্যালান্স সংখ্যা</th>
</tr> 
</thead>

<?php
$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['date'])));

$qry_opb = $conn->prepare("SELECT `balance` FROM `transport_setup` WHERE `id` = '".$_GET['transport_id']."' ");
$qry_opb->execute();
$opening_balance = $qry_opb->fetch(PDO::FETCH_ASSOC);

$qry_sc = $conn->prepare("SELECT sum(`bag`) AS `qty`, sum(`weight`) AS `weight` FROM `supplier_challan` WHERE `transport_id` = '".$_GET['transport_id']."' AND `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' ");
$qry_sc->execute();
$fetch_pb = $qry_sc->fetch(PDO::FETCH_ASSOC);

$qry_tc = $conn->prepare("SELECT sum(`quantity`) AS `qty`, sum(`weight`) AS `weight` FROM `transport_challan` WHERE `transport_id` = '".$_GET['transport_id']."' AND `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' ");
$qry_tc->execute();
$fetch_pbp = $qry_tc->fetch(PDO::FETCH_ASSOC);

$previous_balance = number_format(($opening_balance['balance'] + $fetch_pb['qty']) - $fetch_pbp['qty'],2,'.','');
?>	

<tr>
	<td colspan="8" style="text-align:center;"><b> Previous Due </b></td>
	<td style="text-align:right;"> <b> <?php echo number_format($previous_balance,2,'.',''); ?> </b></td>
</tr>

<tbody>

<?php 
## DROP TABLE IF EXISTS
$sql = $conn->prepare("DROP TABLE IF EXISTS `sl_temp` ");
$sql->execute();

## CREATE TABLE FOR >> CHALLAN DATA
$conn->exec("CREATE TABLE `sl_temp` (
SELECT 'debit' as type, `date`, `challan_no`, sum(`bag`) AS `qty`, sum(`weight`) AS `weight`, `operator`, 'From Supplier Challan' AS `truck_no`, `transport_id` FROM `supplier_challan` WHERE `transport_id` = '".$_GET['transport_id']."' AND `date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' GROUP BY `challan_no` ORDER BY `challan_no` );");

## PAYMENT DATA
$conn->exec("INSERT INTO `sl_temp` 
SELECT 'cradi' as type, `date`, `challan_no` , sum(`quantity`) AS `qty`, sum(`weight`) AS `weight`, `operator`, `truck_no`, `transport_id` FROM `transport_challan` WHERE `transport_id` = '".$_GET['transport_id']."' AND `date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' GROUP BY `challan_no` ORDER BY `challan_no` ");

## SELECT LEDGER
$count =1;
$total_quantity = 0;
$weight = 0;
$newtotal = 0;
$total_quantity2 = 0;
$weight2 = 0;
	
$qry = $conn->prepare("SELECT * FROM `sl_temp` WHERE `date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND `transport_id` = '".$_GET['transport_id']."'  AND `challan_no` <> '0' GROUP BY `challan_no` ORDER BY `date` ASC, `challan_no` ASC");
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=9> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_transport){ 
?>

<tr>
	<td style="text-align:center;"><?php print $count++; ?></td>
	<td style="text-align:left;"> <?php print date("d-m-Y",strtotime($result_transport['date'])); ?> </td>
	
	<?php 
	if($result_transport['type']=='debit'){ 
	?>
	<td style="text-align:center;"><a href="javascript:cash_memo2('<?php echo $result_transport['challan_no']; ?>');"> <?php echo $result_transport['challan_no']; ?> </a></td>
	<?php 
	}else{ 
	?>
	<td style="text-align:center;"><a href="javascript:cash_memo('<?php echo $result_transport['challan_no']; ?>');"> <?php echo $result_transport['challan_no']; ?> </a></td>
	<?php 
	}
	?>
	
	<td style="text-align:center;"><?php echo $result_transport['truck_no']; ?></td>
	
	<?php 
	if($result_transport['type']=='debit'){ 
	?>	
	
	<td style="text-align:right;"><?php print $d_qty = number_format($result_transport['qty'],2,'.',''); ?></td>	
    <td style="text-align:right;"><?php print $d_weight = number_format($result_transport['weight'],2,'.',''); ?></td>
	
	<td style="text-align:right;"><?php print $c_qty = 0; ?></td>	
    <td style="text-align:right;"><?php print $c_weight = 0; ?></td>
	
	<?php 
	}else{ 
	?>
	
	<td style="text-align:right;"><?php print $d_qty = 0; ?></td>	
    <td style="text-align:right;"><?php print $d_weight = 0; ?></td>
	
	<td style="text-align:right;"><?php print $c_qty = number_format($result_transport['qty'],2,'.',''); ?></td>	
    <td style="text-align:right;"><?php print $c_weight = number_format($result_transport['weight'],2,'.',''); ?></td>
	
	<?php 
	} 
	
	## Balance
	if($d_qty <> 0){ 
	  $dr = $d_qty;
	  $newdeposit = $dr;
	  $newtotal += $dr;
	}else{
	  $newdeposit = '';
	}
	
	if($c_qty <> 0){
	  $cr = $c_qty;
	  $newwithdrawl = $cr;
	  $newtotal -= $cr;
	}else{
	  $newwithdrawl = '';
	}
	?>
	
	<td style="text-align:right;"> <?php print number_format($newtotal + $previous_balance,2,'.',''); ?></td>
</tr>

<?php 
	$total_quantity += $d_qty; 
	$weight += $d_weight; 
	$total_quantity2 += $c_qty; 
	$weight2 += $c_weight; 

} // WHILE 
?>

<tr>
	<th colspan=4>TOTAL</th>				
	<th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($weight,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_quantity2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($weight2,2,'.',''); ?> </th>
	<th></th>
</tr>
  
</tbody>
</table> 

<?php } ?>

</body>
</html>