<?php
require_once('auth.php');
include("db.php");
include("clean.php");
?>

<html>
<head>
<link rel="icon" type="image/png" href="favicon.ico"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Other Receive - Payment Ledger</title>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script type="text/javascript">
function ot_pay(iv){
	if(iv==''){
		alert("Please Insert Your Invoice Number");
	}else{
		window.open('cost_voucher.php?memo_id='+iv,'Cost Voucher','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=650,height=500');
	}	
}	

// sales
function sales(challan_no){
	window.open('primary_delivery_challan.php?inv='+challan_no,'Cash memo','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
}

// sales
function challan(challan_no){
	window.open('challan_sales.php?inv='+challan_no,'Purchase Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
}

// delete postion
function fn_delete_invoice(delete_id,delete_msg){
	
	var x = window.confirm("Are you sure to delete this data ?");
	if(x){
		
		// delete msg
		$.post("delete_msg_action.php", {delete_msg: delete_msg}, function(result){
			console.log("Delete is success!");
		});
		
		// location redirect
		window.location="other_in_cost_ledger_report.php?do=delete&confirm=yes&id="+delete_id;
  
	}else{
		// do nothing
	}
}
</script>
</head>
<body>
<?php
if(!empty($_GET['do']) and $_GET['do'] == 'delete' and !empty($_GET['confirm']) and $_GET['confirm'] == 'yes' and !empty($_GET['id'])){	
	
	$qry = $conn->prepare("DELETE FROM `o_joma` WHERE `id` = '".clean($_GET['id'])."' ");
	$qry->execute();
		
	if(!empty($_GET['bank_id'])){ 
		$qry = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id` = '".clean($_GET['bank_id'])."' "); 
		$qry->execute();
	}
	?>
	<script>
		alert('Other voucher data delete is successfully Done');
		location.replace('other_in_cost_ledger_report.php?other=<?php print $_GET['other']; ?>&startd=<?php print $_GET['startd']; ?>&endd=<?php print $_GET['endd']; ?>&search_area=<?php print $_GET['search_area']; ?>');
	</script>
		
<?php } ?>





<?php
if(!empty($_GET['search_area']) && !empty($_GET['startd']) && !empty($_GET['endd'])){

## FOR LEDGER WISE
if(!empty($_GET['other'])){

	// is it purchase item
	$qry_purchase = $conn->prepare("SELECT * FROM `product_setup` WHERE `other_ledger_id` = '".$_GET['other']."' ");
	$qry_purchase->execute();
	
	// ledger info
	$qry = $conn->prepare("SELECT * FROM `other_co_in_setup` WHERE `id` = '".$_GET['other']."' ");
	$qry->execute();
	$jks_fetch = $qry->fetch(PDO::FETCH_ASSOC);
	
	$mtime 		= date("h:i:s a");
	$mdate 		= date("d-m-Y");
	$sexplode 	= explode("-",$_GET['startd']);
	$eexplode 	= explode("-",$_GET['endd']);
	
	// is it purchase item	
	if($qry_purchase->rowCount() > 0){
		
		## DROP TABLE IF EXISTS
		$sql = $conn->prepare("DROP TABLE IF EXISTS `purchase_ledger` ");
		$sql->execute();
		
		## CREATE TABLE FOR >> Payment
		$conn->exec("CREATE TABLE `purchase_ledger` 
		(
			SELECT 
			
				'voucher' as type, 
				`id`, 
				`eng_date`, 
				`o_time`, 
				`poster`, 
				`marfot`, 
				`reason`, 
				'000000000' AS pur_kg,
				'000000000' AS sale_kg,
				`ot_joma` AS `receive`, 
				`ot_khoroj`, 
				bank_pk_id 
				
			FROM `o_joma` 
			
			WHERE `sub_id` = '".$_GET['other']."' AND `eng_date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' 
			ORDER BY `eng_date` ASC 
		)");
		
		## Receive
		$conn->exec("INSERT INTO `purchase_ledger` 
		SELECT 
		
			'sale' as type, 
			info_primery_delivery.`challan_no`, 
			info_primery_delivery.`date`, 
			info_primery_delivery.`time`, 
			info_primery_delivery.`operator`, 
			product_setup.product_name AS `via`, 
			info_primery_delivery.`particular`, 
			'000000000' AS pur_kg,
			sum(weight) AS sale_kg,
			sum(info_primery_delivery.`total_value`) AS `receive`, 
			'0.00' AS `payment`,
			info_primery_delivery.bank_pk_id
		
		FROM `info_primery_delivery` 
		JOIN `product_setup` ON (info_primery_delivery.product_id = product_setup.id) 
		
		WHERE product_setup.other_ledger_id = '".$_GET['other']."' AND info_primery_delivery.date BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' 
		
		GROUP BY info_primery_delivery.`challan_no`, info_primery_delivery.product_id 
		ORDER BY info_primery_delivery.`challan_no` ASC ");
		
		## Payment
		$conn->exec("INSERT INTO `purchase_ledger` 
		SELECT 
		
			'pur' as type, 
			supplier_challan.`challan_no`, 
			supplier_challan.`date`, 
			supplier_challan.`time`, 
			supplier_challan.`operator`, 
			product_setup.product_name AS `via`, 
			supplier_challan.`brand`, 
			sum(weight) AS pur_kg,
			'000000000' AS sale_kg,
			'0.00' AS `receive`,
			sum(supplier_challan.`total_price`) AS `payment`, 
			'0' AS bank_pk_id
		
		FROM `supplier_challan` 
		JOIN `product_setup` ON (supplier_challan.product_id = product_setup.id) 
		
		WHERE product_setup.other_ledger_id = '".$_GET['other']."' AND supplier_challan.date >='2021-02-21' AND supplier_challan.date BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' 
		
		GROUP BY supplier_challan.`challan_no`, supplier_challan.product_id 
		ORDER BY supplier_challan.`challan_no` ASC ");
	?>
	
	<div style="width:1300px; height:auto; position:absolute;">
	
		<table style="font-family:verdana; width:100%; border-collapse:collapse;">
			<tr>	
				<th colspan="3" style="font-size:14px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> <?php print $company; ?> </th>
			</tr>

			<tr>
				<th colspan="3" style="font-size:14px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> অন্যান্য জমা - খরচ স্টেটমেন্ট </th>
			</tr>

			<tr>
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;"><font color="#FF0000"> PRINT TIME: <?php print $mdate; ?> </font></td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;"><font color="#FF0000"> PRINT DATE: <?php print $mtime; ?> </font></td>

				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;"><font color="#FF0000"> OPERATOR: <?php print $fetch_operator['username']; ?> </font></td>
			</tr>

			<tr>
				<td colspan="3" style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;"><font color="#0000FF"> <?php print "Statement From: $sexplode[2]/$sexplode[1]/$sexplode[0] To: $eexplode[2]/$eexplode[1]/$eexplode[0]"; ?> </font></td>
			</tr>

			<tr>
				<th colspan="3" style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; background-color:#f6f6f6;"><font color="#007F00"> <?php print "$jks_fetch[subject_name]: $jks_fetch[c_name], $jks_fetch[address], $jks_fetch[mobile]"; ?> </font></th> 
			</tr>
		</table>
		
		
		<table id="customers" style="font-family:verdana; width:100%; margin-top:5px; border-collapse:collapse;">
			<tr>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> -- </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Inv </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Date </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Time </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Operator </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Via </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Particular </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Pur. Kg </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Sale Kg </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Receive </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Payment </th>
				<th style="font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;"> Balance </th>
			</tr>
			
			<?php
				$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['startd'])));

				## PREVIOUS MONTH BALANCE
				$qry = $conn->prepare("SELECT sum(`ot_joma`) AS `dr`, sum(`ot_khoroj`) AS `cr` FROM `o_joma` WHERE `sub_id` = '".$_GET['other']."' AND `eng_date` BETWEEN '".$mws_define_date."' AND '".$pdate."' ");
				$qry->execute();
				$pmb_journal = $qry->fetch(PDO::FETCH_ASSOC);

				## TOTAL SALES
				$ptotal_sale =0;
				$qry = $conn->prepare("SELECT sum(A.`total_value`) AS `total_value` 
				FROM `info_primery_delivery` A 
				JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
				WHERE A.`date` BETWEEN '".$mws_define_date."' AND '".$pdate."' AND B.`other_ledger_id` = '".$_GET['other']."' AND A.`challan_no` != '0' AND A.`quantity` != '0' GROUP BY A.`product_id` ORDER BY B.`product_name` ASC");
				$qry->execute();
				$psales_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
				foreach($psales_qry AS $fetch_psale){
					$ptotal_sale += $fetch_psale['total_value'];
				} // foreach
				## end sales
				
				## TOTAL PURCHASE
				$ptotal_purchase =0;
				$qry = $conn->prepare("SELECT sum(A.`total_price`) AS `total_value` 
				FROM `supplier_challan` A 
				JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
				WHERE A.`date` BETWEEN '2021-02-21' AND '".$pdate."' AND B.`other_ledger_id` = '".$_GET['other']."' AND A.`challan_no` != '0' GROUP BY A.`product_id` ORDER BY B.`product_name` ASC");
				$qry->execute();
				$pp_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
				foreach($pp_qry AS $fetch_pp){
					$ptotal_purchase += $fetch_pp['total_value'];
				} // foreach
				## end purchase

				if(($pmb_journal['cr'] + $ptotal_purchase) > ($pmb_journal['dr'] + $ptotal_sale)){
					$pmb_dr = 0;
					$pmb_cr = number_format(($pmb_journal['dr'] + $ptotal_sale) - ($pmb_journal['cr'] + $ptotal_purchase),2,'.','');
				}else{
					$pmb_dr = number_format(($pmb_journal['dr'] + $ptotal_sale) - ($pmb_journal['cr'] + $ptotal_purchase),2,'.','');
					$pmb_cr = 0;
				}
			?>
			
			<tr>
				<td colspan="9" style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; white-space:nowrap;"> Previous Balance (<?php print date("d-m-Y",strtotime($pdate)); ?>) </td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;"><?php number_format($pmb_dr,2,'.',''); ?></td>
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:red;"><?php number_format($pmb_cr,2,'.',''); ?></td>
				
				<?php
				if(($pmb_journal['cr'] + $ptotal_purchase) > ($pmb_journal['dr'] + $ptotal_sale)){
				
					print "<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;\">"; print number_format($pmb_cr,2,'.',','); print "</td>";
				
				}else{
					
					print "<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;\">"; print number_format($pmb_dr,2,'.',','); print "</td>";	
					
				}
				?>
			</tr>
			
		<?php
			$net_pur_kg = 0;
			$net_sale_kg = 0;
			$net_debit 	= 0;
			$net_credit = 0;
			$newtotal = 0;

			// date group
			$date_qry = $conn->prepare("SELECT eng_date FROM purchase_ledger GROUP BY eng_date ORDER BY eng_date ASC");
			$date_qry->execute();
			$date_result = $date_qry->fetchAll(PDO::FETCH_ASSOC);
			foreach($date_result AS $fetch_date_result){
			
			$total_pur_kg 	= 0;
			$total_sale_kg 	= 0;
			$total_debit 	= 0;
			$total_credit 	= 0;
			
			// breakdown
			$qry = $conn->prepare("SELECT 
				
				purchase_ledger.type, 
				purchase_ledger.id, 
				date_format(purchase_ledger.eng_date,'%d-%m-%Y') AS date, 
				purchase_ledger.o_time, 
				admins.username, 
				purchase_ledger.marfot AS via, 
				purchase_ledger.reason, 
				sum(pur_kg) AS pur_kg,
				sum(sale_kg) AS sale_kg,
				sum(purchase_ledger.receive) AS receive, 
				sum(purchase_ledger.ot_khoroj) AS payment 
				
				FROM `purchase_ledger` 
				LEFT JOIN admins ON (purchase_ledger.poster = admins.id) 
				
				WHERE purchase_ledger.eng_date= '".$fetch_date_result['eng_date']."'
				
				GROUP BY (CASE WHEN purchase_ledger.type='sale' THEN purchase_ledger.type ELSE purchase_ledger.id END), purchase_ledger.eng_date	
			
				ORDER BY `purchase_ledger`.`eng_date` ASC, purchase_ledger.id ASC");
			$qry->execute();
			$query = $qry->fetchAll(PDO::FETCH_ASSOC);
			foreach($query AS $fetch){
				
				if($fetch['receive'] > 0){
			
					$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, জমা খাত: $jks_fetch[c_name], $fetch[reason], টাকা: $fetch[receive], তারিখ: $fetch[date]";
					
				}else if($fetch['payment'] > 0){
					
					$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, খরচ খাত: $jks_fetch[c_name], $fetch[reason], টাকা: $fetch[payment], তারিখ: $fetch[date]";
				}
		?>
			
			<tr>
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;"> 
					
					<?php if($fetch_operator['can_delete']=='1' && $fetch['type']=='voucher'){ ?>	
					
					  <a class="delete" href="javascript:fn_delete_invoice('<?php print $fetch['id']; ?>&bank_id=<?php print $fetch['bank_pk_id']; ?>&other=<?php print $_GET['other']; ?>&startd=<?php print $_GET['startd']; ?>&endd=<?php print $_GET['endd']; ?>','<?php print $delete_msg; ?>');" title="Invoice: <?php print $fetch['id']; ?>"> <img alt="" align="absmiddle" border="0" src="b_drop.png"></a> 
						
					<?php }else{ ?>	
						<font color="red">N/A</font>
					<?php } ?>	
				</td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;">
				<?php if($fetch['type']=='voucher'){ ?> 
					<a href="javascript:ot_pay('<?php print $fetch['id']; ?>');" style="text-decoration:none;"> <?php print $fetch['id']; ?> </a> 
				<?php }else if($fetch['type']=='sale'){ ?>
					<a href="javascript:sales('<?php print $fetch['id']; ?>');" style="text-decoration:none;"> <?php print $fetch['id']; ?> </a>
				<?php }else if($fetch['type']=='pur'){ ?>
					<a href="javascript:challan('<?php print $fetch['id']; ?>');" style="text-decoration:none;"> <?php print $fetch['id']; ?> </a>
				<?php } ?>
				</td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000; white-space:nowrap;"><?php print $fetch['date']; ?></td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000; white-space:nowrap;"> <?php print $fetch['o_time']; ?> </td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;"> <?php print $fetch['username']; ?> </td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;"> <?php print ($fetch['type']=='voucher' || $fetch['type']=='pur') ? nl2br($fetch['via']) : 'From Sale'; ?> </td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;"> <?php print ($fetch['type']=='voucher' || $fetch['type']=='pur') ? nl2br($fetch['reason']) : 'From Sales'; ?> </td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;"><?php print number_format($fetch['pur_kg'],2,'.',','); ?></td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;"><?php print number_format($fetch['sale_kg'],2,'.',','); ?></td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;"><?php print number_format($fetch['receive'],2,'.',','); ?> </td>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;"><?php print number_format($fetch['payment'],2,'.',','); ?> </td>
				
				<?php
				if ($fetch['receive'] <> 0){ 
				  $dr = $fetch['receive'];
				  $newdeposit = $dr;
				  $newtotal += $dr;
				}else{
				  $newdeposit = '';
				}
				
				if ($fetch['payment'] <> 0){
				  $cr = $fetch['payment'];
				  $newwithdrawl = $cr;
				  $newtotal -= $cr;
				}else{
				  $newwithdrawl = '';
				}
				?>
				
				<td style="font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;"><?php print number_format($newtotal + $pmb_cr + $pmb_dr,2,'.',','); ?> </td>
			</tr>
			
			<?php
				$total_pur_kg 	+= $fetch['pur_kg'];
				$total_sale_kg 	+= $fetch['sale_kg'];
				$total_debit 	+= $fetch['receive'];
				$total_credit 	+= $fetch['payment'];
				
			} // 2nd foreach
			?>
			
			<tr>
				<th style="text-align:center; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;" colspan="7"><?php print $fetch['date']; ?> Total</th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($total_pur_kg,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($total_sale_kg,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($total_debit,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($total_credit,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"></th>
			</tr>
			
			<?php
				$net_pur_kg += $total_pur_kg;
				$net_sale_kg += $total_sale_kg;
				$net_debit += $total_debit;
				$net_credit += $total_credit;
				
			} // 1st foreach
			?>
			
			<tr>
				<td colspan="12"></td>
			</tr>
			<tr>
				<td colspan="12"></td>
			</tr>
			
			<tr>
				<th style="text-align:center; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;" colspan="7">Net Total</th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($net_pur_kg,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($net_sale_kg,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($net_debit,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"><?php print number_format($net_credit,2,'.',','); ?></th>
				
				<th style="text-align:right; font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000;"></th>
			</tr>
		</table>
	</div>	

	<?php
	}else{

		$message="<div style=\"width:930px; height:auto; position:absolute;\">

		<table style=\"font-family:verdana; width:100%; border-collapse:collapse;\">

		<tr>	
			<th colspan=\"3\" style=\"font-size:14px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\">"; $message .= $company; $message .="</th>
		</tr>

		<tr>
			<th colspan=\"3\" style=\"font-size:14px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> অন্যান্য জমা - খরচ স্টেটমেন্ট </th>
		</tr>

		<tr>
			<td colspan=\"0\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> PRINT TIME: $mdate </font></td>
			
			<td colspan=\"0\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> PRINT DATE: $mtime </font></td>

			<td colspan=\"0\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> OPERATOR: $fetch_operator[username] </font></td>
		</tr>

		<tr>
			<td colspan=\"3\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#0000FF\"> Statement From: $sexplode[2]/$sexplode[1]/$sexplode[0] To: $eexplode[2]/$eexplode[1]/$eexplode[0] </font></td>
		</tr>

		<tr>
			<th colspan=\"3\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; background-color:#f6f6f6;\"><font color=\"#007F00\"> $jks_fetch[subject_name]: $jks_fetch[c_name], $jks_fetch[address], $jks_fetch[mobile] </font></th> 
		</tr>

		</table>



		<table id=customers style=\"font-family:verdana; width:100%; margin-top:5px; border-collapse:collapse;\">

		<tr>
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> -- </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Inv </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Date </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Time </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Operator </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Via </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Particular </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Receive </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Payment </th>
			
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Balance </th>
			
		</tr>";

		$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['startd'])));

		## PREVIOUS MONTH BALANCE
		$qry = $conn->prepare("SELECT sum(`ot_joma`) AS `dr` , sum(`ot_khoroj`) AS `cr` FROM `o_joma` WHERE `sub_id` = '".$_GET['other']."' AND `eng_date` BETWEEN '".$mws_define_date."' AND '".$pdate."' ");
		$qry->execute();
		$pmb_journal = $qry->fetch(PDO::FETCH_ASSOC);

		if($pmb_journal['cr'] > $pmb_journal['dr']){
			$pmb_dr = 0;
			$pmb_cr = number_format($pmb_journal['dr'] - $pmb_journal['cr'],2,'.','');
		}else{
			$pmb_dr = number_format($pmb_journal['dr'] - $pmb_journal['cr'],2,'.','');
			$pmb_cr = 0;
		}

		$message.="<tr>

			<td colspan=\"7\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; white-space:nowrap;\"> Previous Balance ( "; $message.= date("d-m-Y",strtotime($pdate)); $message.= " ) </td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;\">"; $message.= number_format($pmb_dr,2,'.',''); $message.= "</td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:red;\">"; $message.= number_format($pmb_cr,2,'.',''); $message.= "</td>";
			
			if($pmb_journal['cr'] > $pmb_journal['dr']){
			
				$message.= "<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;\">"; $message.= number_format($pmb_cr,2,'.',','); $message.= "</td>";
			
			}else{
				
				$message.= "<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;\">"; $message.= number_format($pmb_dr,2,'.',','); $message.= "</td>";	
				
			}
				
		$message.="</tr>";

		$net_debit 	= 0;
		$net_credit = 0;
		$newtotal = 0;
		
		// date group
		$date_qry = $conn->prepare("SELECT eng_date FROM o_joma WHERE `sub_id` = '".$_GET['other']."' AND `eng_date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' AND `on_way` = 'active' GROUP BY eng_date ORDER BY eng_date ASC");
		$date_qry->execute();
		$date_result = $date_qry->fetchAll(PDO::FETCH_ASSOC);
		foreach($date_result AS $fetch_date_result){
		
			// breakdown
			$total_debit=0;
			$total_credit=0;
			

			$qry = $conn->prepare("SELECT A.*, date_format(A.`eng_date`,'%d-%m-%Y') AS `date`, B.`username` FROM `o_joma` A 
			LEFT JOIN `admins` B ON (A.`poster`= B.`id`) WHERE A.`sub_id` = '".$_GET['other']."' AND A.`eng_date` = '".$fetch_date_result['eng_date']."' AND A.`on_way` = 'active' ORDER BY A.`eng_date` ASC");
			$qry->execute();
			$query = $qry->fetchAll(PDO::FETCH_ASSOC);
			foreach($query AS $fetch){ 
			
				if($fetch['ot_joma'] > 0){
				
					$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, জমা খাত: $jks_fetch[c_name], $fetch[reason], টাকা: $fetch[ot_joma], তারিখ: $fetch[date]";
				
				}else if($fetch['ot_khoroj'] > 0){
					
					$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, খরচ খাত: $jks_fetch[c_name], $fetch[reason], টাকা: $fetch[ot_khoroj], তারিখ: $fetch[date]";
				}
				
				$message.="<tr>
						
						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\">"; if($fetch_operator['can_delete']=='1'){ $message.="<a class=\"delete\" href=\"javascript:fn_delete_invoice('$fetch[id]&bank_id=$fetch[bank_pk_id]&other=$_GET[other]&startd=$_GET[startd]&endd=$_GET[endd]','$delete_msg');\" title=\"Invoice : $fetch[id]\"> <img alt=\"\" align=\"absmiddle\" border=\"0\" src=\"b_drop.png\"></a>"; }else{ $message.="<font color=red>N/A</font>"; } $message.="</td>
						
						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;\">
							<a href=\"javascript:ot_pay($fetch[id]);\" style=\"text-decoration:none;\"> $fetch[id] </a></td>
						
						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000; white-space:nowrap;\"> $fetch[date] </td>
						
						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000; white-space:nowrap;\"> $fetch[o_time] </td>

						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[username] </td>
						
						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[marfot] </td>

						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[reason] </td>
						
						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\">"; $message.= number_format($fetch['ot_joma'],2,'.',''); $message.="</td>
						
						<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\">"; $message.= number_format($fetch['ot_khoroj'],2,'.',''); $message.="</td>";
						
						if ($fetch['ot_joma'] <> 0){ 
						  $dr = $fetch['ot_joma'];
						  $newdeposit = $dr;
						  $newtotal += $dr;
						}else{
						  $newdeposit = '';
						}
						if ($fetch['ot_khoroj'] <> 0){
						  $cr = $fetch['ot_khoroj'];
						  $newwithdrawl = $cr;
						  $newtotal -= $cr;
						}else{
						  $newwithdrawl = '';
						}
							
				$message.="<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;\">"; $message.= number_format($newtotal + $pmb_cr + $pmb_dr,2,'.',','); $message.= "</td>";

				$message.="</tr>";

					$total_debit +=$fetch['ot_joma'];
					$total_credit +=$fetch['ot_khoroj'];

			} // 1st brace

			$message.="<tr>
					<th colspan=\"7\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\"> Total ($fetch[date]) :  </th>
				
					<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($total_debit,2,'.',','); $message.="</th>
				
					<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($total_credit,2,'.',','); $message.="</th>
				
					<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\"> </th>
			</tr>";	
			
			$net_debit +=$total_debit;
			$net_credit +=$total_credit;

		} // 2nd foreach
		
		$message.="<tr><th colspan=\"10\"></th></tr>";	
		$message.="<tr><th colspan=\"10\"></th></tr>";	
		
		$message.="<tr>
				<th colspan=\"7\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:left;\"> Net Receive & Payment ($sexplode[2]/$sexplode[1]/$sexplode[0] To: $eexplode[2]/$eexplode[1]/$eexplode[0]) </th>
			
				<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($net_debit,2,'.',','); $message.="</th>
			
				<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($net_credit,2,'.',','); $message.="</th>
			
				<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\"></th>
		</tr>";	
		
		/*
		## TOTAL SALES
		$total_sale =0;
		$total_sale_quantity = 0;

		$qry = $conn->prepare("SELECT 

			sum(A.`total_value`) AS `total_value`,
			sum(A.`quantity`) AS `quantity`,
			B.`product_name`
			
		FROM `info_primery_delivery` A 
		JOIN `product_setup` B ON (A.`product_id` = B.`id`) 

		WHERE A.`date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' AND B.`other_ledger_id` = '".$_GET['other']."' AND A.`challan_no` <> '0' AND A.`quantity` <> '0' 
		GROUP BY A.`product_id` 
		ORDER BY B.`product_name` ASC");
		$qry->execute();
		$sales_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
		foreach($sales_qry AS $fetch_kcash){

		$message.="<tr>
				<th colspan=\"4\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:left;\"> $fetch_kcash[product_name] </th>
				
				<td colspan=\"2\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($fetch_kcash['quantity'],2,'.',''); $message.="</td>
				
				<td colspan=\"2\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\">বস্তা</td>
			
				<td style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($fetch_kcash['total_value'],2,'.',''); $message.="</td>
			
				<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\"> </th>
		</tr>";	

		$total_sale += $fetch_kcash['total_value'];
		$total_sale_quantity += $fetch_kcash['quantity'];

		} // foreach

		$message.="<tr>
				<th colspan=\"4\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:left;\"> Total Sales	($sexplode[2]/$sexplode[1]/$sexplode[0] To: $eexplode[2]/$eexplode[1]/$eexplode[0]) </th>
				
				<th colspan=\"2\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($total_sale_quantity,2,'.',''); $message.="</th>
				
				<th colspan=\"2\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\"></th>
				
				<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($total_sale,2,'.',''); $message.="</th>
			
				<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\"> </th>
		</tr>";
		
		$message.="<tr>
				<th colspan=\"12\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:left;\"></th>
		</tr>";
		
		if(($total_sale + $total_debit) > $total_credit){
			
			$message.="<tr>
					<th colspan=\"8\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: green; text-align:left;\"> Net Profit ($sexplode[2]/$sexplode[1]/$sexplode[0] To: $eexplode[2]/$eexplode[1]/$eexplode[0])</th>
				
					<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: green; text-align:right;\">"; $message.= number_format(($total_sale + $total_debit) - $total_credit,2,'.',''); $message.="</th>
				
					<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: green; text-align:right;\"> </th>
			</tr>";
				
			}else{
				
			$message.="<tr>
					<th colspan=\"8\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: red; text-align:left;\"> Net Loss ($sexplode[2]/$sexplode[1]/$sexplode[0] To: $eexplode[2]/$eexplode[1]/$eexplode[0]) </th>
				
					<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: red; text-align:right;\">"; $message.= number_format($total_credit - ($total_sale + $total_debit),2,'.',''); $message.="</th>
				
					<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: red; text-align:right;\"> </th>
			</tr>";
		
		}
		## end of sales
		*/
		
		$message.="</table>
		</div>";
		
		echo $message;

	} // else


}else{


	$mtime = date("h:i:s a");
	$mdate = date("d-m-Y");

	$sexplode = explode("-",$_GET['startd']);
	$eexplode = explode("-",$_GET['endd']);

	$message="<div style=\"width:930px; height:auto; position:absolute;\">

	<table style=\"font-family:verdana; width:100%; border-collapse:collapse;\">

	<tr>
		<td colspan=\"3\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;\"> সমস্ত প্রশংসা আল্লাহ তায়ালার জন্য যিনি সকল সৃষ্টির পালনকর্তা </td>
	</tr>

	<tr>	
		<th colspan=\"3\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\">"; $message .= $company; $message .="</th>
	</tr>

	<tr>
		<th colspan=\"3\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> অন্যান্য জমা - খরচ স্টেটমেন্ট </th>
	</tr>

	<tr>
		<td colspan=\"0\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> PRINT TIME: $mdate </font></td>
		
		<td colspan=\"0\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> PRINT DATE: $mtime </font></td>

		<td colspan=\"0\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> OPERATOR: $fetch_operator[username] </font></td>
	</tr>

	<tr>
		<td colspan=\"3\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#0000FF\"> Statement From: $sexplode[2]/$sexplode[1]/$sexplode[0] To: $eexplode[2]/$eexplode[1]/$eexplode[0] </font></td>
	</tr>

	<tr>
		<th colspan=\"3\" style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; background-color:#f6f6f6;\"><font color=\"#007F00\"> Ledger Head ## $_GET[search_area] ## </font></th> 
	</tr>

	</table>



	<table id=customers style=\"font-family:verdana; width:100%; margin-top:5px; border-collapse:collapse;\">

	<tr>
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> -- </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Inv </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Date </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Accounts Name </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Via </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Particular </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Income </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Expense </th>
		
		<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Balance </th>
		
	</tr>";

	$total_debit=0;
	$total_credit=0;
	$newtotal = 0;

	$qry = $conn->prepare("SELECT 
		
		A.*,
		date_format(A.`eng_date`,'%d-%m-%Y') AS `date`,
		B.`username` AS `l_name`,
		C.`c_name`
		
		FROM `o_joma` A 
		LEFT JOIN `admins` B ON (A.`poster`= B.`id`) 
		JOIN `other_co_in_setup` C ON (A.`sub_id` = C.`id`)
		
	WHERE C.`subject_name` = '".$_GET['search_area']."' AND A.`eng_date` BETWEEN '".$_GET['startd']."' AND '".$_GET['endd']."' AND A.`on_way` = 'active' ORDER BY A.`eng_date` ASC ");
	$qry->execute();
	$query = $qry->fetchAll(PDO::FETCH_ASSOC);
	foreach($query AS $fetch){
		
		if($fetch['ot_joma'] > 0){
			
			$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, জমা খাত: $fetch[c_name], $fetch[reason], টাকা: $fetch[ot_joma], তারিখ: $fetch[date]";
			
		}else if($fetch['ot_khoroj'] > 0){
			
			$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, খরচ খাত: $fetch[c_name], $fetch[reason], টাকা: $fetch[ot_khoroj], তারিখ: $fetch[date]";
		}
		
	$message.="<tr>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center;\">"; if($fetch_operator['can_delete']=='1'){ $message.="<a class=\"delete\" href=\"javascript:fn_delete_invoice('$fetch[id]&bank_id=$fetch[bank_pk_id]&other=$_GET[other]&startd=$_GET[startd]&endd=$_GET[endd]','$delete_msg');\" title=\"Invoice : $fetch[id]\"> <img alt=\"\" align=\"absmiddle\" border=\"0\" src=\"b_drop.png\"></a>"; }else{ $message.="<font color=red>N/A</font>"; } $message.="</td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;\">
				<a href=\"javascript:ot_pay($fetch[id]);\" style=\"text-decoration:none;\"> $fetch[id] </a></td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000; white-space:nowrap;\"> $fetch[date] </td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[c_name] </td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[marfot] </td>

			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[reason] </td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\"> $fetch[ot_joma] </td>
			
			<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\"> $fetch[ot_khoroj] </td>";
			
			if ($fetch['ot_joma'] <> 0){ 
			  $dr = $fetch['ot_joma'];
			  $newdeposit = $dr;
			  $newtotal += $dr;
			  }else{
			  $newdeposit = '';
			  }
		   if ($fetch['ot_khoroj'] <> 0){
			  $cr = $fetch['ot_khoroj'];
			  $newwithdrawl = $cr;
			  $newtotal -= $cr;
			  }else{
			  $newwithdrawl = '';
			  }
				
	$message.="<td style=\"font-size:12px; border:1px solid #000000; padding:3px 3px 2px 3px; text-align:right; color:black;\">"; $message.= number_format($newtotal,2,'.',''); $message.= "</td>";

	$message.="</tr>";

	$total_debit +=$fetch['ot_joma'];
	$total_credit +=$fetch['ot_khoroj'];

		}//close while brace
		
	## TOTAL AMOUNT
				
	$message.="<tr>
			<th colspan=\"6\" style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> TOTAL: </th>
		
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($total_debit,2,'.',''); $message.="</th>
		
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($total_credit,2,'.',''); $message.="</th>
		
			<th style=\"font-size:12px; font-family:verdana; border:1px solid #000000; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\"> </th>
	</tr>";	
		
	$message.="</table></div>";	
	
	echo $message;
} // else
?>
	
</table> 
	
</div>
</div>
</div>

<?php		
}else{
	echo "<center> <font color=red> Please Select All Necessary Fields For Details </font> </center>";
}			
?>	
</body>
</html>	