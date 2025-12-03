<?php
require_once('auth.php');
include("db.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>OTHER RECEIVE - PAYMENT A/C SUMMARY</title>

<script type="text/javascript" src="jquery.1.5.1.min.js"></script>
<script type="text/javascript" src="popup.js"></script>
<script type="text/javascript">
$("document").ready(function() {
$("#customers tr").toggle(function(){
    $(this).css('background-color','cyan')
},function(){
    $(this).css('background-color','white')
});	
});
</script>
<link rel="stylesheet" type="text/css" href="style_popup.css" />
</head>

<body onLoad="openOffersDialog();">
<div style="width:950px; height:auto; position:absolute;">

<?php
if(!empty($_GET['sdate']) && !empty($_GET['tdate'])){

$mtime=date("h:i:s a");
$mdate=date("d-m-Y");

$ex=explode("-",$_GET['sdate']);
$ex1=explode("-",$_GET['tdate']);

$message="<table id=customers style=\"font-family:Verdana, Arial, Helvetica, sans-serif; width:100%; border-collapse:collapse;\">

<tr>	
	<th colspan=\"3\" style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\">"; $message .= $company; $message .="</th>
</tr>

<tr>
	<th colspan=\"3\" style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> :: Other Receive-Payment A/C Summary :: </th>
</tr>

<tr>
	<td colspan=\"0\" style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> Print Time: $mtime </font></td>

	<td colspan=\"0\" style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> Print Date: $mdate </font></td>

	<td colspan=\"0\" style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:center;\"><font color=\"#FF0000\"> Operator: $fetch_operator[username] </font></td>
</tr>

<tr>
	<th colspan=\"3\" style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Statement From: $ex[2]-$ex[1]-$ex[0] To: $ex1[2]-$ex1[1]-$ex1[0]</td>
</tr>

</table>

<table id=customers style=\"font-family:Verdana, Arial, Helvetica, sans-serif; width:100%; border-collapse:collapse; margin-top:5px;\">

<tr>
	<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> SL </th>
	
	<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Ledger Head </th>

	<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Name </th>

	<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Address </th>

	<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Debit </th>

	<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Credit </th>

	<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> Balance </th>

</tr>";

$sl=1;
$net_balance =0;
$net_balance2 =0;
$net_balance3 =0;

$qry = $conn->prepare("SELECT a.`subject_name`, a.`c_name`, a.`address`, sum(b.`ot_joma`) AS `ot_joma`, sum(b.`ot_khoroj`) AS `ot_khoroj`, d.`sales_value` 
FROM `other_co_in_setup` a 
JOIN `o_joma` b ON (a.`id` = b.`sub_id`) 

LEFT JOIN (SELECT `other_ledger_id`, sum(`total_value`) AS `sales_value` FROM (SELECT sum(AA.`total_value`) AS `total_value`, BB.`other_ledger_id` FROM `info_primery_delivery` AA JOIN `product_setup` BB ON (AA.`product_id` = BB.`id`) WHERE AA.`date` BETWEEN '".$_GET['sdate']."' AND '".$_GET['tdate']."' GROUP BY BB.`other_ledger_id`) T  GROUP BY `other_ledger_id`) d ON (a.`id` = d.`other_ledger_id`) 

WHERE b.`eng_date` BETWEEN '".$_GET['sdate']."' AND '".$_GET['tdate']."' AND b.`on_way` = 'active'

GROUP BY b.`sub_id` 
ORDER BY a.`subject_name` ASC");
$qry->execute();
$orp_qry= $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($orp_qry AS $fetch){

$message.="<tr>

		<td style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\">"; $message.=$sl++; $message.="</td>
		
		<td style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[subject_name]</td>

		<td style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[c_name]</td>

		<td style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:left; color:#2A0000;\"> $fetch[address]</td>

		<td style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\">"; $message.= $total_dr = number_format($fetch['ot_joma'] + $fetch['sales_value'],2,'.',''); $message.= "</td>

		<td style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\">"; $message.= number_format($fetch['ot_khoroj'],2,'.',''); $message.= "</td>

		<td style=\"font-size:12px; border:1px solid #CCCCCC; padding:3px 3px 2px 3px; text-align:right; color:#2A0000;\">"; $message.= $balance = number_format($total_dr - $fetch['ot_khoroj'],2,'.','');; $message.= "</td>
</tr>";

$net_balance +=$total_dr;
$net_balance2 +=$fetch['ot_khoroj'];
$net_balance3 +=$balance;

	} // close while brace

$message.="<tr>

		<th colspan=\"4\" style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:center;\"> TOTAL </font></th>

		<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($net_balance,2,'.',''); $message.= "</th>

		<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($net_balance2,2,'.',''); $message.= "</th>

		<th style=\"font-size:12px; font-family:Verdana, Arial, Helvetica, sans-serif; border:1px solid #CCCCCC; padding-top:3px; padding-bottom:2px; background-color:#f6f6f6; color: #2A0000; text-align:right;\">"; $message.= number_format($net_balance3,2,'.',''); $message.= "</th>

</tr>";		

$message.="</table>";

echo $message;

## EMAIL BOX ##
if(!empty($_GET['email_confirm']) and $_GET['email_confirm']=='ok'){ 

$to = "$_GET[to]";
$subject = "Other Receive - Payment Summery $mdate";

// Additional headers
$headers= "From: bilashsurjo.com" . "\r\n";
// To send HTML mail, the Content-type header must be set
$headers .= "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type: text/html; charset=utf-8" . "\r\n";

// Mail it
$mail=mail($to, $subject, $message, $headers);

if($mail==1){ 
?>

<!--############ Mail Successfull #####################-->

<div id="wrapper">
<div id="overlay" class="overlay"></div>
<div id="boxpopup" class="box">
	<a onClick="closeOffersDialog('boxpopup');" class="boxclose"></a>
	<div id="content">
<table cellspacing="5" style="font-family:'Courier New', Courier, monospace; font-size:12px;">
<tr>
	<td> <img style="border:0px; padding:0px; margin:0px;" src="Success.gif" /> </td>
	<td> Email Send Successfully To Your Friend </td>
</tr>

<tr>
	<td align="center" colspan="2"> &quot; <? echo $to; ?> &quot; </td>
</tr>
</table>
		
</div>
</div>
</div>

<?php	}else{ ?>



<!--################ MAIL FAILED ###################-->

<div id="wrapper">
<div id="overlay" class="overlay"></div>
<div id="boxpopup" class="box">
	<a onClick="closeOffersDialog('boxpopup');" class="boxclose"></a>
	<div id="content">

<table cellspacing="5" style="font-family:'Courier New', Courier, monospace; font-size:12px;">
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

<table cellspacing="10" style="font-family:'Courier New', Courier, monospace; font-size:12px;">

<tr>
	<td> <img style="border:0px; padding:5px; margin:0px;" src="email.gif" /> </td>
	<td> <a href="#" style="text-decoration:none;"> Send By Email </a></td> 
</tr>

<tr>	
	<td></td>
	<td><form action="other_joma_cost_short_report_details.php" method="get">

		<input type="hidden" READONLY name="sdate" value="<?php echo $_GET['sdate']; ?>" size="15">
		<input type="hidden" READONLY name="tdate" value="<?php echo $_GET['tdate']; ?>" size="15">
		<input type="hidden" READONLY name="email_confirm" value="ok" size="15">
		<input type="text" name="to" size="40" title="For Send Multiple Email Type [Ex]: rifatxn@yahoo.com,jricebd@yahoo.com" style="padding:5px;"> 

		<input type="submit" value="Send Email" style="padding:3px; font-family:'Courier New', Courier, monospace;" onClick="closeOffersDialog('boxpopup');">
		</form></td>
</tr>

</table> 

</div>
</div>
</div>



<?php } ?>

<!--############################################-->

<?php			
	}//close upper if brace
else{

echo "<center> <font color=red> Please Select All Necessary Fields For Details </font> </center>";

	}		
?>	

</div>	
</body>
</html>	