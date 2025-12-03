<?php
//Start session
if(!isset($_SESSION)){
	session_start();
}
date_default_timezone_set('Asia/Dhaka');
include("../db.php");
include("clean.php");
header('Content-Type: application/json');

# last Receive transection record
if(!empty($_POST['lt_customer_id'])){
		
	$count = 1;
	
	$lp_transections = "
	<div class=\"table-responsive\">
		<table id=\"cart_data\" class=\"table table-hover table-bordered\">
			<thead>	
				<tr>
					<th colspan=\"4\" style=\"text-align:center;\">Last 5 Receive Information</th>
				</tr>
				<tr>
					<th style=\"text-align:center;\">SL</th>
					<th style=\"text-align:center;\">Date</th>
					<th style=\"text-align:center;\">Via</th>
					<th style=\"text-align:center;\">Amount</th>
				</tr>
			</thead>
			<tbody>";
			
		$sql = $conn->prepare("SELECT date_format(date,'%d-%m-%Y') AS lr_date, CONCAT(particular,', ',particular2) AS particular, receive FROM info_primery_delivery WHERE customer_id='".clean($_POST['lt_customer_id'])."' AND quantity='0' AND buyer_type='Customer' ORDER BY date DESC LIMIT 5");
		$sql->execute();
		$result = $sql->fetchAll(PDO::FETCH_ASSOC);
		foreach($result as $fetch){
					
		$lp_transections .= "
			<tr> 
				<td style=\"text-align:center;\">"; $lp_transections .= $count++; $lp_transections .= "</td> 
				<td style=\"text-align:center;\">$fetch[lr_date]</td> 
				<td>$fetch[particular]</td> 
				<td style=\"text-align:right;\">"; $lp_transections .= (!function_exists('money_format')) ? number_format($fetch['receive'],2,'.',',') : money_format('%!i', $fetch['receive']); $lp_transections .="</td> 
			</tr>";

		} // foreach		

		$lp_transections .= "
			</tbody>
		</table>
	</div>";
		
	$data['lp_transections'] = $lp_transections;
	echo json_encode ($data);

exit();
}	

