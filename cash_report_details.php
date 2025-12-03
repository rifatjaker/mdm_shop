<?php
include("auth.php");
include("db.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="icon" type="image/png" href="favicon.ico"/>
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="formload.js"></script>
<script type="text/javascript">
function cash_memo(data,inv_type){
	
	if(inv_type == 'Sales Invoice'){
		
		window.open('primary_delivery_challan.php?inv='+data,'Cash Memo','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');	
		
	}else if(inv_type == 'Receive Invoice'){
		
		window.open('cust_pay.php?pay_inv='+data,'Customer Receive Memo','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,copyhistory=no,width=600,height=400');
		
	}else if(inv_type == 'Payment Invoice'){
		
		window.open('cust_payment_invoice.php?pay_inv='+data,'Customer Payment Memo','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,copyhistory=no,width=600,height=400');
		
	}else{
		// do nothing
	}	
	
}
</script>

<style type="text/css">
#customers
{
font-family: Verdana, Arial, Helvetica, sans-serif;
border-collapse:collapse;
float:left;
}

#customers td, #customers th 
{
font-size:13px;
border:1px solid #CCCCCC;
padding:3px 3px 2px 3px;

}

#customers th 
{
font-size:13px;
font-family: Verdana, Arial, Helvetica, sans-serif;
padding-top:3px;
padding-bottom:2px;
background-color:#f6f6f6;
color: #2A0000;
}

#customers tr.alt td 
{
color:#2A0000;
}
a{
text-decoration:none;
color: #2A0000;
}
</style>
<title>CASH BOOK</title>
</head>

<body style="margin-top:0px;">
<div style="width:1200px; height:auto; position:absolute; border:0px solid;">

<?php
if(!empty($_GET['date'])){

## DATE SEARCH
$date = $_GET['date'];
$ex = explode("-","$date");

## PRINT DATE AND TIME
$time = date("h:i:s a");
$mdate = date("d-m-Y");
?>


<table id="customers" style="width:1200px; height:auto; float:left;">

<tr>
	<th align="center" colspan="3"> <?php print $company; ?> </th>
</tr>

<tr>
	<th align="center" colspan="3"> :: DAILY CASH BOOK :: </th>
</tr>

<tr>
	<td align="left"> Print Time: <?php echo $time; ?> </td>
	<td align="center"> Print Date: <?php echo $mdate; ?></td>
	<td align="right"> Operator: <?php echo $fetch_operator['username']; ?></td>
</tr>

<tr>
	<th align="center" colspan="3" style="font-size:14px;"> Statement Date: <?php echo "$ex[2]-$ex[1]-$ex[0]"; ?></th>
</tr>

</table>

<!--###############################-->

<table id="customers" style="width:550px; height:auto; float:left; margin-top:5px;">

<tr>
	<th align="center" colspan="3" style="font-size:18px; color:green;"> জমা </th>
</tr>

<?php
$qry2 = $conn->prepare("SELECT *, date_format(`back_date`,'%d-%m-%Y') AS `p_date` FROM `shabek_cash` WHERE `cash_date` = '".$_GET['date']."' ");
$qry2->execute();
$shabek_fetch = $qry2->fetch(PDO::FETCH_ASSOC);
// Ensure $shabek_fetch is always an array to prevent "array offset on value of type bool" errors
if ($shabek_fetch === false) {
    $shabek_fetch = array();
}
?>

<tr>
	<td colspan=2>
	<?php 
		if(!empty($shabek_fetch) && $fetch_operator['can_delete'] == '1'){ 
	?>
		<a href="pc_update.php?cash_id=<?php print (!empty($shabek_fetch['cash_id']) ? $shabek_fetch['cash_id'] : ''); ?>&cash_date=<?php print (!empty($shabek_fetch['cash_date']) ? $shabek_fetch['cash_date'] : ''); ?>&cash=<?php print (!empty($shabek_fetch['cash']) ? $shabek_fetch['cash'] : ''); ?>&date=<?php print (!empty($shabek_fetch['back_date']) ? $shabek_fetch['back_date'] : ''); ?>"> সাবেক ক্যাশ <?php echo (!empty($shabek_fetch['p_date']) ? $shabek_fetch['p_date'] : ''); ?> </a>
	<?php 
		}elseif(!empty($shabek_fetch)){ 
	?> 
	সাবেক ক্যাশ <?php echo (!empty($shabek_fetch['p_date']) ? $shabek_fetch['p_date'] : ''); ?> 
	<?php 
		} 
	?>
	</td>
	
	<td align="right"><?php echo $pc = (!empty($shabek_fetch['cash']) ? number_format($shabek_fetch['cash'],2,'.','') : '0.00'); ?></td>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> কাস্টমার রিসিভ </th> 
</tr>

<tr>
	<th> ক্রেতার নাম </th>
    <th> মোট ব্যালেন্স </th>
	<th> টাকা </th>
</tr>

<?php 
$cr_sl=1;
$cr_count=0;
$total_cr = 0;
   
$qry3 = $conn->prepare("SELECT 

	info_primery_delivery.`customer_id`, 
	info_primery_delivery.`receive`, 
	info_primery_delivery.`challan_no`, 
	sum(info_primery_delivery.`quantity`) AS `quantity`,
	CONCAT(customer_setup.`name`,',',customer_setup.`address`) AS `customer_name`,
	info_primery_delivery.`previous_balance`,
	IFNULl(CONCAT(bank_setup.bank_name,' - ',bank_setup.account_no),info_primery_delivery.particular2) AS bank_info

FROM `info_primery_delivery`  
JOIN `customer_setup` ON (info_primery_delivery.customer_id = customer_setup.id) 
LEFT JOIN bank_joma ON (info_primery_delivery.bank_pk_id = bank_joma.bank_id) 
LEFT JOIN bank_setup ON (bank_joma.s_b_id = bank_setup.bank_id)

WHERE info_primery_delivery.date='".$date."' AND info_primery_delivery.receive > 0 AND info_primery_delivery.customer_id NOT IN (118) AND info_primery_delivery.buyer_type='Customer' GROUP BY info_primery_delivery.`challan_no` ORDER BY info_primery_delivery.`challan_no` ASC ");
$qry3->execute();
$qry_creceive = $qry3->fetchAll(PDO::FETCH_ASSOC);
foreach($qry_creceive AS $fetch_pccash){
	
$cr_count = $cr_sl++;
?>

<tr>     
	<td>
		<?php
			if($fetch_pccash['quantity'] > 0){
		?>		
			<a style="text-decoration:none; color:#0000FF; font-size:12px;" title="click for memo details" href="javascript:cash_memo('<?php echo $fetch_pccash['challan_no']; ?>','Sales Invoice');"><?php echo $fetch_pccash['challan_no']; ?> - <?php echo $fetch_pccash['customer_name']; ?> </a>
		<?php
			}else{
		?>
			<a style="text-decoration:none; color:#0000FF; font-size:12px;" title="click for memo details" href="javascript:cash_memo('<?php echo $fetch_pccash['challan_no']; ?>','Receive Invoice');"><?php echo $fetch_pccash['challan_no']; ?> - <?php echo $fetch_pccash['customer_name']; ?> </a>
		<?php
			}
		?>	
		
		<br />
		<font color="red"><?php echo $fetch_pccash['bank_info']; ?></font>
	</td>
	
    <?php if($fetch_pccash['previous_balance'] > 700000){ ?>
	<td align="right" style="color:red; font-weight:bold;"><?php echo number_format($fetch_pccash['previous_balance'],2,'.',','); ?></td>
	<?php }else{ ?>
	<td align="right"><?php echo number_format($fetch_pccash['previous_balance'],2,'.',','); ?></td>
	<?php } ?>
	
	<td style="text-align:right;"><?php echo number_format($fetch_pccash['receive'],2,'.',','); ?></td>
</tr>

<?php 
$total_cr +=$fetch_pccash['receive'];
} // while 
?>

<tr>
	<th colspan="2"> মোট কাস্টমার রিসিভ  (<?php print $cr_count; ?>)</th>
    <th style="text-align:right;"> <?php echo number_format($total_cr,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> মহাজন রিসিভ </th> 
</tr>

<tr>
	<th colspan="2"> মহাজনের নাম </th>
    <th> টাকা </th>
</tr>

<?php 
$mohajon_rec =0;
   
$qry = $conn->prepare("SELECT A.`customer_id`, A.`receive`, A.`challan_no`, CONCAT(B.`name`,',',B.`address`) AS `supplier_name`, A.particular2
FROM `info_primery_delivery` A 
JOIN `supplier_setup` B ON (A.`customer_id` = B.`id`) 
WHERE A.`date` = '".$date."' AND A.`receive` <> '0' AND A.`customer_id` <> '0' AND A.`quantity` = '0' AND A.`buyer_type` = 'Supplier' 
GROUP BY A.`challan_no` 
ORDER BY A.`challan_no` ASC ");
$qry->execute();
$m_result = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($m_result AS $fetch_mrec){
?>

<tr>     
	<td colspan="2"><a style="text-decoration:none; color:#0000FF;" title="click for memo details" href="javascript:cash_memo('<?php echo $fetch_mrec['challan_no']; ?>');"><?php echo $fetch_mrec['challan_no']; ?> - <?php echo $fetch_mrec['supplier_name']; ?> </a> <br /> <?php echo $fetch_mrec['particular2']; ?></td>
    <td align="right"><?php echo number_format($fetch_mrec['receive'],2,'.',','); ?></td>
</tr>

<?php 
$mohajon_rec +=$fetch_mrec['receive'];

} // while 
?>

<tr>
	<th colspan="2"> মোট মহাজন রিসিভ </th>
    <th align="right"> <?php echo number_format($mohajon_rec,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> মহাজন চালান </th> 
</tr>

<tr>
	<th colspan="2"> মহাজনের নাম </th>
    <th> টাকা </th>
</tr>

<?php 
$mohajon_challan = 0;
$qry = $conn->prepare("SELECT A.`supplier_id`, CONCAT(B.`name`,',',B.`address`) AS `supplier_name`
FROM `supplier_challan` A 
JOIN `supplier_setup` B ON (A.`supplier_id` = B.`id`) 
WHERE A.`date` = '".$date."' 
GROUP BY A.`supplier_id` 
ORDER BY A.`supplier_id` ASC ");
$qry->execute();
$mohajon_challan_r = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($mohajon_challan_r AS $fetch_challan){
?>

<tr>     
	<td colspan="2">
		<a style="text-decoration:none; color:#0000FF;" target="_blink" title="click for memo details" href="challan_sales.php?inv=<?php echo $fetch_challan['challan_no']; ?>"><?php echo $fetch_challan['supplier_name']; ?> </a> <br />
		<?php
			$total_challan = 0;
			$sql = $conn->prepare("SELECT 
			
				supplier_challan.challan_no, 
				(supplier_challan.`total_price` + supplier_challan.`labour` + supplier_challan.`bag_amount`) AS `challan_tk`, 
				product_setup.product_name, 
				supplier_challan.weight, 
				supplier_challan.price 
				
			FROM `supplier_challan` 
			JOIN product_setup ON (supplier_challan.product_id = product_setup.id) 
			WHERE supplier_challan.`date` = '".$date."' AND supplier_challan.supplier_id = '".$fetch_challan['supplier_id']."' ");
			$sql->execute();
			$product_details = $sql->fetchAll(PDO::FETCH_ASSOC);
			foreach($product_details AS $product_data){
				
				print "<b style=color:red;> &#8594; $product_data[challan_no] </b> # $product_data[product_name] - ". number_format($product_data['weight'],2,'.','') ." kgs - ". number_format($product_data['price'],2,'.','') ." tk. <br />";
				
				$total_challan +=$product_data['challan_tk'];
			}	
		?>	
	</td>
    <td align="right"><?php echo number_format($total_challan,2,'.',','); ?></td>
</tr>

<?php 
$mohajon_challan +=$total_challan;
} // while 
?>

<tr>
	<th colspan="2"> মোট মহাজন চালান </th>
    <th align="right"> <?php echo number_format($mohajon_challan,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> বিক্রয় </th> 
</tr>

<tr>
	<th> পণ্যের নাম </th>
	<th> বস্তা </th>
    <th> টাকা </th>
</tr> 
     
<?php  
$total_sale_q =0;
$total_sale =0;

$qry = $conn->prepare("SELECT `godown` FROM `info_primery_delivery` WHERE `date` = '".$_GET['date']."' AND `godown` <> '' GROUP BY `godown` ORDER BY `godown` ASC");
$qry->execute();
$godown_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($godown_qry AS $fetch_godown){
?>

<tr>
	<th colspan=3 style="text-align:left; color:blue;"> ## <?php print $fetch_godown['godown']; ?> ## </th>
</tr>

<?php
## sales
$sale_q =0;
$sale_tk = 0;
  
$qry = $conn->prepare("SELECT 

	sum(A.`quantity`) AS `quantity`, 
	sum(A.`total_value`) AS `total_value`,
	B.`product_name`
	
FROM `info_primery_delivery` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 

WHERE A.`date` = '".$_GET['date']."' AND A.`challan_no` <> '0' AND A.`quantity` <> '0' AND A.`quantity` > 0 AND A.`godown` = '".$fetch_godown['godown']."' 
GROUP BY A.`product_id` 
ORDER BY A.`challan_no` ASC");
$qry->execute();
$sales_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($sales_qry AS $fetch_kcash){
?>	

<tr>	
    <td><?php print $fetch_kcash['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($fetch_kcash['quantity'],2,'.',''); ?></td>
    <td align="right"><?php print number_format($fetch_kcash['total_value'],2,'.',''); ?></td>
</tr>

<?php 
$sale_q +=$fetch_kcash['quantity'];
$sale_tk +=$fetch_kcash['total_value'];

} // while 
?>

<tr>
	<th colspan="1"> মোট বিক্রয় </th>
    <th align="right"> <?php print number_format($sale_q,2,'.',''); ?> </th>
	<th align="right"> <?php print number_format($sale_tk,2,'.',''); ?> </th>
</tr>

<?php 
$total_sale_q +=$sale_q;
$total_sale +=$sale_tk;

} // end godown
?>

<tr>
	<th colspan="1"> সর্বমোট বিক্রয় </th>
    <th align="right"> <?php print number_format($total_sale_q,2,'.',''); ?> </th>
	<th align="right"> <?php print number_format($total_sale,2,'.',''); ?> </th>
</tr>


<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> বিক্রয় ফেরত </th> 
</tr>


<tr>
	<th> পণ্যের নাম </th>
	<th> বস্তা </th>
    <th> টাকা </th>
</tr> 
     
<?php  
$total_sale_qr = 0;
$total_sale_r =0;
  
$qry = $conn->prepare("SELECT 

	sum(A.`quantity`) AS `quantity`, 
	sum(A.`total_value`) AS `total_value`,
	B.`product_name`
	
FROM `info_primery_delivery` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 

WHERE A.`date` = '".$_GET['date']."' AND A.`challan_no` <> '0' AND A.`quantity` <> '0' AND A.`quantity` < 0 
GROUP BY A.`product_id` 
ORDER BY A.`challan_no` ASC");
$qry->execute();
$sales_r_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($sales_r_qry AS $fetch_sales_r){
?>	

<tr>	
    <td><?php print $fetch_sales_r['product_name']; ?></td>
	<td style="text-align:right;"><?php print $total_sr_qty = number_format(abs($fetch_sales_r['quantity']),2,'.',''); ?></td>
    <td align="right"><?php print $total_sr_tk = number_format(abs($fetch_sales_r['total_value']),2,'.',''); ?></td>
</tr>

<?php 
$total_sale_qr +=$total_sr_qty;
$total_sale_r +=$total_sr_tk;

} // while 
?>

<tr>
	<th colspan="1"> মোট বিক্রয় ফেরত </th>
    <th align="right"> <?php echo number_format(abs($total_sale_qr),2,'.',''); ?> </th>
	<th align="right"> <?php echo number_format(abs($total_sale_r),2,'.',''); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> ব্যাংক উত্তোলন </th> 
</tr>

<tr>
	<th colspan="2"> ব্যাংকের নাম </th>
    <th> টাকা </th>
</tr>

<?php  
$bank_withdraw =0;
$sql = $conn->prepare("SELECT 
	
	A.`s_b_id`, 
	sum(A.`u_total_taka`) AS u_total_taka, 
	B.`bank_name`, 
	B.`account_no`
	
FROM `bank_joma` A 
JOIN `bank_setup` B ON (A.`s_b_id` = B.`bank_id`) 

WHERE A.`joma_date` = '".$date."' AND A.`bank_status` = 'uttolon' AND A.`on_way` = 'active' 
GROUP BY A.s_b_id
ORDER BY B.`bank_name` ASC, B.`account_no` ASC ");
$sql->execute();
$bank_u_qry = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($bank_u_qry AS $bank_fetch_u){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php echo $bank_fetch_u['bank_name']; ?>, <?php echo $bank_fetch_u['account_no']; ?></b></td>
	<td align="right"><b><?php echo number_format($bank_fetch_u['u_total_taka'],2,'.',','); ?></b></td>
</tr>

<tr>     
	<td colspan="3">
	
<?php
$sql = $conn->prepare("SELECT 
	
	A.`u_total_taka`, 
	IFNULL(CONCAT(d_bank.bank_name,', ',d_bank.account_no),A.byer) AS deposit_bank
	
FROM `bank_joma` A 
LEFT JOIN `bank_joma` d_to ON (A.bank_id = d_to.lc_id) 
LEFT JOIN `bank_setup` d_bank ON (d_to.`s_b_id` = d_bank.`bank_id`) 

WHERE A.s_b_id = '".$bank_fetch_u['s_b_id']."' AND A.`joma_date` = '".$date."' AND A.`bank_status` = 'uttolon' AND A.`on_way` = 'active' 
ORDER BY A.`bank_id` ASC ");
$sql->execute();
$bank_result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($bank_result AS $bank_list){
	print "To: $bank_list[deposit_bank] - " . number_format($bank_list['u_total_taka'],2,'.',','). " Tk. <br />";
} // foreach 
?>
	</td>
</tr>

<?php
$bank_withdraw +=$bank_fetch_u['u_total_taka'];

} // foreach 
?>

<tr>
	<th colspan="2"> মোট ব্যাংক উত্তোলন </th>
    <th align="right"> <?php echo number_format($bank_withdraw,2,'.',','); ?> </th>
</tr>
	
<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> ট্রান্সপোর্ট জমা </th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$total11 = 0;
$sql = $conn->prepare("SELECT reason, sum(ot_joma) AS ot_joma FROM `o_joma` WHERE sub_id IN (68) AND `eng_date` = '".$date."' AND `on_way` = 'active' AND `ot_joma` != '0' GROUP BY o_joma.`reason` ORDER BY o_joma.`reason` ASC ");	
$sql->execute();
$tc_result_data = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($tc_result_data AS $tc_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $tc_result_data['reason']; ?></b></td>
	<td align="right"><b><?php echo number_format($tc_result_data['ot_joma'],2,'.',','); ?></b></td>
</tr>

<tr title="Ledger Name: ট্রান্সপোর্ট জমা/খরচ"> 
	<td colspan="3"> 
	
<?php
$qry7 = $conn->prepare("SELECT id, `marfot`, `ot_joma` FROM `o_joma` WHERE sub_id IN (68) AND reason = '".$tc_result_data['reason']."' AND ot_joma != '0' AND `eng_date` = '".$date."' AND `on_way` = 'active' ORDER BY `id` ASC ");	
$qry7->execute();
$ojoma_qry = $qry7->fetchAll(PDO::FETCH_ASSOC);
foreach($ojoma_qry AS $joma_fetch){
	
	echo "<b style=color:red;>&#8594; " . $joma_fetch['id']. '</b> - ' .$joma_fetch['marfot'] . ' - ' . number_format($joma_fetch['ot_joma'],2,'.',',') . ' Tk. <br />';
	
} // foreach 
?>

	</td>
</tr>

<?php
$total11 +=$tc_result_data['ot_joma'];

} // foreach


## Transport Challan
$total_transport_in = 0;
$qry = $conn->prepare("SELECT truck_no, sum(transport_cost) AS transport_in FROM (SELECT `truck_no`, (`rent` + `delivery` + `scale`) AS `transport_cost` FROM `transport_challan` WHERE `date` = '".$_GET['date']."' AND (`rent` + `delivery` + `scale`) > 0 GROUP BY `challan_no`) T GROUP BY truck_no ORDER BY `truck_no` ASC ");	
$qry->execute();
$transport_in_re = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($transport_in_re AS $transport_in){
?>

<tr title="ট্রান্সপোর্ট চালান">    
	<td colspan="2"><?php echo $transport_in['truck_no']; ?></td>
	<td align="right"><?php echo number_format($transport_in['transport_in'],2,'.',','); ?></td>
</tr>

<?php 
$total_transport_in +=$transport_in['transport_in'];
} // while 

$total_transport_in = $total_transport_in + $total11;
?>

<tr>
	<th colspan="2"> মোট ট্রান্সপোর্ট জমা </th>
    <th align="right"><?php print number_format($total_transport_in,2,'.',','); ?></th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> খোরাকী খাতে জমা </th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$khoraki_total = 0;
$sql = $conn->prepare("SELECT o_joma.`sub_id`, other_co_in_setup.c_name, sum(o_joma.ot_joma) AS ot_joma FROM `o_joma` JOIN other_co_in_setup ON (o_joma.sub_id = other_co_in_setup.id) WHERE other_co_in_setup.subject_name IN ('খোরাকী খাতে')  AND o_joma.`eng_date` = '".$date."' AND `on_way` = 'active' AND o_joma.`ot_joma` != '0' GROUP BY o_joma.`sub_id` ORDER BY o_joma.`sub_id` ASC ");	
$sql->execute();
$dc_result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($dc_result AS $dc_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $dc_result_data['c_name']; ?></b></td>
	<td align="right"><b><?php echo number_format($dc_result_data['ot_joma'],2,'.',','); ?></b></td>
</tr>

<tr title="Ledger Name: খোরাকী খাতে">    
	<td colspan="3">
	
<?php
$qry = $conn->prepare("SELECT id, reason, ot_joma FROM `o_joma` WHERE sub_id = '".$dc_result_data['sub_id']."' AND ot_joma != '0' AND `eng_date` = '".$date."' ORDER BY `id` ASC ");	
$qry->execute();
$khoraki_re = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($khoraki_re AS $khoraki_fetch){
	
	echo "<b style=color:red;>&#8594; " . $khoraki_fetch['id'] . '</b> - ' . nl2br($khoraki_fetch['reason']) . ' - ' . number_format($khoraki_fetch['ot_joma'],2,'.',',') . ' Tk.' . '<br />';
	
} // foreach 
?>
	</td>
</tr>

<?php 
$khoraki_total +=$dc_result_data['ot_joma'];
} // foreach 
?>

<tr>
	<th colspan="2"> মোট খোরাকী খাতে জমা </th>
    <th align="right"> <?php print number_format($khoraki_total,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> খরিদ ও বিক্রি খাতে জমা </th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$pur_sales_receive_total = 0;
$sql = $conn->prepare("SELECT o_joma.`sub_id`, other_co_in_setup.c_name, sum(o_joma.ot_joma) AS ot_joma FROM `o_joma` JOIN other_co_in_setup ON (o_joma.sub_id = other_co_in_setup.id) WHERE other_co_in_setup.subject_name IN ('খরিদ ও বিক্রি')  AND o_joma.`eng_date` = '".$date."' AND `on_way` = 'active' AND o_joma.`ot_joma` != '0' GROUP BY o_joma.`sub_id` ORDER BY o_joma.`sub_id` ASC ");	
$sql->execute();
$sr_result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($sr_result AS $sr_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $sr_result_data['c_name']; ?></b></td>
	<td align="right"><b><?php echo number_format($sr_result_data['ot_joma'],2,'.',','); ?></b></td>
</tr>

<tr title="Ledger Name: খরিদ ও বিক্রি">    
	<td colspan="3">
	
<?php
$qry = $conn->prepare("SELECT id, reason, ot_joma FROM `o_joma` WHERE sub_id = '".$sr_result_data['sub_id']."' AND `ot_joma` != '0' AND `eng_date` = '".$date."' ORDER BY `id` ASC ");
$qry->execute();
$pur_sales_cost = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($pur_sales_cost AS $pur_sales_cost_fetch){
	
	echo "<b style=color:red;>&#8594; " . $pur_sales_cost_fetch['id'] . '</b> - ' . nl2br($pur_sales_cost_fetch['reason']) . ' - ' . number_format($pur_sales_cost_fetch['ot_joma'],2,'.',',') . ' Tk.' . '<br />';

} // foreach 
?>
	</td>
</tr>

<?php
$pur_sales_receive_total +=$sr_result_data['ot_joma'];
} // foreach 
?>

<tr>
	<th colspan="2"> মোট খরিদ ও বিক্রি খাতে জমা </th>
    <th align="right"> <?php print number_format($pur_sales_receive_total,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:green; font-size:16px;"> অন্যান্য খাতে জমা </th> 
</tr>

<tr>
	<th colspan=2> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$other_joma = 0;
$sql = $conn->prepare("SELECT o_joma.`sub_id`, other_co_in_setup.c_name, sum(o_joma.ot_joma) AS ot_joma FROM `o_joma` JOIN other_co_in_setup ON (o_joma.sub_id = other_co_in_setup.id) WHERE other_co_in_setup.subject_name NOT IN ('খোরাকী খাতে','ট্রান্সপোর্ট জমা/খরচ','খরিদ ও বিক্রি')  AND o_joma.`eng_date` = '".$date."' AND `on_way` = 'active' AND o_joma.`ot_joma` != '0' GROUP BY o_joma.`sub_id` ORDER BY o_joma.`sub_id` ASC ");	
$sql->execute();
$dr_result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($dr_result AS $dr_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $dr_result_data['c_name']; ?></b></td>
	<td align="right"><b><?php echo number_format($dr_result_data['ot_joma'],2,'.',','); ?></b></td>
</tr>

<tr title="Ledger Name: অন্যান্য খরচ">    
	<td colspan="3">
	
<?php 
$sql = $conn->prepare("SELECT id, reason, ot_joma FROM `o_joma` WHERE sub_id = '".$dr_result_data['sub_id']."' AND ot_joma != '0' AND `eng_date` = '".$date."' ORDER BY `id` ASC");
$sql->execute();
$ojoma_qry2 = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($ojoma_qry2 AS $joma_fetch2){
	
	echo "<b style=color:red;>&#8594; " . $joma_fetch2['id'] . '</b> - ' . nl2br($joma_fetch2['reason']) . ' - ' . number_format($joma_fetch2['ot_joma'],2,'.',',') . ' Tk.' . '<br />';
	
} // foreach 
?>
	</td>
</tr>

<?php 
$other_joma +=$dr_result_data['ot_joma'];
} // while 
?>

<tr>
	<th colspan="2"> মোট অন্যান্য খাতে জমা </th>
    <th align="right"> <?php print number_format($other_joma,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>

<?php 
	$total_joma_taka = number_format($pc + $total_cr + $mohajon_rec + $mohajon_challan + $total_sale + $total_sale_r + $bank_withdraw + $total_transport_in + $khoraki_total + $other_joma + $pur_sales_receive_total,2,'.',''); 
?>

<tr>
	<th colspan=2 style="font-size:14px;"><font color="green"> সর্বমোট জমা: </font></th>
	<th align="right" style="color:#008000; font-size:14px;"><?php print number_format($total_joma_taka,2,'.',','); ?></th>
</tr>

</table>






<?php
#..................... CREDIT SIDE ....................................
?>




<table id="customers" style="width:630px; height:auto; float:right; margin-top:5px;">

<tr>
	<th align="center" colspan="3" style="font-size:18px; color:red;"> খরচ </th>
</tr>

<tr>
	<th align="center" colspan="3"> &nbsp; </th>
</tr>

<tr>
	<th align="center" colspan="3"></th>
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> বাকি বিক্রয় (কাস্টমার)</th> 
</tr>

<tr>
	<th> ক্রেতার নাম </th>
	<th> পূর্বের বকেয়া  </th>
    <th> টাকা </th>
</tr> 

<?php  
$due_sales_tk =0;
  
$qry8 = $conn->prepare("SELECT 

	A.`challan_no`,
	((sum(A.`total_value`) + A.`labour`)) AS `due`, 
	CONCAT(B.`name`,',',B.`address`) AS `customer_name`,
	A.`previous_balance`	
	
FROM `info_primery_delivery` A 
JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 

WHERE A.`date` = '".$_GET['date']."' AND A.`challan_no` != '0' AND `customer_id` NOT IN (118) AND A.`quantity` != '0' AND A.`buyer_type` = 'Customer' GROUP BY A.`challan_no` ORDER BY A.`challan_no` ASC");
$qry8->execute();
$due_sales_qry = $qry8->fetchAll(PDO::FETCH_ASSOC);
foreach($due_sales_qry AS $due_fetch){	
?>	

<tr>	
    <td title="Challan: <?php echo $due_fetch['challan_no']; ?>">
		<b style="color:red;">→ <?php echo $due_fetch['customer_name']; ?></b><br />
		<span style="white-space:nowrap;">
		<?php 
			$qry_item = $conn->prepare("SELECT A.*, B.`product_name` 
			FROM `info_primery_delivery` A 
			JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
			WHERE A.`challan_no` = '".$due_fetch['challan_no']."' ORDER BY A.`id` ASC ");
			$qry_item->execute();
			$fetch_item = $qry_item->fetchAll(PDO::FETCH_ASSOC);
			foreach($fetch_item AS $fetch_item_re){  
				print "<li>$fetch_item_re[product_name] <b>($fetch_item_re[quantity] <span>&#215;</span>" . number_format($fetch_item_re['price'],2,'.','').")</b> </li>";
			}	
		?> 
		</span>
	</td>
	
	<?php if($due_fetch['previous_balance'] > 700000){ ?>
	<td align="right" style="color:red; font-weight:bold;"><?php echo number_format($due_fetch['previous_balance'],2,'.',','); ?></td>
	<?php }else{ ?>
	<td align="right"><?php echo number_format($due_fetch['previous_balance'],2,'.',','); ?></td>
	<?php } ?>
	
    <td align="right"><?php echo number_format($due_fetch['due'],2,'.',','); ?></td>
</tr>

<?php 
$due_sales_tk +=$due_fetch['due'];

} // while 
?>

<tr>
	<th colspan="2"> মোট বাকি বিক্রয় </th>
    <th align="right"> <?php echo number_format($due_sales_tk,2,'.',','); ?> </th>
</tr>

<tr>
	<td align="center" colspan="3"></td>
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> বাকি বিক্রয় (মহাজন) </th> 
</tr>

<tr>
	<th colspan="2"> মহাজনের নাম </th>
    <th> টাকা </th>
</tr> 

<?php  
$due_sales_tk2 =0;
  
$qry8 = $conn->prepare("SELECT 

	A.`challan_no`,
	((sum(A.`total_value`) + A.`labour`) - A.`receive`) AS `due`, 
	CONCAT(B.`name`,',',B.`address`) AS `supplier_name` 
	
FROM `info_primery_delivery` A 
JOIN `supplier_setup` B ON (A.`customer_id` = B.`id`) 

WHERE A.`date` = '".$_GET['date']."' AND A.`challan_no` <> '0' AND `customer_id` <> '0' AND A.`quantity` <> '0' AND A.`buyer_type` = 'Supplier' 
GROUP BY A.`challan_no` 
ORDER BY A.`challan_no` ASC");
$qry8->execute();
$mdue_sales_qry = $qry8->fetchAll(PDO::FETCH_ASSOC);
foreach($mdue_sales_qry AS $mdue_fetch){
	
if($mdue_fetch['due'] <= 0){
	// do nothing
}else{	
?>	

<tr>	
    <td colspan="2"><?php echo $mdue_fetch['supplier_name']; ?></td>
    <td align="right"><?php echo $net_due = number_format($mdue_fetch['due'],2,'.',''); ?></td>
</tr>

<?php 
$due_sales_tk2 +=$net_due;

} //else
	
} // while 
?>

<tr>
	<th colspan="2"> মোট বাকি বিক্রয় </th>
    <th align="right"> <?php echo number_format($due_sales_tk2,2,'.',''); ?> </th>
</tr>

<tr>
	<th align="center" colspan="3"></th>
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> কাস্টমার পেমেন্ট </th> 
</tr>

<tr>
	<th> ক্রেতার নাম </th>
    <th> মোট ব্যালেন্স </th>
	<th> টাকা </th>
</tr>

<?php 
$cp_sl=1;
$cp_count=0;
$total_cp = 0;
   
$qry3 = $conn->prepare("SELECT 

	info_primery_delivery.`customer_id`, 
	info_primery_delivery.`receive`, 
	info_primery_delivery.`challan_no`, 
	sum(info_primery_delivery.`quantity`) AS `quantity`,
	CONCAT(customer_setup.`name`,',',customer_setup.`address`) AS `customer_name`,
	info_primery_delivery.`previous_balance`,
	IFNULl(CONCAT(bank_setup.bank_name,' - ',bank_setup.account_no),info_primery_delivery.particular2) AS bank_info

FROM `info_primery_delivery`  
JOIN `customer_setup` ON (info_primery_delivery.customer_id = customer_setup.id) 
LEFT JOIN bank_joma ON (info_primery_delivery.bank_pk_id = bank_joma.bank_id) 
LEFT JOIN bank_setup ON (bank_joma.s_b_id = bank_setup.bank_id)

WHERE info_primery_delivery.date='".$date."' AND info_primery_delivery.receive < 0 AND info_primery_delivery.buyer_type='Customer' GROUP BY info_primery_delivery.`challan_no` ORDER BY info_primery_delivery.`challan_no` ASC ");
$qry3->execute();
$qry_creceive = $qry3->fetchAll(PDO::FETCH_ASSOC);
foreach($qry_creceive AS $fetch_pccash){
$cp_count = $cp_sl++;
?>
<tr>     
	<td>
		<?php
			if($fetch_pccash['quantity'] > 0){
		?>		
			<a style="text-decoration:none; color:#0000FF; font-size:12px;" title="click for memo details" href="javascript:cash_memo('<?php echo $fetch_pccash['challan_no']; ?>','Sales Invoice');"><?php echo $fetch_pccash['challan_no']; ?> - <?php echo $fetch_pccash['customer_name']; ?> </a>
		<?php
			}else{
		?>
			<a style="text-decoration:none; color:#0000FF; font-size:12px;" title="click for memo details" href="javascript:cash_memo('<?php echo $fetch_pccash['challan_no']; ?>','Payment Invoice');"><?php echo $fetch_pccash['challan_no']; ?> - <?php echo $fetch_pccash['customer_name']; ?> </a>
		<?php
			}
		?>	
		
		<br />
		<font color="red"><?php echo $fetch_pccash['bank_info']; ?></font>
	</td>
	
    <?php if($fetch_pccash['previous_balance'] > 700000){ ?>
	<td align="right" style="color:red; font-weight:bold;"><?php echo number_format($fetch_pccash['previous_balance'],2,'.',','); ?></td>
	<?php }else{ ?>
	<td align="right"><?php echo number_format($fetch_pccash['previous_balance'],2,'.',','); ?></td>
	<?php } ?>
	
	<td style="text-align:right;"><?php echo number_format(abs($fetch_pccash['receive']),2,'.',','); ?></td>
</tr>

<?php 
$total_cp +=abs($fetch_pccash['receive']);
} // while 
?>

<tr>
	<th colspan="2"> মোট কাস্টমার পেমেন্ট  (<?php print $cp_count; ?>)</th>
    <th style="text-align:right;"> <?php echo number_format($total_cp,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> মহাজন পেমেন্ট </th> 
</tr>

<tr>
	<th colspan="2"> নাম  </th>
    <th> টাকা </th>
</tr>

<?php
$mohajon_payment =0;
$sql = $conn->prepare("SELECT A.`k_s_id`, SUM(A.`total_pay`) AS total_pay, B.`name` 
FROM `k_s_payment` A 
JOIN `supplier_setup` B ON (A.`k_s_id` = B.`id`) 
WHERE A.`pay_date` = '".$date."' AND A.`on_way` = 'active' AND A.`acc_name` IS NULL 
GROUP BY A.`k_s_id`
ORDER BY B.`name` ASC ");
$sql->execute();
$port_qry = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($port_qry AS $port_sp){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $port_sp['name']; ?></b></td>
	<td align="right"><b><?php echo number_format($port_sp['total_pay'],2,'.',','); ?></b></td>
</tr>

<tr>    
	<td colspan="3">
	
<?php
$qry = $conn->prepare("SELECT id, marfot, total_pay FROM `k_s_payment` WHERE k_s_id = '".$port_sp['k_s_id']."' AND `pay_date` = '".$date."' AND `on_way` = 'active' AND `acc_name` IS NULL ORDER BY `id` ASC ");	
$qry->execute();
$khoraki_re = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($khoraki_re AS $khoraki_fetch){
	
	echo "<b style=color:red;>&#8594; " . $khoraki_fetch['id'] . '</b> - ' . nl2br($khoraki_fetch['marfot']) . ' - ' . number_format($khoraki_fetch['total_pay'],2,'.',',') . ' Tk.' . '<br />';
	
} // foreach 
?>
	</td>
</tr>

<?php 
$mohajon_payment +=$port_sp['total_pay'];

} // while 
?>

<tr>
	<th colspan="2"> মোট মহাজন পেমেন্ট </th>
    <th align="right"> <?php echo number_format($mohajon_payment,2,'.',','); ?> </th>
</tr>

<tr>
	<td align="center" colspan="3"></td>
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> ব্যাংক ডিপোজিট </th> 
</tr>

<tr>
	<th colspan="2"> ব্যাংকের নাম </th>
    <th> টাকা </th>
</tr>

<?php  
$bank_deposit = 0;
$qry12 = $conn->prepare("SELECT A.`s_b_id`, B.`bank_name`, B.`account_no`, SUM(A.`total_taka`) AS total_taka 
FROM `bank_joma` A 
JOIN `bank_setup` B ON (A.`s_b_id` = B.`bank_id`) 
WHERE A.`joma_date` = '".$date."' AND A.`bank_status` = 'joma' AND A.`on_way` = 'active' 
GROUP BY A.`s_b_id`
ORDER BY B.`bank_name` ASC, B.`account_no` ASC ");
$qry12->execute();
$bank_u_qry2 = $qry12->fetchAll(PDO::FETCH_ASSOC);
foreach($bank_u_qry2 AS $bank_fetch_u2){
?>

<tr>     
	<td colspan="2" style="color:blue;"><b><?php echo $bank_fetch_u2['bank_name']; ?>, <?php echo $bank_fetch_u2['account_no']; ?></b></td>
	<td style="text-align:right;"><b><?php echo number_format($bank_fetch_u2['total_taka'],2,'.',','); ?></b></td>
</tr>

<tr>
	<td colspan="3">
	
<?php
## Customer Receive
$customer_sql = $conn->prepare("SELECT 
 
	CONCAT(customer_setup.`name`,',',customer_setup.`address`) AS `customer_name`,
	info_primery_delivery.`receive`

FROM `info_primery_delivery`  
JOIN `customer_setup` ON (info_primery_delivery.`customer_id` = customer_setup.`id`) 
JOIN `bank_joma` ON (info_primery_delivery.`bank_pk_id` = bank_joma.`bank_id`) 

WHERE bank_joma.`s_b_id` = '".$bank_fetch_u2['s_b_id']."' AND info_primery_delivery.`date` = '".$date."' AND info_primery_delivery.`receive` != '0' AND info_primery_delivery.`customer_id` NOT IN (118) AND info_primery_delivery.`buyer_type` = 'Customer' 

GROUP BY info_primery_delivery.`challan_no` 
ORDER BY info_primery_delivery.`challan_no` ASC ");
$customer_sql->execute();
$customer_list = $customer_sql->fetchAll(PDO::FETCH_ASSOC);
foreach($customer_list AS $customer_list_data){
	print "$customer_list_data[customer_name] - ". number_format($customer_list_data['receive'],2,'.',',') ."<br />";
} // foreach
## end

## Bank Withdraw From
if($customer_sql->rowCount() == 0){
	
	$sql = $conn->prepare("SELECT 
	
		A.`total_taka`, 
		IFNULL(CONCAT(w_bank.bank_name,', ',w_bank.account_no),A.byer) AS withdraw_bank
	
	FROM `bank_joma` A 
	LEFT JOIN `bank_joma` w_frm ON (A.lc_id = w_frm.bank_id) 
	LEFT JOIN `bank_setup` w_bank ON (w_frm.`s_b_id` = w_bank.`bank_id`) 

	WHERE A.s_b_id = '".$bank_fetch_u2['s_b_id']."' AND A.`joma_date` = '".$date."' AND A.`bank_status` = 'joma' AND A.`on_way` = 'active' 
	ORDER BY A.`bank_id` ASC ");
	$sql->execute();
	$bank_result = $sql->fetchAll(PDO::FETCH_ASSOC);
	foreach($bank_result AS $bank_list){
		print "From: $bank_list[withdraw_bank] - " . number_format($bank_list['total_taka'],2,'.',','). " Tk. <br />";
	} // foreach 

}
## end
?>
	</td>
</tr>

<?php
$bank_deposit +=$bank_fetch_u2['total_taka'];

} // foreach 
?>

<tr>
	<th colspan="2"> মোট ব্যাংক ডিপোজিট </th>
    <th align="right"> <?php echo number_format($bank_deposit,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> ট্রান্সপোর্ট খরচ </th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$transport_out = 0;
$sql = $conn->prepare("SELECT reason, sum(ot_khoroj) AS ot_khoroj FROM `o_joma` WHERE sub_id IN (68) AND `eng_date` = '".$date."' AND `on_way` = 'active' AND `ot_khoroj` != '0' GROUP BY o_joma.`reason` ORDER BY o_joma.`reason` ASC ");	
$sql->execute();
$tc_result_data = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($tc_result_data AS $tc_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $tc_result_data['reason']; ?></b></td>
	<td align="right"><b><?php echo number_format($tc_result_data['ot_khoroj'],2,'.',','); ?></b></td>
</tr>

<tr title="Ledger Name: ট্রান্সপোর্ট জমা/খরচ">    
	<td colspan="3">
	
<?php
$sql = $conn->prepare("SELECT id, `marfot`, `ot_khoroj` FROM `o_joma` WHERE sub_id IN (68) AND reason = '".$tc_result_data['reason']."' AND ot_khoroj != '0' AND `eng_date` = '".$date."' AND `on_way` = 'active' ORDER BY `id` ASC ");	
$sql->execute();
$ocost_qry = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($ocost_qry AS $cost_fetch){
	
	echo "<b style=color:red;>&#8594; " . $cost_fetch['id']. '</b> - ' . $cost_fetch['marfot'] . ' - ' . number_format($cost_fetch['ot_khoroj'],2,'.',',') . ' Tk. <br />';
	
} // foreach 
?>
	</td>
</tr>

<?php
$transport_out +=$tc_result_data['ot_khoroj'];

} // foreach
?>

<tr>
	<th colspan="2"> মোট ট্রান্সপোর্ট খরচ </th>
    <th align="right"><?php print number_format($transport_out,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> খোরাকী খাতে খরচ </th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$khoraki_cost_total = 0;
$sql = $conn->prepare("SELECT o_joma.`sub_id`, other_co_in_setup.c_name, sum(o_joma.ot_khoroj) AS ot_khoroj FROM `o_joma` JOIN other_co_in_setup ON (o_joma.sub_id = other_co_in_setup.id) WHERE other_co_in_setup.subject_name IN ('খোরাকী খাতে')  AND o_joma.`eng_date` = '".$date."' AND `on_way` = 'active' AND o_joma.`ot_khoroj` != '0' GROUP BY o_joma.`sub_id` ORDER BY o_joma.`sub_id` ASC ");	
$sql->execute();
$dc_result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($dc_result AS $dc_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $dc_result_data['c_name']; ?></b></td>
	<td align="right"><b><?php echo number_format($dc_result_data['ot_khoroj'],2,'.',','); ?></b></td>
</tr>

<tr title="Ledger Name: খোরাকী খাতে">    
	<td colspan="3">
	
<?php
$qry = $conn->prepare("SELECT id, reason, ot_khoroj FROM `o_joma` WHERE sub_id = '".$dc_result_data['sub_id']."' AND ot_khoroj != '0' AND `eng_date` = '".$date."' ORDER BY `id` ASC ");	
$qry->execute();
$khoraki_re = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($khoraki_re AS $khoraki_fetch){
	
	echo "<b style=color:red;>&#8594; " . $khoraki_fetch['id'] . '</b> - ' . nl2br($khoraki_fetch['reason']) . ' - ' . number_format($khoraki_fetch['ot_khoroj'],2,'.',',') . ' Tk.' . '<br />';
	
} // foreach 
?>
	</td>
</tr>

<?php 
$khoraki_cost_total +=$dc_result_data['ot_khoroj'];
} // foreach 
?>

<tr>
	<th colspan="2"> মোট খোরাকী খাতে খরচ </th>
    <th align="right"> <?php print number_format($khoraki_cost_total,2,'.',','); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> বেতন খাতে খরচ </th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$salary_total = 0;
$qry = $conn->prepare("SELECT 
	
	B.`subject_name`, 
	B.`c_name`, 
	A.reason, 
	sum(A.ot_khoroj) AS ot_khoroj 
	
FROM `o_joma` A 
JOIN `other_co_in_setup` B ON (A.`sub_id` = B.`id`) 

WHERE A.`eng_date` = '".$_GET['date']."' AND A.`on_way` = 'active' AND NOT A.`ot_khoroj` = '0' AND B.`subject_name` IN ('বেতন')  

GROUP BY A.`sub_id`, A.reason
ORDER BY B.`id` ASC ");
$qry->execute();
$salary_cost = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($salary_cost AS $salary_cost_fetch){
?>

<tr title="Ledger Name: বেতন খাতে">    
	<td colspan="2"><?php print $salary_cost_fetch['c_name']; ?> (<?php print $salary_cost_fetch['reason']; ?>) </td>
	<td align="right"><?php print $salary_cost_fetch['ot_khoroj']; ?></td>
</tr>

<?php 
$salary_total +=$salary_cost_fetch['ot_khoroj'];
} // while 
?>

<tr>
	<th colspan="2"> মোট বেতন খাতে খরচ </th>
    <th align="right"> <?php print number_format($salary_total,2,'.',''); ?> </th>
</tr>

<tr>
	<td colspan="3"></td> 
</tr>	

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> খরিদ ও বিক্রি খাতে খরচ </th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$t_pur_sales_cost = 0;
$t_supplier_challan =0;
$sql = $conn->prepare("SELECT o_joma.`sub_id`, other_co_in_setup.c_name, sum(o_joma.ot_khoroj) AS ot_khoroj FROM `o_joma` JOIN other_co_in_setup ON (o_joma.sub_id = other_co_in_setup.id) WHERE other_co_in_setup.subject_name IN ('খরিদ ও বিক্রি')  AND o_joma.`eng_date` = '".$date."' AND `on_way` = 'active' AND o_joma.`ot_khoroj` != '0' GROUP BY o_joma.`sub_id` ORDER BY o_joma.`sub_id` ASC ");	
$sql->execute();
$sc_result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($sc_result AS $sc_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $sc_result_data['c_name']; ?></b></td>
	<td align="right"><b id="khorid_sales_tk<?php print $sc_result_data['sub_id']; ?>"></b></td>
</tr>

<tr title="Ledger Name: খরিদ ও বিক্রি">    
	<td colspan="3">
	
<?php
$qry = $conn->prepare("SELECT id, reason, ot_khoroj FROM `o_joma` WHERE sub_id = '".$sc_result_data['sub_id']."' AND `ot_khoroj` != '0' AND `eng_date` = '".$date."' ORDER BY `id` ASC ");
$qry->execute();
$pur_sales_cost = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($pur_sales_cost AS $pur_sales_cost_fetch){
	
	echo "<b style=color:red;>&#8594; " . $pur_sales_cost_fetch['id'] . '</b> - ' . nl2br($pur_sales_cost_fetch['reason']) . ' - ' . number_format($pur_sales_cost_fetch['ot_khoroj'],2,'.',',') . ' Tk.' . "<br />";
	
} // foreach 
?>

<?php	
$row_supplier_challan=0;
## TOTAL PURCHASE
$qry = $conn->prepare("SELECT A.challan_no, A.brand, B.product_name, sum(A.`total_price`) AS `total_value` 
FROM `supplier_challan` A 
JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
WHERE A.`date` >= '2021-02-21' AND A.`date` = '".$date."' AND B.`other_ledger_id` = '".$sc_result_data['sub_id']."' AND A.`challan_no` != '0' GROUP BY A.`product_id` ORDER BY B.`product_name` ASC");
$qry->execute();
$pp_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($pp_qry AS $fetch_pp){
	
	echo "<b style=color:red;>&#8594; " . $fetch_pp['challan_no'] . '</b> - ' .$fetch_pp['brand'] . ' - ' . $fetch_pp['product_name'] . ' - ' . number_format($fetch_pp['total_value'],2,'.',',') . ' Tk.' . "<br />";
	
	$row_supplier_challan += $fetch_pp['total_value'];
	$t_supplier_challan += $fetch_pp['total_value'];
	
} // foreach
## end purchase	
?>	
	
	</td>
</tr>

<?php
$t_pur_sales_cost +=$sc_result_data['ot_khoroj'];
?>

<script>
$("#khorid_sales_tk<?php print $sc_result_data['sub_id']; ?>").html("<?php print number_format($sc_result_data['ot_khoroj'] + $row_supplier_challan,2,'.',','); ?>");
</script>

<?php
} // foreach 

$pur_sales_total = $t_pur_sales_cost + $t_supplier_challan;
?>

<tr>
	<th colspan="2"> মোট খরিদ ও বিক্রি খাতে খরচ </th>
    <th align="right"> <?php print number_format($pur_sales_total,2,'.',','); ?> </th>
</tr>

<tr>
	<td align="center" colspan="3"></td>
</tr>

<tr>
	<th colspan="3" style="background-color:#CCCCCC; color:red; font-size:16px;"> অন্যান্য খাতে খরচ</th> 
</tr>

<tr>
	<th colspan="2"> খতিয়ানের নাম </th>
    <th> টাকা </th>
</tr>

<?php
$net_other_cost = 0;
$sql = $conn->prepare("SELECT o_joma.`sub_id`, other_co_in_setup.c_name, sum(o_joma.ot_khoroj) AS ot_khoroj FROM `o_joma` JOIN other_co_in_setup ON (o_joma.sub_id = other_co_in_setup.id) WHERE other_co_in_setup.subject_name NOT IN ('খোরাকী খাতে','ট্রান্সপোর্ট জমা/খরচ','বেতন','খরিদ ও বিক্রি')  AND o_joma.`eng_date` = '".$date."' AND `on_way` = 'active' AND o_joma.`ot_khoroj` != '0' GROUP BY o_joma.`sub_id` ORDER BY o_joma.`sub_id` ASC ");	
$sql->execute();
$dc_result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($dc_result AS $dc_result_data){
?>

<tr>
	<td style="text-align:left; text-align:left; color:blue;" colspan="2"><b><?php print $dc_result_data['c_name']; ?></b></td>
	<td align="right"><b><?php echo number_format($dc_result_data['ot_khoroj'],2,'.',','); ?></b></td>
</tr>

<tr title="Ledger Name: অন্যান্য খরচ">    
	<td colspan="3">
	
<?php 
$sql = $conn->prepare("SELECT id, reason, ot_khoroj FROM `o_joma` WHERE sub_id = '".$dc_result_data['sub_id']."' AND ot_khoroj != '0' AND `eng_date` = '".$date."' ORDER BY `id` ASC");
$sql->execute();
$ojoma_qry2 = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($ojoma_qry2 AS $joma_fetch2){
	
	echo "<b style=color:red;>&#8594; " . $joma_fetch2['id'] . '</b> - ' . nl2br($joma_fetch2['reason']) . ' - ' . number_format($joma_fetch2['ot_khoroj'],2,'.',',') . ' Tk.' . '<br />';
	
} // foreach 
?>
	</td>
</tr>

<?php 
$net_other_cost +=$dc_result_data['ot_khoroj'];
} // foreach 
?>

<tr>
	<th colspan="2"> মোট অন্যান্য খরচ </th>
    <th align="right"> <?php echo number_format($net_other_cost,2,'.',','); ?> </th>
</tr>

<?php 
	$total_cost_taka = number_format($due_sales_tk + $due_sales_tk2 + $total_cp + $mohajon_payment + $bank_deposit + $transport_out + $khoraki_cost_total + $salary_total + $pur_sales_total + $net_other_cost,2,'.',''); 
?>

<tr>
	<th colspan="2" style="font-size:14px;"><font color="red"> সর্বমোট খরচ: </font></th>
	<th align="right" style="color:#FF0000; font-size:14px;"><?php print number_format($total_cost_taka,2,'.',','); ?></th>
</tr>
</table>

<?php 
	$total_cash = number_format($total_joma_taka - $total_cost_taka,2,'.',''); 
?>

<!--########## NET CASH #############-->
<table id="customers" style="width:1050px; height:auto; float:left; margin-top:5px;">
<tr>
	<th align="left"> NET CASH : </th>
	<th align="center" style="font-size:16px; color:blue;"><?php print number_format($total_cash,2,'.',','); ?></th>
	<th align="right">
	<?php if($date == date("Y-m-d")){ ?>
	<input disabled="disabled" type="button" value="Ok">
	<?php }else{ ?>
	<input type="button" id="b" title="Click Here To Transfer This Cash For The Next Day's Opening" onclick="getPageName_shabek_cash('<?php echo "$total_cash,$pc,$date,0"; ?>');" value="Ok"></th>
	<?php } ?>
</tr>
</table>
<div id="load_action_cash" style="width:930px; height:auto; float:left; margin-top:5px;"></div>


<!-- Note Denomination -->
<table id="customers" style="width:400px; height:auto; float:left; margin-top:5px;">
<tr>
	<th colspan="3" style="text-align:center; vertical-align:middle;">Note Denominations</th>
</tr>
<tr>
	<th style="text-align:center; vertical-align:middle;">Note Name</th>
	<th style="text-align:center; vertical-align:middle;">Note Qty</th>
	<th style="text-align:center; vertical-align:middle;">Total Tk.</th>
</tr>
<?php
$total_note_qty = 0;
$total_total_tk = 0;

## query
$sql = $conn->prepare("SELECT note_name, sum(note_qty) AS note_qty, sum(total_tk) AS total_tk FROM `note_denomination` WHERE note_qty > 0 AND date = '".$date."' GROUP BY note_name ORDER BY `note_name` DESC");
$sql->execute();
$result_cl = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result_cl as $fetch){
?>

<tr>
	<td style="text-align:center; vertical-align: middle;"><?php print $fetch['note_name']; ?></td>
	<td style="text-align:center; vertical-align: middle;"><?php print round($fetch['note_qty']); ?></td>
	<td style="text-align:right; vertical-align: middle;"><?php print number_format($fetch['total_tk'],2,'.',','); ?></td>
</tr>

<?php
	$total_note_qty += $fetch['note_qty'];
	$total_total_tk += $fetch['total_tk'];
} // foreach
?>

<tr>
	<th style="text-align:center; vertical-align: middle;">Total</th>
	<th style="text-align:center; vertical-align: middle;"><?php print round($total_note_qty); ?></th>
	<th style="text-align:right; vertical-align: middle;"><?php print number_format($total_total_tk,2,'.',','); ?></th>
</tr>
</table>


<!-- CASH ON HAND -->
<table id="customers" style="width:400px; height:auto; float:right; margin-top:5px;">
	<?php   
	$total_c_on_hand = 0;
	$qry = $conn->prepare("SELECT * FROM cash_closing WHERE date='".$date."' AND user IN (2,10,11) ORDER BY `id` ASC ");
	$qry->execute();
	$fetch_list2 = $qry->fetchAll(PDO::FETCH_ASSOC);
	foreach($fetch_list2 AS $fetch){
	?>
	<tr>
		<td style="text-align:right;"><?php echo $fetch['cash_head']; ?></td>
		<td style="text-align:right;"><?php echo number_format($fetch['payment_amount'],2,'.',','); ?></td>
	</tr>
	<?php
		$total_c_on_hand += $fetch['payment_amount'];
	}
	?>
	<tr>
		<th style="text-align:right;">Total Cash On Hand</th>
		<th style="text-align:right; color:blue;"><?php echo number_format($total_c_on_hand,2,'.',','); ?></th>
	</tr>
	<tr>
		<th style="text-align:right;">Cash &#177;</th>
		<th style="text-align:right;"><?php echo number_format($total_c_on_hand - $total_cash,2,'.',','); ?></th>
	</tr>
</table>

<table style="width:1050px; height:auto; float:left; margin-top:50px;">
	<tr>
		<td align="left"> <b style="border-top:1px solid;"> ম্যানেজার স্বাক্ষর </b> </td>	
		<td align="right"> <b style="border-top:1px solid;"> ক্যাশিয়ারের স্বাক্ষর </b> </td>
	</tr>
</table>	
<!--#######################-->

<?php 
}else{
	echo "<center><font color=red> Please Fill Out All Fields For Details </center>";
}	
?>
</div>
</body>
</html>