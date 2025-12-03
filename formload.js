// JavaScript Document

var Apost_office_one;

function makeRequest(url, parameters) {

      http_request = false;

      if (window.XMLHttpRequest) { // Mozilla, Safari,...
         http_request = new XMLHttpRequest();
         if (http_request.overrideMimeType) {
            http_request.overrideMimeType('text/xml');
         }
      } else if (window.ActiveXObject) { // IE

         try {

            http_request = new ActiveXObject("Msxml2.XMLHTTP");

         } catch (e) {

            try {

               http_request = new ActiveXObject("Microsoft.XMLHTTP");

            } catch (e) {}

         }

      }

      if (!http_request) {
         alert('Cannot create XMLHTTP instance');
         return false;
      }


      http_request.onreadystatechange = alertContents;
      http_request.open('GET', url + parameters, true);
      http_request.send(null);
}


function alertContents() {

      if (http_request.readyState == 4) {

         if (http_request.status == 200) {

			 //alert(Apost_office_one);

            //alert(http_request.responseText);

            result = http_request.responseText;

		document.getElementById(Apost_office_one).innerHTML = "";

            document.getElementById(Apost_office_one).innerHTML = result;

         } else {

            alert('There was a problem with the request.');

         }

      }

}


//############## FUNCTION START HERE ##############
function kgetPgName_two(kpaiker_area_name) {
	Apost_office_one='load_cash_paiker_name';
	//alert("one");
	var url = "page_nav.php?kpaiker_area="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kpaiker_area_name);
		}//close if

function kgetPgName_three(kpaiker_address_name) {
	Apost_office_one='load_paiker_address';
	//alert("one");
	var url = "page_nav.php?kpaiker_address="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kpaiker_address_name);
		}//close if

function kgetPgName_four(kpaiker_name_mobile_number) {
	Apost_office_one='load_paiker_n_mo_mar';
	//alert("one");
	var url = "page_nav.php?kpaiker_name_mobile="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kpaiker_name_mobile_number);
		}//close if		

function kgetPgName_twelve(ksabek_paiker) {
	Apost_office_one='shabek_load';
	//alert("one");
	var url = "page_nav.php?ksabek_paiker_id="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, ksabek_paiker);
		}//close if

//...........khorid paiker shabek info.......................
function kgetPgName_ten(ksabek_paiker_address) {

	Apost_office_one='ksabek_paiker_address_load';

	//alert("one");

	var url = "page_nav.php?ksabek_paiker_address="; //URL for server-side PHP script

document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';	

	makeRequest(url, ksabek_paiker_address);

		}//close if

function kgetPgName_elaven(ksabek_paiker_name_mobile) {

	Apost_office_one='ksabek_paiker_name_mobile_load';

	//alert("one");

	var url = "page_nav.php?ksabek_paiker_name_mobile_id="; //URL for server-side PHP script

document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		

	makeRequest(url, ksabek_paiker_name_mobile);

		}//close if



//.......khorid paiker ledger.............
function kgetPgName_p_l_area(kp_l_area) {
	Apost_office_one='p_l_address';
	//alert("one");
	var url = "page_nav.php?kp_l_area_name="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kp_l_area);
		}//close if

function kgetPgName_p_l_name(kp_l_name) {
	Apost_office_one='p_l_name_load';
	//alert("one");
	var url = "page_nav.php?kp_l_name_date="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kp_l_name);
		}//close if

//.............. customer due collection .................
function kgetPgName_nine(kpaiker_joma_area) {
	Apost_office_one='paiker_joma_address';
	//alert("one");
	var url = "page_nav.php?kpaiker_joma_area_name="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kpaiker_joma_area);
		}//close if

function kgetPgName_eight(kp_j_name) {
	Apost_office_one='paiker_joma_name';
	//alert("one");
	var url = "page_nav.php?kp_joma_address_name="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kp_j_name);
		}//close if

function kpaiker_shabek_taka(kshabek_tk) {
	Apost_office_one='paiker_shabek';
	//alert("one");
	var url = "page_nav.php?kpaiker_joma_id="; //URL for server-side PHP script
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	makeRequest(url, kshabek_tk);
		}//close if

<!--############## BANK DEBIT AND CREDIT #######################-->	
function getPageName_eightin(bank_name){
	Apost_office_one='load_branch';
	var url="page_nav.php?bank_name_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, bank_name);
 		}//close function brace

function getPageName_ninetin(branch){
	Apost_office_one='load_account_name';
	var url="page_nav.php?branch_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, branch);
 		}//close function brace	
		
function getPageName_twenti(account_name){
	Apost_office_one='load_account_number';
	var url="page_nav.php?account_name_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, account_name);
 		}//close function brace	

function getPageName_twentione(uttolon_bank_name){
	Apost_office_one='u_load_branch';
	var url="page_nav.php?uttolon_bank_name_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, uttolon_bank_name);
 		}//close function brace

function getPageName_twentitwo(uttolon_branch){
	Apost_office_one='u_load_account_name';
	var url="page_nav.php?uttolon_branch_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, uttolon_branch);
 		}//close function brace	

