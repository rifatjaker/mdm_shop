<?php
include("auth.php");	
include("db.php"); 
include("header.php");
include("function.php");

// NET ACCOUNTS
$qry = $conn->prepare("SELECT A.*, date_format(A.`date`,'%d-%M-%Y') AS `mdate`, A.time, B.`name`, B.`address`, B.`mobile_no`, D.`username`, E.`name` AS `sup_name`, E.`address` AS `sup_address`, E.`mobile_no` AS `sup_mobile_no` 

FROM `info_primery_delivery` A 
LEFT JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 
LEFT JOIN `admins` D ON (A.`operator` = D.`id`) 
LEFT JOIN `supplier_setup` E ON (A.`customer_id` = E.`id`)

WHERE A.`challan_no` = '".$_GET['inv']."' ");
$qry->execute();
$fetch_inv_info = $qry->fetch(PDO::FETCH_ASSOC);

// check weight scale is available
if($fetch_inv_info['scale_weight'] == 0){
	print "<p><b style=\"color:red; text-align:center;\">Weight scale is missing.</b></p>";
	exit();
}
?>

<style>
body{
	font-family: verdana;
	font-size:13px;
}

#table tr td { border:1px solid; !important; }
#table tr th { border:1px solid; !important; }
.table tr th{ font-size:12px; font-family:verdana; font-weight:bold; }
.table tr td{ font-size:12px; font-family:verdana; font-weight:normal; }

@media print{    
	thead { display: table-header-group; }
	.no-print, .no-print *{ display: none !important; }
	a[href]:after { content: none !important; }
	
	/* DATA GRID ALIGN */
	.col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
		float: left;
	}
	.col-sm-12 { width: 100%; }
	.col-sm-11 { width: 91.66666667%; }
	.col-sm-10 { width: 83.33333333%; }
	.col-sm-9 { width: 75%; }
	.col-sm-8 { width: 66.66666667%; }
	.col-sm-7 { width: 58.33333333%; }
	.col-sm-6 { width: 50%; }
	.col-sm-5 { width: 41.66666667%; }
	.col-sm-4 { width: 33.33333333%; }
	.col-sm-3 { width: 25%; }
	.col-sm-2 { width: 22%; }
	.col-sm-1 { width: 8.33333333%; }
}

@page{
	size:auto;
}
</style>

<body>
<div class="container">
   
<br />   
   
<div class="row">
<div class="col-sm-12">

<div class="row">
	<div class="col-sm-6">
		<img src="logo.jpeg" width="100" />
	</div>
	<div class="col-sm-6 text-right">
		<strong><?php print $company2; ?></strong><br />
		<?php print $c_address; ?><br /> ফোন: <?php print $c_mobile; ?><br /> ইমেইল: <?php print $c_email; ?>
	</div>
</div>

<div class="row">
	<div class="col-sm-4 text-center">
		<hr style="border:1px solid;" />
	</div>
	<div class="col-sm-4 text-center">
		<b style="border:1px solid; padding:10px; font-size:18px;">ক্যাশ মেমো</b>
	</div>
	<div class="col-sm-4 text-center">
		<hr style="border:1px solid;" />
	</div>
</div>

<div class="row">
	<div class="col-sm-6 text-left">
		<u><b>ক্রেতার বিবরণ:</b></u>
		<?php if($fetch_inv_info['buyer_type'] == 'Customer'){ ?>	
			<address>
				<b><?php print $fetch_inv_info['name']; ?></b><br /> 
				<?php print $fetch_inv_info['address']; ?><br />
				ফোন: <?php print $fetch_inv_info['mobile_no']; ?><br />
			</address>
		<?php }else{ ?>	
			<address>
				<b><?php print $fetch_inv_info['sup_name']; ?></b><br />
				<?php print $fetch_inv_info['sup_address']; ?><br>
				ফোন: <?php print $fetch_inv_info['sup_mobile_no']; ?><br />
			</address>
		<?php } ?>	
		<br />
		<b> বিবরণ :</b> <?php print $fetch_inv_info['particular2']; ?></p>
	</div>
	<div class="col-sm-6 text-right">
		<table class="table table-condensed">
			<tr>
				<th style="text-align:right;">চালান নং: </th>
				<td style="text-align:right;"><?php print $fetch_inv_info['challan_no']; ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">তারিখ: </th>
				<td style="text-align:right;"><?php print $fetch_inv_info['mdate']; ?> @ <?php print $fetch_inv_info['time']; ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">ড্রাইভারের নাম: </th>
				<td style="text-align:right;"><?php $di_ex = explode("@",$fetch_inv_info['particular']); print $di_ex[0]; ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">ডেলিভারি ম্যান: </th>
				<td style="text-align:right;"><?php print $fetch_inv_info['delivery_man']; ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">ট্রাক নং: </th>
				<td style="text-align:right;"><?php if(!empty($di_ex[1])){ print $di_ex[1]; } ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">অপারেটর: </th>
				<td style="text-align:right;"><?php print $fetch_inv_info['username']; ?></td>
			</tr>
		</table>
	</div>
