<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
*/
$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Authentication Routes
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['register'] = 'auth/register';
$route['change-password'] = 'auth/change_password';

// Dashboards
$route['dashboard'] = 'dashboard/index';
$route['dashboard/super-admin'] = 'dashboard/super_admin';
$route['dashboard/super-admin-data'] = 'dashboard/super_admin_data';
$route['dashboard/super-admin-v2'] = 'dashboard/super_admin_v2';
$route['dashboard/super-admin-v2-data'] = 'dashboard/super_admin_v2_data';
$route['reports/audit-logs'] = 'reports/audit_logs';
$route['dashboard/calculate-rate'] = 'dashboard/calculate_rate_ajax';
$route['dashboard/oda-suggestions'] = 'dashboard/oda_suggestions_ajax';
$route['dashboard/box-allowance'] = 'dashboard/box_allowance_ajax';
$route['dashboard/rate-field-flags'] = 'dashboard/rate_field_flags_ajax';

// Master Data Modules
$route['branches'] = 'masters/branches';
$route['branches/add'] = 'masters/add_branch';
$route['branches/edit/(:num)'] = 'masters/edit_branch/$1';
$route['branches/delete/(:num)'] = 'masters/delete_branch/$1';
$route['branches/create-user'] = 'masters/create_branch_user';
$route['branches/users/(:num)'] = 'masters/branch_users/$1';
$route['branches/edit-user/(:num)'] = 'masters/edit_branch_user/$1';
$route['branches/delete-user/(:num)'] = 'masters/delete_branch_user/$1';

$route['franchises'] = 'masters/franchises';
$route['franchises/add'] = 'masters/add_franchise';
$route['franchises/edit/(:num)'] = 'masters/edit_franchise/$1';
$route['franchises/delete/(:num)'] = 'masters/delete_franchise/$1';
$route['franchises/create-user'] = 'masters/create_franchise_user';
$route['franchises/users/(:num)'] = 'masters/franchise_users/$1';
$route['franchises/edit-user/(:num)'] = 'masters/edit_franchise_user/$1';
$route['franchises/delete-user/(:num)'] = 'masters/delete_franchise_user/$1';
$route['franchises/settlement'] = 'masters/franchise_settlements';

$route['countries'] = 'masters/countries';
$route['countries/add'] = 'masters/add_country';
$route['countries/edit/(:num)'] = 'masters/edit_country/$1';

$route['partners'] = 'masters/partners';
$route['partners/add'] = 'masters/add_partner';
$route['partners/edit/(:num)'] = 'masters/edit_partner/$1';

$route['rates'] = 'masters/rates';
$route['rates/ajax-list'] = 'masters/rates_ajax_list';
$route['rates/add'] = 'masters/add_rate';
$route['rates/edit/(:num)'] = 'masters/edit_rate/$1';
$route['rates/get/(:num)'] = 'masters/get_rate_json/$1';
$route['rates/delete/(:num)'] = 'masters/delete_rate/$1';
$route['rates/toggle-status/(:num)'] = 'masters/toggle_rate_status/$1';
$route['rates/export'] = 'masters/export_rates';
$route['rates/template'] = 'masters/download_rates_template';
$route['rates/import'] = 'masters/import_rates';
$route['rates/bulk-preview'] = 'masters/bulk_preview_rates';
$route['rates/bulk-update'] = 'masters/bulk_update_rates';
$route['rates/bulk-delete'] = 'masters/bulk_delete_rates';

$route['terms'] = 'masters/terms';
$route['terms/add'] = 'masters/add_terms';
$route['terms/edit/(:num)'] = 'masters/edit_terms/$1';

$route['restricted-items'] = 'masters/restricted_items';
$route['restricted-items/add'] = 'masters/add_restricted_item';
$route['restricted-items/edit/(:num)'] = 'masters/edit_restricted_items/$1';
$route['restricted-items/delete/(:num)/(:any)'] = 'masters/delete_restricted_item/$1/$2';
$route['restricted-items/partner/add'] = 'masters/add_partner_restricted_rule';
$route['restricted-items/partner/edit/(:num)'] = 'masters/edit_partner_restricted_rule/$1';
$route['restricted-items/partner/get/(:num)'] = 'masters/get_partner_restricted_rule_json/$1';
$route['restricted-items/partner/delete/(:num)'] = 'masters/delete_partner_restricted_rule/$1';

