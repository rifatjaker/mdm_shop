<?php
include("auth.php");	
include("db.php"); 
include("header.php");
include("function.php");

## NET ACCOUNTS
$qry = $conn->prepare("SELECT A.*, date_format(A.`date`,'%d-%M-%Y') AS `mdate`, B.`name`, B.`address`, B.`mobile_no`, C.`company_name`, C.`proprietor_name`, D.`username` 
FROM `transport_challan` A 
LEFT JOIN `supplier_setup` B ON (A.`supplier_id` = B.`id`) 
LEFT JOIN `transport_setup` C ON (A.`transport_id` = C.`id`) 
LEFT JOIN `admins` D ON (A.`operator` = D.`id`) 
WHERE A.`challan_no` = '".$_GET['inv']."' ");
$qry->execute();
$fetch_inv_info = $qry->fetch(PDO::FETCH_ASSOC);
?>

<body> <!--onload="window.print();"-->
<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-xs-12">
        <h2 class="page-header">
          <i class="fa fa-globe"></i> <?php print $company; ?>
          <small class="pull-right">Date: <?php print $fetch_inv_info['mdate']; ?></small>
        </h2>
      </div>
      <!-- /.col -->
    </div>
    <!-- info row -->
    <div class="row invoice-info">
      <div style="text-align:center; font-size:16px; margin-bottom:15px; color:green;" class="col-sm-12 invoice-col">
		<b> <u> ট্রান্সপোর্ট চালান </u></b>
      </div>
	  
	  <div class="col-sm-4 invoice-col">
		<u>হইতে</u>
        <address>
          <strong><?php print $fetch_inv_info['company_name']; ?></strong><br>
		  <?php print $fetch_inv_info['proprietor_name']; ?><br>
          <b>A/c: <?php print $fetch_inv_info['name']; ?></b><br>
          Phone: <?php print $fetch_inv_info['mobile_no']; ?><br>
		  <b>মহাজনের চালান: <?php print $fetch_inv_info['order_challan']; ?></b>
        </address>
      </div>
      <!-- /.col -->
      <div class="col-sm-4 invoice-col">
        <u>নিকট</u>
        <address>
          <strong><?php print $company; ?></strong><br>
          <?php print $c_address; ?><br>
          Phone: <?php print $c_mobile; ?>
        </address>
      </div>
      <!-- /.col -->
      <div style="text-align:right;" class="col-sm-4 invoice-col">
        <b>চালান নং: <?php print $fetch_inv_info['challan_no']; ?></b><br>
		<b>ড্রাইভারের নাম	: <?php print $fetch_inv_info['driver']; ?></b><br>
		<b>ট্রাক নং: <?php print $fetch_inv_info['truck_no']; ?></b><br>
		<b>Operator: <?php print $fetch_inv_info['username']; ?></b>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->

<style>
.table tr { font-size:12px; font-family: verdana; }
</style>
	
<!-- Table row -->
<div class="row">
<div class="col-xs-12 table-responsive">

<table class="table table-striped">
<thead>
<tr>
	<th>ক্রমিক নং</th>
	<th>পণ্যের নাম</th>
	<th style="text-align:right;">সংখ্যা / বস্তা</th>
	<th style="text-align:right;">ওজন</th>
</tr>
</thead>

<tbody>
<?php 
$count = 1;	
$total_bag = 0;
$total_weight = 0;

$qry = $conn->prepare("SELECT B.`product_name`, A.* 
FROM `transport_challan` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
WHERE A.`challan_no` = '".$_GET['inv']."'ORDER BY B.`product_name` ASC ");
$qry->execute();

if($qry->rowCount()==0){
	print "<tr> <td colspan=4> No matching records found. </td> </tr>";	
}

$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr>
	<td><?php print $count++; ?></td>
	<td><?php print $result_product['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['weight'],2,'.',''); ?></td>
</tr>
  
<?php 
	$total_bag += $result_product['quantity'];
	$total_weight += $result_product['weight'];
} 
?>  
  
  </tbody>
</table>
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->

    <div class="row">
      <!-- accepted payments column -->
      <div class="col-xs-6">
        <p class="lead"><b>মোট সংখ্যা: <?php print $total_bag; ?></b></p>
        <!--<img src="../../dist/img/credit/visa.png" alt="Visa">
        <img src="../../dist/img/credit/mastercard.png" alt="Mastercard">
        <img src="../../dist/img/credit/american-express.png" alt="American Express">
        <img src="../../dist/img/credit/paypal2.png" alt="Paypal">-->
		
		<?php 
		$total_fare = $fetch_inv_info['rent'] + $fetch_inv_info['delivery'] + $fetch_inv_info['scale']; 
		?>
		
        <p class="text-muted well well-sm no-shadow" style="margin-top: 10px; color:black;">
			<b> কথায় : <?php print convert_number_to_words($total_fare); ?> TK</b>
        </p>
	</div>
	
      <!-- /.col -->
      <div class="col-xs-6">
        <!--<p class="lead">Amount Due 2/22/2014</p>-->

        <div class="table-responsive">
          <table class="table">
            <tr>
              <th style="text-align:right;">ভাড়া:</th>
              <td style="text-align:right;"><?php print number_format($fetch_inv_info['rent'],2,'.',''); ?></td>
            </tr>
			
			<tr>
              <th style="text-align:right;">ডেলিভারি:</th>
              <td style="text-align:right;"><?php print number_format($fetch_inv_info['delivery'],2,'.',''); ?></td>
            </tr>
			
			<tr>
              <th style="text-align:right;">স্কেল:</th>
              <td style="text-align:right;"><?php print number_format($fetch_inv_info['scale'],2,'.',''); ?></td>
            </tr>
			
			<tr>
              <th style="text-align:right;">মোট ভাড়া:</th>
              <th style="text-align:right;"><?php print number_format($total_fare,2,'.',''); ?></th>
            </tr>
          </table>
        </div>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>
<!-- ./wrapper -->
</body>
</html>