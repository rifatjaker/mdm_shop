<?php
require_once('auth.php');
include("db.php");
include("clean.php");
?>
<!DOCTYPE html>
<html>
<?php include("header.php"); ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
	<?php include("top_header.php"); ?>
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
           <a href="others.php"> ক্যাশিয়ার  ক্যাশ বুক </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  HOME PAGE </a></li>
        <li class="active"> ক্যাশিয়ার ক্যাশ বুক </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	
	<!-- box box-default -->
    <div class="box box-default">
	
<div class="panel panel-primary">
	<div class="panel-heading"><b>Search Cashier Cash</b></div>
	<div class="panel-body">
		<div class="table-responsive">
			<form target="blink" action="cashier_report_details.php" method="GET">
				<table class="table table-hover table-condensed table-striped table-bordered">
					<tr>
						<th style="text-align:right;"> Cashier Name &nbsp; : &nbsp; </th>
						<td><select required class="form-control input-sm select2" style="width: 100%;" name="cashier_id">

							<option value="">-- Select --</option>

						<?php
						$cashier_session = ($fetch_operator['designation'] == 'cashier') ? " `id` = '".$fetch_operator['id']."' " : " `id` != '' ";
						
						$qry = $conn->prepare("SELECT * FROM `admins` WHERE designation IN ('cashier') AND $cashier_session ORDER BY `username` ASC ");
						$qry->execute();
						$fatch_hr_list  = $qry->fetchAll(PDO::FETCH_ASSOC);
						foreach($fatch_hr_list  AS $result_hr){
						?>        
							<option value="<?php print $result_hr['id']; ?>"> <?php print $result_hr['username']; ?></option>
						<?php 
							} 
						?>
							</select>
						</td>
					</tr>

					<tr>	
						<th style="text-align:right;">Date &nbsp; : &nbsp; </th>
						<td><input required class="form-control input-sm" type="date" name="date" value="<?php print date("Y-m-d"); ?>" /></td>
					</tr>

					<tr>
						<td></td>
						<td><input type="submit" name="submit" class="btn btn-sm btn-success" value="Search Data" /></td>
					</tr>
				</table>
			</form>	
		</div>	
	</div>	
</div>
<!-- /card -->

</div>
<!-- /box box-default -->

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