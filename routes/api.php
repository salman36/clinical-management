<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\ApiAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('reasons', 'Api\ApiController@getReasons')->middleware('api_auth');
Route::get('reason_types', 'Api\ApiController@reasonsTypes')->middleware('api_auth');

Route::post('ticket_status', 'Api\ApiController@ticketStatus')->middleware('api_auth');

Route::post('tickets', 'Api\TicketApiController@ticketListing')->middleware('api_auth');
Route::post('tickets/create_update_ticket', 'Api\TicketApiController@createOrUpdateTicket')->middleware('api_auth');







Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        // Login User
        Route::post('login', [ApiAuthController::class, 'login']);
        
        // Below mention routes are available only for the authenticated users.
        Route::middleware('auth:api')->group(function () {
            Route::get('tickets_data', 'Api\TicketApiController@ticket_record');
            Route::get('tickets', 'Api\TicketApiController@ticket_listing');
            // Logout user from application
            Route::post('logout', [ApiAuthController::class, 'logout']);
        });
    });
});

