<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<html>
<head>
<meta charset="UTF-8">
<title>মহাজন চালান  রিপোর্ট </title>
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

</head>

<body>
<div class="container">

<?php 
if(!empty($_GET['date']) && !empty($_GET['to'])){ 

if(!empty($_GET['supplier_id'])){
	
	$qry = $conn->prepare("SELECT CONCAT(`name`,', ',`address`,' - ',`mobile_no`) AS `name` FROM `supplier_setup` WHERE `id`= '".$_GET['supplier_id']."' ");
	$qry->execute();
	$result_supplier = $qry->fetch(PDO::FETCH_ASSOC);
}
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;"> মহাজন চালান  রিপোর্ট </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($_GET['date'])); ?> To: <?php print date("d-M-Y",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
   <th align="center" style="font-size:14px;"> মহাজনের নাম : <?php if(!empty($result_supplier['name'])){ print $result_supplier['name']; }else{ print "All Supplier"; } ?></th>
</tr>
</table>


<table class="table table-hover table-condensed table-striped table-bordered">
		
<thead>
	<tr>
	  <th style="text-align:center;">SL</th>
	  <th style="text-align:center;">তারিখ</th>
	  <th style="text-align:center;">চালান নং</th>
	  <th style="text-align:center;">মোট সংখ্যা</th>
	  <th style="text-align:center;">মোট ওজন</th>
	  <th style="text-align:center;">মোট টাকা</th>
	</tr>
</thead>
<script>
function cash_memo(data){
window.open('challan_sales.php?inv='+data,'Invoice Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}	
</script>
<tbody>

<?php 
$count =1;
$total_quantity = 0;
$total_weight = 0;
$total_tk = 0;

if(!empty($_GET['supplier_id'])){ // For single supplier
	
$qry = $conn->prepare("SELECT sum(`bag`) AS `bag`, sum(`weight`) AS `weight`, sum(`total_price`) AS `total_price`, `challan_no`, `date` FROM `supplier_challan` WHERE `supplier_id` = '".$_GET['supplier_id']."' AND `date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND `challan_no` <> '0' GROUP BY `challan_no` ORDER BY `date` ASC, `challan_no` ASC");
	
}else{ // For All supplier

$qry = $conn->prepare("SELECT sum(`bag`) AS `bag`, sum(`weight`) AS `weight`, sum(`total_price`) AS `total_price`, `challan_no`, `date` FROM `supplier_challan` WHERE `date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND `challan_no` <> '0' GROUP BY `challan_no` ORDER BY `date` ASC, `challan_no` ASC");

}
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=6> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_supplier){ 
?>

<tr>
	<td style="text-align:center;"><?php print $count++; ?></td>
	<td style="text-align:left;"> <?php print date("d-m-Y",strtotime($result_supplier['date'])); ?> </td>
	<td style="text-align:center;"><a href="javascript:cash_memo('<?php echo $result_supplier['challan_no']; ?>');"> <?php echo $result_supplier['challan_no']; ?> </a></td>
	<td style="text-align:right;"><?php print number_format($result_supplier['bag'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_supplier['weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_supplier['total_price'],2,'.','') ?></td>		
</tr>

<?php 
	$total_quantity += $result_supplier['bag'];
	$total_weight += $result_supplier['weight'];	
	$total_tk += $result_supplier['total_price']; 

} // WHILE ?>

<tr>
	  <th colspan=3>TOTAL</th>				
	  <th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($total_weight,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($total_tk,2,'.',''); ?> </th>
  </tr>
  
</tbody>

</table> 

<?php } ?>

</body>
</html>