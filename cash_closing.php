<?php
require_once('auth.php');
include("db.php");
include("clean.php");

if(!empty($_GET['id'])){ 
	$qry = $conn->prepare("SELECT * FROM `cash_closing` WHERE `id` = '".$_GET['id']."' ");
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
           <a href="others.php"> ক্যাশ ক্লোসিং </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  HOME PAGE </a></li>
        <li class="active"> ক্যাশ ক্লোসিং </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	
	<!-- SELECT2 EXAMPLE -->
      <div class="box box-default">


<?php   
if(!empty($_POST['submit']) and $_POST['submit']=='Save Data'){

	## INSERT    
	$sql = $conn->exec("INSERT INTO `cash_closing` 
	(
		`id`,
		`cash_head`,
		`receive_amount`,
		`payment_amount`,
		`date`,
		`user`
	) 
	VALUES
	(
		'0',
		'".clean($_POST['cash_head'])."',
		'".clean($_POST['receive_amount'])."',
		'".clean($_POST['payment_amount'])."',
		'".clean($_POST['date'])."',
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	) ");	

	if($sql){
	?>
	<script> 
		alert("Success!!"); 
		location.replace("cash_closing.php?menu=7&date=<?php print $_POST['date']; ?>"); 
	</script>
	<?php 
		}else{
	?>
	<script> 
		alert("Save Failed"); 
	</script>	
	<?php 
	}

## UPDATE DATA
}else if(!empty($_POST['submit']) and $_POST['submit']=='Update Data'){	

	$sql = $conn->prepare("UPDATE `cash_closing` 
	SET 
		`cash_head` = '".clean($_POST['cash_head'])."',
		`receive_amount` = '".clean($_POST['receive_amount'])."',
		`payment_amount` = '".clean($_POST['payment_amount'])."',
		`date` = '".clean($_POST['date'])."'
	WHERE `id` = '".clean($_POST['id'])."' "); 
	$sql->execute();

	if($sql){ 
	?>
	
	<script> 
		alert("Success!!");
		window.location = "cash_closing.php?menu=7&id=<?php print $_POST['id']; ?>&date=<?php print $_POST['date']; ?>&submit=Search&q=update"; 
	</script>
	
	<?php
		}else{ 
	?>
	
	<script> 
		alert("Save Failed"); 
	</script>
	
	<?php
		}	
	
	
} // UPDATE END
?>	
	
<script language="javascript">
function confirmtest(id,filename){ 
	var x = window.confirm("Are you sure to delete it?")
	if(x){
		location.replace('cash_closing.php?menu=7&do=delete&confirm=yes&id=' + id + '&page=' + filename);
	}else{
	 
	}

}
</script>

<?php
if(!empty($_GET['do']) and $_GET['do'] == 'delete' and !empty($_GET['confirm']) and $_GET['confirm'] == 'yes' and !empty($_GET['id'])){
	
$qry = $conn->prepare("delete from `cash_closing` where `id` = '".clean($_GET['id'])."' ");
$qry->execute();
?>

<script>
	alert('Delete is success !!');
	location.replace('cash_closing.php?menu=7');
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
		window.location = "cash_closing.php?menu=7&date="+search_date;
	}	
}
</script>

<div class="panel panel-primary">
	<div class="panel-heading"><b>Search Cash Denomination</b></div>
	<div class="panel-body">
		<div class="table-responsive">
			<table class="table table-hover table-condensed table-striped table-bordered">
				<tr>
					<th style="text-align:right;">Search Date &nbsp; : &nbsp; </th>
					<td><input type="date" class="form-control input-sm" id="search_date" value="<?php print (!empty($_GET['date'])) ? $_GET['date'] : date("Y-m-d"); ?>" /></td>
					<td><input type="button" class="btn btn-success" id="search_button" value="Search Data" onclick="fn_search_date(search_date.value);" /></td>
				</tr>
			</table>
		</div>	
	</div>	
</div>
<!-- /card -->

<div class="panel panel-primary">
	<div class="panel-heading"><b>Enter Cash Denomination</b></div>
	<div class="panel-body">
		<form role="form" action="cash_closing.php?menu=7" method="post">
			<input type="hidden" name="id" value="<?php if(!empty($_GET['id'])){ print $_GET['id']; } ?>" />
			<div class="table-responsive">
				<table class="table table-hover table-condensed table-striped table-bordered">

					<?php
						if(!empty($fetch_member['cash_head'])){
							$cash_head = clean($fetch_member['cash_head']);
						}elseif(!empty($_POST['cash_head'])){
							$cash_head = clean($_POST['cash_head']);
						}else{
							$cash_head = '';
						}
					?>

					<tr>
						<th style="text-align:right;"> Cash on hand &nbsp; : &nbsp; </th>
						<td colspan="3"><input required class="form-control input-sm" type="text" name="cash_head" id="cash_head" value="<?php print $cash_head; ?>" autofocus /></td>
					</tr>
						
					<?php
						if(!empty($fetch_member['receive_amount'])){
							$receive_amount = clean($fetch_member['receive_amount']);
						}elseif(!empty($_POST['receive_amount'])){
							$receive_amount = clean($_POST['receive_amount']);
						}else{
							$receive_amount = '0.00';
						}
					?>

					<tr>
						<th style="text-align:right;">Receive Amount &nbsp; : &nbsp; </th>
						<td><input required type="number" step="0.01" class="form-control input-sm" name="receive_amount" id="receive_amount" value="<?php print $receive_amount; ?>" autocomplete="off" onfocus="this.select();" /></td>
	
					
					<?php
						if(!empty($fetch_member['payment_amount'])){
							$payment_amount = clean($fetch_member['payment_amount']);
						}elseif(!empty($_POST['payment_amount'])){
							$payment_amount = clean($_POST['payment_amount']);
						}else{
							$payment_amount = '0.00';
						}
					?>

			
						<th style="text-align:right;">Payment Amount &nbsp; : &nbsp; </th>
						<td><input required type="number" step="0.01" class="form-control input-sm" name="payment_amount" id="payment_amount" value="<?php print $payment_amount; ?>" autocomplete="off" onfocus="this.select();" /></td>
					</tr>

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
							
					<tr>	
						<th style="text-align:right;">Date &nbsp; : &nbsp; </th>
						<td colspan="3"><input class="form-control input-sm" type="date" name="date" id="date" value="<?php print $date; ?>" /></td>
					</tr>

					<tr>	
						<td></td>
						<td><input type="submit" name="submit" class="btn btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /></td>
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
	<div class="panel-heading"><b>List of Cash Denomination</b></div>
	<div class="panel-body">
		<div class="table-responsive">
			<table id="example1" class="table table-hover table-condensed table-striped table-bordered">
				<thead>
					<tr>
						<th style="text-align:center;"> Edit </th>
						<th style="text-align:center;"> Cash Head </th>
						<th style="text-align:center;"> Receive Amount </th>
						<th style="text-align:center;"> Payment Amount </th>
						<th style="text-align:center;"> Date </th>
						<th style="text-align:center;"> Operator</th>
						<th style="text-align:center;"> Delete </th>
					</tr>
				</thead>
				<tbody>
					<?php   
					$qry = $conn->prepare("SELECT A.*, B.`username` AS `username` FROM `cash_closing` A JOIN `admins` B ON (A.`user` = B.`id`) WHERE A.`date` = '".$date."' AND A.user = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' ORDER BY A.`id` ASC ");
					$qry->execute();
					$fetch_list2 = $qry->fetchAll(PDO::FETCH_ASSOC);
					foreach($fetch_list2 AS $fetch){
					?>
					<tr>
						<td style="text-align:center;"> 
							<a class="btn btn-success btn-xs" href="cash_closing.php?id=<?php echo $fetch['id']; ?>&menu=7&q=update"> <i class="fa fa-edit"></i> </a>
						</td>

						<td style="text-align:center;"><?php echo $fetch['cash_head']; ?></td>
						<td style="text-align:right;"><?php echo number_format($fetch['receive_amount'],2,'.',','); ?></td>
						<td style="text-align:right;"><?php echo number_format($fetch['payment_amount'],2,'.',','); ?></td>
						<td style="text-align:center;"><?php echo date("d-m-Y",strtotime($fetch['date'])); ?></td>
						<td style="text-align:center;"><?php echo $fetch['username']; ?></td>
						
						<td style="text-align:center;"> 
							<a class="btn btn-danger btn-xs" href="javascript:confirmtest('<?php echo $fetch['id']; ?>');"> <i class="fa fa-trash-o"></i> </a> 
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

</body>
</html>