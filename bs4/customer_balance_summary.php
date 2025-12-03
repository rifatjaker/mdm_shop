<?php
include("../auth.php");
include("../db.php");
include("clean.php");
?>
<html>
<head>
	<link href="css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css" />
	<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
	<link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" />
	<link href="fixedHeader.dataTables.min.css" rel="stylesheet" />
	<link href="css/select2.min.css" rel="stylesheet" />
	<title>Customer Balance Summary Print</title>
	<meta charset="UTF-8"> 
	<link rel="icon" type="image/png" href="../favicon.ico"/>
</head>
<body>
<div class="container-fluid">
<div class="row">
<div class="col-lg-12">
<div id="audio_sound" style="display:none;"></div>
	
<?php
## view data
if(!empty($_GET['to']) && !empty($_GET['area']) && !empty($_GET['zero_balance'])){
	
$area = clean($_GET['area']);
$balance_date = clean($_GET['to']);
$balance_clause = (clean($_GET['zero_balance']) == 'no') ? "NOT round(abs(balance_tk)) = '0'" : "round(abs(balance_tk)) = '0'";

// set area name
if(!empty($_GET['not_area']) && $_GET['not_area']=='yes'){
	$splittedarea = explode(",", $area);
	$areas = "'" . implode("', '", $splittedarea) ."'";
	$area_clause = "customer_setup.area NOT IN ($areas) ";
}else{
	$area_clause = ($area == 'All') ? "customer_setup.area != ''" : "customer_setup.area = '".$area."' ";
}
// end

// set customer type
if(!empty($_GET['customer_type']) && $_GET['customer_type']=='Black'){
	
	$customer_type = "customer_setup.black_list = 'yes' ";
	$report_lavel = "Black Customer";
	$button_lavel = "Send to Fresh Customer";
	
}else if(!empty($_GET['customer_type']) && $_GET['customer_type']=='Fresh'){
	
	$customer_type =  "customer_setup.black_list IS NULL ";
	$report_lavel = "Fresh Customer";
	$button_lavel = "Send to Black Customer";
	
}else{
	$customer_type =  "(customer_setup.black_list IS NULL OR customer_setup.black_list IS NOT NULL) ";
	$report_lavel = "All Customer";
	$button_lavel = "Send to Black Customer";
}
?>

<style>
#dataTable tbody tr.highlighted td { background-color: cyan; }
#cart_data tr td { border-color:#000000 !important; }
#cart_data tr th { border-color:#000000 !important; }
#cart_data tbody tr.highlighted td { background-color: cyan; }

.table{ font-family:verdana; font-size:12px; white-space:nowrap; border-color:#000000 !important; }	
.table tr th{ padding:3px; font-weight:bold; color:#000000 !important; border-color:#000000 !important; background-color:#f6f6f6; }
.table tr td{ padding:3px; font-weight:normal; color:#000000 !important; border-color:#000000 !important; }

.tooltip-inner {
	text-align:left;
}

.popover {
	text-align:left;
}

#count_message {
  color: red;
  margin-top: -20px;
  margin-right: 5px;
}

#count_message2 {
  color: red;
  margin-top: -20px;
  margin-right: 5px;
}
a{
	color:black;
}	
.modal-header { cursor: move; }

/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}

@media print
{    
	.no-print, .no-print *
	{
		display: none !important;
	}
	input[type=search] {
		display: none !important;
	}
	#dataTable_filter {
		display: none !important;
	}
	a:link {text-decoration: none !important;}
    a[href]:after {content: none !important;}

}
</style>

<table class="table table-sm table-bordered">
  <thead>
    <tr>
      <th style="text-align:center; vertical-align: middle;">বিসমিল্লাহির রহমানির রহিম</th>
    </tr>
	<tr>
      <th style="text-align:center; vertical-align: middle; font-size:16px;"><?php print $company; ?> <b title="FAQ" style="cursor:pointer;" class="fas fa-question bg-danger text-white float-right btn btn-sm" onclick="fn_authorize_faq_modal()"></b></th>
    </tr>
	<tr>
      <th style="text-align:center; vertical-align: middle;"><?php print $c_address; ?></th>
    </tr>
	<tr>
      <th style="text-align:center; vertical-align: middle;"><?php print $c_mobile; ?></th>
    </tr>
  </thead>
</table>

<table class="table table-sm table-bordered">
  <thead>
    <tr>
      <th class="text-center" colspan="6">Customer Balance List - <?php print $report_lavel; ?></th>
    </tr>
	<tr>
      <td class="text-right">Print Date: </td> 
	  <td><?php print date("d/m/Y"); ?></td> 
	  
	  <td class="text-right">Print Time: </td> 
	  <td><?php print date("h:i:s A"); ?></td>
	  
      <td class="text-right">Printed By: </td> 
	  <td><?php print (!empty($fetch_operator['username'])) ? $fetch_operator['username'] : "Admin"; ?></td>
    </tr>
	<tr>
      <th class="text-center" colspan="6">
		Upto: <?php print date("d-m-Y",strtotime($_GET['to'])); ?> &nbsp; / &nbsp; 
		<?php 
			print (!empty($_GET['not_area']) && $_GET['not_area']=='yes') ? "<font color=red>Without Area: " . $area .'</font>' : "Area: " . $area; 
		?>
	</th>
    </tr>
  </thead>
