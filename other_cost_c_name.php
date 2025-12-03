<?php
require_once('auth.php');
include('db.php');
?>
	
<select id="ocp_id_name" name="ocp_id_name" required class="form-control input-sm" onChange="getPageName_o_i_c_k_n(this.value),fn_truck_list();">

	<option value="">--- Select One ---</option>
			
<?php
$qry = $conn->prepare("SELECT * FROM `other_co_in_setup` WHERE `subject_name` = '".$_GET['o_cost_id']."' AND `category` <> 'debit' ORDER BY `c_name` ASC ");
$qry->execute();
$query=$qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){

if($fetch['credit']==0){
	echo "<option title=\"Mobile : $fetch[mobile]\" value=\"$fetch[id]\"> $fetch[c_name],$fetch[address] - Non-Credit</option>";
}else{
	echo "<option title=\"Mobile : $fetch[mobile]\" value=\"$fetch[id]\"> $fetch[c_name],$fetch[address] - Credit</option>";
}
	
# END	

}
?>		
</select>