function getPageName_twentithree(uttolon_account_name){
	Apost_office_one='u_load_account_number';
	var url="page_nav.php?uttolon_account_name_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, uttolon_account_name);
 		}//close function brace	

<!--########## BANK REPORT #########-->
function getPageName_load_bn(bn){
	Apost_office_one='load_bn';
	var url="page_nav.php?bn_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, bn);
 		}//close function brace

<!--########## DEPOSIT DEBIT AND CREDIT #########-->
function getPageName_twentinine(amanot_joma){
	Apost_office_one='load_amanot_joma_info';
	var url="page_nav.php?amanot_joma_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, amanot_joma);
 		}//close function brace		

function getPageName_thirty(amanot_cost){
	Apost_office_one='load_amanot_khoroj_info';
	var url="page_nav.php?amanot_cost_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, amanot_cost);
 		}//close function brace	

<!--########## LOAN DEBIT AND CREDIT #########-->
function getPageName_loan_joma(loan_joma){
	Apost_office_one='load_loan_joma_info';
	var url="page_nav.php?loan_joma_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, loan_joma);
 		}//close function brace		

function getPageName_loan_cost(loan_cost){
	Apost_office_one='load_loan_khoroj_info';
	var url="page_nav.php?loan_cost_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, loan_cost);
 		}//close function brace		

			
// ########## ODC DEBIT AND CREDIT #########-->				
function getPageName_o_i_c_j(o_joma){
	Apost_office_one='load_o_joma_name';
	var url="page_nav.php?o_joma_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';	
	 makeRequest(url, o_joma);
		}//close function brace	

function getPageName_o_i_c_j_n(o_joma_name){
	Apost_office_one='load_o_joma_info';
	var url="page_nav.php?o_joma_name_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, o_joma_name);
 		}//close function brace	

function getPageName_o_i_c_k(o_cost){
	Apost_office_one='load_o_khoroj_name';
	var url="page_nav.php?o_cost_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, o_cost);
 		}//close function brace	

function getPageName_o_i_c_k_n(o_khoroj_name){
	Apost_office_one='load_o_khoroj_info';
	var url="page_nav.php?o_khoroj_name_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, o_khoroj_name);
 		}//close function brace	

// ############## ODC LEDGER ###############
function getPageName_o_i_c_k_n_ledger(o_cost_ledger){
	Apost_office_one='load_cost_income_name';
	var url="page_nav.php?o_cost_ledger_id=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';
	 makeRequest(url, o_cost_ledger);
 		}//close function brace	

//.........................shaebk cash transfer,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,
function getPageName_shabek_cash(shabek_cash){
	Apost_office_one='load_action_cash';
	var url="page_nav.php?shabek_cash_amount=";
document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';		
	 makeRequest(url, shabek_cash);
 		}//close function brace	
		
//............. DUE CUSTOMER AREA ..........
function getPageName_shubo_bake(dc_cat){
	Apost_office_one='dc_area_load';
	var url="page_nav.php?dc_cat=";
	document.getElementById(Apost_office_one).innerHTML = '<img src=load.gif>';	
	 makeRequest(url, dc_cat);
		}//close function brace		

//################ PAY MODE ###################		
/*function fn_pay_mode(pay_mode_q){
	Apost_office_one='bank_or_cash_load';
	//alert(exp_id);
	var url="page_nav.php?pay_mode_q=";
document.getElementById(Apost_office_one).innerHTML = "<img src=load.gif>";	
	 makeRequest(url, pay_mode_q);
 		}//close function brace	
*/		

// GODOWN AND SUPPLIER	
function godown_supplier_fn(godown_sup){
	Apost_office_one='supplier_load';
	//alert(sup_cat);
	var url="page_nav.php?godown_sup=";
document.getElementById(Apost_office_one).innerHTML = "<img src=load.gif>";	
	 makeRequest(url, godown_sup);
 		}//close function brace
		
// SUPPLIER AND CATEGORY	
function supplier_category(sup_cat){
	Apost_office_one='sup_cat_load';
	//alert(sup_cat);
	var url="page_nav.php?sup_cat=";
document.getElementById(Apost_office_one).innerHTML = "<img src=load.gif>";	
	 makeRequest(url, sup_cat);
 		}//close function brace
	

// ITEM NAME LOAD		
function ps_name_list(category2){
	Apost_office_one='ps_name_load';
	//alert(category2);
	var url="page_nav.php?category2=";
document.getElementById(Apost_office_one).innerHTML = "<img src=load.gif>";	
	 makeRequest(url, category2);
 		}//close function brace
 		
// ITEM NAME LOAD		
function item_name_list(category){
	Apost_office_one='item_name_load';
	//alert(category);
	var url="page_nav.php?category=";
document.getElementById(Apost_office_one).innerHTML = "<img src=load.gif>";	
	 makeRequest(url, category);
 		}//close function brace
		

// UNIT QUANTITY LOAD		
function unit_qty_box(unit_format){
	Apost_office_one='unit_qty_load';
	//alert(category);
	var url="page_nav.php?unit_format=";
document.getElementById(Apost_office_one).innerHTML = "<img src=load.gif>";	
	 makeRequest(url, unit_format);
 		}//close function brace		