</table>

<input type="hidden" id="nav_val_element" /> 

<div class="table-responsive">
<table class="table table-sm table-bordered" id="dataTable">
<thead>
<tr>
	<?php if(!empty($fetch_operator['designation']) && $fetch_operator['designation']=='manager'){ ?>
	<th class="no-print" style="text-align:center; vertical-align: middle;">
		<input type="button" id="bl_submit" value="Submit" title="<?php print $button_lavel; ?>" onclick="save_to_black_list('<?php if(!empty($_GET['customer_type'])){ print $_GET['customer_type']; } ?>');" data-toggle="tooltip" data-placement="bottom" style="color:green; font-weight:bold;" />
	</th>
	<?php } ?>
	
	<th class="no-print" style="text-align:center; vertical-align: middle;">
		<input type="button" id="emergency_submit" value="Submit" title="Send to Emergency Call List" onclick="save_to_emergency_list();" data-toggle="tooltip" data-placement="bottom" style="color:red; font-weight:bold;" />
	</th>
	<th style="text-align:center; vertical-align: middle;">SL</th>
	<th style="text-align:center; vertical-align: middle;">ID</th>
	<th style="text-align:center; vertical-align: middle;">Customer Name</th>
	<th style="text-align:center; vertical-align: middle;">Area</th>
	<th style="text-align:center; vertical-align: middle;">Address</th>
	<th style="text-align:center; vertical-align: middle;">Mobile</th>
	<th style="text-align:center; vertical-align: middle;">Balance</th>
	<th style="text-align:center; vertical-align: middle;">Comments</th>
	<th style="text-align:center; vertical-align: middle;" title="Today Conversation">TC</th>
	<th style="text-align:center; vertical-align: middle;" title="Last Comments Days">LC</th>
	<th style="text-align:center; vertical-align: middle;" title="Last Sale">LS</th>
	<th style="text-align:center; vertical-align: middle;" title="Last Receive">LR</th>
</tr>
</thead>
<tbody>
<?php
$sl = 1;
$total_bl = 0;

