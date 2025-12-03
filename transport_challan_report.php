<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<?php include("clean.php"); ?>

<html>
<meta charset="UTF-8">
<head>
<title>ট্রান্সপোর্ট চালান রিপোর্ট </title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="icon" type="image/png" href="favicon.ico"/>

<style>
body{
	margin:5px;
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
if(!empty($_GET['date']) && !empty($_GET['to'])){ 

if(!empty($_GET['transport_id'])){
	
	$qry = $conn->prepare("SELECT CONCAT(`company_name`,', ',`proprietor_name`,' - ',`mobile_no`) AS `name` FROM `transport_setup` WHERE `id` = '".clean($_GET['transport_id'])."' ");
	$qry->execute();
	$result_transport = $qry->fetch(PDO::FETCH_ASSOC);
}

if(!empty($_GET['product_id'])){
	
	$qry = $conn->prepare("SELECT * FROM `product_setup` WHERE `id` = '".clean($_GET['product_id'])."' ");
	$qry->execute();
	$result_porduct = $qry->fetch(PDO::FETCH_ASSOC);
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
	<th style="text-align:center; font-size:18px;"> ট্রান্সপোর্ট চালান রিপোর্ট </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($_GET['date'])); ?> To: <?php print date("d-M-Y",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
   <th align="center" style="font-size:14px;"> গোডাউনে নাম : <?php if(!empty($_GET['godown'])){ print $_GET['godown']; }else{ print "সকল গোডাউন"; } ?> | ট্রান্সপোর্টের নাম : <?php if(!empty($result_transport['name'])){ print $result_transport['name']; }else{ print "সকল ট্রান্সপোর্ট"; } ?> | পণ্যের নাম : <?php if(!empty($result_porduct['product_name'])){ print $result_porduct['product_name']; }else{ print "সকল পণ্য"; } ?></th>
</tr>

</table>


<table id="table" class="table table-hover table-condensed table-striped table-bordered">

<thead>
<tr>
	<th style="text-align:center;">SL</th>
	<th style="text-align:center;">তারিখ</th>
	<th style="text-align:center;">চালান নং</th>
	<th style="text-align:center;">ট্রাক নং</th>
	<th style="text-align:center;">ট্রান্সপোর্টের নাম</th>
	<th style="text-align:center;">গোডাউনে নাম</th>
	<th style="text-align:center;">পণ্যের নাম</th>
	<th style="text-align:center;">সংখ্যা</th>
	<th style="text-align:center;">চালান ওজন</th>
	<th style="text-align:center;">স্কেল ওজন</th>
	<th style="text-align:center;">দর</th>
	<th style="text-align:center;">মোট মূল্য</th>
	<th style="text-align:center;">ভাড়া </th>
	<th style="text-align:center;">ডেলিভারী </th>
	<th style="text-align:center;">স্কেল </th>
	<th style="text-align:center;">মোট খরচ</th>
	<th style="text-align:center;">চালান খরচ</th>
	<th style="text-align:center;">গড় মূল্য</th>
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
$total_quantity = 0;
$total_weight = 0;
$scale_weight = 0;
$grand_price = 0;
$rent = 0;
$delivery = 0;
$scale = 0;
$total_fare2 = 0;
$challan_cost2 = 0;

if(!empty($_GET['godown']) && !empty($_GET['transport_id']) && !empty($_GET['product_id'])){
	
	$qry = $conn->prepare("SELECT A.*, B.`company_name`, C.`product_name` 
	
	FROM `transport_challan` A 
	LEFT JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 
	LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 
	
	WHERE A.`date` BETWEEN '".clean($_GET['date'])."' AND '".clean($_GET['to'])."' AND A.`transport_id` = '".clean($_GET['transport_id'])."' AND A.`godown` = '".clean($_GET['godown'])."' AND A.`product_id` = '".clean($_GET['product_id'])."' AND A.`challan_no` <> '0' 
	
	ORDER BY A.`date` ASC, A.`challan_no` ASC");
	
	
}else if(empty($_GET['godown']) && !empty($_GET['transport_id']) && empty($_GET['product_id'])){
	
	$qry = $conn->prepare("SELECT A.*, B.`company_name`, C.`product_name` 
	
	FROM `transport_challan` A 
	LEFT JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 
	LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 
	
	WHERE A.`date` BETWEEN '".clean($_GET['date'])."' AND '".clean($_GET['to'])."' AND A.`transport_id` = '".clean($_GET['transport_id'])."' AND A.`challan_no` <> '0' 
	
	ORDER BY A.`date` ASC, A.`challan_no` ASC");
	
	
}else if(empty($_GET['godown']) && empty($_GET['transport_id']) && !empty($_GET['product_id'])){
	
	$qry = $conn->prepare("SELECT A.*, B.`company_name`, C.`product_name` 
	
	FROM `transport_challan` A 
	LEFT JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 
	LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 
	
	WHERE A.`date` BETWEEN '".clean($_GET['date'])."' AND '".clean($_GET['to'])."' AND A.`product_id` = '".clean($_GET['product_id'])."' AND A.`challan_no` <> '0' 
	
	ORDER BY A.`date` ASC, A.`challan_no` ASC");
	
	
}else if(!empty($_GET['godown']) && !empty($_GET['transport_id']) && empty($_GET['product_id'])){
	
	$qry = $conn->prepare("SELECT A.*, B.`company_name`, C.`product_name` 
	
	FROM `transport_challan` A 
	LEFT JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 
	LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 
	
	WHERE A.`date` BETWEEN '".clean($_GET['date'])."' AND '".clean($_GET['to'])."' AND A.`transport_id` = '".clean($_GET['transport_id'])."' AND A.`godown` = '".clean($_GET['godown'])."' AND A.`challan_no` <> '0' 
	
	ORDER BY A.`date` ASC, A.`challan_no` ASC");
	
	
}else if(empty($_GET['godown']) && !empty($_GET['transport_id']) && !empty($_GET['product_id'])){
	
	$qry = $conn->prepare("SELECT A.*, B.`company_name`, C.`product_name` 
	
	FROM `transport_challan` A 
	LEFT JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 
	LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 
	
	WHERE A.`date` BETWEEN '".clean($_GET['date'])."' AND '".clean($_GET['to'])."' AND A.`transport_id` = '".clean($_GET['transport_id'])."' AND A.`product_id` = '".clean($_GET['product_id'])."' AND A.`challan_no` <> '0' 
	
	ORDER BY A.`date` ASC, A.`challan_no` ASC");
	
	
}else if(!empty($_GET['godown']) && empty($_GET['transport_id']) && empty($_GET['product_id'])){
	
	$qry = $conn->prepare("SELECT A.*, B.`company_name`, C.`product_name` 
	
	FROM `transport_challan` A 
	LEFT JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 
	LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 
	
	WHERE A.`date` BETWEEN '".clean($_GET['date'])."' AND '".clean($_GET['to'])."' AND A.`godown` = '".clean($_GET['godown'])."' AND A.`challan_no` <> '0' 
	
	ORDER BY A.`date` ASC, A.`challan_no` ASC");
	
	
}else{ 

	$qry = $conn->prepare("SELECT A.*, B.`company_name`, C.`product_name` 
	FROM `transport_challan` A 
	LEFT JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 
	LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 
	
	WHERE A.`date` BETWEEN '".clean($_GET['date'])."' AND '".clean($_GET['to'])."' AND A.`challan_no` <> '0' 
	
	ORDER BY A.`date` ASC, A.`challan_no` ASC");

}

$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=18> No matching records found. </td> </tr>";	
}

$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_transport){ 
?>

<tr>
	<td style="text-align:center;"><?php print $count++; ?></td>
	<td style="text-align:left; white-space:nowrap;"> <?php print date("d-m-Y",strtotime($result_transport['date'])); ?> </td>
	<td style="text-align:center;"><a href="javascript:cash_memo('<?php echo $result_transport['challan_no']; ?>');"> <?php echo $result_transport['challan_no']; ?> </a></td>
	<td style="text-align:left;"><?php echo $result_transport['truck_no']; ?></td>
	<td style="text-align:left;"><?php echo $result_transport['company_name']; ?></td>
	<td style="text-align:left;"><?php echo $result_transport['godown']; ?></td>
	<td style="text-align:left;"><?php echo $result_transport['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_transport['quantity'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_transport['weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_transport['scale_weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_transport['challan_rate'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print $total_price = number_format($result_transport['total_rate'],2,'.',''); ?></td>	
	<td style="text-align:right; color:red;"><?php print number_format($result_transport['rent'],2,'.',''); ?></td>
	<td style="text-align:right; color:red;"><?php print number_format($result_transport['delivery'],2,'.',''); ?></td>
	<td style="text-align:right; color:red;"><?php print number_format($result_transport['scale'],2,'.',''); ?></td>
	<td style="text-align:right; color:red;"><?php print $total_fare = number_format($result_transport['rent'] + $result_transport['delivery'] + $result_transport['scale'],2,'.',''); ?></td>
	<td style="text-align:right; color:red;"><?php print $challan_cost = number_format($total_price + $total_fare,2,'.',''); ?></td>
	<td style="text-align:right; color:red;"><?php print number_format($challan_cost / $result_transport['weight'],2,'.',''); ?></td>
</tr>

<?php 
	$total_quantity += $result_transport['quantity'];
	$total_weight += $result_transport['weight'];
	$scale_weight += $result_transport['scale_weight'];
	$grand_price += $total_price;	
	$rent += $result_transport['rent']; 
	$delivery += $result_transport['delivery']; 
	$scale += $result_transport['scale']; 
	$total_fare2 += $total_fare;
	$challan_cost2 += $challan_cost;	

} // WHILE 
?>

<tr>
	<th colspan="7">TOTAL</th>				
	<th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_weight,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($scale_weight,2,'.',''); ?> </th>
	<th></th>
	<th style="text-align:right;"><?php print number_format($grand_price,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($rent,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($delivery,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($scale,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_fare2,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($challan_cost2,2,'.',''); ?> </th>
	<th style="text-align:right;"></th>
</tr>
  
</tbody>
</table> 

<?php } ?>

</body>
</html>