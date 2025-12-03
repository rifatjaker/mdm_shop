<?php
require_once('auth.php');
include('db.php');
include('clean.php');
?>

<html>
<head>
<title> <?php print $company; ?> </title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="icon" type="image/png" href="favicon.ico"/>
<style type="text/css">
#customers
{
font-family:Verdana;
border-collapse:collapse;
}

#customers td, #customers th 
{
font-family:Verdana;
border:1px solid #CCCCCC;
padding:3px 3px 2px 3px;
font-size:12px;
}

#customers th 
{
font-family:Verdana;
padding-top:3px;
padding-bottom:2px;
background-color:#f6f6f6;
color: #2A0000;
font-size:12px;
}

#customers tr.alt td 
{
color:#2A0000;
}

.Loyal {
    color:green;
}
.Defaulter {
    color:red;
}
</style>

<script type="text/javascript" src="jquery.1.5.1.min.js"></script>
<script type="text/javascript">
$("document").ready(function() {
$("#customers tr").toggle(function(){
    $(this).css('background-color','cyan')
},function(){
    $(this).css('background-color','white')
});	
});

function fn_customer_type(customer_id,customer_type){
	//use ajax to run the check
	$.post("json_value.php", { customer_id: customer_id, customer_type: customer_type },
	function(result){
		if(result == 1){
			console.log("Success !!");
		}else{
			alert(result);
		}
	});
}
</script>

</head>

<body>

