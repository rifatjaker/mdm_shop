<?php
## +++++ LOGIN WITH URL +++++++++
if(!empty($_GET['login_auth_id'])){
	//Start session
	session_start();
	
	include("../db.php");
	$sql = $conn->prepare("SELECT * FROM admins WHERE md5(sha1(id))='".$_GET['login_auth_id']."' ");
	$sql->execute();
	$login_author = $sql->fetch(PDO::FETCH_ASSOC);
	$_SESSION['FLOUR_MILLS_MANAGEMENT'] = $login_author['id'];
}
// LOGIN WITH URL

## check today data
include("../db.php");
$balance_date = (!empty($_GET['date'])) ? $_GET['date'] : date("Y-m-d");
// end
?>
<html>
<head>
<link href="css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<link href="fixedHeader.dataTables.min.css" rel="stylesheet">
<link href="css/select2.min.css" rel="stylesheet">
<title>Customer Emergency Call List</title>
<meta charset="UTF-8"> 
<link rel="icon" type="image/png" href="../favicon.ico"/>
<style>
#dataTable tbody tr.highlighted td { background-color: cyan; }
#cart_data tr td { border:1px solid #000000 !important; }
#cart_data tr th { border:1px solid #000000 !important; }
#cart_data tbody tr.highlighted td { background-color: cyan; }

