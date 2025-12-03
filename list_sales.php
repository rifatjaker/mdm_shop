<?php
include('auth.php');
include('db.php'); 
include("clean.php");

// invoice clause
$invoice_clause = (!empty($_GET['invoice'])) ? "A.challan_no='".clean($_GET['invoice'])."' " : "A.operator='".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND A.challan_no='0' ";
?>
<style>
a{
text-decoration:none;
}
#cart_table tr td { font-size:12px; font-family:verdana; border:1px solid #CCCCCC; !important; }
#cart_table tr th { font-size:12px; font-family:verdana; border:1px solid #CCCCCC; !important; }
</style>

<div class="table-responsive">
<table id="cart_table" class="table table-bordered table-striped">
<thead>
<tr>
	<th>Sl</th>
	<th>তারিখ</th>
	<th>পণ্যের নাম</th>
	<th>বিক্রয় কেজি</th>
	<th>বিক্রয় সংখ্যা</th>
	<th>প্রতি কেজি</th>
	<th>মোট মূল্য</th>
	<th>ডিলিট</th>
</tr>
</thead>
<tbody>
<?php 
$count = 1;	
$total_weight = 0;
$total_quantity = 0;
$total_value = 0;

// query
$qry = $conn->prepare("SELECT A.*, B.`product_name` 
FROM `info_primery_delivery` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
WHERE $invoice_clause ORDER BY B.`product_name` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>
<tr>
	<td><?php print $count++; ?></td>
	<td class="center"><?php print date("d-m-Y",strtotime($result_product['date'])); ?></td>
	<td class="center"><?php print $result_product['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['price'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['total_value'],2,'.',''); ?></td>
	
	<td style="text-align:center;"><a class="btn btn-danger btn-xs" href="javascript:delete_pe_cart('<?php print $result_product['id']; ?>','<?php print $result_product['product_name']; ?>','<?php print $result_product['quantity']; ?>','<?php print $result_product['product_id']; ?>','ps<?php print $result_product['product_id']; ?>','<?php print $result_product['godown']; ?>');">
	<i class="fa fa-trash"></i></a></td> 
</tr>
<?php 
$total_weight += $result_product['weight']; 
$total_quantity += $result_product['quantity']; 
$total_value += $result_product['total_value']; 

} // WHILE 
?>
<tr>
	<th colspan=3>সর্বমোট</th>
	<th style="text-align:right;"><?php print number_format($total_weight,2,'.',''); ?></th>
	<th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?></th>
	<th></th>
	<th style="text-align:right;"><?php print number_format($total_value,2,'.',''); ?></th>
	<th></th>
</tr>
</tbody> 
</table>	
</div>

<input type="hidden" id="cart_total" value="<?php print $total_value; ?>">