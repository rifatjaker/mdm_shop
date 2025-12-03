<?php
include("auth.php");
?>
<!DOCTYPE html>
<html>
<head>
<?php 
	include("header.php"); 
?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
   <?php
		include("top_header.php");
	?> 
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
   <?php
		include("admin_nav.php");
	?>
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
  
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard
        <small>ব্যাংক অ্যাকাউন্ট খোলা  &nbsp; | &nbsp; ব্যাংক ডিপোজিট &nbsp; | &nbsp; ব্যাংক উত্তোলন</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Tasks & Reports</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
		<p style="margin-left:16px; font-size:16px;"><span class="label label-success"> ENTRY FORM </span></p>
	  
        <a href="setup_bank_info.php">
			<div class="col-md-4 col-sm-6 col-xs-12">
			  <div class="info-box">
				<span class="info-box-icon bg-aqua"><i class="fa fa-files-o"></i></span>

				<div class="info-box-content">
				  <span class="info-box-text">ব্যাংক অ্যাকাউন্ট খোলা</span>
				</div>
				<!-- /.info-box-content -->
			  </div>
			  <!-- /.info-box -->
			</div>
        <!-- /.col -->
		</a>
		
		<a href="bank_debit_credit.php">
			<div class="col-md-4 col-sm-6 col-xs-12">
			  <div class="info-box">
				<span class="info-box-icon bg-aqua"><i class="fa fa-files-o"></i></span>

				<div class="info-box-content">
				  <span class="info-box-text">ব্যাংক ডিপোজিট</span>
				</div>
				<!-- /.info-box-content -->
			  </div>
			  <!-- /.info-box -->
			</div>
        <!-- /.col -->
		</a>
		
		<a href="bank_debit_credit2.php">
			<div class="col-md-4 col-sm-6 col-xs-12">
			  <div class="info-box">
				<span class="info-box-icon bg-aqua"><i class="fa fa-files-o"></i></span>

				<div class="info-box-content">
				  <span class="info-box-text">ব্যাংক উত্তোলন</span>
				</div>
				<!-- /.info-box-content -->
			  </div>
			  <!-- /.info-box -->
			</div>
        <!-- /.col -->
		</a>
		
      </div>
      <!-- /.row -->
	  
	  <div class="row">
		<p style="margin-left:16px; font-size:16px;"><span class="label label-success"> REPORTS LIST</span></p>
	  
        <a href="bank_ledger.php">
			<div class="col-md-4 col-sm-6 col-xs-12">
			  <div class="info-box">
				<span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>

				<div class="info-box-content">
				  <span class="info-box-text">ব্যাংক স্টেটমেন্ট</span>
				</div>
				<!-- /.info-box-content -->
			  </div>
			  <!-- /.info-box -->
			</div>
        <!-- /.col -->
		</a>
		
		<a target="blink" href="bank_loan_amanot_report_details.php?menu=5&category=bank">
			<div class="col-md-4 col-sm-6 col-xs-12">
			  <div class="info-box">
				<span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>

				<div class="info-box-content">
				  <span class="info-box-text">ব্যাংকের ব্যালান্স তালিকা</span>
				</div>
				<!-- /.info-box-content -->
			  </div>
			  <!-- /.info-box -->
			</div>
        <!-- /.col -->
		</a>
	  
      </div>
      <!-- /.row -->
	  
      <!-- =========================================================== -->

    </section>
	
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
  
<?php include ("footer.php"); ?>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
<?php include("change.php");?>
  </aside>
<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php include("aljs.php"); ?>
</body>
</html>