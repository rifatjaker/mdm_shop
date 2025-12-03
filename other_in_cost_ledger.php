<?php
require_once('auth.php');
include("db.php");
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
	
<script type="text/javascript">
function openwindows(search_area,o_name,sd,ed,godown){
if(search_area=='' || sd=='' || ed==''){
alert("Please fill out at least (Ledger Head And Date) fields for details");
	}  
else{
newwin=window.open("other_in_cost_ledger_report.php?other="+o_name+'&'+"startd="+sd+'&'+"endd="+ed+'&'+"search_area="+search_area+'&'+"godown="+godown,"OIC Ledger","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,height=600,width=950");
	}
	}

//######################################
		
function details_i_c(sd,ed,godown){
if(sd=='' || ed==''){
alert("... please fill out all fields for details ...");
	}
else{
newwin=window.open("other_joma_cost_short_report_details.php?sdate="+sd+'&'+"tdate="+ed+'&'+"godown="+godown,"OIC Short Report","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,height=600,width=950");
	}
	}		
</script> 


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
	   <a href="others.php"> অন্যান্য  স্টেটমেন্ট </a>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
	<li class="active"> অন্যান্য  স্টেটমেন্ট </li>
  </ol>
</section>

<!-- Main content -->
<section class="content">

<!-- SELECT2 EXAMPLE -->
<div class="box box-default">

<!-- /.box-header -->
<div class="box-body">
<div class="row">
<div class="col-md-12">
<div class="table-responsive">

<form name="frm1">

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th align="right">Ledger Head:</th>
	<td><select id="search_area" class="form-control input-sm select2" style="width:100%;" onChange="getPageName_o_i_c_k_n_ledger(this.value);">
	
		<option value="">--- Select One --</option>
		
<?php 
$qry = $conn->prepare("SELECT `subject_name` FROM `other_co_in_setup` GROUP BY `subject_name` ORDER BY `subject_name` ASC");
$qry->execute();
$query=$qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){

echo "<option value=\"$fetch[subject_name]\"> $fetch[subject_name] </option>";
				
	} // WHILE
?>
	</select></td>
	
	<th align="right">Account Name:</th>
	<td><div id="load_cost_income_name"></div></td>
</tr>

<tr>
	<th align="right">Date:</th>
	<td><input type="date" id="sdate" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" 
	style="width:200px;"/></td> <!--onClick="showCalendar(this);" -->
	
	<th align="right">To:</th>
	<td><input type="date" id="edate" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" 
	style="width:200px; float:left;" /> &nbsp; <input type="button" id="submit" value="Search" onClick="openwindows(frm1.search_area.value,frm1.p_id_cost_name.value,frm1.sdate.value,frm1.edate.value,'0');" class="btn btn-success" /></td>
</tr>

</table>

</form>


<!--#######################-->	

<h3><a href="others.php"> All A/C SUMMARY </a></h3>

<form name="frm2">

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th align="right">Date: </th>
	<td><input type="date" id="dsdate" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" /></td>
		
	<th align="right">To: </th>
	<td><input type="date" id="tdate" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" /></td>
	
	<td><input type="button" id="submit" onclick="details_i_c(frm2.dsdate.value,frm2.tdate.value,'0');" value="Search" class="btn btn-warning" /></td>
</tr>
	
</table>

</form>

</div>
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
<?php include("aljs.php"); ?>
<script type="text/javascript" src="formload.js"></script>
<!-- Page script -->

</body>
</html>