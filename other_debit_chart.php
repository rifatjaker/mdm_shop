<?php
require_once('auth.php');
include("db.php");
?>

<html>
<head>
<style type="text/css">
a{
text-decoration:none;
}
#cart_table tr td { border:1px solid #CCCCCC; !important; }
#cart_table tr th { border:1px solid #CCCCCC; !important; }
</style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Cart List</title>
</head>

<body>
<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">
<tr>
	<td colspan="11" style="color:#FF0000; text-align:center; font-size:14px;"> :: আজকের অন্যান্য জমা :: </td>
</tr>	

<tr>
	<th style="text-align:center;"> Trns. </th>
	<th style="text-align:center;"> Inv </th>
	<th style="text-align:center;"> Date </th>
	<th style="text-align:center;"> User </th>
	<th style="text-align:center;"> Pay Mode </th>
    <th style="text-align:center;"> Cheque No. </th>
	<th style="text-align:center;"> Sector </th>
	<th style="text-align:center;"> Person </th>
	<th style="text-align:center;"> Via </th>
	<th style="text-align:center;"> Amount </th>
	<th style="text-align:center;">Action</th>
</tr>

<?php 

if(!empty($_GET['date'])){
	$date = $_GET['date'];
}else{
	$date = date("Y-m-d");
}
$qry = $conn->prepare("SELECT 

	A.*,
	date_format(A.`eng_date`,'%d-%m-%Y') AS `date`,
	C.`username` AS `operator`,
	D.`subject_name`,
	D.`c_name`,
	E.`s_b_id`, 
	E.`withdraw_check`,
	F.`bank_name`,
	RIGHT(F.`account_no`,4) AS `account_no`

FROM `o_joma` A 
LEFT JOIN `admins` C ON (A.`poster` = C.`id`)
LEFT JOIN `other_co_in_setup` D ON (A.`sub_id` = D.`id`) 
LEFT JOIN `bank_joma` E ON (A.`bank_pk_id` = E.`bank_id`) 
LEFT JOIN `bank_setup` F ON (E.`s_b_id` = F.`bank_id`)
 
WHERE A.`eng_date` = '".$date."' AND A.`o_status` = 'joma' AND A.`on_way` = 'active' AND 
A.`poster` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' ORDER BY A.`id` ASC ");
$qry->execute();
$dayquery=$qry->rowCount();

if($dayquery== '0' ){
	
echo "<td colspan=\"11\"> Sorry ! Data Not Available About This Query </td>";

}else{	
$qry2=$qry->fetchAll(PDO::FETCH_ASSOC);
foreach($qry2 AS $fetch){

echo "<tr>
		
		<td align=\"center\"><a class=\"btn btn-success btn-xs\" href=\"other_cost_form.php?subject_name=$fetch[subject_name]&accounts_id=$fetch[sub_id]&reason=$fetch[reason]&ot_joma=$fetch[ot_joma]&marfot=$fetch[marfot]\" target=\"_blink\"> <i class=\"fa fa-exchange\"></i></a></td>
		<td> $fetch[id] </td>
		<td title=\"Time: $fetch[o_time]\"> $fetch[date] </td>

		<td> $fetch[operator] </td>";

		if($fetch['bank_pk_id']=='0'){
		
			echo "<td> Cash </td>";
			echo "<td></td>";
		
		}else{			
			
			echo "<td> $fetch[bank_name],$fetch[account_no] </td>";
			echo "<td> $fetch[withdraw_check] </td>";	
		}	

		echo "<td> $fetch[subject_name] </td>

		<td> $fetch[c_name] </td>
		
		<td> $fetch[marfot] </td>

		<td align=\"right\">"; print number_format($fetch['ot_joma'],2,'.',''); print "</td>
		
		<td align=\"center\"><a class=\"btn btn-danger btn-xs\" href=\"javascript:confirm_remove('$fetch[id]&cat=joma&bank_id=$fetch[bank_pk_id]');\" title=\"Invoice : $fetch[id]\"> <i class=\"fa fa-trash-o\"></i></a></td>

</tr>";

	}//close while brace

} //close else brace
?>

</table>
</body>
</html>		