<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = "parent_controller";
$route['confirmation'] = "parent_controller/show_confirmation";
$route['get_xml'] = "parent_controller/get_xml";
$route['get_cust_api'] = "parent_controller/get_cust_api";

# user authentication
$route['login'] = 'parent_controller/login';
$route['logout'] = 'parent_controller/logout';
$route['change_password'] = 'parent_controller/change_password';
$route['change_password/:any'] = 'parent_controller/change_password';
$route['forgot_password'] = 'parent_controller/forgot_password';

# user management
$route['create_user']='master_controller/create_user';
$route['manage_user']='master_controller/manage_user';
$route['manage_user/:any']='master_controller/manage_user';
$route['create_role']='master_controller/create_role';
$route['manage_role']='master_controller/manage_role';
$route['manage_role/:any']='master_controller/manage_role';

# configuration
$route['create_option']='master_controller/create_option';
$route['manage_option']='master_controller/manage_option';
$route['manage_option/:any']='master_controller/manage_option';


# configurations
$route['create_product']='master_data_controller/create_product';
$route['manage_products']='master_data_controller/manage_products';
$route['manage_products/:any']='master_data_controller/manage_products';

# aitport lounge
$route['domestic_lounge'] = 'airport_lounge_controller/domestic_lounge';
$route['manage_domestic_lounge'] = 'airport_lounge_controller/manage_domestic_lounge';
$route['manage_domestic_lounge/:any'] = 'airport_lounge_controller/manage_domestic_lounge';
$route['international_lounge'] = 'airport_lounge_controller/international_lounge';
$route['manage_international_lounge'] = 'airport_lounge_controller/manage_international_lounge';
$route['manage_international_lounge/:any'] = 'airport_lounge_controller/manage_international_lounge';
$route['manage_liquor_details'] = 'airport_lounge_controller/manage_liquor_details';

# branding
$route['create_branding_expenditure']='branding_controller/create_branding_expenditure';
$route['manage_branding_expenditure']='branding_controller/manage_branding_expenditure';
$route['manage_branding_expenditure/:any']='branding_controller/manage_branding_expenditure';
$route['create_branding_head']='branding_controller/create_branding_head';
$route['manage_branding_head']='branding_controller/manage_branding_head';
$route['manage_branding_head/:any']='branding_controller/manage_branding_head';

# card pesonalization
$route['manage_data'] = "card_personalization_controller/manage_data";
$route['manage_data/:any'] = "card_personalization_controller/manage_data";
$route['upload_data'] = "card_personalization_controller/upload_data";
$route['card_transections'] = "card_personalization_controller/card_transections";
$route['card_transections/:any'] = "card_personalization_controller/card_transections";


# merchant
$route['create_merchant'] = "merchant_controller/create_merchant";
$route['manage_merchant'] = "merchant_controller/manage_merchant";
$route['manage_merchant/:any'] = "merchant_controller/manage_merchant";
$route['create_merchant_bill'] = "merchant_controller/create_merchant_bill";
$route['manage_merchant_bill'] = "merchant_controller/manage_merchant_bill";
$route['manage_merchant_bill/:any'] = "merchant_controller/manage_merchant_bill";
$route['upload_merchant_bill'] = "merchant_controller/upload_merchant_bill";
$route['create_merchant_offer'] = "merchant_controller/create_merchant_offer";
$route['manage_merchant_offer'] = "merchant_controller/manage_merchant_offer";
$route['manage_merchant_offer/:any'] = "merchant_controller/manage_merchant_offer";


