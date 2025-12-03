<?php
include('auth.php');
include('db.php'); 
?>

<style type="text/css">
a{
text-decoration:none;
}
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
	<th style="text-align:center;">SL</th>				  
	<th style="text-align:center;">গোডাউনে নাম (হইতে)</th>
	<th style="text-align:center;">গোডাউনে নাম (পর্যন্ত)</th>
	<th style="text-align:center;">পণ্যের নাম</th>
	<th style="text-align:center;">সংখ্যা</th>
	<th style="text-align:center;">ওজন</th>
	<th style="text-align:center;">তারিখ</th>
	<th style="text-align:center;">এডিট/ডিলিট</th>
</tr>
</thead>
<tbody>
<?php 
$count = 1;	
$total_quantity = 0;
$total_w = 0;

// query
$qry = $conn->prepare("SELECT A.*, B.`product_name` 

FROM `godown_to_godown_transfer` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 

WHERE A.date='".date("Y-m-d")."' ORDER BY A.`id` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_g2g){ 
?>
<tr>
	<td><?php print $count++; ?></td>
	<td style="text-align:left;"><?php print $result_g2g['godown']; ?></td>
	<td style="text-align:left;"><?php print $result_g2g['godown2']; ?></td>
	<td style="text-align:left;"><?php print $result_g2g['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_g2g['quantity'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_g2g['weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print date("d-m-Y",strtotime($result_g2g['date'])); ?></td>
	
	<td style="text-align:center;">
		<a title="Delete" class="btn btn-danger btn-xs" href="javascript:delete_g2gt_cart('<?php print $result_g2g['id']; ?>','<?php print $result_g2g['product_name']; ?>','<?php print $result_g2g['quantity']; ?>');">
			<i class="fa fa-trash"></i>
		</a>
		&nbsp; &nbsp;
		<a title="Edit" class="btn btn-primary btn-xs"  href="godown_to_godown_transfer.php?id=<?php print $result_g2g['id']; ?>">
			<i class="fa fa-external-link-square"></i>
		</a>	
	</td> 
</tr>
<?php 
	$total_quantity += $result_g2g['quantity']; 
	$total_w += $result_g2g['weight']; 
} // WHILE 
?>
<tr>
	<th style="text-align:right;" colspan="4">TOTAL: </th>				
	<th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_w,2,'.',''); ?> </th>
	<th></th>
	<th></th>
	<th></th>
</tr>
</tbody> 
</table>