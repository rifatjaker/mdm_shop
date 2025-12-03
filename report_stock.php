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
          <a href="report_sales.php"><font color="green"><b> স্টক রিপোর্ট </b></font></a>
        
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"> স্টক রিপোর্ট </li>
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

<form target="blink" action="stock_report.php" method="GET">
		
<table class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
  <th>গোডাউনে নাম</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="godown" name="godown">
			<option value=""> সিলেক্ট করুন </option>
	<?php
		$qry_g = $conn->prepare("SELECT `panel` FROM `admins` GROUP BY `panel` ORDER BY `panel` ASC");
		$qry_g->execute();
		$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_g_list AS $result_g){  
		?>
			<option value="<?php print $result_g['panel']; ?>"> <?php print "$result_g[panel]"; ?> </option>
	<?php } ?>			
	</select></td>
	
	<th><b>পণ্যের  ধরন  </b></th>
	<td><select class="form-control select2" name="product_type" id="product_type">
			<option value="কাঁচামাল পণ্য">কাঁচামাল  পণ্য</option>
			<option value="তৈরিকৃত পণ্য">তৈরিকৃত পণ্য</option>
	</select></td>
</tr>
</tr>

<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date" value="<?php print date("Y-m-01");?>">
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
<?php// include("change.php")?>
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