$route['partner-advisories'] = 'masters/partner_advisories';
$route['partner-advisories/add'] = 'masters/add_partner_advisory';
$route['partner-advisories/edit/(:num)'] = 'masters/edit_partner_advisory/$1';
$route['partner-advisories/get/(:num)'] = 'masters/get_partner_advisory_json/$1';
$route['partner-advisories/delete/(:num)'] = 'masters/delete_partner_advisory/$1';
$route['partner-advisories/toggle-status/(:num)'] = 'masters/toggle_partner_advisory_status/$1';

$route['partner-rate-fields'] = 'masters/partner_rate_fields';
$route['partner-rate-fields/add'] = 'masters/add_partner_rate_field';
$route['partner-rate-fields/edit/(:num)'] = 'masters/edit_partner_rate_field/$1';
$route['partner-rate-fields/get/(:num)'] = 'masters/get_partner_rate_field_json/$1';
$route['partner-rate-fields/delete/(:num)'] = 'masters/delete_partner_rate_field/$1';
$route['partner-rate-fields/toggle-status/(:num)'] = 'masters/toggle_partner_rate_field_status/$1';

$route['charge-types'] = 'masters/charge_types';
$route['charge-types/add'] = 'masters/add_charge_type';
$route['charge-types/edit/(:num)'] = 'masters/edit_charge_type/$1';
$route['charge-types/delete/(:num)'] = 'masters/delete_charge_type/$1';

// Product Categories Master
$route['product-categories'] = 'masters/product_categories';
$route['product-categories/add'] = 'masters/add_product_category';
$route['product-categories/edit/(:num)'] = 'masters/edit_product_category/$1';
$route['product-categories/delete/(:num)'] = 'masters/delete_product_category/$1';
$route['product-categories/get/(:num)'] = 'masters/get_product_category/$1';
$route['domestic/categories'] = 'masters/product_categories';
$route['domestic/categories/add'] = 'masters/add_product_category';
$route['domestic/categories/edit/(:num)'] = 'masters/edit_product_category/$1';
$route['domestic/categories/delete/(:num)'] = 'masters/delete_product_category/$1';
$route['domestic/categories/get/(:num)'] = 'masters/get_product_category/$1';

$route['movement-stages'] = 'masters/movement_stages';
$route['movement-stages/add'] = 'masters/add_movement_stage';
$route['movement-stages/edit/(:num)'] = 'masters/edit_movement_stage/$1';
$route['movement-stages/delete/(:num)'] = 'masters/delete_movement_stage/$1';

$route['service-types'] = 'masters/service_types';
$route['service-types/add'] = 'masters/add_service_type';
$route['service-types/edit/(:num)'] = 'masters/edit_service_type/$1';
$route['service-types/delete/(:num)'] = 'masters/delete_service_type/$1';

$route['document-types'] = 'masters/document_types';
$route['document-types/add'] = 'masters/add_document_type';
$route['document-types/edit/(:num)'] = 'masters/edit_document_type/$1';
$route['document-types/delete/(:num)'] = 'masters/delete_document_type/$1';

$route['app-settings'] = 'masters/app_settings';
$route['notification-logs'] = 'masters/notification_logs';

$route['roles'] = 'masters/roles';
$route['roles/add'] = 'masters/add_role';
$route['roles/edit/(:num)'] = 'masters/edit_role/$1';
$route['roles/delete/(:num)'] = 'masters/delete_role/$1';
$route['roles/save-permissions'] = 'masters/save_role_permissions';

// Geo Locations Master
$route['geo-locations'] = 'masters/geo_locations';
$route['geo-locations/ajax'] = 'masters/geo_locations_ajax';
$route['geo-locations/add'] = 'masters/add_geo_location';
$route['geo-locations/edit/(:num)'] = 'masters/edit_geo_location/$1';
$route['geo-locations/get/(:num)'] = 'masters/get_geo_location/$1';
$route['geo-locations/delete/(:num)'] = 'masters/delete_geo_location/$1';
$route['geo-locations/export'] = 'masters/export_geo_locations';
$route['geo-locations/import'] = 'masters/import_geo_locations';
$route['geo-locations/template'] = 'masters/download_geo_location_template';

