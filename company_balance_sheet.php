<?php 
include("auth.php"); 
include("db.php"); 
include("clean.php"); 
?>

<html>
<meta charset="UTF-8">
<head>
<title>বার্ষিক সমাপনী রিপোর্ট</title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="icon" type="image/png" href="favicon.ico"/>

<style>
body{
	margin:5px;
}	
.table{
font-family:verdana;
font-size:12px;
}
#table{
	border-color:black;
}
#table tr td{
	border-color:black;
	vertical-align: middle;
}
#table tr th{
	border-color:black;
	vertical-align: middle;
}
@media print {
thead {display: table-header-group;}
.no-print{display: none !important; height: 0;}
a[href]:after {
    content: none !important;
  }
}
</style>

</head>

<body>

<?php 
if(!empty($_GET['date']) && !empty($_GET['to'])){

$date = clean($_GET['date']);
$to = clean($_GET['to']);
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;"> বার্ষিক সমাপনী রিপোর্ট </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($date)); ?> Upto: <?php print date("d-M-Y",strtotime($to)); ?></th>
</tr>

</table>


<table id="table" class="table table-hover table-condensed table-striped table-bordered">

<thead>
<tr>
	<th style="text-align:center;">লেজারের নাম</th>
	<th style="text-align:center;">নাম</th>
	<th style="text-align:center;">বিবরণ</th>
	<th style="text-align:center;">জমা টাকা</th>
	<th style="text-align:center;">খরচ টাকা</th>
	<th style="text-align:center;">পাওনা</th>
	<th style="text-align:center;">দেনা</th>
</tr>
</thead>

<tbody>

<?php 
$total_customer_dr =0;
$total_customer_cr =0;

$sql = $conn->prepare("SELECT ((IFNULL(customer_setup.balance,0) + IFNULL(sales.sales_amount,0) + IFNULL(sales.labour,0)) - IFNULL(sales.receive,0)) AS customer_balance 

FROM customer_setup 

LEFT JOIN (SELECT customer_id, sum(invoice_amount) AS sales_amount, sum(labour) AS labour, sum(receive) AS receive FROM (SELECT customer_id, labour, invoice_amount, receive FROM `info_primery_delivery` WHERE `date` <= '".$to."' AND `buyer_type` = 'Customer' GROUP BY `challan_no`) T GROUP BY customer_id) sales ON (customer_setup.id = sales.customer_id)

GROUP BY customer_setup.id");
$sql->execute();
$result_cr = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result_cr AS $fetch_customer_acc){
	
	if($fetch_customer_acc['customer_balance'] > 0){
		$total_customer_dr += $fetch_customer_acc['customer_balance'];
	}else{	
		$total_customer_cr += $fetch_customer_acc['customer_balance'];
	}	

} // end
?>

<tr>
	<td style="text-align:center;"><b><a target="_blink" href="all_customer_ledger.php?address=All&date=<?php print $to; ?>">কাস্টমার</a></b></td>
	<td></td>
	<td></td>
	<td style="text-align:right;"><?php print number_format($total_customer_dr,2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format(abs($total_customer_cr),2,'.',','); ?></td>
	<th style="text-align:right;"><?php print number_format($total_customer_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format(abs($total_customer_cr),2,'.',','); ?></th>
</tr>

<?php
$total_supplier_dr =0;
$total_supplier_cr =0;

// query
$sql = $conn->prepare("SELECT 

	((IFNULL(A.balance,0) + IFNULL(B.challan_tk,0) + IFNULL(D.receive,0)) - (IFNULL(D.net_total,0) + IFNULL(C.`total_pay`,0))) AS supplier_balance

FROM `supplier_setup` A 

LEFT JOIN (SELECT (sum(`total_price`) + sum(`bag_amount`) + sum(`labour`)) AS `challan_tk`, `supplier_id`, MAX(`id`) AS `last_id` FROM `supplier_challan` WHERE `date` <= '".$to."' GROUP BY `supplier_id`) B ON (A.`id` = B.`supplier_id`)

LEFT JOIN (SELECT `k_s_id`, sum(`total_pay`) AS `total_pay` FROM `k_s_payment` WHERE `pay_date` <= '".$to."' GROUP BY `k_s_id`) C ON (A.`id` = C.`k_s_id`) 

LEFT JOIN (SELECT customer_id, sum(`invoice_amount`) AS `net_total`, sum(`receive`) AS `receive` FROM (SELECT customer_id, invoice_amount, receive, MAX(CASE WHEN NOT `receive` = '' then `id` END) AS `last_receive_id` FROM `info_primery_delivery` WHERE `date` <= '".$to."' AND `buyer_type` = 'Supplier' GROUP BY `challan_no`) T GROUP BY customer_id) D ON (A.id = D.customer_id)

GROUP BY A.`id` HAVING(NOT supplier_balance = 0)
ORDER BY A.`address` ASC ");
$sql->execute();
$fetch_challan = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_challan AS $fetch_supplier){
	
	if($fetch_supplier['supplier_balance'] > 0){
		$total_supplier_dr += $fetch_supplier['supplier_balance'];
	}else{	
		$total_supplier_cr += $fetch_supplier['supplier_balance'];
	}
	
} // end	
?>	

<tr>
	<td style="text-align:center;"><b><a target="_blink" href="all_port_sup_ledger.php?address=All&date=<?php print $to; ?>">মহাজন</a></b></td>
	<td></td>
	<td></td>
	<td style="text-align:right;"><?php print number_format(abs($total_supplier_cr),2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($total_supplier_dr,2,'.',','); ?></td>
	<th style="text-align:right;"><?php print number_format(abs($total_supplier_cr),2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_supplier_dr,2,'.',','); ?></th>
</tr>

<tr>
	<td style="text-align:center;"><b>খরিদ ও বিক্রি</b></td>
	<td style="text-align:center;" colspan="6"></td>
</tr>

<?php 
$total_kb_receive = 0;
$total_kb_payment = 0;
$total_kb_dr = 0;
$total_kb_cr = 0;

// query
$sql = $conn->prepare("SELECT 

	other_co_in_setup.id,
	other_co_in_setup.c_name,
	(IFNULL(ov.date_receive,0) + IFNULL(sales.date_receive,0)) AS total_receive,
	(IFNULL(ov.date_payment,0) + IFNULL(purchase.date_receive,0)) AS total_payment,
	((IFNULL(ov.receive,0) + IFNULL(sales.receive,0)) - (IFNULL(ov.payment,0) + IFNULL(purchase.receive,0))) AS khorid_bikroy_balance

FROM `other_co_in_setup` 

LEFT JOIN (SELECT 
					sub_id, 
					sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_joma END) AS date_receive, 
					sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_khoroj END) AS date_payment,
					sum(ot_joma) AS receive, 
					sum(ot_khoroj) AS payment 
					
			FROM o_joma 
			WHERE `eng_date` <= '".$to."' 
			GROUP BY sub_id
			
		) ov ON (other_co_in_setup.id = ov.sub_id) 


LEFT JOIN (SELECT 

				other_ledger_id, 
				sum(date_total_value) AS date_receive,
				sum(total_value) AS receive 
				
					FROM 
						(
							SELECT 
							
								product_setup.other_ledger_id, 
								sum(CASE WHEN info_primery_delivery.date BETWEEN '".$date."' AND '".$to."' THEN total_value END) AS date_total_value,
								sum(info_primery_delivery.total_value) AS `total_value` 
								
							FROM info_primery_delivery 
							JOIN product_setup ON (info_primery_delivery.product_id = product_setup.id) 
							
							WHERE info_primery_delivery.`date` <= '".$to."' 
							GROUP BY info_primery_delivery.product_id
							
						) T GROUP BY other_ledger_id 

		) sales ON (other_co_in_setup.id = sales.other_ledger_id) 
		

LEFT JOIN (SELECT 

				other_ledger_id, 
				sum(date_total_value) AS date_receive,
				sum(total_price) AS receive 
				
					FROM 
						(
							SELECT 
							
								product_setup.other_ledger_id, 
								sum(CASE WHEN supplier_challan.date >='2021-02-21' AND supplier_challan.date BETWEEN '".$date."' AND '".$to."' THEN total_price END) AS date_total_value,
								sum(supplier_challan.total_price) AS `total_price` 
								
							FROM supplier_challan 
							JOIN product_setup ON (supplier_challan.product_id = product_setup.id) 
							
							WHERE supplier_challan.`date` BETWEEN '2021-02-21' AND '".$to."' 
							GROUP BY supplier_challan.product_id
							
						) T GROUP BY other_ledger_id 

		) purchase ON (other_co_in_setup.id = purchase.other_ledger_id)		

WHERE other_co_in_setup.`key_word` = 'খরিদ ও বিক্রি' 

GROUP BY other_co_in_setup.id HAVING(NOT khorid_bikroy_balance = '0')

ORDER BY other_co_in_setup.`c_name` ASC");
$sql->execute();
$fetch_khorid_bikroy = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_khorid_bikroy AS $result_khorid_bikroy){	

	if($result_khorid_bikroy['khorid_bikroy_balance'] > 0){
		$khorid_bikroy_dr = $result_khorid_bikroy['khorid_bikroy_balance'];
		$khorid_bikroy_cr =0;
	}else{
		$khorid_bikroy_dr =0;
		$khorid_bikroy_cr = abs($result_khorid_bikroy['khorid_bikroy_balance']);
	}	
?>

<tr>
	<td style="text-align:right;"><b style="color:red;">&#8594;</b></td>
	<td><a target="_blink" href="other_in_cost_ledger_report.php?other=<?php print $result_khorid_bikroy['id']; ?>&startd=<?php print $date; ?>&endd=<?php print $to; ?>&search_area=খরিদওবিক্রি&godown=0"><?php print $result_khorid_bikroy['c_name']; ?></a></td>
	<td></td>
	<td style="text-align:right;"><?php print number_format($result_khorid_bikroy['total_receive'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($result_khorid_bikroy['total_payment'],2,'.',','); ?></td>
	<th style="text-align:right;"><?php print number_format($khorid_bikroy_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($khorid_bikroy_cr,2,'.',','); ?></th>
</tr>

<?php
$total_kb_receive += $result_khorid_bikroy['total_receive'];
$total_kb_payment += $result_khorid_bikroy['total_payment'];
$total_kb_dr += $khorid_bikroy_dr;
$total_kb_cr += $khorid_bikroy_cr;
} // end
?>

<tr>
	<th colspan="3" style="text-align:right;">মোট খরিদ ও বিক্রি : </th>
	<th style="text-align:right;"><?php print number_format($total_kb_receive,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_kb_payment,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_kb_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_kb_cr,2,'.',','); ?></th>
</tr>

<tr>
	<td style="text-align:center;"><b>ব্যাংক</b></td>
	<td style="text-align:center;" colspan="6"></td>
</tr>

<?php 
$total_bank_receive = 0;
$total_bank_payment = 0;
$total_bank_dr = 0;
$total_bank_cr = 0;

// query
$sql = $conn->prepare("SELECT 

	bank_setup.bank_id,
	bank_setup.`bank_branch`,
	bank_setup.`bank_name`,
	bank_setup.`accounter_name`,
	bank_setup.`account_no`,
	IFNULL(bank_trns.date_receive,0) AS total_receive,
	IFNULL(bank_trns.date_payment,0) AS total_payment,
	(IFNULL(bank_trns.receive,0) - IFNULL(bank_trns.payment,0)) AS bank_balance

FROM `bank_setup` 

LEFT JOIN (SELECT 
				s_b_id, 
				sum(CASE WHEN `joma_date` BETWEEN '".$date."' AND '".$to."' THEN total_taka END) AS date_receive, 
				sum(CASE WHEN `joma_date` BETWEEN '".$date."' AND '".$to."' THEN u_total_taka END) AS date_payment,
				sum(total_taka) AS receive, 
				sum(u_total_taka) AS payment 

			FROM bank_joma 
			WHERE `joma_date` <= '".$to."' 
			GROUP BY s_b_id
			
		) bank_trns ON (bank_setup.bank_id = bank_trns.s_b_id) 

GROUP BY bank_setup.bank_id HAVING(NOT bank_balance = 0)

ORDER BY bank_setup.`bank_name` ASC, bank_setup.`accounter_name` ASC");
$sql->execute();
$fetch_bank = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_bank AS $result_fetch_bank){

	if($result_fetch_bank['bank_balance'] > 0){
		$bank_dr = $result_fetch_bank['bank_balance'];
		$bank_cr = 0;
	}else{
		$bank_dr = 0;
		$bank_cr = abs($result_fetch_bank['bank_balance']);
	}	
?>

<tr>
	<td style="text-align:right;"><b style="color:red;">&#8594;</b></td>
	
	<td><a target="_blink" href="bank_ledger.php?menu=5&brance2=<?php print $result_fetch_bank['bank_branch']; ?>&joma_bank_name2=<?php print $result_fetch_bank['bank_name']; ?>&account_name2=<?php print $result_fetch_bank['bank_id']; ?>&loan_acc=&bjoma=0.00&date=<?php print $date; ?>&to=<?php print $to; ?>&submit=Search"><?php print $result_fetch_bank['bank_name']; ?></a></td>
	
	<td><?php print $result_fetch_bank['accounter_name']; ?> (<?php print $result_fetch_bank['account_no']; ?>)</td>
	<td style="text-align:right;"><?php print number_format($result_fetch_bank['total_receive'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($result_fetch_bank['total_payment'],2,'.',','); ?></td>
	<th style="text-align:right;"><?php print number_format($bank_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($bank_cr,2,'.',','); ?></th>
</tr>

<?php
$total_bank_receive += $result_fetch_bank['total_receive'];
$total_bank_payment += $result_fetch_bank['total_payment'];
$total_bank_dr += $bank_dr;
$total_bank_cr += $bank_cr;
} // end
?>

<tr>
	<th colspan="3" style="text-align:right;">মোট ব্যাংক : </th>
	<th style="text-align:right;"><?php print number_format($total_bank_receive,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_bank_payment,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_bank_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_bank_cr,2,'.',','); ?></th>
</tr>

<tr>
	<td style="text-align:center;"><b>ট্রান্সপোর্ট</b></td>
	<td style="text-align:center;" colspan="6"></td>
</tr>

<?php 
$total_transport_receive = 0;
$total_transport_payment = 0;
$total_transport_dr = 0;
$total_transport_cr = 0;

// query
$sql = $conn->prepare("SELECT 

	truck_list.name AS v_name,
	truck_list.driver_name,
	(IFNULL(ov.date_receive,0) + IFNULL(challan2.date_transport_in,0)) AS total_receive,
	IFNULL(ov.date_payment,0) AS total_payment,
	((IFNULL(ov.receive,0) + IFNULL(challan.transport_in,0)) - IFNULL(ov.payment,0)) AS transport_balance

FROM `truck_list` 

LEFT JOIN (SELECT 
				reason, 
				sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_joma END) AS date_receive, 
				sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_khoroj END) AS date_payment,
				sum(ot_joma) AS receive, 
				sum(ot_khoroj) AS payment 
			
			FROM o_joma 
			WHERE `eng_date` <= '".$to."' 
			GROUP BY reason
			
		) ov ON (truck_list.name = ov.reason) 

LEFT JOIN (SELECT 
				truck_no, 
				sum(transport_cost) AS transport_in 
				
			FROM (
					SELECT `truck_no`, (`rent`) AS `transport_cost` FROM `transport_challan` WHERE `date` <= '".$to."' AND (`rent` + `delivery` + `scale`) > 0 GROUP BY `challan_no`
				) T GROUP BY truck_no
				
		) challan ON (truck_list.name = challan.truck_no) 

LEFT JOIN (SELECT 
				
				truck_no, 
				sum(transport_cost) AS date_transport_in 
			
			FROM (
					SELECT `truck_no`, (`rent`) AS `transport_cost` FROM `transport_challan` WHERE `date` BETWEEN '".$date."' AND '".$to."' AND (`rent` + `delivery` + `scale`) > 0 GROUP BY `challan_no`
			) T GROUP BY truck_no
			
		) challan2 ON (truck_list.name = challan2.truck_no)

GROUP BY truck_list.name HAVING(NOT transport_balance = 0)

ORDER BY truck_list.`name` ASC");
$sql->execute();
$fetch_transport = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_transport AS $result_fetch_transport){	

	if($result_fetch_transport['transport_balance'] > 0){
		$transport_dr = $result_fetch_transport['transport_balance'];
		$transport_cr =0;
	}else{
		$transport_dr =0;
		$transport_cr = abs($result_fetch_transport['transport_balance']);
	}	
?>

<tr>
	<td style="text-align:right;"><b style="color:red;">&#8594;</b></td>
	<td><a target="_blink" href="transport_ie_report.php?truck_no=<?php print $result_fetch_transport['v_name']; ?>&date=<?php print $date; ?>&to=<?php print $to; ?>"><?php print $result_fetch_transport['v_name']; ?> / <?php print $result_fetch_transport['driver_name']; ?></a></td>
	<td></td>
	<td style="text-align:right;"><?php print number_format($result_fetch_transport['total_receive'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($result_fetch_transport['total_payment'],2,'.',','); ?></td>
	<th style="text-align:right;"><?php print number_format($transport_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($transport_cr,2,'.',','); ?></th>
</tr>

<?php
$total_transport_receive += $result_fetch_transport['total_receive'];
$total_transport_payment += $result_fetch_transport['total_payment'];
$total_transport_dr += $transport_dr;
$total_transport_cr += $transport_cr;
} // end
?>

<tr>
	<th colspan="3" style="text-align:right;">মোট ট্রান্সপোর্ট : </th>
	<th style="text-align:right;"><?php print number_format($total_transport_receive,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_transport_payment,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_transport_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_transport_cr,2,'.',','); ?></th>
</tr>

<tr>
	<td style="text-align:center;"><b>বিবিধ খরচ</b></td>
	<td style="text-align:center;" colspan="6"></td>
</tr>

<?php 
$total_misc_receive = 0;
$total_misc_payment = 0;
$total_misc_dr = 0;
$total_misc_cr = 0;

// query
$sql = $conn->prepare("SELECT 

	other_co_in_setup.id,
	other_co_in_setup.subject_name,
	other_co_in_setup.c_name,
	IFNULL(ov.date_receive,0) AS total_receive,
	IFNULL(ov.date_payment,0) AS total_payment,
	(IFNULL(ov.receive,0) - IFNULL(ov.payment,0)) AS miscellaneous_balance

FROM `other_co_in_setup` 

LEFT JOIN (SELECT 
				sub_id, 
				sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_joma END) AS date_receive, 
				sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_khoroj END) AS date_payment,
				sum(ot_joma) AS receive, 
				sum(ot_khoroj) AS payment 
				
			FROM o_joma 
			WHERE `eng_date` <= '".$to."' 
			GROUP BY sub_id
			
		) ov ON (other_co_in_setup.id = ov.sub_id) 

WHERE other_co_in_setup.`key_word` IN ('বিবিধ খরচ') 

GROUP BY other_co_in_setup.id HAVING(NOT miscellaneous_balance = 0)

ORDER BY other_co_in_setup.`subject_name` ASC, other_co_in_setup.`c_name` ASC");
$sql->execute();
$fetch_miscellaneous = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_miscellaneous AS $result_fetch_miscellaneous){	

	if($result_fetch_miscellaneous['miscellaneous_balance'] > 0){
		$miscellaneous_dr = $result_fetch_miscellaneous['miscellaneous_balance'];
		$miscellaneous_cr =0;
	}else{
		$miscellaneous_dr =0;
		$miscellaneous_cr = abs($result_fetch_miscellaneous['miscellaneous_balance']);
	}	
?>

<tr>
	<td style="text-align:right;"><b style="color:red;">&#8594;</b></td>
	<td><?php print $result_fetch_miscellaneous['subject_name']; ?></td>
	<td><a target="_blink" href="other_in_cost_ledger_report.php?other=<?php print $result_fetch_miscellaneous['id']; ?>&startd=<?php print $date; ?>&endd=<?php print $to; ?>&search_area=বিবিধ খরচ&godown=0"><?php print $result_fetch_miscellaneous['c_name']; ?></a></td>
	<td style="text-align:right;"><?php print number_format($result_fetch_miscellaneous['total_receive'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($result_fetch_miscellaneous['total_payment'],2,'.',','); ?></td>
	<th style="text-align:right;"><?php print number_format($miscellaneous_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($miscellaneous_cr,2,'.',','); ?></th>
</tr>

<?php
$total_misc_receive += $result_fetch_miscellaneous['total_receive'];
$total_misc_payment += $result_fetch_miscellaneous['total_payment'];
$total_misc_dr += $miscellaneous_dr;
$total_misc_cr += $miscellaneous_cr;
} // end
?>

<tr>
	<th colspan="3" style="text-align:right;">মোট বিবিধ খরচ : </th>
	<th style="text-align:right;"><?php print number_format($total_misc_receive,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_misc_payment,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_misc_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_misc_cr,2,'.',','); ?></th>
</tr>

<tr>
	<td style="text-align:center;"><b>বেতন</b></td>
	<td style="text-align:center;" colspan="6"></td>
</tr>

<?php 
$total_salary_receive = 0;
$total_salary_payment = 0;
$total_salary_dr = 0;
$total_salary_cr = 0;

// query
$sql = $conn->prepare("SELECT 

	other_co_in_setup.id,
	other_co_in_setup.c_name,
	IFNULL(ov.date_receive,0) AS total_receive,
	IFNULL(ov.date_payment,0) AS total_payment,
	(IFNULL(ov.receive,0) - IFNULL(ov.payment,0)) AS salary_balance

FROM `other_co_in_setup` 

LEFT JOIN (SELECT 
					sub_id, 
					sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_joma END) AS date_receive, 
					sum(CASE WHEN `eng_date` BETWEEN '".$date."' AND '".$to."' THEN ot_khoroj END) AS date_payment, 
					sum(ot_joma) AS receive, 
					sum(ot_khoroj) AS payment 
					
			FROM o_joma 
			WHERE `eng_date` <= '".$to."' 
			GROUP BY sub_id
			
		) ov ON (other_co_in_setup.id = ov.sub_id) 

WHERE other_co_in_setup.`key_word` = 'বেতন' 

GROUP BY other_co_in_setup.id HAVING(NOT salary_balance = 0)

ORDER BY other_co_in_setup.`c_name` ASC");
$sql->execute();
$fetch_salary = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_salary AS $result_fetch_salary){	

	if($result_fetch_salary['salary_balance'] > 0){
		$salary_dr = $result_fetch_salary['salary_balance'];
		$salary_cr =0;
	}else{
		$salary_dr =0;
		$salary_cr = abs($result_fetch_salary['salary_balance']);
	}	
?>

<tr>
	<td style="text-align:right;"><b style="color:red;">&#8594;</b></td>
	<td><a target="_blink" href="other_in_cost_ledger_report.php?other=<?php print $result_fetch_salary['id']; ?>&startd=<?php print $date; ?>&endd=<?php print $to; ?>&search_area=বেতন&godown=0"><?php print $result_fetch_salary['c_name']; ?></a></td>
	<td></td>
	<td style="text-align:right;"><?php print number_format($result_fetch_salary['total_receive'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($result_fetch_salary['total_payment'],2,'.',','); ?></td>
	<th style="text-align:right;"><?php print number_format($salary_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($salary_cr,2,'.',','); ?></th>
</tr>

<?php
$total_salary_receive += $result_fetch_salary['total_receive'];
$total_salary_payment += $result_fetch_salary['total_payment'];
$total_salary_dr += $salary_dr;
$total_salary_cr += $salary_cr;
} // end
?>

<tr>
	<th colspan="3" style="text-align:right;">মোট বেতন : </th>
	<th style="text-align:right;"><?php print number_format($total_salary_receive,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_salary_payment,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_salary_dr,2,'.',','); ?></th>
	<th style="text-align:right;"><?php print number_format($total_salary_cr,2,'.',','); ?></th>
</tr>

</tbody>
</table> 

<br />

<table style="width:100%;">
<tr>
	<td style="text-align:left;"><b style="border-bottom:1px solid;">Checked By</b></td>
	<td style="text-align:center;"><b style="border-bottom:1px solid;">Audited By</b></td>
	<td style="text-align:right;"><b style="border-bottom:1px solid;">Approved By</b></td>
</tr>
</table>

<br />
<br />

<?php 
}else{
	print "Invalid User Input Data.";
}	
?>

</body>
</html>