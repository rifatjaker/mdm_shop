<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<html>
<meta charset="UTF-8">
<head>
<title>ট্রান্সপোর্ট চালান  রিপোর্ট </title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="icon" type="image/png" href="favicon.ico"/>
<style>
body{
	margin:10px;
}	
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

</head>

<body>

<?php 
if(!empty($_GET['challan_no'])){ 

// query
$qry = $conn->prepare("SELECT A.*, date_format(A.`date`,'%d-%M-%Y') AS `mdate`, B.`name`, B.`address`, B.`mobile_no`, C.`company_name`, C.`proprietor_name`, D.`username` 

FROM `supplier_challan` A 
LEFT JOIN `supplier_setup` B ON (A.`supplier_id` = B.`id`) 
LEFT JOIN `transport_setup` C ON (A.`transport_id` = C.`id`) 
LEFT JOIN `admins` D ON (A.`operator` = D.`id`) 

WHERE A.`challan_no` = '".$_GET['challan_no']."' ");
$qry->execute();
$fetch_inv_info = $qry->fetch(PDO::FETCH_ASSOC);
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;"> মহাজনের চালান বিবরণ </th>
</tr>

<tr>
   <th align="center" style="font-size:14px;"> মহাজনের নাম  : <?php print $fetch_inv_info['name']; ?>, <?php print $fetch_inv_info['address']; ?>, <?php print $fetch_inv_info['mobile_no']; ?></th>
</tr>

<tr>
   <th align="center" style="font-size:14px;"> ট্রান্সপোর্টের নাম : <?php print $fetch_inv_info['company_name']; ?></th>
</tr>
</table>

<!-- transport qty -->
<table style="width:50%; float:left;" id="table" class="table table-hover table-condensed table-striped table-bordered">	
<thead>
<tr>
	<th style="text-align:center;" colspan="7"> ট্রান্সপোর্ট চালান </th>
</tr>
<tr>
  <th style="text-align:center;">SL</th>
  <th style="text-align:center;">তারিখ</th>
  <th style="text-align:center;">ট্রাক চালান</th>
  <th style="text-align:center;">ট্রাক নং</th>
  <th style="text-align:center;"> সংখ্যা</th>
  <th style="text-align:center;">চালান ওজন </th>
  <th style="text-align:center;">স্কেল ওজন </th>
  <th style="text-align:center;">গোডাউন</th>
</tr>
</thead>

<tbody>
<script>
function cash_memo(data){
window.open('transport_challan_print.php?inv='+data,'Invoice Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}	
</script>

<?php 
$count =1;
$net_quantity = 0;
$net_weight = 0;
$net_scale_weight = 0;

// date group
$date_qry = $conn->prepare("SELECT date FROM transport_challan WHERE `order_challan` = '".$_GET['challan_no']."' GROUP BY date ORDER BY date ASC");
$date_qry->execute();
$date_result = $date_qry->fetchAll(PDO::FETCH_ASSOC);
foreach($date_result AS $fetch_date_result){

// breakdown		
$total_quantity = 0;
$weight = 0;
$scale_weight = 0;

$qry = $conn->prepare("SELECT * FROM `transport_challan` WHERE `order_challan` = '".$_GET['challan_no']."' AND date = '".$fetch_date_result['date']."' ORDER BY `date` ASC ");
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=9> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_transport){ 
?>

<tr>
	<td style="text-align:center;"><?php print $count++; ?></td>
	<td style="text-align:left; white-space:nowrap;"><?php print date("d-m-Y",strtotime($result_transport['date'])); ?> </td>
	<td style="text-align:center;"><a href="javascript:cash_memo('<?php echo $result_transport['challan_no']; ?>');"><?php echo $result_transport['challan_no']; ?> </a></td>
	<td style="text-align:center;"><?php echo $result_transport['truck_no']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_transport['quantity'],2,'.',''); ?></td>	
    <td style="text-align:right;"><?php print number_format($result_transport['weight'],2,'.',''); ?></td>
    <td style="text-align:right;"><?php print number_format($result_transport['scale_weight'],2,'.',''); ?></td>
	<td style="text-align:center;"><?php echo $result_transport['godown']; ?></td>
</tr>

<?php 
	$total_quantity += $result_transport['quantity']; 
	$weight += $result_transport['weight']; 
	$scale_weight += $result_transport['scale_weight']; 

} // 2nd foreach 
?>

<tr>
	<th colspan="4"><?php print date("d-m-Y",strtotime($result_transport['date'])); ?> Total</th>				
	<th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($weight,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($scale_weight,2,'.',''); ?></th>
	<th style="text-align:right;"></th>
</tr>

<?php 
	$net_quantity += $total_quantity; 
	$net_weight += $weight; 
	$net_scale_weight += $scale_weight; 

} // 1st foreach 
?>

<tr>
	<td colspan="8"></td>
</tr>

<tr>
	<th colspan="4">Net Total</th>				
	<th style="text-align:right;"><?php print number_format($net_quantity,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($net_weight,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($net_scale_weight,2,'.',''); ?></th>
	<th style="text-align:right;"></th>
</tr>





<tr>
	<th style="text-align:center;" colspan="8"> চালান বিক্রয় </th>
</tr>

<?php 
$count_cs =1;
$total_quantity2 = 0;
$weight2 = 0;

$qry2 = $conn->prepare("SELECT * FROM `k_s_payment` WHERE `acc_name` = '".$_GET['challan_no']."' ORDER BY `pay_date` ASC ");
$qry2->execute();
if($qry2->rowCount()==0){
	print "<tr> <td colspan=9> No matching records found. </td> </tr>";	
}
$fetch_list2 = $qry2->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list2 AS $result_cs){ 
?>

<tr>
	<td style="text-align:center;"><?php print $count_cs++; ?></td>
	<td style="text-align:left;"> <?php print date("d-m-Y",strtotime($result_cs['pay_date'])); ?> </td>
	<td style="text-align:center;"><?php echo $result_cs['acc_name']; ?></td>
	<td style="text-align:center;"><?php echo $result_cs['marfot']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_cs['qty'],2,'.',''); ?></td>	
    <td style="text-align:right;"><?php print number_format($result_cs['weight'],2,'.',''); ?></td>
	<td colspan="2" style="text-align:center;"></td>
</tr>

<?php 
	$total_quantity2 += $result_cs['qty']; 
	$weight2 += $result_cs['weight']; 

} // WHILE ?>

<tr>
	  <th colspan="4">মোট</th>				
	  <th style="text-align:right;"><?php print number_format($total_quantity2,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($weight2,2,'.',''); ?> </th>
	  <th colspan="2" style="text-align:right;"></th>
</tr>

<tr>
	  <th colspan="4">মোট রেসিভড </th>				
	  <th style="text-align:right;"><?php print number_format($net_quantity + $total_quantity2,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($net_weight + $weight2,2,'.',''); ?> </th>
	  <th colspan="2" style="text-align:right;"></th>
</tr>

</tbody>
</table> 


<!-- order qty -->

<table style="width:48%; float:right;" id="table" class="table table-hover table-condensed table-striped table-bordered">
		
<thead>

<tr>
	<th style="text-align:center;" colspan="6"> অর্ডার চালান </th>
</tr>

<tr>
  <th style="text-align:center;">তারিখ</th>
  <th style="text-align:center;">চালান নং</th>
  <th style="text-align:center;">সংখ্যা</th>
  <th style="text-align:center;">ওজন </th>
  <th style="text-align:center;"> দর</th>
  <th style="text-align:center;">টাকা</th>
</tr>
</thead>

<tbody>
<script>
function cash_memo2(data){
window.open('challan_sales.php?inv='+data,'Supplier Challan Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}	
</script>
<?php 
$total_bag = 0;
$weight = 0;

$qry2 = $conn->prepare("SELECT * FROM `supplier_challan` WHERE `challan_no` = '".$_GET['challan_no']."' ORDER BY `date` ASC ");
$qry2->execute();
$fetch_sc = $qry2->fetch(PDO::FETCH_ASSOC);
?>

<tr>
	<td style="text-align:left;"> <?php print date("d-m-Y",strtotime($fetch_sc['date'])); ?> </td>
	<td style="text-align:center;"><a href="javascript:cash_memo2('<?php echo $fetch_sc['challan_no']; ?>');"> <?php echo $fetch_sc['challan_no']; ?> </a></td>
	<td style="text-align:right;"><?php print number_format($fetch_sc['bag'],2,'.',''); ?></td>	
    <td style="text-align:right;"><?php print number_format($fetch_sc['weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($fetch_sc['price'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print $net_challan_tk =  number_format($fetch_sc['total_price'] + $fetch_sc['labour'] + $fetch_sc['bag_amount'],2,'.',''); ?></td>
</tr>

<tr>
	<th style="text-align:center; color:green;" colspan="6"> মহাজন পেমেন্ট </th>
</tr>

<?php 
$total_total_pay = 0;

$sql3 = $conn->prepare("SELECT *, date_format(`pay_date`,'%d-%m-%Y') AS `date` FROM `k_s_payment` WHERE `marfot` LIKE '%".$_GET['challan_no']."%' ORDER BY `id` ASC "); 
$sql3->execute();
$select_payment = $sql3->fetchAll(PDO::FETCH_ASSOC);
foreach($select_payment AS $fetch_payment){
?>

<tr>
	<td style="text-align:left; color:green;"> <?php print date("d-m-Y",strtotime($fetch_payment['date'])); ?> </td>
	<td colspan="4" style="text-align:center; color:green;"> Payment </td>	
	<td style="text-align:right; color:green;"><?php print number_format($fetch_payment['total_pay'],2,'.',''); ?></td>
</tr>

<?php 
	$total_total_pay += $fetch_payment['total_pay']; 

} // WHILE ?>

<tr>
  <th>মোট পেমেন্ট</th>
  <th colspan="4"></th>	
  <th style="text-align:right;"><?php print number_format($total_total_pay,2,'.',''); ?> </th>
</tr>

<tr>
  <th>মোট বকেয়া</th>
  <th colspan="4"></th>	
  <th style="text-align:right; color:red;"><?php print number_format($net_challan_tk - $total_total_pay,2,'.',''); ?> </th>
</tr>

</tbody>
</table>

<?php } ?>

</html>