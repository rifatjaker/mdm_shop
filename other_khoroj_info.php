<?php
require_once('auth.php');
include('db.php');

if(!empty($_GET['o_khoroj_name_id'])){
	
## BALANCE
$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
$last_day_this_month = date('Y-m-t');

$qry = $conn->prepare("SELECT `credit` FROM `other_co_in_setup` WHERE `id` = '$_GET[o_khoroj_name_id]' ");
$qry->execute();
$fetch_credit = $qry->fetch(PDO::FETCH_ASSOC);

if($fetch_credit['credit']==0){ # CREDIT : 0 

$qry = $conn->prepare("SELECT sum(ot_joma) AS `ot_joma`, sum(ot_khoroj) AS `ot_khoroj` FROM `o_joma` WHERE `sub_id`='$_GET[o_khoroj_name_id]' 
AND `on_way`='active' ");
$qry->execute();
$fetch_joma = $qry->fetch(PDO::FETCH_ASSOC);

$balance = number_format($fetch_joma['ot_joma'] - $fetch_joma['ot_khoroj'],2,'.','');
?>
		
<input readonly title="Balance" type="text" id="purbar_joma" name="credit" class="form-control input-sm" value="<?php echo $balance; ?>" style="color:#EE0000;">

<?php }else{ # CREDIT NOT : 0

$qry = $conn->prepare("SELECT sum(ot_khoroj) AS `ot_khoroj` FROM `o_joma` WHERE `sub_id`='$_GET[o_khoroj_name_id]' AND 
`on_way`='active' AND `eng_date` BETWEEN '$first_day_this_month' AND '$last_day_this_month' ");
$qry->execute();
$fetch_joma = $qry->fetch(PDO::FETCH_ASSOC);

$balance = number_format($fetch_credit['credit'] - $fetch_joma['ot_khoroj'],2,'.','');
?>

<input readonly title="Credit" type="text" id="credit" name="credit" class="form-control input-sm" style="width:100px; float:left;color: #007F00; margin-right:10px;" value="<?php echo $fetch_credit['credit']; ?>">

<input readonly title="Balance Of Credit" type="text" id="purbar_joma" name="receive" class="form-control input-sm" style="width:150px;color: #EE0000;" value="<?php echo $balance; ?>" >

<?php }	?>

<?php } //  IF CLOSE ?>