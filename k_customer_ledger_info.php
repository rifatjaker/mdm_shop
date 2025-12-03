<?php
require_once('auth.php');
include('db.php');
include('clean.php');
?>

<html>
<head>
<title> <?php print $company; ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<style type="text/css">
#customers
{
border-collapse:collapse;
font-family:verdana;
font-size:12px;
}

#customers td, #customers th 
{
border:1px solid #CCCCCC;
padding:3px 3px 2px 3px;
font-family:verdana;
font-size:12px;
}
#customers th 
{
padding-top:2px;
padding-bottom:2px;
background-color:#f6f6f6;
color: #2A0000;
font-family:verdana;
font-size:12px;
}
#customers tr.alt td 
{
color:#2A0000;
}
a{
	text-decoration:none;
}
</style>

</head>

<body>

<?php
if(!empty($_GET['id']) && !empty($_GET['startd']) && !empty($_GET['endd'])){
	
$sql = $conn->prepare("SELECT * FROM `customer_setup` WHERE `id` = '".clean($_GET['id'])."' ");
$sql->execute();
$kb_fetch = $sql->fetch(PDO::FETCH_ASSOC);
?>

<div style="width:990px; border:0px solid;">

<table id="customers" align="center" style="width:100%;">

<tr>
	<td align="center"> সমস্ত প্রশংসা আল্লাহ তায়ালার জন্য যিনি সকল সৃষ্টির পালনকর্তা </td>
</tr>
	
<tr>
	<th align="center" style="font-size:14px;"> <?php print $company; ?> </th>
</tr>

<?php
$sexplode = explode("-",clean($_GET['startd']));
$sday = $sexplode[2];
$smonth = $sexplode[1];
$syear = $sexplode[0];

$eexplode = explode("-",clean($_GET['endd']));
$eday = $eexplode[2];
$emonth = $eexplode[1];
$eyear = $eexplode[0];
?>

<tr>
	<td align="center" style="font-size:14px;"><b> :: কাস্টমার লেজার :: </b></td>
</tr>

<tr>
	<td colspan="0" align="center"> Print Date: <?php echo date("d-M-Y"); ?> / Print Time: <?php echo date("h:i:s a"); ?> / User: <?php echo $fetch_operator['username']; ?></td>
</tr>

<tr>
	<th align="center" style="font-size:13px;"> <?php echo "Statement From: $sday/$smonth/$syear &raquo; To: $eday/$emonth/$eyear"; ?> </th>
</tr>

<tr>
	<td align="left" style="font-size:13px;"> <b> Customer: <?php echo "$kb_fetch[name], $kb_fetch[address], $kb_fetch[mobile_no]"; ?> </b></td>
</tr>
	
</table>
	
	
    
<table align="center" id="customers" style="margin-top:5px; width:100%;">	
	
<tr>
	<th align="center"> Sl </th>
	<th align="center"> তারিখ </th>
	<th align="center"> অপারেটর </th>
	<th align="center"> চালান নং  </th>	
	<th align="center">মন্তব্য </th>
	<th align="center"> সেলস  টাকা</th>
	<th align="center"> রিসিভ টাকা </th>
	<th align="center"> ব্যালেন্স  </th>
</tr>

<?php
$pdate = date('Y-m-d', strtotime('-1 day', strtotime(clean($_GET['startd']))));

// previous tk
$qry2 = $conn->prepare("SELECT sum(`net_total`) AS `net_total`, sum(`receive`) AS `receive` FROM `due_memo_views` WHERE `id` = '".clean($_GET['id'])."' AND `date` <= '".$pdate."' AND `buyer_type` = 'Customer' ");
$qry2->execute();	
$fetch_bl = $qry2->fetch(PDO::FETCH_ASSOC);

$previous_balance = number_format(($kb_fetch['balance'] + $fetch_bl['net_total']) - $fetch_bl['receive'],2,'.','');
?>

<tr>
	<td colspan="7" style="text-align:center;"><b> পূর্বের হিসাব </b></td>
	<td align="right"> <b> <?php echo number_format($previous_balance,2,'.',','); ?> </b></td>
</tr>

<script>
// receive
function cash_memo(data){
	window.open('cust_pay.php?pay_inv='+data,'Customer  receive Voucher','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=800,height=500');
}

// sales
function sales(challan_no){
	// cash memo
	window.open('primary_delivery_challan.php?inv='+challan_no,'Cash memo','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
	// delivery challan
	window.open('primary_delivery_challan2.php?inv='+challan_no,'Delivery Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
	// truck challan
	window.open('primary_delivery_challan3.php?inv='+challan_no,'Truck Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
}
</script>

<?php
## SELECT LEDGER
$count = 1;
$total_receive_qty = 0;
$total_sales_qty = 0;
$newtotal = 0;

$chart_query = $conn->prepare("SELECT date_format(A.`date`,'%d-%m-%Y') AS `date`, A.`challan_no`, A.`particular`, (A.`invoice_amount` + A.`labour` /*+ A.`fare` */) AS `sales_tk`, A.`receive` AS `receive_tk`, B.`username`, CONCAT(' / ',D.`bank_name`,' - ',RIGHT(D.`account_no`,4)) AS `account_no`  

FROM `info_primery_delivery` A 
LEFT JOIN `admins` B ON (A.`operator` = B.`id`) 
LEFT JOIN `bank_joma` C ON (A.`bank_pk_id` = C.`bank_id`) 
LEFT JOIN `bank_setup` D ON (C.`s_b_id` = D.`bank_id`) 

WHERE  A.`customer_id` = '".clean($_GET['id'])."' AND A.`date` BETWEEN '".clean($_GET['startd'])."' AND '".clean($_GET['endd'])."' AND A.`challan_no` <> '0' AND A.`buyer_type` = 'Customer' 

GROUP BY A.`challan_no` ORDER BY A.`date` ASC");
$chart_query->execute();
$fetch_challan = $chart_query->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_challan AS $backup_fetch){
?>

<tr>
	<td><?php print $count++; ?></td>
	<td style="text-align:left;"><?php print date("d-m-Y",strtotime($backup_fetch['date'])); ?></td>
	<td style="text-align:left;"><?php print $backup_fetch['username']; ?></td>
	
	<td style="text-align:center;">
	<?php 
		if($backup_fetch['sales_tk'] <> '0'){ 
	?> 
	<a href="javascript:sales('<?php echo $backup_fetch['challan_no']; ?>')"> <?php echo $backup_fetch['challan_no']; ?> 
	<?php 
		}else{ 
	?> 
	<a href="javascript:cash_memo('<?php echo $backup_fetch['challan_no']; ?>')"> <?php echo $backup_fetch['challan_no']; ?> </a> 
	<?php 
		} 
	?>
	</td>
	
	<td style="text-align:left;"><?php print $backup_fetch['particular']; ?> <?php print $backup_fetch['account_no']; ?></td>
	
	<td style="text-align:right;"><?php print number_format($backup_fetch['sales_tk'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php print number_format($backup_fetch['receive_tk'],2,'.',','); ?></td>

<?php	
	if ($backup_fetch['sales_tk'] <> 0){ 
		$dr = $backup_fetch['sales_tk'];
		$newdeposit = $dr;
		$newtotal += $dr;
	  }else{
		$newdeposit = '';
	  }
	  
	if ($backup_fetch['receive_tk'] <> 0){
		$cr = $backup_fetch['receive_tk'];
		$newwithdrawl = $cr;
		$newtotal -= $cr;
	  }else{
		$newwithdrawl = '';
	  }
?>
	  
	<td style="text-align:right;"> <?php print number_format($newtotal + $previous_balance,2,'.',','); ?> </td>
</tr>	

<?php 
	$total_sales_qty += $backup_fetch['sales_tk']; 
	$total_receive_qty += $backup_fetch['receive_tk']; 

} // WHILE ?>
			
<tr>
	  <th colspan=5>TOTAL</th>
	  <th style="text-align:right;"><?php print number_format($total_sales_qty,2,'.',','); ?></th>
	  <th style="text-align:right;"><?php print number_format($total_receive_qty,2,'.',','); ?></th>
	  <th></th>
</tr>		
  
</table>

</div>
<?php
}else{
	print "Sorry ! data not available.";
}		
?>
</body>
</html>