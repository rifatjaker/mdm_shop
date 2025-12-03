<?php
include("auth.php");	
include("db.php"); 
include("header.php");
include("function.php");
?>

<style>
table {
  font-family: arial, sans-serif;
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
}

</style>

<body> <!--onload="window.print();"-->
<div class="container">
   
    <div class="row">
        <div class="col-sm-12">

<?php
## GODOWN SEPERATE
$qry = $conn->prepare("SELECT * FROM `info_primery_delivery` WHERE `challan_no` = '".$_GET['inv']."' GROUP BY `godown` ORDER BY `godown` ASC ");
$qry->execute();
$fetch_glist = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_glist AS $result_glist){ 

## NET ACCOUNTS
$qry = $conn->prepare("SELECT A.*, date_format(A.`date`,'%d-%M-%Y') AS `mdate`, A.time, B.`name`, B.`address`, B.`mobile_no`, D.`username`, E.`name` AS `sup_name`, E.`address` AS `sup_address`, E.`mobile_no` AS `sup_mobile_no` 

FROM `info_primery_delivery` A 
LEFT JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 
LEFT JOIN `admins` D ON (A.`operator` = D.`id`) 
LEFT JOIN `supplier_setup` E ON (A.`customer_id` = E.`id`)

WHERE A.`challan_no` = '".$_GET['inv']."' ");
$qry->execute();
$fetch_inv_info = $qry->fetch(PDO::FETCH_ASSOC);
?>

  <!-- Main content -->
	
    <!-- info row -->
    <div class="row invoice-info">
    <h2><i class="fa fa-sun-o"></i><b class="line"> ডেলিভারি অর্ডার - <?php print $result_glist['godown']; ?></b></h2>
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
      </div>
      <!-- /.col -->
	  
      <div style="border:1px solid; height:200px; padding-top:5px;" class="col-sm-4 invoice-col">
        <u>চালান তথ্য </u>
		<br>
		<b>চালান নং: <?php print $fetch_inv_info['challan_no']; ?></b><br>
		<b>তারিখ: <?php print $fetch_inv_info['mdate']; ?></b><br>
		<b>সময়: <?php print $fetch_inv_info['time']; ?></b><br />
     ড্রাইভারের নাম: <b><?php $di_ex = explode("@",$fetch_inv_info['particular']); print $di_ex[0]; ?></b><br>
     ডেলিভারি ম্যান: <b><?php print $fetch_inv_info['delivery_man']; ?></b><br>
		ট্রাক নং: <b><?php print $di_ex[1]; ?></b><br>
		Operator: <b><?php print $fetch_inv_info['username']; ?></b>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
	
<!-- Table row -->
<div class="row">
<div class="col-xs-12 table-responsive">

<table>
<thead>
	<tr>
		<th class="f">SL</th>
		<th class="f">পণ্যের নাম</th>
		<th class="f" style="text-align:right;">সংখ্যা  / বস্তা</th>
		<th class="f" style="text-align:right;">গোডাউন</th>
	</tr>
</thead>

<?php 
$count = 1;	
$total_bag = 0;

$qry = $conn->prepare("SELECT B.`product_name`, A.* FROM `info_primery_delivery` A LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) WHERE A.`challan_no` = '".$_GET['inv']."' AND A.`godown` = '".$result_glist['godown']."' ORDER BY B.`product_name` ASC ");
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
	<td class="f" style="text-align:right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>
	<td class="f" style="text-align:right;"><?php print $result_product['godown']; ?></td>
</tr>
  
<?php $total_bag += $result_product['quantity']; } ?>  
  

</table>

</div>
<!-- /.col -->
</div>
<!-- /.row -->

    <div class="row">
      <!-- accepted payments column -->
      <div class="col-xs-6">
       <b>  মোট সংখ্যা: <?php print $total_bag; ?> বস্তা</b>
        <!--<img src="../../dist/img/credit/visa.png" alt="Visa">
        <img src="../../dist/img/credit/mastercard.png" alt="Mastercard">
        <img src="../../dist/img/credit/american-express.png" alt="American Express">
        <img src="../../dist/img/credit/paypal2.png" alt="Paypal">-->
	</div>
	
    </div>
    <!-- /.row -->
            <table>
              <tr>
                  <th style="text-align:right;" style="border:none;" rowspan="2" > <br> <br><br>  <p> <b> ক্রেতার স্বাক্ষর</b></p> </th>
              </tr>
                    
            </table>
	

  <!-- /.content -->

<?php 
	} // end godown loop
?>  
  
  </div>

</div>
</div>
<!-- ./wrapper -->
</body>
</html>