## query
$sql = $conn->prepare("SELECT 

	customer_setup.id,
	customer_setup.name AS shop_name,
	customer_setup.address AS c_sort_address,
	customer_setup.area,
	customer_setup.mobile_no AS c_mobile,
	customer_setup.emergency_call_date,
	((IFNULL(customer_setup.balance,0) + IFNULL(actual_sales.sales_amount,0)) - (IFNULL(actual_sales.sales_receive,0) + IFNULL(collection.receive,0))) AS balance_tk,
	collection.lp_date,
	actual_sales.ls_date AS ls_date,
	IFNULL(IF(collection.lr_date >= lc_history.lc_date, DATEDIFF(CURRENT_DATE(),collection.lr_date), DATEDIFF(CURRENT_DATE(),lc_history.lc_date)),0) AS lc_days,
	CONCAT(lc_history.last_comments,'<br /> LC: ', lc_history.lc_datetime,'<br /> LR: ', date_format(collection.lr_date,'%d-%m-%Y')) AS last_comments,
	lc_history.today_remarks,
	IFNULL(lc_history.today_conversation,0) AS today_conversation

FROM customer_setup 

LEFT JOIN (SELECT customer_id, sum(sales_amount) AS sales_amount, sum(receive) AS sales_receive, MAX(ls_date) AS ls_date FROM(
		SELECT customer_id, (IFNULL(invoice_amount,0) + IFNULL(labour,0) /* + IFNULL(fare,0) */) AS sales_amount, receive, MAX(date) AS ls_date FROM info_primery_delivery WHERE date <= '".$balance_date."' AND NOT quantity='0' AND buyer_type='Customer' GROUP BY challan_no) T GROUP BY customer_id
) actual_sales ON (customer_setup.id = actual_sales.customer_id) 

LEFT JOIN (SELECT customer_id, sum(receive) AS receive, DATEDIFF(CURRENT_DATE(),date_format(MAX(date),'%Y-%m-%d')) AS lp_date, date_format(MAX(date),'%Y-%m-%d') AS lr_date FROM info_primery_delivery WHERE date <= '".$balance_date."' AND quantity='0' AND buyer_type='Customer' GROUP BY customer_id) collection ON (customer_setup.id = collection.customer_id)

LEFT JOIN (SELECT customer_id, date_format(MAX(`datetime`),'%Y-%m-%d') AS lc_date, date_format(MAX(`datetime`),'%d-%m-%Y %h:%i:%s %p') AS lc_datetime, SUBSTRING_INDEX(GROUP_CONCAT((CASE WHEN NOT remarks='' THEN remarks END) ORDER BY datetime DESC SEPARATOR '~'),'~','1') AS last_comments, SUBSTRING_INDEX(GROUP_CONCAT((CASE WHEN date_format(datetime,'%Y-%m-%d')='".$balance_date."' AND remainder_date='0000-00-00' AND NOT remarks='' THEN remarks END) ORDER BY datetime DESC SEPARATOR '~'),'~','1') AS today_remarks, COUNT(CASE WHEN date_format(datetime,'%Y-%m-%d')='".$balance_date."' THEN id END) AS today_conversation FROM `customer_payment_remainder` GROUP BY `customer_id`) lc_history ON (customer_setup.id = lc_history.customer_id)

WHERE $area_clause AND $customer_type GROUP BY customer_setup.id HAVING ($balance_clause) ORDER BY customer_setup.address ASC, customer_setup.name ASC ");
$sql->execute();
$result_cl = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result_cl as $fetch){

// last sale date
if(!empty($fetch['ls_date'])){
	$ls = round((strtotime(date("Y-m-d")) - strtotime("$fetch[ls_date]")) / (60 * 60 * 24));
}else{
	$ls = 0;
}

//emergency_call_date
if($fetch['emergency_call_date'] == date("Y-m-d")){
	$emergency_style = "background-color:red;";
}else{
	$emergency_style = "";
}	
?>

<tr id="row<?php echo $fetch['id']; ?>">
	
	<?php if(!empty($fetch_operator['designation']) && $fetch_operator['designation']=='manager'){ ?>
	<td class="no-print" style="text-align:center; vertical-align: middle;"><input type="checkbox" class="bl_check" id="cb<?php echo $fetch['id'];?>" value="<?php echo $fetch['id']; ?>" onclick="get_nav_val('nav_val_element','bl_check');"></td>
	<?php } ?>	
	
	<td class="no-print" id="ecl_td<?php echo $fetch['id'];?>" style="text-align:center; vertical-align: middle; <?php print $emergency_style; ?>"><input type="checkbox" class="ecl_check" id="ecl<?php echo $fetch['id'];?>" value="<?php echo $fetch['id']; ?>" onclick="get_nav_val('nav_val_element','ecl_check');"></td>
	
	<td style="text-align:center; vertical-align: middle;"><?php print $sl++; ?></td>
	
	<td style="text-align:center; vertical-align: middle;"><a title="Search" class="search" data-toggle="modal" data-target="#customer_ledger_modal" href="javascript:void(0);" data-customer_id="<?php echo $fetch['id'];?>" data-customer_name="<?php echo $fetch['shop_name']; ?>" data-customer_balance="<?php print number_format($fetch['balance_tk'],2,'.',''); ?>"><?php print $fetch['id']; ?></a></td>
	
	<td style="text-align:left; vertical-align: middle;"><?php print $fetch['shop_name']; ?></td>
	<td style="text-align:left; vertical-align: middle;"><?php print $fetch['area']; ?></td>
	<td style="text-align:left; vertical-align: middle;" title="<?php print $fetch['c_sort_address']; ?>">
		<?php print mb_strimwidth($fetch['c_sort_address'], 0, 20, "..."); ?>
	</td>
	
	<td style="text-align:left; vertical-align: middle;">
		<?php if(!empty($fetch_operator['designation']) && $fetch_operator['designation']=='manager'){ ?>
		<a style="text-decoration:none;" 
			data-toggle="modal" 
			data-target="#sms_modal" href="javascript:void(0);" 
			data-customer_id="<?php echo $fetch['id']; ?>" 
			data-customer_name="<?php echo $fetch['shop_name']; ?>" 
			data-customer_address="<?php echo $fetch['c_sort_address']; ?>" 
			data-customer_mobile="<?php echo $fetch['c_mobile']; ?>"
			data-customer_balance="<?php print number_format($fetch['balance_tk'],2,'.',''); ?>">
			<?php print $fetch['c_mobile']; ?>
		</a>
		<?php }else{ print $fetch['c_mobile']; } ?>
		<a href="tel:<?php print $fetch['c_mobile']; ?>"><i class="fa fa-phone float-right" aria-hidden="true" style="color:green;"></i></a>
	</td>
	
	<td style="text-align:right; vertical-align: middle;"><?php print (!function_exists('money_format')) ? number_format($fetch['balance_tk'],2,'.',',') : money_format('%!i', $fetch['balance_tk']); ?></td>
	
	<td style="text-align:center; vertical-align: middle;">
		<b style="cursor:pointer;" id="button<?php echo $fetch['id']; ?>" data-toggle="modal" data-target="#comments_modal" data-customer_id="<?php echo $fetch['id']; ?>" data-customer_name="<?php echo $fetch['shop_name']; ?>" data-customer_address="<?php echo $fetch['c_sort_address']; ?>">
			<span data-toggle="tooltip" data-placement="bottom" id="comments<?php echo $fetch['id']; ?>"><?php print (!empty($fetch['today_remarks'])) ? mb_strimwidth($fetch['today_remarks'], 0, 20, "...",'utf-8') : "<i style=\"color:blue;\" class=\"fas fa-clock\"></i>"; ?></span>
		</b>
	</td>
	
	<td style="text-align:center; vertical-align: middle;"><span id="tc_days<?php echo $fetch['id']; ?>"><?php print $fetch['today_conversation']; ?> X</span></td>
	
	<td style="text-align:center; vertical-align: middle;"><span style="cursor:pointer;" data-toggle="tooltip" data-placement="bottom" title="<?php print $fetch['last_comments']; ?>" id="lc_days<?php echo $fetch['id']; ?>"><?php print $fetch['lc_days']; ?> d</span></td>
	
	<td style="text-align:center; vertical-align: middle;"> 
		<a style="text-decoration:none;" data-toggle="modal" data-target="#ls_transections_modal" href="javascript:void(0);" data-customer_id="<?php echo $fetch['id']; ?>" data-customer_name="<?php echo $fetch['shop_name']; ?>" data-customer_address="<?php echo $fetch['c_sort_address']; ?>"><?php print ($ls > 15) ? "$ls d *" : "$ls d"; ?></a>
	</td>
	
	<td style="text-align:center; vertical-align: middle;"> 
		<a style="text-decoration:none;" data-toggle="modal" data-target="#lp_transections_modal" href="javascript:void(0);" data-customer_id="<?php echo $fetch['id']; ?>" data-customer_name="<?php echo $fetch['shop_name']; ?>" data-customer_address="<?php echo $fetch['c_sort_address']; ?>">
			<?php print ($fetch['lp_date'] > 15) ? "$fetch[lp_date] d *" : "$fetch[lp_date] d"; ?>
		</a>
	</td>
</tr>
<?php } ?>
</tbody>
<tfoot style="display: table-row-group;">
<tr>
	<?php if(!empty($fetch_operator['designation']) && $fetch_operator['designation']=='manager'){ ?>
	<th class="no-print"></th>
	<th class="no-print"></th>
	<th style="text-align:right; vertical-align: middle;" colspan="6"> Total Balance : </th>
	<?php }else{ ?>	
	<th class="no-print"></th>
	<th style="text-align:right; vertical-align: middle;" colspan="6"> Total Balance : </th>
	<?php } ?>	
	<th style="text-align:right; vertical-align: middle;"></th>
	<th style="text-align:right; vertical-align: middle;" id="total_collection"></th>
	<th></th>
	<th></th>
	<th></th>
	<th></th>