// ODA (Out of Delivery Area) Charges Master
$route['oda-charges'] = 'masters/oda_charges';
$route['oda-charges/ajax'] = 'masters/oda_charges_ajax';
$route['oda-charges/add'] = 'masters/save_oda_charge';
$route['oda-charges/save'] = 'masters/save_oda_charge';
$route['oda-charges/get/(:num)'] = 'masters/get_oda_charge/$1';
$route['oda-charges/delete/(:num)'] = 'masters/delete_oda_charge/$1';
$route['oda-charges/bulk-delete'] = 'masters/bulk_delete_oda_charges';
$route['oda-charges/toggle-status/(:num)'] = 'masters/toggle_oda_status/$1';
$route['oda-charges/export'] = 'masters/export_oda_charges';
$route['oda-charges/template'] = 'masters/download_oda_template';
$route['oda-charges/template/(:any)'] = 'masters/download_oda_template/$1';
$route['oda-charges/import'] = 'masters/import_oda_charges';
$route['oda-charges/geo-search'] = 'masters/geo_search_ajax';

// Domestic Operations Modules
$route['domestic'] = 'domestic/index';
$route['domestic/bookings'] = 'domestic/bookings';
$route['domestic/rates'] = 'domestic/rates';
$route['domestic/rate-chart'] = 'domestic/rates';
$route['domestic/rates/get/(:num)'] = 'domestic/get_rate/$1';
$route['domestic/rates/add'] = 'domestic/add_rate';
$route['domestic/rates/edit/(:num)'] = 'domestic/edit_rate/$1';
$route['domestic/rates/delete/(:num)'] = 'domestic/delete_rate/$1';
$route['domestic/rates/calculate'] = 'domestic/calculate_rate_ajax';
$route['domestic-rate'] = 'domestic/rates';
$route['domestic/pincodes'] = 'domestic/pincodes';
$route['domestic/pincodes/ajax'] = 'domestic/pincodes_ajax';
$route['domestic/pincodes/add'] = 'domestic/add_pincode';
$route['domestic/pincodes/edit/(:num)'] = 'domestic/edit_pincode/$1';
$route['domestic/pincodes/get/(:num)'] = 'domestic/get_pincode/$1';
$route['domestic/pincodes/delete/(:num)'] = 'domestic/delete_pincode/$1';
$route['domestic/pincodes/export'] = 'domestic/export_pincodes';
$route['domestic/pincodes/lookup'] = 'domestic/lookup_pincode_ajax';

// Convenience Aliases for Pincode List
$route['pincode-list'] = 'domestic/pincodes';
$route['pincode-list/ajax'] = 'domestic/pincodes_ajax';
$route['pincode-list/add'] = 'domestic/add_pincode';
$route['pincode-list/edit/(:num)'] = 'domestic/edit_pincode/$1';
$route['pincode-list/get/(:num)'] = 'domestic/get_pincode/$1';
$route['pincode-list/delete/(:num)'] = 'domestic/delete_pincode/$1';

// Domestic Product Category Master
$route['domestic/categories'] = 'domestic/categories';
$route['domestic/categories/add'] = 'domestic/add_category';
$route['domestic/categories/edit/(:num)'] = 'domestic/edit_category/$1';
$route['domestic/categories/get/(:num)'] = 'domestic/get_category/$1';
$route['domestic/categories/delete/(:num)'] = 'domestic/delete_category/$1';

// Product Category Aliases
$route['product-categories'] = 'domestic/categories';
$route['product-categories/add'] = 'domestic/add_category';
$route['product-categories/edit/(:num)'] = 'domestic/edit_category/$1';
$route['product-categories/get/(:num)'] = 'domestic/get_category/$1';
$route['product-categories/delete/(:num)'] = 'domestic/delete_category/$1';


