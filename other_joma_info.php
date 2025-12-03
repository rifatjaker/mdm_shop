<?php
require_once('auth.php');
include('db.php');

if(!empty($_GET['o_joma_name_id'])){
	
$qry = $conn->prepare("SELECT sum(`ot_joma`) AS `ot_joma`, sum(`ot_khoroj`) AS `ot_khoroj` FROM `o_joma` 
WHERE `sub_id` = '".$_GET['o_joma_name_id']."' AND `on_way` = 'active' ");
$qry->execute();
$fetch_joma = $qry->fetch(PDO::FETCH_ASSOC);

$balance = number_format($fetch_joma['ot_joma'] - $fetch_joma['ot_khoroj'],2,'.','');
?>

<input readonly title="Balance" type="text" id="bajoma" name="bajoma" value="<?php echo $balance; ?>" class="form-control input-sm" style="color:#FF0000;">

<?php } ?>