<?php
require_once('auth.php');
include('db.php');
?>

<select id="p_id_name" name="p_id_name" required class="form-control input-sm" onChange="getPageName_o_i_c_j_n(this.value),fn_truck_list();">

	<option value="">--- Select One ---</option>

<?php 
$qry = $conn->prepare("SELECT * FROM `other_co_in_setup` WHERE `subject_name` = '".$_GET['o_joma_id']."' AND `category` <> 'credit' ORDER BY `c_name` ASC ");
$qry->execute();
$query=$qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){

echo "<option title=\"Mobile No: $fetch[mobile]\" value=\"$fetch[id]\"> $fetch[c_name],$fetch[address] </option>";

}
?>		
</select>