<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/


$route['default_controller']            = 'Yabbie';
//$route['claim-types']                   = 'ConsumerInjuryClaims/claim_types/';
//$route['company_name_availability']     = 'ConsumerInjuryClaims/company_name_availability/';
//$route['compare_packages']              = 'ConsumerInjuryClaims/compare_packages/';
//
//$route['name_check_digital']            = 'ConsumerInjuryClaims/name_check_digital/';
//$route['name_check_print']              = 'ConsumerInjuryClaims/name_check_print/';
//$route['name_check_privacy']            = 'ConsumerInjuryClaims/name_check_privacy/';
//$route['name_check_fully']              = 'ConsumerInjuryClaims/name_check_fully/';
//$route['name_check_international']      = 'ConsumerInjuryClaims/name_check_international/';
//
//// Ajax Module Routing
//
//$route['addServices']                   = 'ConsumerInjuryClaims/addServices/';
//$route['remove_service']                = 'ConsumerInjuryClaims/remove_service/';
//
//// Cart Module Routings
//
//$route['cart']                          = 'ConsumerInjuryClaims/cart/';
//$route['removeCartItem']                = 'ConsumerInjuryClaims/removeCartItem/';
//$route['viewCartItem']                  = 'ConsumerInjuryClaims/viewCartItem/';
//
//// Payment Module Routing 
//
//$route['payment_gateway/(:any)']        = 'ConsumerInjuryClaims/payment_gateway/';
//
//$route['buy']                           = 'ConsumerInjuryClaims/buy/';
//$route['login']                         = 'ConsumerInjuryClaims/login/';
//$route['logout']                        = 'ConsumerInjuryClaims/logout/';
//$route['register']                      = 'ConsumerInjuryClaims/register/';
//$route['accountVerification/(:any)']    = 'ConsumerInjuryClaims/accountVerification/';
//$route['forgotPassword']                = 'ConsumerInjuryClaims/forgotPassword/';
//$route['pay_now/(:any)']                = 'ConsumerInjuryClaims/pay_now/';
//$route['verify_payment']                = 'ConsumerInjuryClaims/verify_payment/';
//$route['cancel']                        = 'ConsumerInjuryClaims/cancel/';
//
//// user dashboard start from here 
//
//$route['dashboard']                     = 'ConsumerInjuryClaims/dashboard/';

$route['safity']                            = 'Yabbie/safity/';
$route['validate_form']                     = 'Yabbie/validate_form/';
$route['price_match']                       = 'Yabbie/price_match/';
$route['driver_login']                      = 'Yabbie/driver_login/';
$route['dashboard']                         = 'Yabbie/dashboard/';
$route['my_profile']                        = 'Yabbie/my_profile/';
$route['my_application']                    = 'Yabbie/my_application/';
$route['my_application']                    = 'Yabbie/my_documents/';
$route['upload_documents']                  = 'Yabbie/upload_documents/';
$route['reset_password']                    = 'Yabbie/reset_password/';
$route['download_driver_docs']              = 'Yabbie/download_driver_docs/';
$route['logout']                            = 'Yabbie/logout/';
$route['email_template']                    = 'Yabbie/email_template/';
$route['email_notification_template']       = 'Yabbie/email_notification_template/';
$route['(:any)']                            = 'Yabbie/page/';

//$route['(:any)']                        = 'ConsumerInjuryClaims/Posts/';
//$route['(:any)']                        = 'ConsumerInjuryClaims/Categories/';
//$route['(:any)']                        = 'ConsumerInjuryClaims/SubCategories/';

// Others
$route['404_override']                  = '';
$route['translate_uri_dashes']          = FALSE;

