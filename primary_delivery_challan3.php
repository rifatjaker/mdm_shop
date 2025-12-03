<?php
include("auth.php");	
include("db.php"); 
include("header.php");
include("function.php");

$challan_no = (!empty($_GET['inv'])) ? $_GET['inv'] : '0';

## NET ACCOUNTS
$qry = $conn->prepare("SELECT A.*, date_format(A.`date`,'%d-%M-%Y') AS `mdate`, A.time, B.`name`, B.`address`, B.`mobile_no`, D.`username`, E.`name` AS `sup_name`, E.`address` AS `sup_address`, E.`mobile_no` AS `sup_mobile_no` 

FROM `info_primery_delivery` A 
LEFT JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 
LEFT JOIN `admins` D ON (A.`operator` = D.`id`) 
LEFT JOIN `supplier_setup` E ON (A.`customer_id` = E.`id`)

WHERE A.`challan_no` = '".$challan_no."' ");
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
            <h2><i class="fa fa-sun-o"></i><b class="line"> ট্রাক চালান</b></h2>
            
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
		<br>
		<b> বিবরণ :</b> <?php print $fetch_inv_info['particular2']; ?></b>
      </div>
      <!-- /.col -->
	  
      <div style="border:1px solid; height:200px; padding-top:5px;" style="text-align:right;" class="col-sm-4 invoice-col">
        <u>চালান তথ্য </u>
		<br />
		<b>চালান নং: <?php print $fetch_inv_info['challan_no']; ?></b><br />
		<b>তারিখ: <?php print $fetch_inv_info['mdate']; ?></b><br />
		<b>সময়: <?php print $fetch_inv_info['time']; ?></b><br />
			ড্রাইভারের নাম: <b><?php $di_ex = explode("@",$fetch_inv_info['particular']); print $di_ex[0]; ?></b><br>
			ডেলিভারি ম্যান: <b><?php print $fetch_inv_info['delivery_man']; ?></b><br>
		    ট্রাক নং: <b><?php print $di_ex[1]; ?></b><br>
		   Operator: <b><?php print $fetch_inv_info['username']; ?></b>
      </div>
      <!-- /.col -->
	  
</div>

<table style="width:100%;">
<tr>
	<th style="border:none;">Sl</th>
	<th style="border:none;">পণ্যের নাম</th>
	<th style="text-align: right;" class="f">সংখ্যা / বস্তা</th>
</tr>

<?php 
$count = 1;	
$total_bag = 0;

$qry = $conn->prepare("SELECT B.`product_name`, sum(A.`quantity`) AS `quantity`, (sum(`total_value`) / sum(A.`quantity`)) AS `price`, sum(`total_value`) AS `total_value` 
FROM `info_primery_delivery` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 

WHERE A.`challan_no` = '".$challan_no."' 
GROUP BY A.`product_id` 
ORDER BY B.`product_name` ASC ");
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=3> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr>
	<td class="f"><?php print $count++; ?></td>
	<td class="f"><?php print $result_product['product_name']; ?></td>
	<td class="f" style="text-align: right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>
</tr>
  
<?php 
$total_bag += $result_product['quantity']; 
}
?>
</table>

<table>
	<tr>
		<td class="f"><b>মোট সংখ্যা: <?php print $total_bag; ?> বস্তা</b> </td>
	</tr>
	
	<tr>
		<td class="f" style="text-align: left;"><b>ভাড়া: <?php print number_format($fetch_inv_info['fare'],2,'.',''); ?></b></td>
	</tr>
	
	<?php
	/*
	<tr>
		<td class="f" style="text-align: right;" > <b>লেবার খরচ: <?php print number_format($fetch_inv_info['labour'],2,'.',''); ?></b></td>
	</tr>
	*/
	?>
	
	<tr>
		<td class="f" style="border:none;"> <b>কথায় :<?php print convert_number_to_words($fetch_inv_info['fare']); ?> TK </b> </td>
	</tr>
</table>

<table>
	<tr>
	  <td style="border:none;" collapse="6" ><font size="2" >বিঃ দ্রঃ- হাইজ্যাক, আগুনে পোড়া, এক্সিডেন্ট বা লোডের আগে-পরে ডেমারেজ ও নিষিদ্ধ দ্রব্যের জন্য মিল মালিক দায়ী নহে। মালামাল সুষ্ঠুভাবে বুঝাইয়া দেওয়ার জন্য ড্রাইভার দায়ী থাকিবে।</font></td>
	</tr>
</table>

<table>
	<tr>
		<th style="border:none;" rowspan="2" colspan="2"> <br> <br><br> <center> <p> <b> ড্রাইভারের স্বাক্ষর</b></p> </center></th>
		<th style="border:none;" rowspan="2"colspan="2"> <br><br> <br><center><p><b>পক্ষে- রামপুর চিড়া, মুড়ি ও মা ডাল মিল</b></p> </center> </th>
		<th style="border:none;" rowspan="2"colspan="2"> <br><br> <br><center> <p> <b> গ্রহীতার স্বাক্ষর</b> </p></center> </th>
	</tr>
</table>

</div>
</div>
</div>

<br />
</body>
</html>