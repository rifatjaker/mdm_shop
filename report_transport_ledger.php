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
           <a href="report_transport_ledger.php"><font color="green"><b>    ট্রান্সপোর্ট লেজার  রিপোর্ট  </b></font></a>   
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">ট্রান্সপোর্ট লেজার  রিপোর্ট  </li>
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
<form target="blink" action="transport_leder_report.php" method="GET">		
<table class="table table-hover table-condensed table-striped table-bordered">
	<tbody>
		<tr>
		   <th>ট্রান্সপোর্টের নাম</th>
				<td colspan=3> <select required  class="form-control select2" style="width: 100%;" id="transport_id" name="transport_id">
				<option value=""> সিলেক্ট করুন</option>
						
				<?php 
					$qry_transport = $conn->prepare("SELECT * FROM `transport_setup` ORDER BY `company_name` ASC");
					$qry_transport->execute();
					$fatch_transport_list = $qry_transport->fetchAll(PDO::FETCH_ASSOC);
					foreach($fatch_transport_list AS $result_transport){  
					?>
						<option value="<?php print $result_transport['id']; ?>"> <?php print "$result_transport[company_name]"; ?> </option>
				<?php } ?>

			   </select></td>
		</tr>
		<tr>
		  <th>Date</th>
		        <td><input required type="date" class="form-control input-sm" name="date" value="<?php print date("Y-m-d");?>" ></td>

		    <th>To</th>
		        <td><input required type="date" class="form-control input-sm" name="to" value="<?php print date("Y-m-d");?>" ></td>
		</tr>
		<tr>
		    <td colspan="4"><input type="submit" name="submit" value="Search" class="btn btn-success"></td>
		</tr>
	</tbody>
</table>
</form>	
 </div>
</div>
</div>

            <!-- /.col -->
          </div>
          <!-- /.row -->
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