</tr>
</tfoot>
</table>
</div> 
<!-- /responsive -->

<?php	
}else{
	print "No matching record found. Please try again.";
}	
?>

<br>
<br>

<table style="width:100%;">
	<tr>
		<th><span style="border-top:1px solid;">Recipient Sign</span></th>
		<th class="text-center"><span style="border-top:1px solid;">Director Sign</span></th>
		<th class="text-right"><span style="border-top:1px solid;">Cash in-charge Sign</span></th>
	</tr>
</table>

<!-- ########## -->
<!-- show modal -->
<!-- ########## -->

<div class="modal fade bd-example-modal-lg" id="customer_ledger_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Customer Ledger</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="row">
			<div class="col">
				<label style="color:blue;"> Customer ID</label>
				<input readonly type="text" class="form-control form-control-sm" id="customer_id" value="">
			</div>
			<div class="col">
				<label style="color:blue;"> Customer Name</label>
				<input readonly type="text" class="form-control form-control-sm" id="customer_name" value="">
			</div>
			<div class="col">
				<label style="color:blue;"> Balance</label>
				<input readonly type="text" class="form-control form-control-sm" id="customer_balance" value="">
			</div>
		</div>
		<br />
		<div class="row">
			<div class="col">
				<label style="color:blue;"> Date</label>
				<input type="date" class="form-control form-control-sm" id="from" value="<?php print date("Y-m-d"); ?>" />
			</div>
			<div class="col">
				<label style="color:blue;"> Upto</label>
				<input type="date" class="form-control form-control-sm" id="to" value="<?php print date("Y-m-d"); ?>" />
			</div>
		</div>
      </div>

      <div class="modal-footer">
		<button type="button" class="btn btn-sm btn-primary" onclick="fn_ledger_details(customer_id.value,from.value,to.value)">Search Ledger</button>
        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
      </div>

    </div> <!-- modal-content -->
  </div> <!-- modal-dialog -->
</div> <!-- modal -->

<div class="modal fade bd-example-modal-md" id="lp_transections_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <p class="modal-title" id="lp_transections_title">Payment Transection</p>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div id="lp_transections" class="modal-body">
		<!-- content goes here -->
	  </div>
	  
	  <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
	  
    </div> <!-- modal-content -->
  </div> <!-- modal-dialog -->