<?php 
if(!empty($_GET['date']) && !empty($_GET['address'])){

$date = clean($_GET['date']);
?>

<div style="width:1024px; border:0px solid; float:left;">

<table id="customers" style="width:100%; float:left; font-size:14px; font-family:Verdana, Arial, Helvetica, sans-serif;">
<tr>
	<th align="center" style="font-size:18px;" colspan="3"> <?php print $company; ?> </th>
</tr>

<tr>
	<th align="center" style="font-size:16px;" colspan="3"> :: এক নজরে <font color="blue"><?php if(!empty($_GET['address']) && $_GET['address'] <> 'All'){ print "<b>$_GET[address]</b>"; }else{ print "<b> সকল </b>"; } ?></font> কাস্টমার ব্যালেন্স :: </th>
</tr>

<tr>
	<th colspan="3" align="center" style="font-size:14px;"> Upto: <?php print date("d-M-Y",strtotime($date)); ?></th>
</tr>

<tr>
	<td align="center"><font color="#FF0000"> Print Time: <?php echo date("h:i:s a"); ?> </font></td>
	<td align="center"><font color="#FF0000"> Print Date: <?php echo date("d-m-Y"); ?> </font></td>
	<td align="center"><font color="#FF0000"> Operator: <?php echo $fetch_operator['username']; ?></font></td>
</tr>
</table>

<table align="center" id="customers" style="margin-top:5px; width:100%; float:left;">	

<tr>
	<th align="center"> S/L </th>
	<th align="center"> Customer Name </th>
	<th align="center"> Address </th>
	<th align="center"> Area </th>
	<th align="center"> Mobile </th>
	<th align="center"> Debit Tk. </th>
	<th align="center"> Credit Tk. </th>
	<th align="center"> Last Date </th>
	<th align="center"> Last Receive </th>
</tr>

<?php
$sl = 1;
$net_balance_dr = 0;
$net_balance_cr = 0;

if(!empty($_GET['address']) && $_GET['address'] <> 'All'){
	
	$chart_query = $conn->prepare("SELECT  
	
		A.*, 
		((IFNULL(A.balance,0) + IFNULL(B.amount,0) + IFNULL(B.labour,0)/* + IFNULL(B.fare,0)*/) - IFNULL(B.receive,0)) AS customer_balance,
		B.`last_id`, 
		IF(B.`receive` IS NULL, 'No Transection', date_format(C.`date`,'%d-%b-%Y')) AS `last_date`, 
		C.`receive` AS `last_amount` 
	
	FROM `customer_setup` A 
	
	LEFT JOIN (SELECT customer_id, sum(`invoice_amount`) AS `amount`, sum(labour) AS labour, sum(fare) AS fare, sum(`receive`) AS `receive`, MAX(last_receive_id) AS last_id FROM (SELECT customer_id, invoice_amount, labour, fare, receive, MAX(CASE WHEN NOT `receive` = '' then `id` END) AS `last_receive_id` FROM `info_primery_delivery` WHERE `date` <= '".$date."' AND `buyer_type` = 'Customer' GROUP BY `challan_no`) T GROUP BY customer_id) B ON (A.id = B.customer_id)
	
	LEFT JOIN `info_primery_delivery` C ON (B.`last_id` = C.`id`)
	
	WHERE A.`area` = '".clean($_GET['address'])."' 
	GROUP BY A.`id` HAVING(NOT customer_balance = 0)
	ORDER BY `A`.`name` ASC ");
	
}else{
	
	$chart_query = $conn->prepare("SELECT  
	
		A.*, 
		((IFNULL(A.balance,0) + IFNULL(B.amount,0) + IFNULL(B.labour,0)/* + IFNULL(B.fare,0)*/) - IFNULL(B.receive,0)) AS customer_balance,
		B.`last_id`, 
		IF(B.`receive` IS NULL, 'No Transection', date_format(C.`date`,'%d-%b-%Y')) AS `last_date`, 
		C.`receive` AS `last_amount` 
	
	FROM `customer_setup` A 
	
	LEFT JOIN (SELECT customer_id, sum(`invoice_amount`) AS `amount`, sum(labour) AS labour, sum(fare) AS fare, sum(`receive`) AS `receive`, MAX(last_receive_id) AS last_id FROM (SELECT customer_id, invoice_amount, labour, fare, receive, MAX(CASE WHEN NOT `receive` = '' then `id` END) AS `last_receive_id` FROM `info_primery_delivery` WHERE `date` <= '".$date."' AND `buyer_type` = 'Customer' GROUP BY `challan_no`) T GROUP BY customer_id) B ON (A.id = B.customer_id)
	
	LEFT JOIN `info_primery_delivery` C ON (B.`last_id` = C.`id`)
	
	GROUP BY A.`id` HAVING(NOT customer_balance = 0)
	ORDER BY `A`.`name` ASC ");
}
$chart_query->execute();
$fetch_challan = $chart_query->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_challan AS $fetch_customer){

	if($fetch_customer['customer_balance'] > 0){
		$total_customer_dr = $fetch_customer['customer_balance'];
		$total_customer_cr =0;
	}else{	
		$total_customer_cr = $fetch_customer['customer_balance'];
		$total_customer_dr =0;
	}

echo "<tr>

		<td align=\"center\">"; print $sl++; print "</td>
		<td align=\"left\" style=\"white-space:nowrap;\"> $fetch_customer[name] </td>
		<td align=\"left\"> $fetch_customer[address] </td>
		<td align=\"left\">";
?>		
		<select id="customer_type<?php print $fetch_customer['id']; ?>" onchange="fn_customer_type('<?php print $fetch_customer['id']; ?>',this.value);">
			<option value="">Select</option>
			<option class="Loyal" <?php if($fetch_customer['area'] == 'Loyal Customer'){ ?> selected <?php } ?> value="Loyal Customer">Loyal Customer</option>
			<option class="Defaulter" <?php if($fetch_customer['area'] == 'Defaulter Customer'){ ?> selected <?php } ?> value="Defaulter Customer">Defaulter Customer</option>
			<option <?php if($fetch_customer['area'] == 'General Customer'){ ?> selected <?php } ?> value="General Customer">General Customer</option>
		</select>
<?php		
		print "</td>
		<td align=\"left\" style=\"white-space:nowrap;\"> $fetch_customer[mobile_no] </td>";
			
		if($total_customer_dr > 700000){
			echo "<td align=\"right\" title=\"Last Limit: 700000.00 tk\"><b>"; echo number_format($total_customer_dr,2,'.',','); echo "</b></td>";
		}else{
			echo "<td align=\"right\">"; echo number_format($total_customer_dr,2,'.',','); echo "</td>";
		}	
		
		echo "<td align=\"right\">"; echo number_format($total_customer_cr,2,'.',','); echo "</td>";

echo "<td align=\"center\" style=\"white-space:nowrap;\"> $fetch_customer[last_date] </td>
	  <td align=\"right\">"; print number_format($fetch_customer['last_amount'],2,'.',','); echo" </td>
</tr>";

$net_balance_dr +=$total_customer_dr;
$net_balance_cr +=$total_customer_cr;
	
}// WHILE

echo "<tr>
		<th colspan=\"5\"> TOTAL </th>";
		echo "<th align=\"right\">"; echo number_format($net_balance_dr,2,'.',','); echo "</th>";
		echo "<th align=\"right\">"; echo number_format(abs($net_balance_cr),2,'.',','); echo "</th>";
		echo "<th colspan=\"2\"> </th>
</tr>";
?>

</table>

<?php 
}else{
	print "Invalid User Input Data.";
}
?>

</div>
</body>
</html>