# last sales transection record
if(!empty($_POST['lst_customer_id'])){

	## DROP TABLE IF EXISTS
	$sql = $conn->prepare("DROP TABLE IF EXISTS `last_sales_transection` ");
	$sql->execute();

	## PORT SALES DATA
	$sql = $conn->prepare("CREATE TABLE `last_sales_transection` (SELECT 'Port' as type, date, challan_no AS invoice, sum(quantity) AS qty, sum(weight) AS weight, (IFNULL(invoice_amount,0) + IFNULL(labour,0) /* + IFNULL(fare,0) */) AS sales_amount, IFNULL(GROUP_CONCAT(DISTINCT product_id),0) AS product_ids FROM info_primery_delivery WHERE customer_id='".$_POST['lst_customer_id']."' AND NOT quantity='0' AND buyer_type='Customer' GROUP BY challan_no ORDER BY date DESC LIMIT 5
	) ");
	$sql->execute();
	## end
	
	## query breakdown
	$count = 1;
	
	$ls_transections = "
	<div class=\"table-responsive\">
		<table id=\"cart_data\" class=\"table table-hover table-bordered\">
			<thead>	
				<tr>
					<th colspan=\"5\" style=\"text-align:center;\">Last 5 Sales Information</th>
				</tr>
				<tr>
					<th style=\"text-align:center;\">SL</th>
					<th style=\"text-align:center;\">Date</th>
					<th style=\"text-align:center;\">Product Details</th>
					<th style=\"text-align:center;\">Amount</th>
				</tr>
			</thead>
			<tbody>";
			
		$sql = $conn->prepare("SELECT *, date_format(date,'%d-%m-%Y') AS sales_date FROM last_sales_transection ORDER BY date DESC LIMIT 5");
		$sql->execute();
		$result = $sql->fetchAll(PDO::FETCH_ASSOC);
		foreach($result as $fetch){
					
			$ls_transections .= "
				<tr> 
					<td style=\"text-align:center; vertical-align:middle;\">"; $ls_transections .= $count++; $ls_transections .= "</td> 
					<td style=\"text-align:center; vertical-align:middle;\">$fetch[sales_date]</td>"; 
					
					$ls_transections .= "<td>"; 
				
						$sql = $conn->prepare("SELECT CONCAT(product_setup.product_name,' # ',info_primery_delivery.quantity,' X ',round(info_primery_delivery.price,2)) AS product_name 
						FROM info_primery_delivery 
						JOIN product_setup ON (info_primery_delivery.product_id = product_setup.id) 
						WHERE info_primery_delivery.product_id IN ($fetch[product_ids]) GROUP BY info_primery_delivery.product_id ORDER BY product_setup.product_name ASC");
						$sql->execute();
						$result_pn = $sql->fetchAll(PDO::FETCH_ASSOC);
						foreach($result_pn as $fetch_pn){
							$ls_transections .= $fetch_pn['product_name']; $ls_transections .=  ($sql->rowCount() > 1) ? " <br /> " : '';
						}
						
					$ls_transections .= "</td> 
					
					<td style=\"text-align:right; vertical-align:middle;\">"; $ls_transections .= (!function_exists('money_format')) ? number_format($fetch['sales_amount'],2,'.',',') : money_format('%!i', $fetch['sales_amount']); $ls_transections .="</td> 
				</tr>";

		} // foreach		

		$ls_transections .= "
			</tbody>
		</table>
	</div>";
		
	$data['ls_transections'] = $ls_transections;
	echo json_encode ($data);

exit();
}	

# last conversation record
if(!empty($_POST['conversation_customer_id']) && !empty($_POST['conv_limit'])){
		
		$count = 1;
		$conv_limit = $_POST['conv_limit'];
		
		$last_conversation = "
		<div class=\"table-responsive\">
			<table id=\"cart_data\" class=\"table table-hover table-bordered\" style=\"white-space:nowrap;\">
				<thead>	
					<tr>
						<th colspan=\"6\" style=\"text-align:center;\">Last $conv_limit Comments Information</th>
					</tr>
					<tr>
						<th style=\"text-align:center;\">SL</th>
						<th style=\"text-align:center;\">Date</th>
						<th style=\"text-align:center;\">Time</th>
						<th style=\"text-align:center;\">Operator</th>
						<th style=\"text-align:center;\">Comments</th>
						<th style=\"text-align:center;\">Rmd.Date</th>
					</tr>
				</thead>
				<tbody>";
				
			$sql = $conn->prepare("SELECT 
			
				customer_payment_remainder.id,
				date_format(customer_payment_remainder.datetime,'%d-%m-%Y') AS date, 
				date_format(customer_payment_remainder.datetime,'%h:%i:%s %p') AS time, 
				(CASE
					WHEN date_format(customer_payment_remainder.remainder_date,'%W') = 'Sunday' THEN date_format(customer_payment_remainder.remainder_date,'%d-%m-%y রবিবার') 
					WHEN date_format(customer_payment_remainder.remainder_date,'%W') = 'Monday' THEN date_format(customer_payment_remainder.remainder_date,'%d-%m-%y সোমবার') 
					WHEN date_format(customer_payment_remainder.remainder_date,'%W') = 'Tuesday' THEN date_format(customer_payment_remainder.remainder_date,'%d-%m-%y মঙ্গলবার') 
					WHEN date_format(customer_payment_remainder.remainder_date,'%W') = 'Wednesday' THEN date_format(customer_payment_remainder.remainder_date,'%d-%m-%y বুধবার') 
					WHEN date_format(customer_payment_remainder.remainder_date,'%W') = 'Thursday' THEN date_format(customer_payment_remainder.remainder_date,'%d-%m-%y বৃহস্পতিবার') 
					WHEN date_format(customer_payment_remainder.remainder_date,'%W') = 'Friday' THEN date_format(customer_payment_remainder.remainder_date,'%d-%m-%y শুক্রবার')  
					WHEN date_format(customer_payment_remainder.remainder_date,'%W') = 'Saturday' THEN date_format(customer_payment_remainder.remainder_date,'%d-%m-%y শনিবার')  
					ELSE ''	
					END
				) AS remainder_date, 
				admins.username AS operator,
				remarks  
			
			FROM customer_payment_remainder 
			LEFT JOIN admins ON (customer_payment_remainder.operator = admins.id) 
			WHERE customer_payment_remainder.`customer_id` = '".clean($_POST['conversation_customer_id'])."' 
			ORDER BY customer_payment_remainder.datetime DESC LIMIT $conv_limit");
			$sql->execute();
			$result = $sql->fetchAll(PDO::FETCH_ASSOC);
			foreach($result as $fetch){
						
			$last_conversation .= "
				<tr> 
					<td style=\"text-align:center;\">"; $last_conversation .= $count++; $last_conversation .= "</td> 
					<td style=\"text-align:center;\">$fetch[date]</td> 
					<td style=\"text-align:center;\">$fetch[time]</td> 
					<td>$fetch[operator]</td> 
					<td>"; $last_conversation .= mb_strimwidth($fetch['remarks'], 0, 10, "...",'utf-8'); $last_conversation .= " <i data-toggle=\"popover\" data-content=\"$fetch[remarks]\" class=\"fas fa-arrow-down\" style=\"cursor: pointer;\"></i></td> 
					<td>$fetch[remainder_date]</td> 
				</tr>";

			} // foreach

			$last_conversation .= "
				</tbody>
			</table>
		</div>";
		
	$data['last_conversation'] = $last_conversation;
	echo json_encode ($data);

exit();
}


# last sms record
if(!empty($_POST['sms_customer_id']) && !empty($_POST['sms_limit'])){
		
		$count = 1;
		$sms_limit = $_POST['sms_limit'];
		
		$last_sms_conversation = "
		<div class=\"table-responsive\">
			<table id=\"cart_data\" class=\"table table-hover table-bordered\">
				<thead>	
					<tr>
						<th colspan=\"5\" style=\"text-align:center;\">Last $sms_limit SMS Information</th>
					</tr>
					<tr>
						<th style=\"text-align:center;\">SL</th>
						<th style=\"text-align:center;\">Date</th>
						<th style=\"text-align:center;\">Time</th>
						<th style=\"text-align:center;\">Operator</th>
						<th style=\"text-align:center;\">Message</th>
					</tr>
				</thead>
				<tbody>";
				
			$sql = $conn->prepare("SELECT customer_sms_remainder.*, username AS operator 
			FROM customer_sms_remainder 
			LEFT JOIN admins ON (customer_sms_remainder.operator = admins.id) 
			WHERE customer_sms_remainder.`customer_id` = '".clean($_POST['sms_customer_id'])."' 
			ORDER BY customer_sms_remainder.datetime DESC LIMIT $sms_limit");
			$sql->execute();
			$result = $sql->fetchAll(PDO::FETCH_ASSOC);
			foreach($result as $fetch){
						
					$last_sms_conversation .= "
						<tr> 
							<td style=\"text-align:center;\">"; $last_sms_conversation .= $count++; $last_sms_conversation .= "</td> 
							<td style=\"text-align:center;\">"; $last_sms_conversation .= date("d-m-Y",strtotime($fetch['datetime'])); $last_sms_conversation .= "</td> 
							<td style=\"text-align:center;\">"; $last_sms_conversation .= date("h:i:s a",strtotime($fetch['datetime'])); $last_sms_conversation .= "</td> 
							<td>$fetch[operator]</td> 
							<td>"; $last_sms_conversation .= mb_strimwidth($fetch['message'], 0, 10, "...",'utf-8'); $last_sms_conversation .= " <i data-toggle=\"popover\" data-content=\"$fetch[message]\" class=\"fas fa-arrow-down\" style=\"cursor: pointer;\"></i></td>
						</tr>";

			} // foreach

			$last_sms_conversation .= "
				</tbody>
			</table>
		</div>";
		
	$data['last_sms_conversation'] = $last_sms_conversation;
	echo json_encode ($data);

exit();
}
?>