<?php
include("auth.php");
include("db.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title><?php print $company; ?></title>
</head>

<body onLoad="window.print();">
<div style="width:600px; height:auto; position:absolute; border:0px solid;">

<?php

if(!empty($_GET['memo_id'])){

$qry = $conn->prepare("SELECT *, date_format(eng_date,'%d-%m-%Y') AS `date` FROM o_joma WHERE `id`='$_GET[memo_id]' ");
$qry->execute();
$fetch_oj=$qry->fetch(PDO::FETCH_ASSOC);

$qry = $conn->prepare("SELECT * FROM other_co_in_setup WHERE `id`='$fetch_oj[sub_id]' ");
$qry->execute();
$fetch_inv=$qry->fetch(PDO::FETCH_ASSOC);
?>

<table align="center" style="width:auto; font-family:vardana; width:100%; font-size:12px;">

	<tr>
		<th style="font-size:20px;" colspan="8"> <?php print $company; ?> </th>
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>
	
<?php if($fetch_oj['o_status']=='joma'){ ?>
	<tr>
		<th style="font-size:16px;" colspan="8"> জমা ভাউচার </th>
	</tr>
	
<?php }else{ ?>

	<tr>
		<th style="font-size:16px;" colspan="8"> খরচ ভাউচার </th>
	</tr>
<?php } ?>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>

	<tr>
		<th align="right"> ইনভয়েস :</th>
		<td><?php echo $_GET['memo_id']; ?></td>
		
		<th align="right">তারিখ :</th>
		<td><?php echo $fetch_oj['date']; ?></td>
	</tr>
	
	<tr>	
		<th align="right">সময় : </th>
		<td><?php echo $fetch_oj['o_time']; ?></td>
		
		<th align="right">অপারেটর :</th>
		<td><?php echo $fetch_operator['username']; ?></td>
	</tr>
	
	<tr>
		<td colspan="4"><p style="border-bottom:1px solid #CCCCCC;"></p></td>
	</tr>
	
	<tr>
		<th align="right">খাতের নাম:</th>
		<td><?php echo $fetch_inv['subject_name']; ?></td>
	</tr>
	
	<tr>
	
		<th align="right">খতিয়ান নাম :</th>
		<td colspan=3><?php echo $fetch_inv['c_name']; ?></td>
	</tr>

	<tr>	
		<th align="right">ঠিকানা :</th>
		<td colspan=3><?php echo $fetch_inv['address']; ?></td>
	</tr>
	
	<tr>
		<th align="right">মোবাইল :</th>
		<td><?php echo $fetch_inv['mobile']; ?></td>
		
		<th align="right">মারফত :</th>
		<td><?php echo $fetch_oj['marfot']; ?></td>
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>
		
	<tr>
		<th align="right">বিবরণ :</th>
		<td colspan="3"><p> <?php echo $fetch_oj['reason']; ?> 
		
<?php 
if(!empty($fetch_oj['bank_pk_id'])){ 

$qry = $conn->prepare("SELECT `s_b_id`, `withdraw_check` FROM `bank_joma` WHERE `bank_id` = '$fetch_oj[bank_pk_id]' ");	
$qry->execute();
$bank_fetch=$qry->fetch(PDO::FETCH_ASSOC);

$qry3 =$conn->prepare("SELECT bank_name,RIGHT(account_no,4) AS `account_no` FROM `bank_setup` WHERE `bank_id` = '$bank_fetch[s_b_id]' ");
$qry3->execute();
$bank_name=$qry3->fetch(PDO::FETCH_ASSOC);
?> <?php print "/ $bank_name[bank_name], $bank_name[account_no] &nbsp; $bank_fetch[withdraw_check]"; } ?></p></td>
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>
	
	<tr>
		<th align="right">টাকা :</th>
		<td align="right" colspan="3"><font color="#007F00"> <?php echo number_format($fetch_oj['ot_joma'] + $fetch_oj['ot_khoroj'],2,'.',''); ?> </font></td>
	</tr>
	
	<tr>
		<td colspan="4"> <p style="border-bottom:1px solid #CCCCCC;"></p> </td>
	</tr>
	
	<tr></tr> <tr></tr> <tr></tr> <tr></tr> <tr></tr> <tr></tr>
	
	<tr class="sign">

		<td align="left"><u> গ্রহীতার স্বাক্ষর </u> </td>
	
		<td colspan="2" align="center"><u> ম্যানেজার স্বাক্ষর </u></td>	
	
		<td align="right"> <u> ক্যাশিয়ার স্বাক্ষর </u></td>
	</tr>
	
</table>

<?php			
	}//clsoe 1st if brace		
else{
	echo "Sorry Invoice number not valid ";
	}				
?>
	
</div>	
</body>
</html>			