</div> <!-- modal -->

<div class="modal fade bd-example-modal-md" id="ls_transections_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <p class="modal-title" id="ls_transections_title">Sales Transection</p>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div id="ls_transections" class="modal-body">
		<!-- content goes here -->
	  </div>
	  
	  <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
	  
    </div> <!-- modal-content -->
  </div> <!-- modal-dialog -->
</div> <!-- modal -->

<div class="modal fade bd-example-modal-md" id="comments_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <p class="modal-title" id="comments_modal_title">Customer Remainder & Comments </p>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
		<div class="row">
			<div class="col">
				<label style="color:blue;"> Comments</label>
				<span class="pull-right label label-default" id="count_message2"></span>
				<input readonly type="hidden" class="form-control form-control-sm" id="customer_id2" value="">
				<textarea class="form-control form-control-sm" id="payment_comments" maxlength="160"></textarea>
			</div>
		</div>
		<br>
		<div class="row">
			<div class="col">
				<label style="color:blue;"> Remainder Date</label>
				<input type="date" class="form-control form-control-sm" id="remainder_date" value="">
			</div>
		</div>
		<br>
		<div class="row">
			<div class="col">
				<button type="button" id="limit_btn1" onclick="fn_last_con_list(customer_id2.value,5,this.id);" class="btn btn-sm btn-success limit_button">5</button>
				<button type="button" id="limit_btn2" onclick="fn_last_con_list(customer_id2.value,10,this.id);" class="btn btn-sm btn-success limit_button">10</button>
				<button type="button" id="limit_btn3" onclick="fn_last_con_list(customer_id2.value,20,this.id);" class="btn btn-sm btn-success limit_button">20</button>
			</div>
		</div>
		<br>
		<div class="row">
			<div class="col">
				<div id="last_conversation"></div>
			</div>
		</div>
	  </div>
	  
	  <div class="modal-footer">
	  <button type="button" class="btn btn-primary" id="Submit_conv" onclick="fn_save_comments_data()">Save Conversation</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
	  
    </div> <!-- modal-content -->
  </div> <!-- modal-dialog -->
</div> <!-- modal -->

<div class="modal fade bd-example-modal-md" id="sms_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <p class="modal-title" id="sms_title">Customer SMS Form </p>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
		<div class="row">
			<div class="col">
				<label style="color:blue;"> To</label>
				<input readonly type="text" class="form-control form-control-sm" id="customer_mobile" value="">
				<input readonly type="hidden" class="form-control form-control-sm" id="customer_id3" value="">
			</div>
		</div>
		<br />
		<div class="row">
			<div class="col">
				<label style="color:blue;"> Message</label>
				<span class="pull-right label label-default" id="count_message"></span>
				<textarea class="form-control form-control-sm" id="customer_sms" maxlength="160"></textarea>
			</div>
		</div>	
		<br />
		<div class="row">
			<div class="col">
				<button type="button" id="limit_sms_btn1" onclick="fn_last_sms_list(customer_id3.value,5,this.id);" class="btn btn-sm btn-success limit_button">5</button>
				<button type="button" id="limit_sms_btn2" onclick="fn_last_sms_list(customer_id3.value,10,this.id);" class="btn btn-sm btn-success limit_button">10</button>
				<button type="button" id="limit_sms_btn3" onclick="fn_last_sms_list(customer_id3.value,20,this.id);" class="btn btn-sm btn-success limit_button">20</button>
			</div>
		</div>
		<br>
		<div class="row">
			<div class="col">
				<div id="last_sms_conversation"></div>
			</div>
		</div>	
	  </div> <!-- /modal-body -->
	  
	  <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="sms_button" onclick="fn_send_sms()">Send SMS</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
	  
    </div> <!-- modal-content -->
  </div> <!-- modal-dialog -->
</div> <!-- modal -->

</div> <!-- col -->
</div> <!-- row -->
</div> <!-- container -->

<!-- Bootstrap core JavaScript-->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="dataTables.fixedHeader.min.js"></script>
<script src="js/select2.min.js"></script>
<script src="js/typeahead.js"></script>
	
<script>
$(document).ready(function() {
	
	// datatable
	$('#dataTable').DataTable({
		"searching": true,
		"fixedHeader": true,
		"stateSave": true,
		"ordering": false,
		"paging": false,
		"footerCallback": function ( row, data, start, end, display ) {
			var api = this.api(), data;

			// Remove the formatting to get integer data for summation
			var intVal = function ( i ) {
				return typeof i === 'string' ?
					i.replace(/[\$,]/g, '')*1 :
					typeof i === 'number' ?
						i : 0;
			};

			// Total over this page
			balance_total = api
				.column( <?php if(!empty($fetch_operator['designation']) && $fetch_operator['designation']=='manager'){ ?> 8 <?php }else{ ?> 7 <?php } ?>, { page: 'current'} ).data().reduce( function (a, b) {return intVal(a) + intVal(b);}, 0 );

			// Update footer
			$( api.column( <?php if(!empty($fetch_operator['designation']) && $fetch_operator['designation']=='manager'){ ?> 8 <?php }else{ ?> 7 <?php } ?> ).footer() ).html(putThousandsSeparators(balance_total.toFixed(2)));
		}
	});
	// end
	
	// tooltip
	$("#bl_submit").tooltip();
	$('[data-toggle="tooltip"]').tooltip({
		'html' : true
	});
});

