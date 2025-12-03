<?php
require_once('auth.php');
include("db.php");
include("clean.php");

if(!empty($_GET['id'])){ 
	$qry = $conn->prepare("SELECT * FROM `stock_opening` WHERE `id` = '".$_GET['id']."' ");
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
           <a href="stock_adjust.php"> ওপেনিং স্টক এন্ট্রি </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  HOME PAGE </a></li>
        <li class="active"> ওপেনিং স্টক এন্ট্রি </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	
	<!-- SELECT2 EXAMPLE -->
      <div class="box box-default">


<?php   
if(!empty($_POST['submit']) and $_POST['submit']=='Save Data'){

	## INSERT    
	$sql = $conn->exec("INSERT INTO `stock_opening` 
	(
		`id`,
		`godown`,
		`product_id`,
		`opening_bag`,
		`opening_kgs`,
		`date`,
		`user`
	) 
	VALUES
	(
		'0',
		'".clean($_POST['godown'])."',
		'".clean($_POST['product_id'])."',
		'".clean($_POST['opening_bag'])."',
		'".clean($_POST['opening_kgs'])."',
		'".clean($_POST['date'])."',
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	) ");	

	if($sql){
	?>
	<script> 
		alert("Success!!"); 
		location.replace("stock_adjust.php?date=<?php print $_POST['date']; ?>"); 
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

	$sql = $conn->prepare("UPDATE `stock_opening` 
	SET 
		`godown` = '".clean($_POST['godown'])."',
		`product_id` = '".clean($_POST['product_id'])."',
		`opening_bag` = '".clean($_POST['opening_bag'])."',
		`opening_kgs` = '".clean($_POST['opening_kgs'])."',
		`date` = '".clean($_POST['date'])."'
	WHERE `id` = '".clean($_POST['id'])."' "); 
	$sql->execute();

	if($sql){ 
	?>
	
	<script> 
		alert("Success!!");
		window.location = "stock_adjust.php?id=<?php print $_POST['id']; ?>&date=<?php print $_POST['date']; ?>&submit=Search&q=update"; 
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
		location.replace('stock_adjust.php?do=delete&confirm=yes&id=' + id + '&page=' + filename);
	}else{
	 
	}

}
</script>

<?php
if(!empty($_GET['do']) and $_GET['do'] == 'delete' and !empty($_GET['confirm']) and $_GET['confirm'] == 'yes' and !empty($_GET['id'])){
	
$qry = $conn->prepare("delete from `stock_opening` where `id` = '".clean($_GET['id'])."' ");
$qry->execute();
?>

<script>
	alert('Delete is success !!');
	location.replace('stock_adjust.php?menu=7');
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
		window.location = "stock_adjust.php?menu=7&date="+search_date;
	}	
}
</script>

<div class="panel panel-primary">
	<div class="panel-heading"><b>Search :- ওপেনিং স্টক এন্ট্রি</b></div>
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
	<div class="panel-heading"><b>ওপেনিং স্টক এন্ট্রি</b></div>
	<div class="panel-body">
		<form role="form" action="stock_adjust.php" method="post">
			<input type="hidden" name="id" value="<?php if(!empty($_GET['id'])){ print $_GET['id']; } ?>" />
			<div class="table-responsive">
			
<table class="table table-hover table-condensed table-striped table-bordered">

<?php
	if(!empty($fetch_member['godown'])){
		$godown = clean($fetch_member['godown']);
	}elseif(!empty($_POST['godown'])){
		$godown = clean($_POST['godown']);
	}else{
		$godown = '';
	}
?>

<tr>
  <th style="text-align:right;">গোডাউনে নাম &nbsp; : &nbsp;</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="godown" name="godown">
			<option value=""> সিলেক্ট করুন </option>
	<?php
		$qry_g = $conn->prepare("SELECT `panel` FROM `admins` WHERE `panel` <> 'all' GROUP BY `panel` ORDER BY `panel` ASC");
		$qry_g->execute();
		$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_g_list AS $result_g){  
		?>
			<option <?php if($godown==$result_g['panel']){ ?> selected <?php } ?> value="<?php print $result_g['panel']; ?>"> <?php print "$result_g[panel]"; ?> </option>
	<?php } ?>			
	</select></td>
	
	<?php
		if(!empty($fetch_member['product_id'])){
			$product_id = clean($fetch_member['product_id']);
		}elseif(!empty($_POST['product_id'])){
			$product_id = clean($_POST['product_id']);
		}else{
			$product_id = '';
		}
	?>

	<th style="text-align:right;">পণ্যের নাম &nbsp; : &nbsp;</th>
	<td id="product_name_load"><select class="form-control select2" style="width:100%" id="product_id" name="product_id">
				<option value="">সিলেক্ট করুন</option>
		<?php 
			$name = $conn->prepare("SELECT * FROM `product_setup` ORDER BY `product_name` ASC");
			$name->execute();
			$fach_crashing_in = $name->fetchAll(PDO::FETCH_ASSOC);
			foreach($fach_crashing_in AS $result_name){  
			?>
				<option <?php if($product_id==$result_name['id']){ ?> selected <?php } ?> value="<?php print $result_name['id']; ?>"> <?php print "$result_name[product_name]"; ?></option>
		<?php } ?>
		
	   </select></td>
	</tr>

<?php
	if(!empty($fetch_member['opening_bag'])){
		$opening_bag = clean($fetch_member['opening_bag']);
	}elseif(!empty($_POST['opening_bag'])){
		$opening_bag = clean($_POST['opening_bag']);
	}else{
		$opening_bag = '0.00';
	}
?>

<tr>	
	<th style="text-align:right;">ওপেনিং ব্যাগ &nbsp; : &nbsp; </th>
	<td><input required type="number" step="0.01" class="form-control input-sm" name="opening_bag" id="opening_bag" value="<?php print $opening_bag; ?>" autocomplete="off" onfocus="this.select();" /></td>
	
	<?php
		if(!empty($fetch_member['opening_kgs'])){
			$opening_kgs = clean($fetch_member['opening_kgs']);
		}elseif(!empty($_POST['opening_kgs'])){
			$opening_kgs = clean($_POST['opening_kgs']);
		}else{
			$opening_kgs = '0.00';
		}
	?>
	
	<th style="text-align:right;">ওপেনিং কেজি &nbsp; : &nbsp; </th>
	<td><input required type="number" step="0.01" class="form-control input-sm" name="opening_kgs" id="opening_kgs" value="<?php print $opening_kgs; ?>" autocomplete="off" onfocus="this.select();" /></td>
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
	<td><input class="form-control input-sm" type="date" name="date" id="date" value="<?php print $date; ?>" /></td>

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
	<div class="panel-heading"><b>ওপেনিং স্টক লিস্ট</b></div>
	<div class="panel-body">
		<div class="table-responsive">
			<table id="example1" class="table table-hover table-condensed table-striped table-bordered">
				<thead>
					<tr>
						<th style="text-align:center;"> এডিট </th>
						<th style="text-align:center;"> গোডাউনে নাম</th>
						<th style="text-align:center;"> পণ্যের নাম</th>
						<th style="text-align:center;"> ওপেনিং ব্যাগ </th>
						<th style="text-align:center;"> ওপেনিং কেজি </th>
						<th style="text-align:center;"> তারিখ </th>
						<th style="text-align:center;"> অপারেটর</th>
						<th style="text-align:center;"> ডিলিট </th>
					</tr>
				</thead>
				<tbody>
					<?php   
					$qry = $conn->prepare("SELECT A.*, B.`username` AS `username`, product_setup.product_name FROM `stock_opening` A JOIN `admins` B ON (A.`user` = B.`id`) JOIN product_setup ON (A.product_id=product_setup.id) WHERE A.`date` = '".$date."' AND A.user = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' ORDER BY A.`id` ASC ");
					$qry->execute();
					$fetch_list2 = $qry->fetchAll(PDO::FETCH_ASSOC);
					foreach($fetch_list2 AS $fetch){
					?>
					<tr>
						<td style="text-align:center;"> 
							<a class="btn btn-success btn-xs" href="stock_adjust.php?id=<?php echo $fetch['id']; ?>&menu=7&q=update"> <i class="fa fa-edit"></i> </a>
						</td>

						<td style="text-align:center;"><?php echo $fetch['godown']; ?></td>
						<td style="text-align:center;"><?php echo $fetch['product_name']; ?></td>
						<td style="text-align:right;"><?php echo $fetch['opening_bag']; ?></td>
						<td style="text-align:right;"><?php echo number_format($fetch['opening_kgs'],2,'.',','); ?></td>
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