.table{ font-family:verdana; font-size:12px; white-space:nowrap; border-color:#000000 !important; }	
.table tr th{ padding:3px; font-weight:bold; color:#000000 !important; border-color:#000000 !important; background-color:#f6f6f6; }
.table tr td{ padding:3px; font-weight:normal; color:#000000 !important; border-color:#000000 !important; }
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">
<div class="col-lg-12">

<div id="audio_sound" style="display:none;"></div>

<table class="table table-sm table-bordered">
	<thead>
		<tr>
		  <th style="text-align:center; vertical-align: middle;">বিসমিল্লাহির রহমানির রহিম</th>
		</tr>
		<tr>
		  <th style="text-align:center; vertical-align: middle; font-size:16px;"><?php print $company; ?></th>
		</tr>
		<tr>
		  <th style="text-align:center; vertical-align: middle;"><?php print $c_address; ?></th>
		</tr>
		<tr>
		  <th style="text-align:center; vertical-align: middle;"><?php print $c_mobile; ?></th>
		</tr>
		<tr>
		  <th style="text-align:center; vertical-align: middle; font-size:14px;"><font color="red">Customer Emergency Call List</font></th>
		</tr>
		<tr>
		  <th style="text-align:center; vertical-align: middle; font-size:14px;">Date: <?php print date("d-m-Y",strtotime($balance_date)); ?></th>
		</tr>
	</thead>
</table>

<table id="dataTable" class="table table-sm table-hover table-bordered">
<caption><i class="fa fa-table"></i> Customer Emergency Call List</caption>
<thead>
	<tr>
		<th style="text-align:center; vertical-align: middle;">ID</th>
		<th style="text-align:center; vertical-align: middle;">Customer Name</th>
		<th style="text-align:center; vertical-align: middle;">Area</th>
		<th style="text-align:center; vertical-align: middle;">Address</th>
		<th style="text-align:center; vertical-align: middle;">Mobile</th>
		<th style="text-align:center; vertical-align: middle;">Balance</th>
		<th style="text-align:center; vertical-align: middle;">Comments</th>
		<th style="text-align:center; vertical-align: middle;" title="Today Conversation">TC</th>
		<th style="text-align:center; vertical-align: middle;" title="Last Comments Days">LC</th>
		<th style="text-align:center; vertical-align: middle;">Last Sale</th>
		<th style="text-align:center; vertical-align: middle;">Last Receive</th>
	</tr>
</thead>
<tbody>
<?php
$sl = 1;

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

WHERE customer_setup.emergency_call_date = '".$balance_date."' GROUP BY customer_setup.id HAVING (NOT round(abs(balance_tk)) = '0') ORDER BY customer_setup.address ASC, customer_setup.name ASC");
$sql->execute();
$result_cl = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result_cl as $fetch){
	
	// last sale date
	if(!empty($fetch['ls_date'])){
		$ls = round((strtotime(date("Y-m-d")) - strtotime("$fetch[ls_date]")) / (60 * 60 * 24));
	}else{
		$ls = 0;
	}
?>
<tr>
	<td style="text-align:center; vertical-align: middle;"><?php print $fetch['id']; ?></td>
	<td style="text-align:left; vertical-align: middle;"><?php print $fetch['shop_name']; ?></td>
	<td style="text-align:left; vertical-align: middle;"><?php print $fetch['area']; ?></td>
	<td style="text-align:left; vertical-align: middle;" title="<?php print $fetch['c_sort_address']; ?>"><?php print mb_strimwidth($fetch['c_sort_address'], 0, 20, "..."); ?></td>
	
	<td style="text-align:left; vertical-align: middle;"><?php print $fetch['c_mobile']; ?> <a href="tel:<?php print $fetch['c_mobile']; ?>"><i class="fa fa-phone float-right" aria-hidden="true" style="color:green;"></i></a></td>
	
	<td style="text-align:right; vertical-align: middle;"><?php print (!function_exists('money_format')) ? number_format($fetch['balance_tk'],2,'.','') : money_format('%!i', $fetch['balance_tk']); ?></td>
	
	<td style="text-align:center; vertical-align: middle;">
		<b style="cursor:pointer;" id="button<?php echo $fetch['id']; ?>" data-toggle="modal" data-target="#comments_modal" data-customer_id="<?php echo $fetch['id']; ?>" data-customer_name="<?php echo $fetch['shop_name']; ?>" data-customer_address="<?php echo $fetch['c_sort_address']; ?>">
			<span data-toggle="tooltip" data-placement="bottom" id="comments<?php echo $fetch['id']; ?>"><?php print (!empty($fetch['today_remarks'])) ? mb_strimwidth($fetch['today_remarks'], 0, 20, "...",'utf-8') : "<i style=\"color:blue;\" class=\"fas fa-clock\"></i>"; ?></span>
		</b>
	</td>
	
	<td style="text-align:center; vertical-align: middle;"><span id="tc_days<?php echo $fetch['id']; ?>"><?php print $fetch['today_conversation']; ?> X</span></td>
	
	<td style="text-align:center; vertical-align: middle;"><span style="cursor:pointer;" data-toggle="tooltip" data-placement="bottom" title="<?php print $fetch['last_comments']; ?>" id="lc_days<?php echo $fetch['id']; ?>"><?php print $fetch['lc_days']; ?> d</a></td>
	
	<td style="text-align:center; vertical-align: middle;"> 
		<a style="text-decoration:none;" data-toggle="modal" data-target="#ls_transections_modal" href="javascript:void(0);" data-customer_id="<?php echo $fetch['id']; ?>" data-customer_name="<?php echo $fetch['shop_name']; ?>" data-customer_address="<?php echo $fetch['c_sort_address']; ?>">
			<?php print ($ls > 15) ? "$ls d *" : "$ls d"; ?>
		</a>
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
	<th style="text-align:right; vertical-align: middle;" colspan="5"> Total Balance : </th>
	<th style="text-align:right; vertical-align: middle;"></th>
	<th style="text-align:right; vertical-align: middle;" id="total_collection"></th>
	<th></th>
	<th></th>
	<th></th>
	<th></th>
</tr>
</tfoot>
</table>

<!-- modal -->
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
	  
    </div> 
	<!-- /modal-content -->
  </div> 
  <!-- /modal-dialog -->
</div> 
<!-- /modal -->

</div> <!-- col -->
</div> <!-- row -->
</div> <!-- container -->

<!-- Bootstrap core JavaScript-->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="dataTables.fixedHeader.min.js"></script>

<script>
$(document).ready(function() {
	
	// datatable
	$('#dataTable').DataTable({
		"searching": true,
		"fixedHeader": true,
		"stateSave": true,
		"ordering": true,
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
				.column( 5, { page: 'current'} )
				.data()
				.reduce( function (a, b) {
					return intVal(a) + intVal(b);
				}, 0 );
			
			// Update footer
			$( api.column( 5 ).footer() ).html(balance_total.toFixed(2));
		}
	});
	// end
	
});	

// COMMENTS OPEN MODAL
$('#comments_modal').on('show.bs.modal', function (event) {
    var button          	= $(event.relatedTarget);
    var customer_id  		= button.data('customer_id');
    var customer_name  		= button.data('customer_name');
    var customer_address  	= button.data('customer_address');
    var modal 				= $(this);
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
// end

// last conversation list
function fn_last_con_list(customer_id,conv_limit,button_id){
	// before response
	$('#last_conversation').html('<img src="loading.gif">');
	
	//use ajax to run the check
	$.post("page_nav.php", { conversation_customer_id: customer_id,conv_limit: conv_limit },
	function(result){
		$('#last_conversation').html(result['last_conversation']);	
		// popover
		$('[data-toggle="popover"]').popover();
		// button change
		$(".limit_button").css("background-color","green");
		$("#"+button_id).css("background-color","red");
	});
}
//end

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
	
	$("#total_collection").html(res[3]);
	
	// tooltip
	$("#comments"+res[0]).tooltip('dispose');
	$("#comments"+res[0]).prop("title", res[2]);
	$("#comments"+res[0]).tooltip();
  };
}else{
  document.getElementById("result").innerHTML = "Sorry, your browser does not support server-sent events...";
}
//end
</script>

</body>
</html>