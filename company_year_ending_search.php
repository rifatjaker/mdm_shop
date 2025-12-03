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

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
          <a href="report_sales.php"><font color="green"><b> বার্ষিক সমাপনী রিপোর্ট  </b></font></a>
        
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"> বার্ষিক সমাপনী রিপোর্ট </li>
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

<form target="blink" action="company_balance_sheet.php" method="GET">
		
<table class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date" value="<?php print date("Y-m-d");?>">
	</div>
	</td>

	<th>To</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="to" value="<?php print date("Y-m-d");?>">
	</div></td>	
</tr>
<tr>
	<td colspan="4"><input type="submit" name="submit" value="Search" class="btn btn-success"></td>
</tr>
</tbody>
</table>
</form>	

  </div>
  
	 
<!-- /.col -->
</div>
 <!-- /.row -->
</div>      
</div>      
</div>      

	
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include ("footer.php") ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->

  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->
<?php include("aljs.php") ?>
<!-- Page script -->

</body>
</html>
