<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<html>
<meta charset="UTF-8">
<head>
<title>ট্রান্সপোর্ট আয় - ব্যয় </title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="icon" type="image/png" href="favicon.ico"/>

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
</style>

<script>
function cash_memo(data){
window.open('transport_challan_print.php?inv='+data,'Transport Challan Invoice Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}

function cash_memo2(data){
window.open('cost_voucher.php?memo_id='+data,'Other Invoice Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}	
</script>

</head>

<body>
<div class="container-fluid">

<?php 
if(!empty($_GET['date']) && !empty($_GET['to']) && !empty($_GET['truck_no'])){ 
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;"> ট্রান্সপোর্ট আয় - ব্যয় রিপোর্ট </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($_GET['date'])); ?> To: <?php print date("d-M-Y",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
   <th align="center" style="font-size:14px;"> ট্রাকের নাম : <?php print $_GET['truck_no']; ?></th>
</tr>

</table>


<table id="table" class="table table-hover table-condensed table-striped table-bordered">

<thead>
<tr>
  <th style="text-align:center;">SL</th>
  <th style="text-align:center;">তারিখ</th>
  <th style="text-align:center;">চালান নং</th>
  <th style="text-align:center;">বিবরণ</th>
  <th style="text-align:center;">জমা </th>
  <th style="text-align:center;">খরচ</th>
  <th style="text-align:center;">ব্যালান্স</th>
</tr> 
</thead>

<?php
$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['date'])));

$qry_sc = $conn->prepare("SELECT sum(`rent`) AS `debit` FROM `transport_challan` WHERE `truck_no` = '".$_GET['truck_no']."' AND `date` BETWEEN '".$mws_define_date."' AND '".$pdate."' ");
$qry_sc->execute();
$fetch_pb = $qry_sc->fetch(PDO::FETCH_ASSOC);

$qry_tc = $conn->prepare("SELECT (sum(`ot_khoroj`) - sum(`ot_joma`)) AS `credit` FROM `o_joma` WHERE `reason` = '".$_GET['truck_no']."' AND `eng_date` BETWEEN '".$mws_define_date."' AND '".$pdate."' ");
$qry_tc->execute();
$fetch_pbp = $qry_tc->fetch(PDO::FETCH_ASSOC);

$previous_balance = number_format($fetch_pb['debit'] - $fetch_pbp['credit'],2,'.','');
?>	

<tr>
	<td colspan="6" style="text-align:center;"><b> সাবেক </b></td>
	<td style="text-align:right;"> <b> <?php echo number_format($previous_balance,2,'.',','); ?> </b></td>
</tr>

<tbody>

<?php 
## DROP TABLE IF EXISTS
$sql = $conn->prepare("DROP TABLE IF EXISTS `sl_temp` ");
$sql->execute();

## CREATE TABLE FOR >> CHALLAN DATA
$conn->exec("CREATE TABLE `sl_temp` (
SELECT 'debit' as type, `date`, `challan_no`, sum(`rent`) AS `debit_tk`, `operator`, `driver` FROM `transport_challan` WHERE `truck_no` = '".$_GET['truck_no']."' AND `date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' GROUP BY `challan_no` ORDER BY `challan_no` );");

## RETURN DATA
$conn->exec("INSERT INTO `sl_temp` 
SELECT 'debit' as type, `eng_date`, `id`, sum(`ot_joma`) AS `debit_tk`, `poster`, `marfot` FROM `o_joma` WHERE `reason` = '".$_GET['truck_no']."' AND `eng_date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND `o_status` = 'joma' GROUP BY `id` ORDER BY `id` ");

## PAYMENT DATA
$conn->exec("INSERT INTO `sl_temp` 
SELECT 'cradi' as type, `eng_date`, `id`, sum(`ot_khoroj`) AS `credit_tk`, `poster`, `marfot` FROM `o_joma` WHERE `reason` = '".$_GET['truck_no']."' AND `eng_date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND `o_status` = 'prodan' GROUP BY `id` ORDER BY `id` ");

## SELECT LEDGER
$count =1;
$total_debit_tk = 0; 
$total_credit_tk = 0;
$newtotal = 0;

## qry execute
$qry = $conn->prepare("SELECT * FROM `sl_temp` ORDER BY `date` ASC, `challan_no` ASC");
$qry->execute();

if($qry->rowCount()==0){
	print "<tr> <td colspan=9> No matching records found. </td> </tr>";	
}

$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_transport){ 
?>

<tr>
	<td style="text-align:center;"><?php print $count++; ?></td>
	<td style="text-align:left; white-space:nowrap;"> <?php print date("d-m-Y",strtotime($result_transport['date'])); ?> </td>
	
	<?php 
	if($result_transport['type']=='debit'){ 
	?>
	<td style="text-align:center;"><a href="javascript:cash_memo('<?php echo $result_transport['challan_no']; ?>');"> <?php echo $result_transport['challan_no']; ?> </a></td>
	<?php 
	}else{ 
	?>
	<td style="text-align:center;"><a href="javascript:cash_memo2('<?php echo $result_transport['challan_no']; ?>');"> <?php echo $result_transport['challan_no']; ?> </a></td>
	<?php 
	}
	?>
	

	<td style="text-align:left;"><?php echo $result_transport['driver']; ?></td>
	
	<?php 
	if($result_transport['type']=='debit'){ 
	?>	
	
	<td style="text-align:right;"><?php print $debit_tk = number_format($result_transport['debit_tk'],2,'.',''); ?></td>	
	<td style="text-align:right;"><?php print $credit_tk = 0; ?></td>	
	
	<?php 
	}else{ 
	?>

	<td style="text-align:right;"><?php print $debit_tk = 0; ?></td>	
	<td style="text-align:right;"><?php print $credit_tk = number_format($result_transport['debit_tk'],2,'.',''); ?></td>	
	
	<?php 
	} 
	
	## Balance
	if($debit_tk <> 0){ 
	  $dr = $debit_tk;
	  $newdeposit = $dr;
	  $newtotal += $dr;
	}else{
	  $newdeposit = '';
	}
	
	if($credit_tk <> 0){
	  $cr = $credit_tk;
	  $newwithdrawl = $cr;
	  $newtotal -= $cr;
	}else{
	  $newwithdrawl = '';
	}
	?>
	
	<td style="text-align:right;"> <?php print number_format($newtotal + $previous_balance,2,'.',','); ?></td>
</tr>

<?php 
	$total_debit_tk += $debit_tk; 
	$total_credit_tk += $credit_tk; 

} // WHILE 
?>

<tr>
	<th colspan=4>TOTAL</th>				
	<th style="text-align:right;"><?php print number_format($total_debit_tk,2,'.',','); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_credit_tk,2,'.',','); ?> </th>
	<th></th>
</tr>
  
</tbody>
</table> 

<?php } ?>

</body>
</html>