#master Data
$route['create_head']='master_data_controller/create_head';
$route['manage_head']='master_data_controller/manage_head';
$route['manage_head/:any']='master_data_controller/manage_head';
$route['create_cost_center'] = "master_data_controller/create_cost_center";
$route['manage_cost_center'] = "master_data_controller/manage_cost_center";
$route['manage_cost_center/:any'] = "master_data_controller/manage_cost_center";
$route['create_distribution']='master_data_controller/create_distribution';
$route['manage_distribution']='master_data_controller/manage_distribution';
$route['manage_distribution/:any']='master_data_controller/manage_distribution';
$route['create_flight_info'] = 'master_data_controller/create_flight_info';
$route['manage_flight_info'] = 'master_data_controller/manage_flight_info';
$route['manage_flight_info/:any'] = 'master_data_controller/manage_flight_info';
$route['create_lounge_settings'] = 'master_data_controller/create_lounge_settings';
$route['manage_lounge_settings'] = 'master_data_controller/manage_lounge_settings';
$route['manage_lounge_settings/:any'] = 'master_data_controller/manage_lounge_settings';
$route['create_branch_info'] = 'master_data_controller/create_branch_info';
$route['manage_branch_info'] = 'master_data_controller/manage_branch_info';
$route['manage_branch_info/:any'] = 'master_data_controller/manage_branch_info';
$route['create_share_center'] = 'master_data_controller/create_share_center';
$route['manage_share_center'] = 'master_data_controller/manage_share_center';
$route['manage_share_center/:any'] = 'master_data_controller/manage_share_center';

# general expenditure
$route['create_expenditure']='expenditure_controller/create_expenditure';
$route['manage_expenditure']='expenditure_controller/manage_expenditure';
$route['manage_expenditure/:any']='expenditure_controller/manage_expenditure';

#test
$route['test']  = 'expenditure_controller/test';
$route['card_test']  = 'expenditure_controller/card_test';


#get merchant offer
$route['offer_list']	= 'merchant_controller/get_offerlist_by_merchant_id';

#get head name by cost center
$route['cost_center_list']	= 'expenditure_controller/get_head_by_cost_center';
$route['respective_branch_verify'] = 'expenditure_controller/respective_branch_verify';


# reporting panel
/* airport lounge */
$route['details_airport_lounge_expense'] = 'report_controller/details_airport_lounge_expense';
$route['details_airport_lounge_expense/:any'] = 'report_controller/details_airport_lounge_expense';
$route['summary_of_airport_lounge_expense'] = 'report_controller/summary_of_airport_lounge_expense';
$route['summary_of_airport_lounge_expense/:any'] = 'report_controller/summary_of_airport_lounge_expense';
$route['branch_wise_airport_lounge_expense'] = 'report_controller/branch_wise_airport_lounge_expense';
$route['branch_wise_airport_lounge_expense/:any'] = 'report_controller/branch_wise_airport_lounge_expense';

/* merchant expenditure */
$route['details_merchant_expense'] = 'report_controller/details_merchant_expense';
$route['details_merchant_expense/:any'] = 'report_controller/details_merchant_expense';
$route['summary_of_merchant_expense'] = 'report_controller/summary_of_merchant_expense';
$route['summary_of_merchant_expense/:any'] = 'report_controller/summary_of_merchant_expense';
$route['branch_wise_merchant_expense'] = 'report_controller/branch_wise_merchant_expense';
$route['branch_wise_merchant_expense/:any'] = 'report_controller/branch_wise_merchant_expense';

/* card personalization */
$route['details_card_presonalization_expense'] = 'report_controller/details_card_presonalization_expense';
$route['details_card_presonalization_expense/:any'] = 'report_controller/details_card_presonalization_expense';
$route['summary_of_card_personalization_expense'] = 'report_controller/summary_of_card_personalization_expense';
$route['summary_of_card_personalization_expense/:any'] = 'report_controller/summary_of_card_personalization_expense';
$route['branch_wise_card_personalization_expense'] = 'report_controller/branch_wise_card_personalization_expense';
$route['branch_wise_card_personalization_expense/:any'] = 'report_controller/branch_wise_card_personalization_expense';

/* OVER ALL SUMMARY REPORT*/
$route['total_expenditure'] = 'report_controller/total_expenditure';
$route['total_expenditure/:any'] = 'report_controller/total_expenditure';

/* End of file routes.php */
/* Location: ./application/config/routes.php */