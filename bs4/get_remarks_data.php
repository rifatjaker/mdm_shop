<?php
//Start session
session_start();
// set header content
header('Content-Type: text/event-stream;charset=UTF-8');
header('Cache-Control: no-cache');
include("../db.php");

## set value
$today_date = date("Y-m-d");
$SESS_NOTIFY_ID = 'no_notify';
$t_today_receive = 0;
$lc_days = 0;
$tc = 0;

## query
$sql = $conn->prepare("SELECT 

	customer_setup.id,
	CONCAT(customer_setup.name,', ',customer_setup.address) AS customer_info,
	cpr.remarks,
	(CASE
		WHEN date_format(cpr.remainder_date,'%W') = 'Sunday' THEN date_format(cpr.remainder_date,'%d-%m-%y রবিবার') 
		WHEN date_format(cpr.remainder_date,'%W') = 'Monday' THEN date_format(cpr.remainder_date,'%d-%m-%y সোমবার') 
		WHEN date_format(cpr.remainder_date,'%W') = 'Tuesday' THEN date_format(cpr.remainder_date,'%d-%m-%y মঙ্গলবার') 
		WHEN date_format(cpr.remainder_date,'%W') = 'Wednesday' THEN date_format(cpr.remainder_date,'%d-%m-%y বুধবার') 
		WHEN date_format(cpr.remainder_date,'%W') = 'Thursday' THEN date_format(cpr.remainder_date,'%d-%m-%y বৃহস্পতিবার') 
		WHEN date_format(cpr.remainder_date,'%W') = 'Friday' THEN date_format(cpr.remainder_date,'%d-%m-%y শুক্রবার')  
		WHEN date_format(cpr.remainder_date,'%W') = 'Saturday' THEN date_format(cpr.remainder_date,'%d-%m-%y শনিবার')  
		ELSE ''	
		END
	) AS dayname,
	cpr.remainder_date,
	IFNULL(collection.today_receive,0) AS today_receive,
	DATEDIFF(IFNULL(collection.date,CURRENT_DATE()),IFNULL(cpr.last_remarks_date,CURRENT_DATE())) AS lc_days,
	IFNULL(tc.today_conversation,0) AS today_conversation
	
FROM customer_setup 

LEFT JOIN (SELECT C.id, D.customer_id, D.remarks, D.remainder_date, date_format(D.`datetime`,'%Y-%m-%d') AS last_remarks_date FROM (
		SELECT MAX(id) AS `id` FROM `customer_payment_remainder` WHERE (date_format(`datetime`,'%Y-%m-%d')='".$today_date."' OR date_format(`remainder_date`,'%Y-%m-%d') >= '".$today_date."') GROUP BY `customer_id`
	) C JOIN `customer_payment_remainder` D ON (C.`id` = D.`id`)
) cpr ON (customer_setup.id = cpr.customer_id) 

LEFT JOIN (SELECT customer_id, COUNT(id) AS today_conversation FROM customer_payment_remainder WHERE date_format(datetime,'%Y-%m-%d')='".$today_date."' GROUP BY customer_id) tc ON (customer_setup.id = tc.customer_id)

LEFT JOIN (SELECT customer_id, sum(receive) AS today_receive, date FROM info_primery_delivery WHERE date='".$today_date."' AND quantity='0' AND buyer_type='Customer' GROUP BY customer_id) collection ON (customer_setup.id = collection.customer_id)		

GROUP BY customer_setup.id HAVING (NOT today_receive = '0' OR remarks IS NOT NULL OR NOT dayname = '')");
$sql->execute();
$result = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($result as $fetch){
	
	// set value
	$customer_id = $fetch['id'];
	$customer_info = $fetch['customer_info'];
	$lc_days = $fetch['lc_days'];
	$tc = $fetch['today_conversation'];
	
	// total collection
	$t_today_receive += $fetch['today_receive'];
	$total_collection = (!function_exists('money_format')) ? number_format($t_today_receive,2,'.','') : money_format('%!i', $t_today_receive);
	// end
	
	if($fetch['today_receive'] > 0){
		
		$comments = (!function_exists('money_format')) ? number_format($fetch['today_receive'],2,'.','') : money_format('%!i', $fetch['today_receive']);
		$full_comments = '';
		if(!isset($_SESSION['SESS_'.$customer_id.$today_date.'_NOTIFY']) || (trim($_SESSION['SESS_'.$customer_id.$today_date.'_NOTIFY']) == '')){
			$_SESSION['SESS_'.$customer_id.$today_date.'_NOTIFY'] = $customer_id;
			$SESS_NOTIFY_ID = $customer_id;
		}else{
			$SESS_NOTIFY_ID = 'no_notify';
		}	
		
	}else if(!empty($fetch['dayname'])){
		
		$comments = ($fetch['remainder_date'] == date("Y-m-d")) ? '<font color=red>' . $fetch['dayname'] . '</font>' : '<font color=green>' . $fetch['dayname'] . '</font>';
		$full_comments = '';
		
	}else if(!empty($fetch['remarks'])){
		
		$comments = "<b style=\"color:green;\">" . mb_strimwidth($fetch['remarks'], 0, 20, "...",'utf-8') . "</b>";
		$full_comments = $fetch['remarks'];
		
	}else{
		
		$comments = "<i class=\"fas fa-clock\"></i>";
		$full_comments = '';
	}	
		
	echo "data: $customer_id~$comments~$full_comments~$total_collection~$SESS_NOTIFY_ID~$customer_info~$lc_days~$tc\n\n";
}

flush();
?>