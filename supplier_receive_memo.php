<?php
include("auth.php");
include("db.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title> Supplier Receive Memo</title>
</head>

<body>

<?php
if(!empty($_GET['pay_inv'])){

$sql = $conn->prepare("SELECT *, date_format(`date`,'%d-%m-%Y') AS `date` FROM `info_primery_delivery` WHERE `challan_no` = '$_GET[pay_inv]' ");
$sql->execute();
$fetch_sp = $sql->fetch(PDO::FETCH_ASSOC);

$sql = $conn->prepare("SELECT * FROM `supplier_setup` WHERE `id` = '$fetch_sp[customer_id]' ");
$sql->execute();
$fetch_cust = $sql->fetch(PDO::FETCH_ASSOC);

$sql = $conn->prepare("SELECT `username` FROM `admins` WHERE `id` = '$fetch_sp[operator]' ");
$sql->execute();
$fetch_logerh = $sql->fetch(PDO::FETCH_ASSOC);	
?>

<div style="width:530px; position:absolute;">

<table align="center" style="border:1px solid #CCCCCC; width:100%;">

<tr>
	<td colspan="4" align="center"><font size="+1"> <?php print $company; ?> </font></td>
</tr>
	
<tr>
	<td colspan="4" align="center"> <?php print $c_mobile; ?> </td>
</tr>

<tr>
	<td colspan="4" align="center" style="color:#008000;"> Supplier Receive Invoice </td>
</tr>
	
<tr>
	<td colspan="4"> <h2 style="border-bottom:1px dotted;"> </h2> </td>
</tr>
	
<tr>
	<td align="right">Invoice :</td>
	<td colspan="2"><?php echo $fetch_sp['challan_no']; ?></td>
</tr>

<tr>
	<td align="right">Date :</td>
	<td><?php echo $fetch_sp['date']; ?></td>
		
	<td align="right">Time :</td>
	<td><?php echo $fetch_sp['time']; ?></td>
</tr>
	
<tr>
	<td colspan="4"> <h2 style="border-bottom:1px dotted;"> </h2> </td>
</tr>
	
<tr>
	<td align="right">Supplier Name:</td>
	<td><?php echo $fetch_cust['name']; ?></td>
</tr>

<tr>		
	<td align="right">Address:</td>
	<td colspan=3><?php echo $fetch_cust['address']; ?></td>
</tr>
	
<tr>
	<td align="right">Mobile No:</td>
	<td><?php echo $fetch_cust['mobile_no']; ?></td>
		
	<td align="right">User:</td>
	<td><?php echo $fetch_logerh['username']; ?></td>
</tr>
	
<tr>
	<td colspan="4"> <h2 style="border-bottom:1px dotted;"> </h2> </td>
</tr>
		
<tr>
	<td align="right">Previous Due:</td>
	<td><?php echo number_format($fetch_sp['previous_balance'],2,'.',''); ?></td>
</tr>
	
<tr>	
	<td align="right">Receive :</td>
	<td style="color:#008000;"><?php echo number_format($fetch_sp['receive'],2,'.',''); ?></td>
			
	<td align="right">Balance:</td>
	<td style="color:#FF0000;"><?php echo number_format($fetch_sp['due'],2,'.',''); ?> </td>
</tr>

<tr>		
	<td align="right">Via:</td>
	<td colspan=4><?php echo $fetch_sp['particular2']; ?></td>
</tr>
	
</table>

<table cellspacing="5" align="center" style="width:100%; margin-top:30px;">

<tr>
	<td align="left"><p style="border-top:1px solid #2A0000; width:150px;"> Manager Signature </p></td>
	
	<td align="right"><p style="border-top:1px solid #2A0000; width:150px;"> Director Signature </p></td>
</tr>

</table>

</div>

<?php			
	}//clsoe 1st if brace
else{
	echo "<center> <font color=red> Sorry !! Invoice Number Not Found. </font> </center>";	
}	
?>
</body>
</html>			