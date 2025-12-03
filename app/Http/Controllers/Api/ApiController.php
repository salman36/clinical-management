<?php

namespace App\Http\Controllers\Api;

use App\Models\Lead;
use App\Models\LeadComments;
use App\Models\Reason;
use App\Models\Resource;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class ApiController extends Controller
{

    public function __construct()
    {
    }

    public function ticketStatus()
    {
        try {
            $message = "No Data Found!";
            $api_status = false;
            /* get sub reasons */
            $reasons = [];
            $statuses = DB::table('statuses')->orderBy('name', 'asc')->get();
            if ($statuses->count() > 0) {
                $message = "Status Types!";
                $api_status = true;
                /* prepare sub-reasons data */
                foreach ($statuses as $status) {
                    $reasons[] = [
                        'id' => $status->id,
                        'name' => $status->name,
                        'active' => $status->active,
                    ];
                }
            }

            /* return response fina */
            return $response = [
                "success" => $api_status,
                "message" => $message,
                "data" => $reasons
            ];

        } catch (\Exception $e) {
            /* exception message */
            return $response = [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
        return response()->json($response, 200);
    }

    public function reasonsTypes()
    {
        try {
            $message = "No Data Found!";
            $status = false;
            /* get sub reasons */
            $reasons = [];
            $reasons_types = Reason::select('type')->orderBy('type', 'asc')->groupBy('type')->get();
            if ($reasons_types->count() > 0) {
                $message = "Reasons Types!";
                $status = true;
                /* prepare sub-reasons data */
                foreach ($reasons_types as $reasons_type) {
                    $reasons[] = [
                        'name' => $reasons_type->type,
                    ];
                }
            }

            /* return response fina */
            return $response = [
                "success" => $status,
                "message" => $message,
                "data" => $reasons
            ];

        } catch (\Exception $e) {
            /* exception message */
            return $response = [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
        return response()->json($response, 200);
    }


    ## get drop and ivr drops calls
    public function getReasons(Request $request)
    {
        $type = $request->post('type');
        /* validate input fields */
        if ($type == 'sub_reason') {
            $validator = \Validator::make(
                $request->all(),
                [
                    'type' => 'required',
                    'reason_id' => 'required'
                ]
            );
        } else {
            $validator = \Validator::make(
                $request->all(),
                [
                    'type' => 'required',
                ]
            );
        }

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
            $reasons = [];
            $message = "No Data Found!";
            $status = false;
            $reason_id = $request->post('reason_id');
            /* get all reasons against type */
            if ($type == 'sub_reason') {
                /* get sub reasons */
                $reasons = [];
                $sub_reasons = DB::table('sub_reasons')->where('reason_id', $reason_id)->where("active",'Y')->get();
                if ($sub_reasons->count() > 0) {
                    $message = "Sub Reasons Found!";
                    $status = true;
                    /* prepare sub-reasons data */
                    foreach ($sub_reasons as $sub_reason) {
                        $reasons[] = [
                            'id' => $sub_reason->id,
                            'reason_id' => $sub_reason->reason_id,
                            'name' => $sub_reason->name,
                            'active' => $sub_reason->active,
                        ];
                    }
                }
            } else {
                $get_reasons = Reason::where('type', $type)->where("active",'Y')->get();
                if (isset($get_reasons) && $get_reasons->count() > 0) {
                    $message = "Reasons Found!";
                    $status = true;
                    /* prepare reason data */
                    foreach ($get_reasons as $get_reason) {
                        $reasons[] = [
                            'id' => $get_reason->id,
                            'name' => $get_reason->name,
                            'active' => $get_reason->active,
                        ];
                    }
                }
            }
            /* return response fina */
            return $response = [
                "success" => $status,
                "message" => $message,
                "data" => $reasons,
                "type" => $type
            ];

        } catch (\Exception $e) {
            /* exception message */
            return $response = [
                "success" => false,
                "message" => $e->getMessage()
            ];
        };
        return response()->json($response, 200);
    }
}