// popover dismiss on click outside
$("html").on("mouseup", function (e) {
    var l = $(e.target);
    if (l[0].className.indexOf("popover") == -1) {
        $(".popover").each(function () {
            $(this).popover("hide");
        });
    }
});

// ledger details
function fn_ledger_details(p_name,sd,ed){
	if(p_name=='' || sd=='' || ed==''){
		alert("Please Fill Out All Necessary Fields");
	}else{
		window.open("../k_customer_ledger_info.php?id="+p_name+'&'+"startd="+sd+'&'+"endd="+ed ,"Customer Ledger","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,height=600,width=1124");
	}
}

// Ledger open modal
$('#customer_ledger_modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); 
    var customer_id = button.data('customer_id');
    var customer_name = button.data('customer_name');
    var customer_balance = button.data('customer_balance');
    var modal = $(this);
    modal.find('.modal-title').text('Customer Ledger of # ' + customer_name);
	$("#customer_id").val(customer_id);
	$("#customer_name").val(customer_name);
	$("#customer_balance").val(customer_balance);
});

// Payment Transection open modal
$('#lp_transections_modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var customer_id = button.data('customer_id');
    var customer_name = button.data('customer_name');
    var customer_address = button.data('customer_address');
    var modal = $(this);
    modal.find('#lp_transections_title').html('ID: ' + customer_id + ' > ' + customer_name + ' > ' + customer_address);
	
	// before response
	modal.find('#lp_transections').html('<img src="loading.gif">');	
	
	//use ajax to run the check
	$.post("page_nav.php", { lt_customer_id: customer_id },
	function(result){
		modal.find('#lp_transections').html(result['lp_transections']);	
	});
});
// end

// Last Sales Transection open modal
$('#ls_transections_modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var customer_id = button.data('customer_id');
    var customer_name = button.data('customer_name');
    var customer_address = button.data('customer_address');
    var modal = $(this);
    modal.find('#ls_transections_title').html('ID: ' + customer_id + ' > ' + customer_name + ' > ' + customer_address);
	
	// before response
	modal.find('#ls_transections').html('<img src="loading.gif">');
	
	//use ajax to run the check
	$.post("page_nav.php", { lst_customer_id: customer_id },
	function(result){
		modal.find('#ls_transections').html(result['ls_transections']);	
	});
});

// COMMENTS OPEN MODAL
$('#comments_modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var customer_id = button.data('customer_id');
    var customer_name = button.data('customer_name');
    var customer_address = button.data('customer_address');
    var modal = $(this);
	modal.find('#comments_modal_title').html('ID: ' + customer_id + ' > ' + customer_name + ' > ' + customer_address);
	$("#customer_id2").val(customer_id);
	$('#payment_comments').val('');
	$('#remainder_date').val('');
	// call back
	fn_last_con_list(customer_id,'5','limit_btn1');
});

// SAVE Comments DATA
function fn_save_comments_data(){
    
	//get the html element value
	var customer_id = $('#customer_id2').val();
	var comments = $('#payment_comments').val();
	var remainder_date = $('#remainder_date').val();
	
	// validation
	if(comments=='' && remainder_date==''){
		alert("Please Fill Up at least a field box.");
		$("#payment_comments").focus();
		return false;
	}
	
	// before response
	$("#Submit_conv").val('Please Wait..');
	$("#Submit_conv").prop("disabled", true);
	
	//use ajax to run the check
	$.post("set_remainder.php", { customer_id: customer_id, comments: comments, remainder_date: remainder_date },
	function(result){
		if(result['msg']==1){
			$('#payment_comments').val('');
			$('#remainder_date').val('');
			$("#Submit_conv").val('Save Conversation');
			$("#Submit_conv").prop("disabled", false);
			fn_last_con_list(customer_id,'5','limit_btn1');
		}else{
			alert(result);
		}
	});
}

// HIDE COMMENTS MODAL
$('#comments_modal').on('hidden.bs.modal', function (event) {
	var customer_id = $("#customer_id2").val();
	// tooltip
	$("#comments"+customer_id).tooltip('dispose');
});
	
