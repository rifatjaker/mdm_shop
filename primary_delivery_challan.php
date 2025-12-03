<?php
include("auth.php");	
include("db.php"); 
include("header.php");
include("function.php");

## NET ACCOUNTS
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
//end
?>

<style>
table {
  font-family: verdana;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #b5b5b5;
  text-align: left;
  padding: 8px;
}

.alignright {
	float: right;
   
}
p {
-webkit-text-decoration-line: overline; /* Safari */
   text-decoration-line: overline; 
}
.line {
  font-size: 22px;
}
.solid {
    border: 1px solid;

}
th,td.f{
  border:none;
  font-size: 14px;
}

</style>

<body>
<br>
<div class="container">
   
<div class="row">
	<div class="col-sm-12">
		<h2><img src="logo.jpeg" width="40" /><b class="line"> ক্যাশ মেমো</b></h2>
            
		<div class="row invoice-info">
		  
			<div style="border:1px solid; height:200px; padding-top:5px;" class="col-sm-4 invoice-col">
			  <u>প্রেরক</u>
				<address>
				<strong><?php print $company; ?></strong><br>
				<?php print $c_address; ?><br>
				Phone: <?php print $c_mobile; ?><br>
			  </address>
			</div>
		  
			<div style="border:1px solid; height:200px; padding-top:5px;" class="col-sm-4 invoice-col">
			  <u>প্রাপক</u>
			  <?php 
				if($fetch_inv_info['buyer_type'] == 'Customer'){
			  ?>	
				  <address>
					<strong><?php print $fetch_inv_info['name']; ?></strong><br>
				<?php print $fetch_inv_info['address']; ?><br>
					Phone: <?php print $fetch_inv_info['mobile_no']; ?><br>
				  </address>
			  <?php
				}else{
			  ?>	
			  <address>
					<strong><?php print $fetch_inv_info['sup_name']; ?></strong><br>
				<?php print $fetch_inv_info['sup_address']; ?><br>
					Phone: <?php print $fetch_inv_info['sup_mobile_no']; ?><br>
				  </address>
			  <?php
				}
			  ?>	
			  <br />
			  <b> বিবরণ :</b> <?php print $fetch_inv_info['particular2']; ?></p>
			</div>
			<!-- /.col -->
		  
			<div style="border:1px solid; height:200px; padding-top:5px;" class="col-sm-4 invoice-col">
			  <u>চালান তথ্য </u>
			  <br>
			  <b>চালান নং: <?php print $fetch_inv_info['challan_no']; ?></b><br>
			  <b>তারিখ: <?php print $fetch_inv_info['mdate']; ?></b><br />
			  <b>সময়: <?php print $fetch_inv_info['time']; ?></b><br />
				ড্রাইভারের নাম: <b><?php $di_ex = explode("@",$fetch_inv_info['particular']); print $di_ex[0]; ?></b><br>
				ডেলিভারি ম্যান: <b><?php print $fetch_inv_info['delivery_man']; ?></b><br>
				ট্রাক নং: <b><?php if(!empty($di_ex[1])){ print $di_ex[1]; } ?></b><br>
				Operator: <b><?php print $fetch_inv_info['username']; ?></b>
			</div>
			<!-- /.col -->
		</div>
	
		<table>
			<tr>
				<th style="border:none;">Sl</th>
				<th style="border:none;">পণ্যের নাম</th>
				<th style="text-align: right;" class="f">বিক্রয় সংখ্যা</th>
				<th style="text-align: right;" class="f">বিক্রয় কেজি</th>
				<th style="text-align: right;" class="f">প্রতি কেজি</th>
				<th style="text-align:right;">মোট মূল্য</th>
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
				<td class="f"><?php print $count++; ?></td>
				<td class="f"><?php print $result_product['product_name']; ?></td>
				<td class="f" style="text-align:right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>
				<td class="f" style="text-align:right;"><?php print number_format($result_product['weight'],2,'.',''); ?></td>
				<td class="f" style="text-align:right;"><?php print number_format($result_product['price'],2,'.','') ?></td>
				<td class="f" style="text-align:right;"><?php print number_format($result_product['total_value'],2,'.','') ?></td>
			</tr>
		  
		<?php 
			$total_weight += $result_product['weight'];
			$total_bag += $result_product['quantity']; 
		} 
		?>  
		</table> 
				
		<table>
			<tr>
				<td class="f"> <b>  মোট ওজন: <?php print $total_weight; ?> কেজি / মোট সংখ্যা: <?php print $total_bag; ?> বস্তা</b> <br /></td>
				<td class="f" style="text-align: right;" > <b>ইনভয়েস টাকা:</b> </td>
				<td class="f" style="text-align: right;" ><?php print number_format($fetch_inv_info['invoice_amount'],2,'.',','); ?></td>
			</tr>
			
			<tr>
				<td colspan="2" class="f" style="text-align: right;" > <b>পূর্বের বকেয়া:</b> </td>
				<td class="f" style="text-align: right;" ><?php print number_format($fetch_inv_info['previous_balance'],2,'.',','); ?></td>
			</tr>

			<tr>
				<td colspan="2" class="f" style="text-align: right;"> <b>মোট টাকা:</b> </td>
				<td class="f" style="text-align: right;"><?php print number_format($fetch_inv_info['sub_total'],2,'.',','); ?></td>
			</tr>

			<tr>
				<th colspan="2" class="f" style="text-align: right;">লেবার খরচ:</th>
				<td class="f" style="text-align: right;"><?php print number_format($fetch_inv_info['labour'],2,'.',','); ?></td>
			</tr>

			<tr>
				<td colspan="2" class="f" style="text-align: right;"> <b>সর্বমোট:</b> </td>
				<td class="f" style="text-align: right;" ><?php print number_format($fetch_inv_info['net_total'],2,'.',','); ?></td>
			</tr>

			<tr>
				<td colspan="2" class="f" style="text-align: right;"> <b>জমা:</b> </td>
				<td class="f" style="text-align: right;" ><?php print number_format($fetch_inv_info['receive'],2,'.',','); ?></td>
			</tr>

			<tr>
				<td colspan="2" class="f" style="text-align: right;"> <b>বাকি:</b> </td>
				<td class="f" style="text-align: right;" ><?php print number_format($fetch_inv_info['due'],2,'.',','); ?></td>
			</tr>
			
			<tr>
				<td colspan="3" class="f" style="border:none; font-size:11px;">
					<?php 
						if(!empty($total_bag)){ 
					?>		
						<font size="2"><b> কথায় : <?php print convert_number_to_words($fetch_inv_info['invoice_amount']); ?> TK</b></font>
					<?php 
						}else{ 
					?>
							<font size="2">	<b> কথায় : <?php print convert_number_to_words($fetch_inv_info['receive']); ?> TK</b></font>
					<?php 
						} 
					?>	 
				</td>
			</tr>
		</table>
				
		<table>
			<tr>
				<th style="border:none;" rowspan="2" > <br> <br><br>  <p> <b> ক্রেতার স্বাক্ষর</b></p> </th>
				<th style="border:none;" rowspan="2"> <br> <br><br>  <p> <b> ম্যানেজার স্বাক্ষর</b></p> </th>
			</tr> 
		</table>
	</div>

    </div>
</div>
<br>
</body>
</html>