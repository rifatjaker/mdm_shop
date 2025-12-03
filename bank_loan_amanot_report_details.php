<?php
include("auth.php");
include("db.php");

$date = date("d-m-Y");
$time = date("h:i:s a");
?>

<html>
<head>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script type="text/javascript" src="popup.js"></script>
<link rel="stylesheet" type="text/css" href="style_popup.css" />

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>ব্যাংকের ব্যালান্স তালিকা</title>
</head>

<body onLoad="openOffersDialog();" style="margin:10px;">

<div style="width:880px; height:auto; position:absolute;">

<?php
if(!empty($_GET['category'])){

## BANK REPORT

if($_GET['category']=='bank'){

$message="<table style=\"font-family:verdana; width:100%; border-collapse:collapse;\">

<tr>	
	<th colspan=\"6\" style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> $company </th>
</tr>
		
<tr>	
	<th colspan=\"6\" style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> ব্যাংকের ব্যালান্স তালিকা </th>
</tr>
		
<tr>
	<td colspan=\"2\" style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;\"> Print Date: $date </td> 
	
	<td colspan=\"2\" style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;\"> Print Time: $time </td>
	
	<td colspan=\"2\" style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;\"> Operator: $fetch_operator[username]</td>
</tr>

<tr>
	<th colspan=6 style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: red; text-align:center;\"> Deposit A/C </th>
</tr>
			
<tr>
	<th style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> S/L </th>
	
	<th style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Bank Name </th>
	
	<th style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Branch </th>
	
	<th style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> A/c Name </th>
	
	<th style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> A/c No </th>
	
	<th style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Balance </th>
</tr>";		

$sl = 1;
$net_balance =0;

$qry = $conn->prepare("SELECT 
	
	`bank_setup`.`bank_id`,
	`bank_setup`.`bank_name`,
	`bank_setup`.`bank_branch`,
	`bank_setup`.`accounter_name`,
	`bank_setup`.`account_no`,
	sum(`bank_joma`.`total_taka`) AS `total_taka`,
	sum(`bank_joma`.`u_total_taka`) AS `u_total_taka` 
	
	FROM `bank_joma` JOIN `bank_setup` ON (`bank_joma`.`s_b_id` = `bank_setup`.`bank_id`) 
	
	WHERE `bank_joma`.`on_way` = 'active' 
	GROUP BY `bank_joma`.`s_b_id` ORDER BY `bank_setup`.`bank_name` ASC ");
	
$qry->execute();

if($qry->rowCount() > 0 ){
$qry_fetch = $qry->fetchAll(PDO::FETCH_ASSOC);		
foreach($qry_fetch AS $bank_fetch){

$balance = number_format($bank_fetch['total_taka'] - $bank_fetch['u_total_taka'],2,'.',''); 

$count = $sl++; 

$message.="<tr>
		<td style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\">
$count </td>
			
		<td style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\">
$bank_fetch[bank_name] </td>
			
		<td style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\">
$bank_fetch[bank_branch] </td>
			
		<td style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\">
$bank_fetch[accounter_name] </td>
			
		<td style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\">
$bank_fetch[account_no] </td> 
			
		<td style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\">
$balance </td>
</tr>";
		
$net_balance +=$balance;
	
			
	}//close while brace
		
## TOTAL AMOUNT	
	
$message.="<tr>
			
		<th colspan=\"5\" style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> TOTAL </th>
		
		<th style=\"font-size:14px; font-family:verdana; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($net_balance,2,'.',''); $message.="</th>
		
</tr>";	
	
	}//close num if brace
else{
	
$message.="<tr>
	<td colspan=\"6\" style=\"font-size:14px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:center; color:#2A0000;\"> Sorry ! Data Not Available In This Post </td>
</tr>";
			
	}//close else brace
	
$message.="</table>";

## DISPLAY
echo $message;

## EMAIL BOX
if(!empty($_GET['email_confirm']) and $_GET['email_confirm']=='ok'){

$to = "$_GET[to]";

//................... subject ....................
$subject = "$company: $date All Bank Balance Statement";
// Additional headers
$headers = "From: $company" . "\r\n";
// To send HTML mail, the Content-type header must be set
$headers .= "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type: text/html; charset=utf-8" . "\r\n";

// Mail it
$mail = mail($to, $subject, $message, $headers);

if($mail==1){ 
?>

<!--############ Mail Successfully #####################-->

<div id="wrapper">
<div id="overlay" class="overlay"></div>

<div id="boxpopup" class="box">
	<a onClick="closeOffersDialog('boxpopup');" class="boxclose"></a>
	<div id="content">
	
<table cellspacing="5" style="font-family:'Courier New', Courier, monospace; font-size:14px;">
	
		<tr>
			<td> <img style="border:0px; padding:0px; margin:0px;" src="Success.gif" /> </td>
			<td> Email Send Successful To Your Friend </td>
		</tr>
		
		<tr>
			<td align="center" colspan="2"> &quot; <?php echo $to; ?> &quot; </td>
		</tr>
		
</table>		
	
	</div>
</div>
</div>

<?php }else{ ?>

<!--################ MAIL FAILED ###################-->

<div id="wrapper">
<div id="overlay" class="overlay"></div>

<div id="boxpopup" class="box">
	<a onClick="closeOffersDialog('boxpopup');" class="boxclose"></a>
	<div id="content">
	
<table cellspacing="5" style="font-family:'Courier New', Courier, monospace; font-size:14px;">
		
		<tr>
			<td> <img style="border:0px; padding:0px; margin:0px;" src="failed.gif" /> </td>
			<td> Email Send Failed . Read The Instruction Carefully Details Bellow </td>
		</tr>
		
		<tr>
			<td> <img style="border:0px; padding:0px; margin:0px;" src="failed.gif" /> </td>
			<td> Check The Mail Address For Typing Errors Such As rifatxn@yhaoo.com Instead Of rifatxn@yahoo.com  </td>
		</tr>
		
		<tr>
			<td> <img style="border:0px; padding:0px; margin:0px;" src="failed.gif" /> </td>
			<td> Please Check Your Computer's Network Connection.  </td>
		</tr>

</table>		
	
	</div>
</div>
</div>

<?php } ?>

<!--############# CONFIRM NOT OK ######################-->

<?php }else{ ?>
 
<div id="wrapper">
<div id="overlay" class="overlay"></div>

<div id="boxpopup" class="box">
	<a onClick="closeOffersDialog('boxpopup');" class="boxclose"></a>
	<div id="content">
	
<table style="font-family:'Courier New', Courier, monospace; font-size:14px;">
		
<tr>
	<td> <img style="border:0px; padding:5px; margin:0px;" src="email.gif" /> </td>
	<td> <a href="#" style="text-decoration:none;"> Send By Email </a></td> 
</tr>

<tr>	
	<td></td>

	<td><form action="bank_loan_amanot_report_details.php" method="get">
	
		<input type="hidden" READONLY name="category" value="<?php echo $_GET['category']; ?>" size="15">
		
		<input type="hidden" READONLY name="email_confirm" value="ok" size="15">
		
		<input type="text" name="to" size="40" title="For Send Multiple Email Type [Ex]: rifatxn@yahoo.com,jricebd@yahoo.com" style="padding:5px;"> 
		
		<input type="submit" value="Send Email" style="padding:3px; font-family:'Courier New', Courier, monospace;" 
onClick="closeOffersDialog('boxpopup');">

		</form></td>
</tr>
			
</table> 
	
	</div>
</div>
</div>

<?php } 

exit(); }//close CATEGORY check if brace
		
}else{
	echo "<font color=red><center> &quot; Please Select All Fields For Details &quot; </center></font>";
}		
?>

</div>
</body>
</html>