</div>
		
<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tr>
	<th style="text-align:center;">ক্রমিক নং</th>
	<th style="text-align:center;">পণ্যের নাম</th>
	<th style="text-align:center;">বিক্রয় সংখ্যা</th>
	<th style="text-align:center;">বিক্রয় কেজি</th>
	<th style="text-align:center;">দর (কেজি)</th>
	<th style="text-align:center;">মোট মূল্য</th>
</tr>
<?php 
$count = 1;	
$total_weight = 0;
$total_bag = 0;
$total = 0;

$qry = $conn->prepare("SELECT B.`product_name`, sum(A.`weight`) AS `weight`, sum(A.`quantity`) AS `quantity`, (sum(`total_value`) / sum(A.`weight`)) AS `price`, sum(`total_value`) AS `total_value` 
FROM `info_primery_delivery` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 

WHERE A.`challan_no` = '".$_GET['inv']."' GROUP BY A.`product_id` ORDER BY B.`product_name` ASC ");
$qry->execute();
if($qry->rowCount()==0){
print "<tr> <td colspan=5> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>
	<tr>
		<td style="text-align:center;"><?php print $count++; ?></td>
		<td style="text-align:left;"><?php print $result_product['product_name']; ?></td>
		<td style="text-align:right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>
		<td style="text-align:right;"><?php print number_format($result_product['weight'],2,'.',''); ?></td>
		<td style="text-align:right;"><?php print number_format($result_product['price'],2,'.','') ?></td>
		<td style="text-align:right;"><?php print number_format($result_product['total_value'],2,'.','') ?></td>
	</tr>
<?php 
	$total_weight += $result_product['weight'];
	$total_bag += $result_product['quantity']; 
} // foreach
?>  
</table> 

<div class="row">
	<div class="col-sm-8 text-left">
		<table class="table table-condensed">
			<tr>
				<th style="text-align:left;">মোট সংখ্যা: </th>
				<td style="text-align:left;"><?php print $total_bag; ?> বস্তা</td>
			</tr>
			<tr>
				<th style="text-align:left;">মোট ওজন: </th>
				<td style="text-align:left;"><?php print $total_weight; ?> কেজি</td>
			</tr>
			<tr>
				<th style="text-align:left;">ভাড়া: </th>
				<td style="text-align:left;"><?php print $fetch_inv_info['fare']; ?></td>
			</tr>
			<tr>
				<th colspan="2" style="text-align:left;">কথায়: 
					<?php if(!empty($total_bag)){ ?>		
						<b><?php print convert_number_to_words($fetch_inv_info['invoice_amount']); ?> টাকা</b>
					<?php }else{ ?>
						<b><?php print convert_number_to_words($fetch_inv_info['receive']); ?> টাকা</b>
					<?php } ?>
				</th>	
			</tr>
		</table>
	</div>
	<div class="col-sm-4">
		<table class="table table-condensed">
			<tr>
				<th style="text-align:right;">মোট মূল্য: </th>
				<td style="text-align:right;"><?php print number_format($fetch_inv_info['invoice_amount'],2,'.',','); ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">পূর্বের বকেয়া: </th>
				<td style="text-align:right;"><?php print number_format($fetch_inv_info['previous_balance'],2,'.',','); ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">লেবার খরচ: </th>
				<td style="text-align:right;"><?php print number_format($fetch_inv_info['labour'],2,'.',','); ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">সর্বমোট: </th>
				<td style="text-align:right;"><?php print number_format($fetch_inv_info['net_total'],2,'.',','); ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">জমা: </th>
				<td style="text-align:right;"><?php print number_format($fetch_inv_info['receive'],2,'.',','); ?></td>
			</tr>
			<tr>
				<th style="text-align:right;">বাকি: </th>
				<td style="text-align:right;"><?php print number_format($fetch_inv_info['due'],2,'.',','); ?></td>
			</tr>
		</table>
	</div>
</div>

<div class="row">
	<div class="col-sm-12 text-left">
		<p>বিঃ দ্রঃ- হাইজ্যাক, আগুনে পোড়া, এক্সিডেন্ট বা লোডের আগে-পরে ডেমারেজ ও নিষিদ্ধ দ্রব্যের জন্য মিল মালিক দায়ী নহে। মালামাল সুষ্ঠুভাবে বুঝাইয়া দেওয়ার জন্য ড্রাইভার দায়ী থাকিবে।</p>
	</div>
</div>

<br />

<div class="row">
	<div class="col-sm-4 text-left">
		<u><b>অপারেটরের স্বাক্ষর</b></u>
	</div>
	<div class="col-sm-4 text-center">
		<u><b>ম্যানেজারের স্বাক্ষর</b></u>
	</div>
	<div class="col-sm-4 text-right">
		<u><b>ক্রেতার স্বাক্ষর</b></u>
	</div>
</div>

<br />
<br />

</div>
</div>
<!-- /row -->

</div>
<!-- /container -->

</body>
</html>