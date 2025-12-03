<?php include ("auth.php"); ?>
<?php include ("db.php"); ?>
<!DOCTYPE html>
<html>
<?php include ("header.php");?>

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
        Dashboard
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="admin.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6" style="display:none;">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
               <h4><b>STOCK IN</b><sup style="font-size: 20px"></sup></h4>
              <p><b>Daily Production</b></p>
            </div>
            <div class="icon">
              <i class="fa fa-bank"></i>
            </div>
            <a href="info_production_entry.php" class="small-box-footer"> <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6" style="display:none;">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
               <h4><b>STOCK OUT</b><sup style="font-size: 20px"></sup></h4>
              <p><b>Primary Delivery</b></p>
            </div>
            <div class="icon">
              <i class="fa fa-truck"></i>
            </div>
            <a href="info_primery_delivery.php" class="small-box-footer"> <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6" style="display:none;">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
               <h4><b>FINAL OUT</b><sup style="font-size: 20px"></sup></h4>
              <p><b>Final Delivery</b></p>
            </div>
            <div class="icon">
              <i class="fa  fa-ship"></i>
            </div>
            <a href="info_final_delivery.php" class="small-box-footer"> <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
		<?php /*
			$qry = $conn->prepare("SELECT sum(`quantity`) as `qty` FROM `info_production_entry`");
			$qry->execute();
			$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
			foreach($fetch_list AS $result){ 
		 */?>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6" style="display:none;">
          <!-- small box -->
          <div class="small-box bg-purple">
            <div class="inner">
               <h4><b> STOCK - (<?php // print $result['qty']; ?>)</b> <sup style="font-size: 20px"></sup></h4>
              <p> <b>Present Stock</b></p>
              <p></p>
            </div>
            <div class="icon">
              <i class="fa fa-cubes"></i>
            </div>
            <a href="#" class="small-box-footer"><i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>       
		<!-- ./col -->
			<?php // }?>
        <div class="col-lg-3 col-xs-6" style="display:none;">
          <!-- small box -->
          <div class="small-box bg-orange ">
            <div class="inner">
               <h4><b>LOOSE IN  </b><sup style="font-size: 20px"></sup></h4>
              <p><b>Raw Goods Entry</b></p>
            </div>
            <div class="icon">
              <i class="fa fa-arrow-circle-down"></i>
              <i class="fa fa-pagelines"></i>
            </div>
            <a href="row_goods_entry.php" class="small-box-footer"><i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>       
		<!-- ./col -->
        <div class="col-lg-3 col-xs-6" style="display:none;">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
               <h4><b>LOOSE OUT</b><sup style="font-size: 20px"></sup></h4>
              <p><b>Raw Goods Delivery</b></p>
            </div>
            <div class="icon">
              <i class="fa fa-arrow-circle-up"></i>
              <i class="fa fa-pagelines"></i>
            </div>
            <a href="row_goods_delivery.php" class="small-box-footer"><i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
	  
      <!-- Main row -->
      <div class="row">
        <div class="col-xs-12">

<?php 
$sl = 1;
$query = $conn->prepare("SELECT 

  A.`challan_no`,
  (A.`total_price` + A.`bag_amount` + A.`labour`) AS `payment_tk`, 
  A.`weight`,
  B.`name`, 
  B.`address`,
  C.`product_name`

FROM `supplier_challan` A
LEFT JOIN `supplier_setup` B ON (A.`supplier_id` = B.`id`) 
LEFT JOIN `product_setup` C ON (A.`product_id` = C.`id`) 

WHERE A.`particular` = '".date("Y-m-d")."' GROUP BY A.`id` ORDER BY B.`address` ASC "); 
$query->execute();
if($query->rowCount() > 0){
?>
<div class="box">
<div class="box-header">
	<h3 class="box-title">আজকের দিনের মহাজনের পেমেন্ট তালিকা  (  <b style="color:red;"><?php print date("d-F-Y"); ?></b>  )</h3>
</div>

<style>
#table tr td { border:1px solid #CCCCCC; !important; }
#table tr th { border:1px solid #CCCCCC; !important; }
.table tr th{ font-size:11px; font-family:verdana; font-weight:bold; }
.table tr td{ font-size:12px; font-family:verdana; font-weight:normal; }
</style>

<!-- /.box-header -->
<div class="box-body table-responsive no-padding">
<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tr>
	<th>Sl</th>
	<th>মহাজনের নাম </th>
	<th>ঠিকানা </th>
	<th>চালান নম্বর </th>
	<th>পণ্যের নাম</th>
	<th>অর্ডার কেজি</th>
	<th>পেমেন্ট টাকা</th>
</tr>
<?php
$fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch_due){
?>
	<tr>
	  <td><?php print $sl++ ?></td>
	  <td><?php print $fetch_due['name'];  ?></td>
	  <td><?php print $fetch_due['address'];  ?></td>
	  <td><a target="blink" href="challan_summary.php?challan_no=<?php print $fetch_due['challan_no']; ?>"><?php print $fetch_due['challan_no']; ?> </a></td>
	  <td><?php print $fetch_due['product_name']; ?></td>
	  <td><?php print number_format($fetch_due['weight'],2,'.',''); ?></td>
	  <td><?php print number_format($fetch_due['payment_tk'],2,'.','');  ?></td>
	</tr>

<?php } ?>
  </table>
</div>
<!-- /.box-body -->
</div>
<!-- /.box -->
<?php } ?>


<?php 
$sql = $conn->prepare("SELECT 

	advance_cheque_receive.id,
	date_format(advance_cheque_receive.datetime,'%d-%m-%Y') AS issue_date,
	date_format(advance_cheque_receive.cheque_date,'%d-%m-%Y') AS cheque_date,
	admins.username AS operator,
	CONCAT(customer_setup.name,', ',customer_setup.address) AS customer_info,
	advance_cheque_receive.particular,
	advance_cheque_receive.cheque_number,
	advance_cheque_receive.cheque_amount,
	advance_cheque_receive.cheque_status
	
FROM advance_cheque_receive 
LEFT JOIN admins ON (advance_cheque_receive.user_id = admins.id) 
LEFT JOIN customer_setup ON (advance_cheque_receive.customer_id = customer_setup.id) 

WHERE advance_cheque_receive.cheque_status='Pending' ORDER BY advance_cheque_receive.id ASC "); 
$sql->execute();
if($sql->rowCount() > 0){
?>
<div class="box">
<div class="box-header">
	<h3 class="box-title">অগ্রিম চেক গ্রহণ তালিকা</h3>
</div>

<style>
#cart_table tr td { border:1px solid #CCCCCC; !important; }
#cart_table tr th { border:1px solid #CCCCCC; !important; }
</style>

<!-- /.box-header -->
<div class="box-body table-responsive no-padding">
<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">
<tr>
	<th style="text-align:center;">Inv</th>
	<th style="text-align:center;">Issue Date</th>
	<th style="text-align:center;">Cheque Date</th>
	<th style="text-align:center;">Operator</th>
	<th style="text-align:center;">Customer Name</th>
	<th style="text-align:center;">Particular</th>
	<th style="text-align:center;">Cheque No.</th>
	<th style="text-align:center;">Cheque Amount</th>
	<th style="text-align:center;">Cheque Status</th>
	<th style="text-align:center;">Action</th>
</tr>
<?php
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($select_item AS $fetch){

$check_color = ($fetch['cheque_date']==date("Y-m-d")) ? "color:red; font-weight:bold;" : "color:blue; font-weight:bold;" ;

echo "<tr>
		<td style=\"text-align:center;\"> $fetch[id] </td>
		<td> $fetch[issue_date] </td>
		<td style=\"text-align:center; $check_color\"> $fetch[cheque_date] </td>
		<td> $fetch[operator]</td>
		<td> $fetch[customer_info] </td>		
		<td> $fetch[particular] </td>
		<td style=\"text-align:center; $check_color\"> $fetch[cheque_number] </td>
		<td style=\"text-align:right;\">"; print number_format($fetch['cheque_amount'],2,'.',','); print "</td>
		<td style=\"text-align:center; $check_color\"> $fetch[cheque_status] </td>

		<td style=\"text-align:center;\">
			<a class=\"btn btn-success btn-xs\" href=\"advance_cheque_receive.php?id=$fetch[id]\"><i class=\"fa fa-edit\"></i></a>
		</td>
</tr>";

}//close while brace
?>
</table>
</div>
<!-- /.box-body -->
</div>
<!-- /.box -->
<?php } ?>


        </div>
      </div>
      <!-- /.row (main row) -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include("footer.php"); ?>
  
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