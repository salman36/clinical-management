<?php

namespace App\Http\Controllers\Api;

use App\Models\Lead;
use App\Models\LeadComments;
use App\Models\Reason;
use App\Models\Resource;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class TicketApiController extends Controller
{

    public function __construct()
    {
    }

    public function createOrUpdateTicket(Request $request)
    {
        /* validate input fields */
        $validator = \Validator::make(
            $request->all(),
            [
                'reason_id' => 'required',
                'reason_name' => 'required',
                'sub_reason_id' => 'required',
                'sub_reason_name' => 'required',
            ]
        );

        if ($validator->fails()) {
            $response = [
                "success" => false,
                "status" => 200,
                "message" => $validator->errors()->first(),
                "data" => null
            ];
            return response()->json($response, 200);
        }

        try {
            $data = [];
            $message = "Error Occurred!";
            $status = false;

            ## create new customer
//            $params = [
//                "full_name" => $request->name,
//                "skill_name" => $request->queue,
//                "campaign_id" => $queue->client_campaign_id
//            ];
//            $response = guzzle_api_curl_get_request("customer/search_add/" . Auth::user()->client_id . "/" . $request->cli, $params);
            $queue = 'jomo-social-api';
            $call_type = 'inbound';

            /* get all data */
            $request_data = $request->all();
            $request_data['time_id'] = time();
            $request_data['entry_date'] = time();
            $request_data['flag_call'] = 'API';
            $request_data['call_type'] = $call_type;
            $request_data['queue'] = $queue;
            $request_data['cli'] = $request->post('phone_number');
            $request_data['name'] = $request->post('name');
            $request_data['contact_number'] = $request->post('phone_number');
            $request_data['gender'] = $request->post('gender');
            // Create the model with an attributes array
            $lead_insert = new Lead($request_data);
            $lead_insert->save();
            $lead_id = $lead_insert->lead_id;
            if ($lead_id) {
                ## if lead generate successfully then create ticket
                ## generate ticket
                $ticket_data = [
                    'lead_id' => $lead_id,
                    'time_id' => time(),
                    'queue' => $queue,
//                    'customer_id' => $request->post('customer_id'),
                    'name' => $request->post('name'),
                    'phone_number' => $request->post('phone_number'),
                    'gender' => $request->post('gender'),
                    'address' => $request->post('address'),
                    'email' => $request->post('email'),
//                    'customer_profile_id' => $request->post('customer_profile_id'),
                    'customer_profile_id' => $_POST['customer_profile_id'],
                    'ticket_type' => $request->post('ticket_type'),
                    'reason_id' => $request->post('reason_id'),
                    'reason_name' => $request->post('reason_name'),
                    'sub_reason_id' => $request->post('sub_reason_id'),
                    'sub_reason_name' => $request->post('sub_reason_name'),
                    'status' => $request->post('status'),
                    'order_id' => $request->post('order_id'),
                    'order_date' => $request->post('order_date'),
                    'payment' => $request->post('payment'),
                    'mode_of_payment' => $request->post('mode_of_payment'),
                    'order_status' => $request->post('order_status'),
                    'shipping_address' => $request->post('shipping_address'),
                    'product_name' => $request->post('product_name'),
                    'sku' => $request->post('sku'),
                    'unit_price' => $request->post('unit_price'),
                    'qty' => $request->post('qty'),
                    'details' => $request->post('details'),
                    'resolution_comments' => $request->post('resolution_comments'),
                    'social_media_id' => $request->post('social_media_id'),
                    'created_at' => time(),
                    'created_by_id' => $request->post('created_by_id'),
                    'created_by_name' => $request->post('created_by_name'),
                    'created_by_scrm' => $request->post('created_by_scrm'),
                    'updated_at' => $request->post('created_by_id'),
                    'channel_type' => (!empty($request->post('channel_type')) ? $request->post('channel_type') : 'api'),
                ];
                ## ticket create and return
                $ticket_save = Ticket::create($ticket_data);
                $ticket = $ticket_save->id;
                if ($ticket) {

                    ## log entry
                    $ticket_data_log = $ticket_data;
                    $ticket_data_log['log_action'] = 'create_' . $request->post('status');
                    $ticket_data_log['log_time_id'] = time();
                    $ticket_data_log['log_source'] = (!empty($request->post('channel_type')) ? $request->post('channel_type') : 'API');
                    $ticket_data_log['id'] = $ticket;
                    $ticket_data_log['log_created_by'] = $request->post('created_by_id');
                    TicketLog::create($ticket_data_log);

                    $message = 'Ticket has been generated successfully!';
                    $status = true;
                    $data = [
                        //'lead_id'=>$lead_id,
                        'ticket_id' => $ticket,
                    ];
                } else {
                    $message = 'Error Occurred while creating ticket!';
                    $status = false;
                }

            } else {
                /* error occurred while saving lead */
                $message = 'error occurred while saving lead';
                $status = false;
            }

            return $response = [
                "success" => $status,
                "message" => $message,
                "data" => $data,
            ];
        } catch (\Exception $e) {
            /* exception message */
            return $response = [
                "success" => false,
                "message" => $e->getMessage(),
                "data" => []
            ];
        }
    }

    ## ticket listing
    public function ticketListing(Request $request)
    {
        ## post data
        $ticket_id = $request->post('ticket_id');
        $email = $request->post('email');
        $phone_number = $request->post('phone_number');
        $customer_profile_id = $_POST['customer_profile_id'];

        try {
            if (isset($ticket_id) && $ticket_id != "") {
                ## single ticket display
                $ticket = Ticket::find($ticket_id);
                if ($ticket) {
                    ## ticket found
                    $data = $this->showTicketFilter($ticket);
                    $status = true;
                    $message = 'Ticket Data Found!';
                } else {
                    ## no ticket found
                    $data = [];
                    $status = false;
                    $message = 'No Ticket Found Against Ticket ID!';
                }
                return $response = [
                    "success" => $status,
                    "message" => $message,
                    "type" => 'ticket',
                    "data" => $data,
                ];
            } else {

                ## check email or phone both are empty fields  && (!isset($phone_number) && $phone_number == "")
                if ((!isset($customer_profile_id) && $customer_profile_id == "") ) {
                    return $response = [
                        "success" => false,
                        "message" => 'Customer Profile ID is required to get the tickets',
                        "type" => 'tickets',
                        "data" => [],
                    ];
                }

                ## multiple tickets listings
                $tickets_obj = Ticket::orderBy('id', 'desc');
                if (isset($email) && $email != "") {
                    $tickets_obj->where('email', $email);
                }
                if (isset($phone_number) && $phone_number != "") {
                    $tickets_obj->orwhere('phone_number', $phone_number);
                }
                if (isset($customer_profile_id) && $customer_profile_id != "") {
                    $tickets_obj->where('customer_profile_id','like', '%'.$customer_profile_id.'%');
                }
                $tickets = $tickets_obj->get();

                $ticket_array = [];
                if ($tickets->count() > 0) {
                    foreach ($tickets as $ticket) {
                        $ticket_array[] = $this->showTicketFilter($ticket);
                    }
                    return $response = [
                        "success" => true,
                        "message" => 'Tickets Found',
                        "type" => 'tickets',
                        "data" => $ticket_array,
                    ];
                } else {
                    ## no ticket found
                    return $response = [
                        "success" => false,
                        "message" => 'No Tickets Found',
                        "type" => 'tickets',
                        "data" => [],
                    ];
                }
            }

        } catch (\Exception $e) {
            /* exception message */
            return $response = [
                "success" => false,
                "message" => "Error Occurred!",
                "type" => 'tickets',
                "data" => $e->getMessage()
            ];
        }
    }

    ## ticket data filter function
    public function showTicketFilter($data)
    {
        return [
            'time_id' => date('Y-m-d H:i:s', $data->time_id),
            'ticket_id' => $data->id,
            'lead_id' => $data->lead_id,
            'queue' => $data->queue,
            'jomo_customer_id' => $data->jomo_customer_id,
            'customer_profile_id' => $data->customer_profile_id,
            'name' => $data->name,
            'phone_number' => $data->phone_number,
            'gender' => $data->gender,
            'address' => $data->address,
            'email' => $data->email,
            'ticket_type' => $data->ticket_type,
            'reason_id' => $data->reason_id,
            'reason_name' => $data->reason_name,
            'sub_reason_id' => $data->sub_reason_id,
            'sub_reason_name' => $data->sub_reason_name,
            'status' => $data->status,
            'order_id' => $data->order_id,
            'order_date' => $data->order_date,
            'payment' => $data->payment,
            'mode_of_payment' => $data->mode_of_payment,
            'order_status' => $data->order_status,
            'shipping_address' => $data->shipping_address,
            'product_name' => $data->product_name,
            'sku' => $data->sku,
            'unit_price' => $data->unit_price,
            'qty' => $data->qty,
            'details' => $data->details,
            'resolution_comments' => $data->resolution_comments,
            'social_media_id' => $data->social_media_id,
            'channel_type' => $data->channel_type,
        ];
    }

    public function ticket_record(Request $request)
    {
        $date = date('Y-m-d',$request->date);
        $start_date = $date ." 00:00:00";
        $end_date = $date ." 23:59:59";

        if($request->date)
        {
            
        
            $status_wise_count = DB::table('tickets')
                                    ->select('status', DB::raw('COUNT(*) as count'))
                                    ->whereIn('status', ['Open','Resolved', 'Closed','Re-Open','In Process','Pending'])
                                    ->whereBetween('time_id' ,  [strtotime($start_date),strtotime($end_date)])
                                    ->groupBy('status')
                                    ->get();
                                    
                                    
            $type_wise_count = DB::table('tickets')
                                    ->select('type', DB::raw('COUNT(*) as count'))
                                    ->whereIn('type', ['Complaint', 'Inquiry'])
                                    ->whereBetween('time_id' ,  [strtotime($start_date),strtotime($end_date)])
                                    ->groupBy('type')
                                    ->get();
            $total_ticket_count =  DB::table('tickets')
                                    ->selectRaw('COUNT(*) AS Total_Count')
                                    ->whereBetween('time_id' ,  [strtotime($start_date),strtotime($end_date)])
                                    ->get();
                                    

            return $response = [
                                    'success' => true,
                                    'status_code' => 200, 
                                    'message' => 'Ticket Record get successfully',
                                    'status_wise_count' => $status_wise_count,
                                    'type_wise_count' => $type_wise_count,
                                    'total_count' => $total_ticket_count
                                ];
        }else{

            return response()->json([
                'success' => false,
                'code' => 403
            ]);

        }
    }


    public function  ticket_listing(Request $request)
    {
        $date = date('Y-m-d',$request->date);
        $start_date = $date ." 00:00:00";
        $end_date = $date ." 23:59:59";

        if($request->date)
        {
            
        
            $ticket_data = Ticket::selectRAW('tickets.*, leads_in.cli,leads_in.call_type as call_type')
                            ->join('leads_in', 'leads_in.lead_id', '=', 'tickets.lead_id')
                            ->whereBetween('tickets.time_id' ,  [strtotime($start_date),strtotime($end_date)])
                            ->get();
    
            return $response = [
                                    'success' => true,
                                    'status_code' => 200, 
                                    'message' => 'Ticket Record get successfully',
                                    'ticketing_list' => $ticket_data,
                                ];
        }else{

            return response()->json([
                'success' => false,
                'code' => 403
            ]);

        }
    }

}
