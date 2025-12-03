<?php
require_once('auth.php');
include("db.php");
include("clean.php");

if(!empty($_GET['id'])){ 
	$qry = $conn->prepare("SELECT * FROM `note_denomination` WHERE `id` = '".$_GET['id']."' ");
	$qry->execute();
	$fetch_member = $qry->fetch(PDO::FETCH_ASSOC); 
}
?>       
<!DOCTYPE html>
<html>
<?php include("header.php"); ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
<?php  include("top_header.php"); ?>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <?php include("admin_nav.php"); ?>
    <!-- /.sidebar -->
  </aside>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
           <a href="note_denomination.php"> নোট ডিনোমিনেশন </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  HOME PAGE </a></li>
        <li class="active"> নোট ডিনোমিনেশন </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	
	<!-- SELECT2 EXAMPLE -->
    <div class="box box-default">


<?php   
if(!empty($_POST['submit']) and $_POST['submit']=='Save Data'){

	## INSERT    
	$sql = $conn->exec("INSERT INTO `note_denomination` 
	(
		`id`,
		`cashier_id`,
		`note_name`,
		`note_qty`,
		`total_tk`,
		`date`,
		`time`,
		`loger`,
		`last_update`
	) 
	VALUES
	(
		'0',
		'".clean($_POST['cashier_id'])."',
		'".clean($_POST['note_name'])."',
		'".clean($_POST['note_qty'])."',
		'".clean($_POST['total_tk'])."',
		'".clean($_POST['date'])."',
		'".date("h:i:s a")."',
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
		'".$_SERVER['REMOTE_ADDR'] . ' # ' . date("d-m-Y h:i:s a")."'
	) ");	

	if($sql){
?>
	<script> 
		alert("Success!!"); 
		window.location = "note_denomination.php?menu=7&date=<?php print $_POST['date']; ?>"; 
	</script>
<?php 
	}else{
?>
	<script> 
		alert("Error!! Save Failed"); 
	</script>	
<?php 
}

## UPDATE DATA

}else if(!empty($_POST['submit']) and $_POST['submit']=='Update Data'){	

	$sql = $conn->prepare("UPDATE `note_denomination` 
	SET 
		`cashier_id` = '".clean($_POST['cashier_id'])."',
		`note_name` = '".clean($_POST['note_name'])."',
		`note_qty` = '".clean($_POST['note_qty'])."',
		`total_tk` = '".clean($_POST['total_tk'])."',
		`date` = '".clean($_POST['date'])."',
		`time` = '".date("h:i:s a")."',
		`loger` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
		`last_update` = '".$_SERVER['REMOTE_ADDR'] . ' # ' . date("d-m-Y h:i:s a")."' 
		
	WHERE `id` = '".clean($_POST['id'])."' "); 
	$sql->execute();

	if($sql){
	?>
	
	<script> 
		alert("Success!!");
		window.location = "note_denomination.php?menu=7&id=<?php print $_POST['id']; ?>&date=<?php print $_POST['date']; ?>&submit=Search&q=update"; 
	</script>
	
	<?php
		}else{ 
	?>
	
	<script> 
		alert("Error!! Save Failed"); 
	</script>
	
<?php
	}	
	
} // UPDATE END
?>	
	
<script>
function confirmtest(id){ 
	var x = window.confirm("Are you sure to delete it?")
	if(x){
		window.location = "note_denomination.php?menu=7&do=delete&confirm=yes&id=" + id;
	}else{
		// do nothing
	}
}
</script>

<?php
if(!empty($_GET['do']) and $_GET['do'] == 'delete' and !empty($_GET['confirm']) and $_GET['confirm'] == 'yes' and !empty($_GET['id'])){
	
$qry = $conn->prepare("delete from `note_denomination` where `id` = '".clean($_GET['id'])."' ");
$qry->execute();
?>

<script>
	alert('Delete is success !!');
	window.location = "note_denomination.php?menu=7";
</script>

<?php 
} 
?>

<!-- /.box-header -->
<div class="box-body">
<div class="row">
<div class="col-md-12">

<script>
function fn_search_date(search_date){
	if(search_date == ''){
		alert("Please select search date.");
	}else{	
		window.location = "note_denomination.php?menu=7&date="+search_date;
	}	
}
</script>

<div class="panel panel-primary">
	<div class="panel-heading"><b>Search Note Denomination</b></div>
	<div class="panel-body">
		<div class="table-responsive">
			<table class="table table-hover table-condensed table-striped table-bordered">
				<tr>
					<th style="text-align:right;">Search Date &nbsp; : &nbsp; </th>
					<td><input type="date" class="form-control input-sm" id="search_date" value="<?php print (!empty($_GET['date'])) ? $_GET['date'] : date("Y-m-d"); ?>" /></td>
					<td><input type="button" class="btn btn-sm btn-success" id="search_button" value="Search Data" onclick="fn_search_date(search_date.value);" /></td>
				</tr>
			</table>
		</div>	
	</div>	
</div>
<!-- /card -->

<div class="panel panel-primary">
	<div class="panel-heading"><b>Enter Note Denomination</b></div>
	<div class="panel-body">
		<form role="form" action="note_denomination.php?menu=7" method="post">
			<input type="hidden" name="id" value="<?php if(!empty($_GET['id'])){ print $_GET['id']; } ?>" />
			<div class="table-responsive">
				<table class="table table-hover table-condensed table-striped table-bordered">

					<?php
						if(!empty($fetch_member['cashier_id'])){
							$cashier_id = clean($fetch_member['cashier_id']);
						}elseif(!empty($_POST['cashier_id'])){
							$cashier_id = clean($_POST['cashier_id']);
						}else{
							$cashier_id = $fetch_operator['id'];
						}
					?>

					<tr>
						<th style="text-align:right;"> Cashier Name &nbsp; : &nbsp; </th>
						<td colspan="3"><select required class="form-control input-sm select2" style="width: 100%;" name="cashier_id">
	
							<option value="">-- Select --</option>

						<?php
						$cashier_session = ($fetch_operator['designation'] == 'cashier') ? " `id` = '".$fetch_operator['id']."' " : " `id` != '' ";
						
						$qry = $conn->prepare("SELECT * FROM `admins` WHERE designation IN ('cashier') AND $cashier_session ORDER BY `username` ASC ");
						$qry->execute();
						$fatch_hr_list  = $qry->fetchAll(PDO::FETCH_ASSOC);
						foreach($fatch_hr_list  AS $result_hr){
						?>        
							<option <?php if($result_hr['id'] == $cashier_id){ ?> selected <?php } ?> value="<?php print $result_hr['id']; ?>"> <?php print $result_hr['username']; ?></option>
							
						<?php 
							} 
						?>
							</select>
						</td>
					</tr>
					
					<?php
						if(!empty($fetch_member['note_name'])){
							$note_name = clean($fetch_member['note_name']);
						}elseif(!empty($_POST['note_name'])){
							$note_name = clean($_POST['note_name']);
						}else{
							$note_name = '';
						}
					?>

					<tr>
						<th style="text-align:right;">Note Name &nbsp; : &nbsp; </th>
						<td><input required type="number" step="0.01" class="form-control input-sm" name="note_name" id="note_name" value="<?php print $note_name; ?>" autocomplete="off" onkeyup="total_note_tk()" /></td>
					
					<?php
						if(!empty($fetch_member['note_qty'])){
							$note_qty = clean($fetch_member['note_qty']);
						}elseif(!empty($_POST['note_qty'])){
							$note_qty = clean($_POST['note_qty']);
						}else{
							$note_qty = '';
						}
					?>

						<th style="text-align:right;">Note Qty &nbsp; : &nbsp; </th>
						<td><input required type="number" step="0.01" class="form-control input-sm" name="note_qty" id="note_qty" value="<?php print $note_qty; ?>" autocomplete="off" onkeyup="total_note_tk()" /></td>
					</tr>
					
					<?php
						if(!empty($fetch_member['total_tk'])){
							$total_tk = clean($fetch_member['total_tk']);
						}elseif(!empty($_POST['total_tk'])){
							$total_tk = clean($_POST['total_tk']);
						}else{
							$total_tk = '';
						}
					?>

					<tr>	
						<th style="text-align:right;">Total Tk. &nbsp; : &nbsp; </th>
						<td><input readonly type="number" step="0.01" class="form-control input-sm" name="total_tk" id="total_tk" value="<?php print $total_tk; ?>" autocomplete="off" /></td>
						
					<?php
						if(!empty($fetch_member['date'])){
							$date = clean($fetch_member['date']);
						}else if(!empty($_POST['date'])){
							$date = clean($_POST['date']);
						}else if(!empty($_GET['date'])){
							$date = clean($_GET['date']);
						}else{
							$date = date("Y-m-d");
						}
					?>	
						
						<th style="text-align:right;">Date &nbsp; : &nbsp; </th>
						<td><input <?php print ($fetch_operator['super_admin'] == 1) ? 'readonly' : ''; ?> class="form-control input-sm" type="date" name="date" id="date" value="<?php print $date; ?>" /></td>
					</tr>

					<tr>
						<td></td>
						<td colspan="3"><input type="submit" name="submit" class="btn btn-sm btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /></td>
					</tr>
				</table>
			</div>	
		</form>
	</div>	
</div>
<!-- /card -->

<style type="text/css">
a{
	text-decoration:none;
}
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<div class="panel panel-primary">
	<div class="panel-heading"><b>List of Cashier Note Denomination</b></div>
	<div class="panel-body">
		<div class="table-responsive">
			<table id="example1" class="table table-hover table-condensed table-striped table-bordered">
				<thead>
					<tr>
						<th style="text-align:center;"> Edit </th>
						<th style="text-align:center;"> Cashier Name</th>
						<th style="text-align:center;"> Note Name </th>
						<th style="text-align:center;"> Note Qty </th>
						<th style="text-align:center;"> Total Tk. </th>
						<th style="text-align:center;"> Date </th>
						<th style="text-align:center;"> Operator</th>
						<th style="text-align:center;"> Delete </th>
					</tr>
				</thead>
				<tbody>
					<?php   
					$cashier_session = ($fetch_operator['designation'] == 'cashier') ? "`loger` = '".$fetch_operator['id']."' " : "`loger` != '' ";
					// query
					$qry = $conn->prepare("SELECT A.*, B.`username` AS `username`, C.`username` AS `cashier_name` 
					FROM `note_denomination` A 
					JOIN `admins` B ON (A.`loger` = B.`id`) 
					JOIN `admins` C ON (A.`cashier_id` = C.`id`) 
					WHERE A.`date` = '".$date."' AND A.$cashier_session
					ORDER BY A.`id` ASC ");
					$qry->execute();
					$fetch_list2 = $qry->fetchAll(PDO::FETCH_ASSOC);
					foreach($fetch_list2 AS $fetch){
					?>
					<tr>
						<td style="text-align:center;"> 
						<?php if($fetch['date'] == date("Y-m-d") || $fetch_operator['can_edit'] == '1'){ ?> 
							<a class="btn btn-success btn-xs" href="note_denomination.php?id=<?php echo $fetch['id']; ?>&menu=7&q=update"> <i class="fa fa-edit"></i> </a> 
						<?php } ?>
						</td>

						<td style="text-align:center;"><?php echo $fetch['cashier_name']; ?></td>
						<td style="text-align:right;"><?php echo number_format($fetch['note_name'],2,'.',''); ?></td>
						<td style="text-align:right;"><?php echo number_format($fetch['note_qty'],2,'.',''); ?></td>
						<td style="text-align:right;"><?php echo number_format($fetch['total_tk'],2,'.',','); ?></td>
						<td style="text-align:center;"><?php echo date("d-m-Y",strtotime($fetch['date'])); ?> @ <?php echo $fetch['time']; ?></td>
						<td style="text-align:center;"><?php echo $fetch['username']; ?></td>
						
						<td style="text-align:center;"> 
						<?php if($fetch['date'] == date("Y-m-d") || $fetch_operator['can_delete'] == '1'){ ?> 
							<a class="btn btn-danger btn-xs" href="javascript:confirmtest('<?php echo $fetch['id']; ?>');"> <i class="fa fa-trash-o"></i> </a> 
						<?php } ?> 
						</td>
					</tr>     

					<?php 
						} // while 
					?>
				</tbody>
			</table>
		</div>	
	</div>	
</div>
<!-- /card -->

</div>
<!-- /.col -->

	<!-- /.col -->
  </div>
  <!-- /.row -->
</div>
<!-- /.box-body -->

</div>
  
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php include("footer.php"); ?>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
<!-- Create the tabs -->
<?php include("change.php"); ?>
</aside>
<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
   immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->
<?php include("aljs.php"); ?>
<!-- Page script -->

<script>
//total note tk
function total_note_tk(){
	var note_name = $("#note_name").val();
	var note_qty = $("#note_qty").val();
	
	var notes_arr = ["1", "2", "5", "10", "20", "50", "100", "200", "500", "1000"];
	if(notes_arr.indexOf(note_name) == -1){
		alert("Sorry!! Invalid Note Name. The Bangladesh Bank has so far issued notes in the denominations of Tk.1, Tk.2, Tk.5, Tk.10, Tk.20, Tk.50, Tk.100, Tk.200, Tk.500 and Tk.1000 in this series.");
		$("#note_name").focus();
		$("#note_name").val('');
		$("#note_qty").val('');
		$("#total_tk").val('');
		return false;
	}
	
	var note_value = parseFloat(note_name) * parseFloat(note_qty);
	$("#total_tk").val(note_value);
}
</script>

</body>
</html>