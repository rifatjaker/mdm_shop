<?php
	include("auth.php");	
	include("db.php"); 
	include("header.php");
	include("function.php");
	
	## NET ACCOUNTS
	$qry = $conn->prepare("SELECT A.*, date_format(A.`date`,'%d-%M-%Y') AS `mdate`, B.`name`, B.`address`, B.`mobile_no`, C.`username`, D.`company_name` 
	FROM `supplier_challan` A 
	LEFT JOIN `supplier_setup` B ON (A.`supplier_id` = B.`id`) 
	LEFT JOIN `admins` C ON (A.`operator` = C.`id`) 
	LEFT JOIN `transport_setup` D ON (A.`transport_id` = D.`id`) 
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
					<b> <u> মহাজন চালান </u></b>
				</div>
				
				<div class="col-sm-4 invoice-col">
					<u>হইতে</u>
					<address>
						<strong><?php print $fetch_inv_info['name']; ?></strong><br>
						<?php print $fetch_inv_info['address']; ?><br>
						Phone: <?php print $fetch_inv_info['mobile_no']; ?><br>
						<b> ট্রান্সপোর্ট: <?php print $fetch_inv_info['company_name']; ?></b><br>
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
					<b>Invoice: <?php print $fetch_inv_info['challan_no']; ?></b><br>
					<b>Operator: <?php print $fetch_inv_info['username']; ?></b><br>
					<b>পেমেন্ট সময়: <?php print $fetch_inv_info['particular']; ?></b>
				</div>
				<!-- /.col -->
			</div>
			<!-- /.row -->
			
			<style>
				#cart tr td { border:1px solid #CCCCCC; !important; font-size:12px; }
				#cart tr th { border:1px solid #CCCCCC; !important; font-size:12px; }
			</style>
			
			<!-- Table row -->
			<div class="row">
				<div class="col-xs-12 table-responsive">
					<table id="cart" class="table table-striped">
						<thead>
							<tr>
								<th>ক্রমিক নং</th>
								<th>পণ্যের নাম</th>
								<th>মার্কা</th>
								<th style="text-align:right;">সংখ্যা</th>
								<th style="text-align:right;">ওজন</th>
								<th style="text-align:right;">মূল্য / ধর</th>
								<th style="text-align:right;">মোট টাকা</th>
								<th style="text-align:right;">লেবার টাকা</th>
								<th style="text-align:right;">বস্তার টাকা</th>
								<th style="text-align:right;">সর্বমোট  টাকা</th>
							</tr>
						</thead>
						
						<tbody>
							<?php 
								$count = 1;	
								$total_bag = 0;
								$total_weight = 0;
								$total = 0;
								
								$qry = $conn->prepare("SELECT B.`product_name`, A.* FROM `supplier_challan` A LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) WHERE A.`challan_no` = '".$_GET['inv']."'ORDER BY B.`product_name` ASC ");
								$qry->execute();
								if($qry->rowCount()==0){
									print "<tr> <td colspan=5> No matching records found. </td> </tr>";	
								}
								$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
								foreach($fetch_list AS $result_product){ 
								?>
								
								<tr>
									<td><?php print $count++; ?></td>
									<td><?php print $result_product['product_name']; ?></td>
									<td><?php print $result_product['brand']; ?></td>
									<td style="text-align:right;"><?php print $result_product['bag']; ?></td>
									<td style="text-align:right;"><?php print number_format($result_product['weight'],2,'.',''); ?></td>
									<td style="text-align:right;"><?php print number_format($result_product['price'],2,'.',''); ?></td>
									<td style="text-align:right;"><?php print number_format($result_product['total_price'],2,'.',''); ?></td>
									<td style="text-align:right;"><?php print number_format($result_product['labour'],2,'.',''); ?></td>
									<td style="text-align:right;"><?php print number_format($result_product['bag_amount'],2,'.',''); ?></td>
									<td style="text-align:right;"><?php print $grand_total = number_format($result_product['total_price'] + $result_product['labour'] + $result_product['bag_amount'],2,'.','');?></td>
								</tr>
								
								<?php 
									$total_bag += $result_product['bag']; 
									$total_weight += $result_product['weight']; 
									$total += $grand_total; 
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
					
					<p class="text-muted well well-sm no-shadow" style="margin-top: 10px; color:black;">
						<b> কথায় : <?php print convert_number_to_words($total); ?> TK</b>
					</p>
				</div>
				
				<!-- /.col -->
				<div class="col-xs-6">
					<!--<p class="lead">Amount Due 2/22/2014</p>-->
					
					<div class="table-responsive">
						<table class="table">
							<tr>
								<th style="text-align:right;">মোট:</th>
								<td style="text-align:right;"><?php print number_format($total,2,'.',''); ?></td>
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