// last conversation list
function fn_last_con_list(customer_id,conv_limit,button_id){
	
	// before response
	$('#last_conversation').html('<img src="loading.gif">');
	
	//use ajax to run the check
	$.post("page_nav.php", { conversation_customer_id: customer_id, conv_limit: conv_limit },
	function(result){
		
		$('#last_conversation').html(result['last_conversation']);	
		
		// popover
		$('[data-toggle="popover"]').popover();
		
		// button change
		$(".limit_button").css("background-color","green");
		$("#"+button_id).css("background-color","red");
	});
}
// end

// SMS open modal
$('#sms_modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var customer_id = button.data('customer_id');
    var customer_name = button.data('customer_name');
    var customer_address = button.data('customer_address');
    var customer_mobile = button.data('customer_mobile'); 
	var customer_balance = button.data('customer_balance'); 
	var today_receive = $("#comments"+customer_id).text();
    var customer_sms = (parseFloat(today_receive) > 0) ? "প্রিয় গ্রাহক! আমরা আপনার কাছ থেকে " + parseFloat(today_receive).toFixed(2) + "  টাকা পেয়েছি। এখন আপনার ব্যালেন্স " + parseFloat(customer_balance).toFixed(2) + " টাকা। ধন্যবাদ - মা ডাল মিল , ফেনী" : ''; 
    $('#sms_title').html('ID: ' + customer_id + ' > ' + customer_name + ' > ' + customer_address);
	$('#customer_mobile').val(customer_mobile);
	$('#customer_id3').val(customer_id);
	$('#customer_sms').val(customer_sms);
	fn_last_sms_list(customer_id,'5','limit_sms_btn1');
});

// send sms
function fn_send_sms(){
	
	// get html value
   var customer_id = $("#customer_id3").val();
   var customer_mobile = $("#customer_mobile").val();
   var customer_sms = $("#customer_sms").val();
   
	// form validation
	if(customer_mobile==''){	
		alert("Enter - Recipient Mobile Number");
		$("#customer_mobile").focus();
		return false;
	}
	if(customer_sms==''){	
		alert("Enter - Message");
		$("#customer_sms").focus();
		return false;
	}
	
	// before response
	$("#sms_button").val('Please Wait..');
	$("#sms_button").prop("disabled", true);
	$('#last_sms_conversation').html('<img src="loading.gif">');
	
	//use ajax to run the check
	$.post("send_customer_sms.php", { customer_id: customer_id, customer_mobile: customer_mobile, customer_sms: customer_sms },function(result){
		
		if(result['msg']==1){
			
			alert("Message Send To Recipient Mobile !!");
			$("#customer_sms").val('');
			$("#sms_button").val('Send SMS');
			$("#sms_button").prop("disabled", false);
			fn_last_sms_list(customer_id,'5','limit_sms_btn1');
			
		}else{
			alert(result);
			$("#sms_button").val('Send SMS');
			$("#sms_button").prop("disabled", false);
		}	
	});	
}	


// last sms list
function fn_last_sms_list(customer_id,sms_limit,button_id){
	// before response
	$('#last_sms_conversation').html('<img src="loading.gif">');
	//use ajax to run the check
	$.post("page_nav.php", { sms_customer_id: customer_id,sms_limit: sms_limit },
	function(result){
		$('#last_sms_conversation').html(result['last_sms_conversation']);	
		// popover
		$('[data-toggle="popover"]').popover();
		// button change
		$(".limit_button").css("background-color","green");
		$("#"+button_id).css("background-color","red");
	});
}

// live stream  and notification
if(typeof(EventSource) !== "undefined") {
	var source = new EventSource("get_remarks_data.php");
	source.onmessage = function(event) {
		var str = event.data;
		var res	= str.split("~");
		$("#comments"+res[0]).html(res[1]);
		if(res[6]!=''){
			$("#lc_days"+res[0]).html(res[6]+' d');
		}
		if(res[7]!=''){
			$("#tc_days"+res[0]).html(res[7]+' X');
		}

		// show notification
		if(res[4]!='no_notify'){
			notify_box(res[5] + ' Receive Tk. ' + res[1]);
			$("#audio_sound").html('<audio controls autoplay><source src="goes-without-saying.mp3" type="audio/mpeg">Your browser does not support the audio element.</audio>');
		}
		// end notification

		$("#total_collection").html(putThousandsSeparators(res[3]));

		// tooltip
		$("#comments"+res[0]).tooltip('dispose');
		$("#comments"+res[0]).prop("title", res[2]);
		$("#comments"+res[0]).tooltip();
	};
}else{
  document.getElementById("result").innerHTML = "Sorry, your browser does not support server-sent events...";
}

