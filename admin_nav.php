<?php 
	include("auth.php"); 
?>
<section class="sidebar">
  <!-- Sidebar user panel -->
  <div class="user-panel">
	<div class="pull-left image">
	  <img src="images/jamuna.jpg" class="img-circle" alt="User Image">
	</div>
	<div class="pull-left info">
	  <p><b style="text-transform:capitalize;color:#000;"><?php print $fetch_operator['username']; ?></b></p>
	  <a href="#" style="color:#000;"><i class="fa fa-circle text-success"></i> On-line</a>
	</div>
  </div>
  
  <!-- sidebar menu: : style can be found in sidebar.less -->
  <ul class="sidebar-menu" data-widget="tree">
	<li>
	  <a href="admin.php">
		<i class="fa fa-dashboard"></i> <span><b>হোম পেইজ </b></span>
		<span class="pull-right-container">
		</span>
	  </a>
	</li>  
	
<?php
$manu_p = explode("@",$fetch_operator['branch']);
?>	
	
	<li class="treeview">
	  <a href="#">
		<i class="fa fa-edit"></i>
		<span>সেটাপ ফরম </span>
		<span class="pull-right-container">
		  <span class="label label-success pull-right">4</span>
				<i class="fa fa-angle-left pull-right"></i>
		</span>
	  </a>
	  
	<ul class="treeview-menu">
		<li <?php if(!empty($manu_p[0])){ print $manu_p[0]; } ?>><a href="product_setup.php"><i class="fa fa-shopping-cart"></i> <span>পণ্য সেটাপ</span><span class="pull-right-container"></span></a></li>  			
		
		<li <?php if(!empty($manu_p[1])){ print $manu_p[1]; } ?>><a href="sales_price_setup.php"><i class="fa fa-shopping-cart"></i> <span>বিক্রয় মূল্য সেটাপ</span><span class="pull-right-container"></span></a></li>   

		<li <?php if(!empty($manu_p[2])){ print $manu_p[2]; } ?>><a href="supplier_setup.php"><i class="fa fa-user-secret"></i> <span>মহাজন সেটাপ</span><span class="pull-right-container"></span></a></li>
		
		<li <?php if(!empty($manu_p[3])){ print $manu_p[3]; } ?>><a href="customer_setup.php"><i class="fa fa-users"></i> <span> কাস্টমার সেটাপ</span><span class="pull-right-container"></span></a></li>
		
		<?php  /* <li <?php if(!empty($manu_p[4])){ print $manu_p[4]; } ?>><a href="transport_setup.php"><i class="fa fa-truck"></i> <span> ট্রান্সপোর্ট সেটাপ</span><span class="pull-right-container"></span></a></li> */ ; ?>
		
		<?php  /*  <li <?php if(!empty($manu_p[34])){ print $manu_p[34]; } ?>><a href="vehicle_setup.php"><i class="fa fa-truck"></i> <span> ভেহিক্যাল সেটাপ</span><span class="pull-right-container"></span></a></li> */ ; ?>
	</ul>
	</li>
	
	<li class="treeview">
		<a href="#">
			<i class="fa fa-edit"></i>
			<span>এন্ট্রি ফরম </span>
			<span class="pull-right-container">
			  <span class="label label-success pull-right">13</span>
				<i class="fa fa-angle-left pull-right"></i>
			</span>
		</a>
	  
		<ul class="treeview-menu">
			<?php  /* <li <?php if(!empty($manu_p[5])){ print $manu_p[5]; } ?>><a href="supplier_challan.php"><i class="fa fa-user-plus"></i> <span> মহাজন চালান</span><span class="pull-right-container"></span></a></li> */ ; ?>
			
			<li <?php if(!empty($manu_p[6])){ print $manu_p[6]; } ?>><a href="supplier_payment.php"><i class="fa fa-sign-out"></i> <span> মহাজন পেমেন্ট</span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[7])){ print $manu_p[7]; } ?>><a href="supplier_receive.php"><i class="fa fa-sign-out"></i> <span> মহাজন রিসিভ</span><span class="pull-right-container"></span></a></li>
			
			<?php  /* <li <?php if(!empty($manu_p[8])){ print $manu_p[8]; } ?>><a href="transport_challan.php"><i class="fa fa-ship"></i> <span> ট্রান্সপোর্ট চালান</span><span class="pull-right-container"></span></a></li> */ ; ?>
			
			<?php  /* <li <?php if(!empty($manu_p[9])){ print $manu_p[9]; } ?>><a href="crashing_in.php"><i class="fa fa-download"></i> <span> ক্র্যাশিং ইন</span><span class="pull-right-container"></span></a></li> */ ; ?>
			
			<?php  /*<li <?php if(!empty($manu_p[10])){ print $manu_p[10]; } ?>><a href="crashing_out.php"><i class="fa fa-upload"></i> <span> ক্র্যাশিং আউট</span><span class="pull-right-container"></span></a></li>	*/ ; ?>
			
			<?php  /*<li <?php if(!empty($manu_p[35])){ print $manu_p[35]; } ?>><a href="godown_to_godown_transfer.php"><i class="fa fa-download"></i><span> গোডাউন ট্রান্সফার</span><span class="pull-right-container"></span></a></li>*/ ; ?>
			
			<li <?php if(!empty($manu_p[31])){ print $manu_p[31]; } ?>><a href="customer_order.php"><i class="fa fa-line-chart"></i> <span> কাস্টমার অর্ডার</span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[11])){ print $manu_p[11]; } ?>><a href="sales.php"><i class="fa fa-line-chart"></i> <span> পণ্য বিক্রয়</span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[12])){ print $manu_p[12]; } ?>><a href="customer_receive.php"><i class="fa fa-money"></i> <span> কাস্টমার রিসিভ</span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[12])){ print $manu_p[12]; } ?>><a href="customer_payment.php"><i class="fa fa-money"></i> <span> কাস্টমার পেমেন্ট</span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[37])){ print $manu_p[37]; } ?>><a href="advance_cheque_receive.php"><i class="fa fa-money"></i> <span> অগ্রিম চেক গ্রহণ</span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[13])){ print $manu_p[13]; } ?>><a href="bank.php"><i class="fa fa-bank"></i> <span> ব্যাংকিং সিস্টেম</span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[14])){ print $manu_p[14]; } ?>><a href="others.php"><i class="fa fa-money"></i> <span> অন্যান্য ভাউচার </span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[26])){ print $manu_p[26]; } ?>><a href="cash_closing.php"><i class="fa fa-money"></i> <span>  ক্যাশ ক্লোসিং  </span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[27])){ print $manu_p[27]; } ?>><a href="almirah_book.php"><i class="fa fa-money"></i> <span>  ক্যাশিয়ার ওপেনিং ক্যাশ  </span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[29])){ print $manu_p[29]; } ?>><a href="note_denomination.php"><i class="fa fa-money"></i> <span>  ক্যাশিয়ার নোট ডিনোমিনেশন  </span><span class="pull-right-container"></span></a></li>
			
			<li <?php if(!empty($manu_p[33])){ print $manu_p[33]; } ?>><a href="stock_adjust.php"><i class="fa fa-money"></i> ওপেনিং স্টক  </a></li>	
		</ul>
	</li>

	<li class="treeview">
	  <a href="#">
		<i class="fa  fa-calendar-check-o"></i>
		<span> রিপোর্ট</span>
		<span class="pull-right-container">
		  <span class="label label-success pull-right">8</span>
			<i class="fa fa-angle-left pull-right"></i>
		</span>
	  </a>
	  
	  <ul class="treeview-menu">
		
	  <?php  /*<li <?php if(!empty($manu_p[15])){ print $manu_p[15]; } ?>><a href="report_supplier_challan.php"><i class="fa fa-circle-o text-aqua"></i>মহাজন চালান  রিপোর্ট</a></li>*/ ; ?>
		
		<li <?php if(!empty($manu_p[16])){ print $manu_p[16]; } ?>><a href="supplier_ledger.php"><i class="fa fa-circle-o text-aqua"></i>মহাজন লেজার</a></li>
		
		<li <?php if(!empty($manu_p[17])){ print $manu_p[17]; } ?>><a href="customer_ledger.php"><i class="fa fa-circle-o text-aqua"></i>কাস্টমার লেজার</a></li>
		
		<?php  /*<li <?php if(!empty($manu_p[18])){ print $manu_p[18]; } ?>><a href="report_transport_challan.php"><i class="fa fa-circle-o text-aqua"></i> ট্রান্সপোর্ট চালান রিপোর্ট</a></li>*/ ; ?>
		
		<?php  /*<li <?php if(!empty($manu_p[19])){ print $manu_p[19]; } ?>><a href="report_crashing_in.php"><i class="fa fa-circle-o text-aqua"></i> ক্র্যাশিং ইন রিপোর্ট</a></li>*/ ; ?>
		
		<?php  /*<li <?php if(!empty($manu_p[20])){ print $manu_p[20]; } ?>><a href="report_crashing_out.php"><i class="fa fa-circle-o text-aqua"></i> ক্র্যাশিং আউট রিপোর্ট</a></li>*/ ; ?>
		
		<?php  /*<li <?php if(!empty($manu_p[36])){ print $manu_p[36]; } ?>><a href="report_g2g_transfer.php"><i class="fa fa-circle-o text-aqua"></i> গোডাউন ট্রান্সফার রিপোর্ট</a></li>*/ ; ?>
		
		<?php  /*<li <?php if(!empty($manu_p[21])){ print $manu_p[21]; } ?>><a href="report_transport_ledger.php"><i class="fa fa-circle-o text-aqua"></i> ট্রান্সপোর্ট লেজার রিপোর্ট</a></li>*/ ; ?>
		
		<?php  /*<li <?php if(!empty($manu_p[22])){ print $manu_p[22]; } ?>><a href="report_transport_income_expense.php"><i class="fa fa-circle-o text-aqua"></i> ট্রান্সপোর্ট আয় - ব্যয়</a></li>*/ ; ?>
		
		<li <?php if(!empty($manu_p[23])){ print $manu_p[23]; } ?>><a href="report_stock.php"><i class="fa fa-circle-o text-aqua"></i> স্টক রিপোর্ট </a></li>	
		
		<li <?php if(!empty($manu_p[32])){ print $manu_p[32]; } ?>><a href="report_customer_order.php"><i class="fa fa-circle-o text-aqua"></i> কাস্টমার অর্ডার রিপোর্ট</a></li>
		
		<li <?php if(!empty($manu_p[24])){ print $manu_p[24]; } ?>><a href="report_sales.php"><i class="fa fa-circle-o text-aqua"></i> বিক্রয় পণ্য রিপোর্ট</a></li>
		
		<li <?php if(!empty($manu_p[25])){ print $manu_p[25]; } ?>><a href="cash_report.php"><i class="fa fa-circle-o text-aqua"></i> ক্যাশ বুক </a></li>
		
		<li <?php if(!empty($manu_p[28])){ print $manu_p[28]; } ?>><a href="cashier_cash_book.php"><i class="fa fa-circle-o text-aqua"></i> ক্যাশিয়ার ক্যাশ বুক </a></li>
		
		<li <?php if(!empty($manu_p[30])){ print $manu_p[30]; } ?>><a href="company_year_ending_search.php"><i class="fa fa-circle-o text-aqua"></i> বার্ষিক সমাপনী রিপোর্ট </a></li>
	  </ul>
	</li>  
</ul>	  
</section>