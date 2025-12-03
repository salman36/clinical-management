<?php

use App\Models\User;
Route::group(['middleware' => 'revalidate'],function(){

Auth::routes();
Route::get('logout', 'HomeController@logout');

Route::get('/', function () {

    if (Auth::user()) {
        return redirect('/dashboard');
    } else {
        return redirect('/login');
    }
});
Route::get('/home', function () {
    if (Auth::user()) {
        return redirect('/dashboard');
    } else {
        return redirect('/login');
    }
});

Route::post('login/verify_user', ['uses' => 'Auth\LoginController@validateLogin', "as" => "login.verify_user"])->middleware('throttle_custom:3,1');;
Route::post('login/verify_code', ['uses' => 'Auth\LoginController@verifyCode', "as" => "login.verify_code"]);
Route::get('login/enter_your_code', ['uses' => 'Auth\LoginController@showCodeForm', "as" => "login.enter_your_code"]);
Route::get('login/resend_code', ['uses' => 'Auth\LoginController@resendCode', "as" => "login.resend_code"]);

/***********************************************************************/

Route::get('users/ajax', ['uses' => 'UsersController@ajaxUsersData', "as" => "users.ajax_data"]);
Route::post('user/reset_key', ['uses' => 'UsersController@resetGoogleSecretKey', "as" => "users.reset_key"]);
Route::resource('users', 'UsersController');

Route::get('users/assignment/{id}', ['uses' => 'UsersController@userAssignment', "as" => "users.assignment"]);
Route::post('users/assignment_store/{id}', ['uses' => 'UsersController@userAssignmentStore', "as" => "users.assignment_store"]);
Route::post('users/get_sub_reasons', ['uses' => 'UsersController@getSubReasons', "as" => "users.get_sub_reasons"]);

Route::get('roles/ajax', ['uses' => 'RolesController@ajaxRolesData', "as" => "roles.ajax_data"]);
Route::resource('roles', 'RolesController');

Route::get('permissions/ajax', ['uses' => 'PermissionsController@ajaxPermissionsData', "as" => "permissions.ajax_data"]);
Route::resource('permissions', 'PermissionsController');

//Dashboard URLS
Route::get('dashboard', 'DashboardController@viewDashboard')->name("exec_dashboard");
Route::get('dashboard/getCounts', 'DashboardController@getStatusCount')->name("dashboard.getCounts");

Route::get('dashboard/get_order_status_graph_count', 'DashboardController@getOrderStatusGraphCount');
Route::get('dashboard/get_region_status_graph_count', 'DashboardController@getRegionStatusGraphCount');

Route::get('dashboard/get_ticket_type_count', 'DashboardController@getTicketTypeCount');

Route::get('dashboard/get_ticket_date_count', 'DashboardController@getTicketDateCount')->name('dashboard.get_ticket_date_count');
Route::get('dashboard/get_ticket_category_count', 'DashboardController@getTicketCategoryCount')->name('dashboard.get_ticket_category_count');
Route::get('dashboard/get_ticket_branch_count', 'DashboardController@getTicketBrachCount')->name('dashboard.get_ticket_branch_count');

Route::get('dashboard/get_ticket_status_count', 'DashboardController@getTicketStatusCount');
Route::get('dashboard/get_ticket_status_region_count', 'DashboardController@getTicketRegionStatusCount');
Route::get('dashboard/get_reasons_wise_count', 'DashboardController@getReasonsCount');

//Caller Feedback
Route::get('caller/feedback', 'CallerFeedBackController@viewCallerFeedbackDashboard')->name("Caller.Feedback");
Route::get('caller/feedback/get_status_count', 'CallerFeedBackController@getStatusCount');
Route::get('caller/feedback/get_dist_status_count', 'CallerFeedBackController@getDistStatusCount');
Route::get('caller/feedback/get_category_status_count', 'CallerFeedBackController@getCategoryStatusCount');
Route::get('caller/feedback/get_dist_count', 'CallerFeedBackController@getDistCount');
Route::get('caller/feedback/get_top_dist', 'CallerFeedBackController@getTopDist');
/*updateTransfer*/

Route::get('menus/ajax', ['uses' => 'MenusController@ajaxMenusData', "as" => "menus.ajax_data"]);
Route::post('menus/update_menu_order', ['uses' => 'MenusController@updateMenuOrder', "as" => "menus.update_menu_order"]);
Route::resource('menus', 'MenusController');

Route::get('lead_report/lead_report_data', ['uses' => 'LeadReportController@index', "as" => "lead_report.lead_report_data"]);
Route::get('lead_report/fetch_report', ['uses' => 'LeadReportController@leadReportajaxData', "as" => "lead_report.fetch_lead"]);
Route::get('lead_report/export', ['uses' => 'LeadReportController@exportReport', 'as' => 'lead_report.export' ]);

Route::resource('lead_report', 'LeadReportController');


Route::get('admin', function () {
    return view('layouts.admin_template');
});

Route::get('tickets/ajax', ['uses' => 'TicketController@ajaxComplaintData', "as" => "complaints.ajax_data"]);
Route::get('tickets/{id}/edit', ['uses' => 'TicketController@ComplaintData', "as" => "complaints.view"]);
Route::get('tickets/gettime', ['uses' => 'TicketController@GetTime', "as" => "complaints.gettime"]);
Route::post('tickets/update', ['uses' => 'TicketController@update', "as" => "complaints.update"]);
Route::post('tickets/transfer_update', ['uses' => 'TicketController@updateTransfer', "as" => "complaints.transfer_update"]);
Route::get("tickets", ['uses' => 'TicketController@index', "as" => "complaintListing"]);
Route::get('tickets/export', ['uses' => 'TicketController@exportReport', 'as' => 'tickets.export' ]);
Route::get('tickets/subcategory', ['uses' => 'TicketController@fetchSubCategory', 'as' => 'tickets.subcategory' ]);
Route::get('tickets/getsubCategory', ['uses' => 'TicketController@getsubCategory', 'as' => 'tickets.getsubCategory' ]);
Route::get('tickets/campus', ['uses' => 'TicketController@fetchCampus', 'as' => 'tickets.campus' ]);

Route::get("ob_marketing", ['uses' => 'OBMarketingController@index', "as" => "ob_marketingListing"]);
Route::get('ob_marketing/export', ['uses' => 'OBMarketingController@exportReport', 'as' => 'ob_marketing.export' ]);
Route::get('ob_marketing/ajax', ['uses' => 'OBMarketingController@ajaxComplaintData', "as" => "ob_marketing.ajax_data"]);

Route::get("ob_cs", ['uses' => 'OBCSController@index', "as" => "ob_csListing"]);
Route::get('ob_cs/export', ['uses' => 'OBCSController@exportReport', 'as' => 'ob_cs.export' ]);
Route::get('ob_cs/ajax', ['uses' => 'OBCSController@ajaxComplaintData', "as" => "ob_cs.ajax_data"]);


Route::get('inquiry/ajax', ['uses' => 'InquiryController@ajaxComplaintData', "as" => "inquiry.ajax_data"]);
Route::get("inquiry", ['uses' => 'InquiryController@index', "as" => "Inquiry_Listing"]);

 Route::get('change_password', ['uses' => 'Auth\ChangePasswordController@index', 'as' => 'change_password.form']);
 Route::post('change_password', ['uses' => 'Auth\ChangePasswordController@store', 'as' => 'change_password.store']);

Route::resource('campaign', "CampaignController");

Route::get("escalation_matrix", ['uses' => 'EscalationMatrixController@index', "as" => "escalationMatrixListing"]);
Route::get("escalation_matrix_inprocess", ['uses' => 'InProcessEscalationMatrixController@index', "as" => "escalationMatrixInprocess"]);
Route::get("role_sensitive_escalation", ['uses' => 'EscalationMatrixController@roleSensitiveView', "as" => "roleSensitiveView"]);
Route::post("escalation_matrix/store", ['uses' => 'EscalationMatrixController@store', "as" => "escalation_matrix.store"]);
Route::post("escalation_matrix_inprocess/store", ['uses' => 'InProcessEscalationMatrixController@store', "as" => "escalation_matrix_inprocess.store"]);
Route::post("role_sensitive_escalation/store", ['uses' => 'EscalationMatrixController@role_sensitive_escalation_store', "as" => "role_sensitive_escalation.store"]);

Route::post('escalation_matrix/prepare_type_html', ['uses' => 'EscalationMatrixController@ajaxPrepareHtml', 'as' => 'escalation_matrix.prepare_type_html']);
Route::post('escalation_matrix/prepare_type_html_inprocess', ['uses' => 'InProcessEscalationMatrixController@ajaxPrepareHtml', 'as' => 'escalation_matrix.prepare_type_html_inprocess']);

Route::post('escalation_matrix/ajax_get_campus_tickets', ['uses' => 'EscalationMatrixController@getCampus', 'as' => 'escalation_matrix.ajax_get_campus_tickets']);

Route::post('escalation_matrix/ajax_get_campus', ['uses' => 'EscalationMatrixController@getCampusTickets', 'as' => 'escalation_matrix.ajax_get_campus']);
Route::get('gazetted_holiday/ajax', ['uses' => 'GazettedHolidayController@ajaxHolidayData', "as" => "gazetted_holiday.ajax_data"]);
Route::resource('gazetted_holiday', "GazettedHolidayController");

Route::get('ticket/get_campus', ['uses' => 'TicketFormController@GetCampus', 'as' => 'ticket.GetCampus']);
Route::get('ticket/campus_list', ['uses' => 'TicketFormController@campusList', 'as' => 'ticket.campusList']);
Route::get('ticket/getCategory', ['uses' => 'TicketFormController@getCategory', 'as' => 'ticket.category']);
Route::get('ticket/create', ['uses' => 'TicketFormController@index', 'as' => 'ticket.create']);
Route::post('ticket/save', ['uses' => 'TicketFormController@saveform', 'as' => 'ticket.saveform']);

Route::get('ticket_resolution/ajax', ['uses' => 'TicketResolutionController@ajaxComplaintData', "as" => "ticket_resolution.ajax_data"]);
Route::get('ticket_resolution/gettime', ['uses' => 'TicketResolutionController@GetTime', "as" => "ticket_resolution.gettime"]);
Route::get('ticket_resolution/getCounts', 'TicketResolutionController@getCounts')->name("ticket_resolution.getCounts");
Route::get('ticket_resolution/escalation_level_counts', 'TicketResolutionController@escalationLevelCounts')->name("ticket_resolution.escalationLevelCounts");
Route::get('ticket_resolution/breach_unbreach_counts', 'TicketResolutionController@breachUnbreachCounts')->name("ticket_resolution.breach_unbreach_counts");
Route::get('ticket_resolution/get_poc_region_counts', 'TicketResolutionController@getPocRegionCounts')->name("ticket_resolution.get_poc_region_counts");
Route::get('ticket_resolution/export', ['uses' => 'TicketResolutionController@exportReport', 'as' => 'ticket_resolution.export' ]);
Route::get("ticket_resolution", ['uses' => 'TicketResolutionController@index', "as" => "ticket_resolution"]);

Route::get("escalation_matrix_internal", ['uses' => 'EscalationMatrixInternalController@index', "as" => "escalationMatrixInternalListing"]);
Route::post("escalation_matrix_internal/store", ['uses' => 'EscalationMatrixInternalController@store', "as" => "escalation_matrix_internal.store"]);
Route::post('escalation_matrix_internal/prepare_type_html', ['uses' => 'EscalationMatrixInternalController@ajaxPrepareHtml', 'as' => 'escalation_matrix_internal.prepare_type_html']);
Route::post('escalation_matrix_internal/ajax_get_campus_tickets', ['uses' => 'EscalationMatrixInternalController@getCampus', 'as' => 'escalation_matrix_internal.ajax_get_campus_tickets']);
Route::post('escalation_matrix_internal/ajax_get_campus', ['uses' => 'EscalationMatrixInternalController@getCampusTickets', 'as' => 'escalation_matrix_internal.ajax_get_campus']);
});