// notify box
function notify_box(customer_info){
	if (!window.Notification) {
		console.log('Browser does not support notifications.');
	} else {
		// check if permission is already granted
		if (Notification.permission === 'granted') {
			// show notification here
			var notify = new Notification("Hi <?php print $fetch_operator['username']; ?>!", {
				body: customer_info,
				icon: 'logo.png',
			});
		} else {
			// request permission from user
			Notification.requestPermission().then(function (p) {
				if (p === 'granted') {
					// show notification here
					var notify = new Notification("Hi <?php print $fetch_operator['username']; ?>!", {
						body: customer_info,
						icon: 'logo.png',
					});
				} else {
					console.log('User blocked notifications.');
				}
			}).catch(function (err) {
				console.error(err);
			});
		}
	}
}	

// text counter
var text_max = 160;
$('#count_message').html('0 / ' + text_max );
$('#customer_sms').keyup(function() {
  var text_length = $('#customer_sms').val().length;
  var text_remaining = text_max - text_length;
  $('#count_message').html(text_length + ' / ' + text_max);
});

$('#count_message2').html('0 / ' + text_max );
$('#payment_comments').keyup(function() {
  var text_length = $('#payment_comments').val().length;
  var text_remaining = text_max - text_length;
  $('#count_message2').html(text_length + ' / ' + text_max);
});

// table cell highlighted
$('#dataTable tbody tr').click(function(e) {
    if($(this).hasClass("highlighted")){
    	$(this).removeClass('highlighted');
    }else{
    	$(this).addClass('highlighted');
    }
});

// table cell highlighted
$('#cart_data tbody tr').click(function(e) {
    if($(this).hasClass("highlighted")){
    	$(this).removeClass('highlighted');
    }else{
    	$(this).addClass('highlighted');
    }
});

//Display Only Date After today
var dtToday = new Date();
var month = dtToday.getMonth() + 1; // getMonth() is zero-based
var day = dtToday.getDate()  + 1;
var year = dtToday.getFullYear();
if(month < 10){
  month = '0' + month.toString();
}  
if(day < 10){
  day = '0' + day.toString();
}
var minDate = year + '-' + month + '-' + day;
$('#remainder_date').attr('min', minDate);
// end

// customer black/fresh/emergency list ids
function get_nav_val(nav_val_element,class_name){
	document.getElementById(nav_val_element).value = '0';
	$("."+class_name).each(function () {
		var id = $(this).attr("id");
		if(document.getElementById(id).checked){
			var navs_id = $("#"+id).val();
			document.getElementById(nav_val_element).value += ","+navs_id;
		}else{
			var navs_id = '0';
			document.getElementById(nav_val_element).value += ","+navs_id;
		}	
	});	
}

// save to black/fresh list
function save_to_black_list(customer_type){
	var customer_ids = $("#nav_val_element").val();
	// form validation
	if(customer_ids==''){
		alert("Please select at least a customer.");
		return false;
	}
	// sent to server	
	$.post("set_remainder.php", { black_customer_id: customer_ids, customer_type: customer_type },
	function(result){
		if(result == 1){
			alert("save to black list is success !!");
			// fadeout
			var a = customer_ids.split(","),i;
			for (i = 0; i < a.length; i++) {
				$('#row'+a[i]).fadeOut(1000);
			}
			// end fadeout
			$("#nav_val_element").val('');
		}else{
			alert(result);
		}	
	});
}

// save to emergency list
function save_to_emergency_list(){
	var customer_ids = $("#nav_val_element").val();
	// form validation
	if(customer_ids==''){
		alert("Please select at least a customer.");
		return false;
	}
	// sent to server	
	$.post("set_remainder.php", { emergency_customer_id: customer_ids },
	function(result){
		if(result == 1){
			alert("send to emergency list is success !!");
			// background-color
			var a = customer_ids.split(","),i;
			for (i = 0; i < a.length; i++) {
				$("#ecl_td"+a[i]).css("background-color", "red");
			}
			// end background-color
			$("#nav_val_element").val('');
		}else{
			alert(result);
		}	
	});
}

// modal moveable
$(".modal-header").on("mousedown", function(mousedownEvt) {
    var $draggable = $(this);
    var x = mousedownEvt.pageX - $draggable.offset().left,
        y = mousedownEvt.pageY - $draggable.offset().top;
    $("body").on("mousemove.draggable", function(mousemoveEvt) {
        $draggable.closest(".modal-dialog").offset({
            "left": mousemoveEvt.pageX - x,
            "top": mousemoveEvt.pageY - y
        });
    });
    $("body").one("mouseup", function() {
        $("body").off("mousemove.draggable");
    });
    $draggable.closest(".modal").one("bs.modal.hide", function() {
        $("body").off("mousemove.draggable");
    });
});

// number format
var putThousandsSeparators;

putThousandsSeparators = function(value, sep) {
	
	if (sep == null) {
		sep = ',';
	}
	
	// check if it needs formatting
	if (value.toString() === value.toLocaleString()) {
		
		// split decimals
		var parts = value.toString().split('.')
		// format whole numbers
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, sep);
		// put them back together
		value = parts[1] ? parts.join('.') : parts[0];
		
	}else{
		value = value.toLocaleString();
	}
	return value;
}
</script>
</body>
</html>
