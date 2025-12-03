<?php include("auth.php"); ?>
<!DOCTYPE html>
<html>

<?php include("db.php"); ?>
<?php include ("header.php") ?>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
<?php  include("top_header.php") ?>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <?php include("admin_nav.php") ?>
    <!-- /.sidebar -->
  </aside>

<?php
$qry = $conn->prepare("SELECT * FROM `admins` WHERE `id` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' ");
$qry->execute();
$fetch_logerh = $qry->fetch(PDO::FETCH_ASSOC);
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
	  <a href="report_sales.php"><font color="green"><b> Change Password of <?php echo $fetch_logerh['username']; ?></b></font></a>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
	<li class="active">Change Password</li>
  </ol>
</section>

<!-- Main content -->
<section class="content">

<div class="box">
<!-- /.box-header -->
<div class="box-body">
<div class="row">
<div class="col-md-12">

<div class="table-responsive">	

<form action="change-passwordck.php" method="post">

<table class="table table-hover table-condensed table-striped table-bordered">
<tbody> 

<?php 
if($fetch_operator['super_admin']=='1'){ 
?>

<tr>
	<th>User name</th>
	<td><select class="form-control input-sm select2" style="width: 100%;" name="email">
	
	<option value="">-- Select User name --</option>

<?php
$qry = $conn->prepare("SELECT * FROM `admins` ORDER BY `username` ASC ");
$qry->execute();
$fatch_hr_list  = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fatch_hr_list  AS $result_hr){
?>        
	<option <?php if($result_hr['username'] == $fetch_logerh['username']){ ?> selected <?php } ?> value="<?php print $result_hr['username']; ?>"> <?php print $result_hr['username']; ?></option>
	
<?php 
	} 
?>        
	
	</select></td>
</tr>

<?php 
	}else{ 
?>	

<tr>
	<th>User name</th>
	<td><input READONLY type="text" class="form-control input-sm" name="email" value="<?php echo $fetch_operator['username']; ?>" /></td>
</tr>   

<?php  
	} 
?>

<tr>
	<th>Old Password</th>
	<td><input required type="password" class="form-control input-sm" id="one" name="old_pass" /></td>
</tr>

<tr>
	<th>New password</th>
	<td><input required type="password" class="form-control input-sm" id="two" name="password" /></td>
</tr>

<tr>
	<td></td>
	<td><input type="submit" name="submit" value="Submit" class="btn btn-success" /> &nbsp; <input class="btn btn-warning" type="reset"  value="Reset" /> </td>
</tr>
</table>   
</form>

</div>
</div>
</div>
<!-- end -->

</div>
<!-- /.col -->
</div>

</section>
<!-- /.row -->
</div>       
<!-- /.content-wrapper -->
<?php include ("footer.php") ?>

<!-- /.content -->
</div>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
<!-- Create the tabs -->
<?php// include("change.php")?>
</aside>
<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
   immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
<!-- ./wrapper -->
<?php include("aljs.php") ?>
<!-- Page script -->

</body>
</html>