// Shipment Booking & Handling
$route['shipment/calculator'] = 'shipment/calculator';
$route['shipments/check-oda-rate'] = 'shipment/check_oda_rate';
$route['shipment/check-oda-rate'] = 'shipment/check_oda_rate';
$route['shipment/barcode/(:any)'] = 'shipment/barcode/$1';
$route['shipments'] = 'shipment/list';
$route['shipments/book'] = 'shipment/book';
$route['shipments/download-items-template'] = 'shipment/download_items_template';
$route['shipments/import-items-excel'] = 'shipment/import_items_excel';
$route['shipments/export-items/(:num)'] = 'shipment/export_shipment_items/$1';
$route['shipments/edit/(:num)'] = 'shipment/edit/$1';
$route['shipments/delete/(:num)'] = 'shipment/delete/$1';
$route['shipments/view/(:num)'] = 'shipment/view/$1';
$route['shipments/send-login/(:num)'] = 'shipment/send_login/$1';
$route['shipments/tracking/(:num)'] = 'shipment/tracking/$1';
$route['shipments/edit-tracking-stage'] = 'shipment/edit_tracking_stage';
$route['shipments/delete-tracking-stage/(:num)/(:num)'] = 'shipment/delete_tracking_stage/$1/$2';
$route['shipments/print-label/(:num)'] = 'shipment/print_label/$1';
$route['shipments/print-invoice/(:num)'] = 'shipment/print_invoice/$1';
$route['shipments/print-customs/(:num)'] = 'shipment/print_customs/$1';
$route['shipments/print-awb/(:num)'] = 'shipment/print_awb/$1';
$route['shipments/upload-doc/(:num)'] = 'shipment/upload_document/$1';

// Customer Portal Verification & Files
$route['customer/verify/(:num)'] = 'customer/verify_shipment/$1';
$route['customer/submit-signature'] = 'customer/submit_signature';
$route['customer/submit-verification'] = 'customer/submit_verification';
$route['customer/kyc'] = 'customer/kyc_upload';
$route['customer/wallet'] = 'customer/wallet';
$route['customer/add_funds'] = 'customer/add_funds';
$route['customer/wallet-requests'] = 'customer/wallet_requests';
$route['customer/approve-wallet-request/(:num)'] = 'customer/approve_wallet_request/$1';
$route['customer/reject-wallet-request/(:num)'] = 'customer/reject_wallet_request/$1';
$route['customer/statement'] = 'customer/statement';

// KYC Management (Staff Only)
$route['kyc-requests'] = 'customer/kyc_requests';
$route['kyc-requests/review/(:num)'] = 'customer/kyc_review/$1';

// Customer Management (Staff Only)
$route['customers'] = 'customer/list';
$route['customers/add'] = 'customer/add';
$route['customers/edit/(:num)'] = 'customer/edit/$1';
$route['customers/delete/(:num)'] = 'customer/delete/$1';
$route['kyc-requests/manage/(:num)'] = 'customer/manage_kyc_staff/$1';
$route['kyc-requests/delete/(:num)'] = 'customer/delete_kyc_staff/$1';

// Payments
$route['payments/receive/(:num)'] = 'customer/receive_payment/$1';

// Internal Staff Chat
$route['chat'] = 'chat/index';
$route['chat/contact/(:num)'] = 'chat/index/$1';
$route['chat/get-contacts'] = 'chat/ajax_get_contacts';
$route['chat/get-messages'] = 'chat/ajax_get_messages';
$route['chat/send-message'] = 'chat/ajax_send_message';
$route['chat/unread-count'] = 'chat/ajax_unread_count';
$route['chat/download/(:num)'] = 'chat/download_attachment/$1';

// Public Tracking
$route['tracking'] = 'tracking/index';
$route['tracking/status'] = 'tracking/status';

// REST API Module V1
$route['api/v1/login'] = 'api/login';
$route['api/v1/register'] = 'api/register';
$route['api/v1/dashboard'] = 'api/dashboard';
$route['api/v1/shipment'] = 'api/shipment_details';
$route['api/v1/rates'] = 'api/rates';
$route['api/v1/tracking'] = 'api/tracking';
$route['api/v1/declaration-accept'] = 'api/declaration_accept';
$route['api/v1/terms-accept'] = 'api/terms_accept';
$route['api/v1/signature'] = 'api/signature_upload';
$route['api/v1/verify-otp'] = 'api/verify_otp';
